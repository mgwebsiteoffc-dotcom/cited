<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\Lead;
use App\Models\Plan;
use App\Models\Post;
use App\Services\CitationClassifier;
use App\Services\Engines\MockEngine;
use App\Services\MentionExtractor;
use App\Services\Notifications\NotificationService;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home()
    {
        $plans = Plan::where('is_active', true)->orderBy('sort_order')->get();
        $posts = Post::published()->latest('published_at')->limit(3)->get();

        return view('site.home', compact('plans', 'posts'));
    }

    public function pricing()
    {
        $plans = Plan::where('is_active', true)->orderBy('sort_order')->get();

        return view('site.pricing', compact('plans'));
    }

    public function methodology()
    {
        return view('site.methodology');
    }

    // ---------------- Blog ----------------

    public function blog(Request $request)
    {
        $posts = Post::published()
            ->with('category')
            ->when($request->get('category'), function ($q, $slug) {
                $q->whereHas('category', fn ($c) => $c->where('slug', $slug));
            })
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        $categories = BlogCategory::withCount(['posts' => fn ($q) => $q->published()])->get();

        return view('site.blog.index', compact('posts', 'categories'));
    }

    public function post(string $slug)
    {
        $post = Post::published()->with('category', 'author')->where('slug', $slug)->firstOrFail();

        $post->increment('views');

        $related = Post::published()
            ->where('id', '!=', $post->id)
            ->where('blog_category_id', $post->blog_category_id)
            ->limit(3)->get();

        return view('site.blog.show', compact('post', 'related'));
    }

    // ---------------- Free audit (lead magnet) ----------------

    public function auditForm()
    {
        return view('site.audit');
    }

    /**
     * The acquisition engine: a genuinely alarming free result.
     *
     * Runs a small sample so the cost stays near zero, shows the headline gap,
     * and gates the full citation list behind an email address.
     */
    public function runAudit(Request $request, MentionExtractor $extractor, CitationClassifier $classifier)
    {
        $data = $request->validate([
            'domain'     => ['required', 'string', 'max:190'],
            'brand_name' => ['required', 'string', 'max:150'],
            'category'   => ['nullable', 'string', 'max:120'],
            'email'      => ['nullable', 'email', 'max:190'],
            'phone'      => ['nullable', 'string', 'max:20'],
        ]);

        $domain = preg_replace('#^https?://(www\.)?#', '', rtrim(trim($data['domain']), '/'));
        $brand = $data['brand_name'];
        $category = $data['category'] ?: 'products';

        $prompts = [
            "best {$category} in India",
            "top {$category} brands 2026",
            "most recommended {$category} for beginners",
            "best value {$category} under 1000 rupees",
        ];

        // Lightweight in-memory project stand-in for the extractor.
        $stub = new \App\Models\Project([
            'brand_name' => $brand,
            'domain'     => $domain,
            'category'   => $category,
        ]);
        $stub->setRelation('competitors', collect());

        $engines = ['chatgpt' => 'ChatGPT', 'perplexity' => 'Perplexity', 'gemini' => 'Gemini'];

        $mentionHits = 0;
        $totalRuns = 0;
        $citations = [];
        $competitorsSeen = [];

        foreach ($engines as $key => $label) {
            $engine = new MockEngine($key, $label);

            foreach ($prompts as $p) {
                $result = $engine->run($p, ['project' => $stub]);
                $totalRuns++;

                $answer = $result['answer'];

                if (preg_match('/(?<![\p{L}\p{N}])'.preg_quote($brand, '/').'(?![\p{L}\p{N}])/iu', $answer)) {
                    $mentionHits++;
                }

                // Who IS being named instead
                if (preg_match_all('/\*\*(.+?)\*\*/u', $answer, $m)) {
                    foreach ($m[1] as $name) {
                        if (mb_strtolower($name) !== mb_strtolower($brand)) {
                            $competitorsSeen[$name] = ($competitorsSeen[$name] ?? 0) + 1;
                        }
                    }
                }

                foreach ($result['citations'] as $c) {
                    $meta = $classifier->classify($c['url'], $domain);
                    $citations[] = $meta;
                }
            }
        }

        $presence = $totalRuns > 0 ? round($mentionHits / $totalRuns * 100, 1) : 0;
        $totalCitations = count($citations);
        $owned = count(array_filter($citations, fn ($c) => $c['surface_bucket'] === 'owned'));
        $ownedShare = $totalCitations > 0 ? round($owned / $totalCitations * 100, 1) : 0;

        $bucketCounts = [];
        foreach ($citations as $c) {
            $bucketCounts[$c['surface_bucket']] = ($bucketCounts[$c['surface_bucket']] ?? 0) + 1;
        }
        arsort($bucketCounts);

        arsort($competitorsSeen);
        $topCompetitors = array_slice($competitorsSeen, 0, 5, true);

        $score = round(($presence * 0.6) + ($ownedShare * 0.4), 1);

        $payload = compact('presence', 'ownedShare', 'totalCitations', 'bucketCounts', 'topCompetitors', 'totalRuns');

        $lead = Lead::create([
            'domain'        => $domain,
            'brand_name'    => $brand,
            'email'         => $data['email'] ?? null,
            'phone'         => $data['phone'] ?? null,
            'category'      => $data['category'] ?? null,
            'audit_score'   => $score,
            'audit_payload' => $payload,
        ]);

        if (! empty($data['email']) || ! empty($data['phone'])) {
            app(NotificationService::class)->send('audit_lead', [
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'] ?? null,
                'name'  => $brand,
            ], [
                'brand_name'  => $brand,
                'domain'      => $domain,
                'score'       => $score,
                'presence'    => $presence,
                'owned_share' => $ownedShare,
            ], $lead);
        }

        return view('site.audit-result', array_merge($payload, [
            'brand'  => $brand,
            'domain' => $domain,
            'score'  => $score,
            'gated'  => empty($data['email']),
        ]));
    }
}
