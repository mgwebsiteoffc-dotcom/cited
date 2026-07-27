<?php

namespace App\Services;

use App\Models\ActionItem;
use App\Models\Project;
use Illuminate\Support\Facades\DB;

/**
 * Turns the citation-source graph into ranked, executable work orders.
 *
 * This is the layer competitors skip. Every review of the category lands on the
 * same complaint: the tools "diagnose the problem but don't fix it". A dashboard
 * nobody acts on gets cancelled at month four — the Action Center is the
 * retention mechanism, not a nice-to-have.
 */
class ActionGenerator
{
    public function generate(Project $project): int
    {
        $created = 0;

        foreach ($this->candidates($project) as $c) {
            $exists = ActionItem::where('project_id', $project->id)
                ->where('title', $c['title'])
                ->whereIn('status', ['open', 'in_progress'])
                ->exists();

            if ($exists) {
                continue;
            }

            ActionItem::create(array_merge($c, ['project_id' => $project->id]));
            $created++;
        }

        return $created;
    }

    protected function candidates(Project $project): array
    {
        $out = [];

        $totalCitations = $project->citations()->count();

        if ($totalCitations === 0) {
            return $out;
        }

        $byBucket = $project->citations()
            ->select('surface_bucket', DB::raw('count(*) as n'))
            ->groupBy('surface_bucket')
            ->pluck('n', 'surface_bucket');

        $owned = (int) ($byBucket['owned'] ?? 0);
        $ownedShare = round(($owned / $totalCitations) * 100, 1);

        // --- Top cited domains the brand can actually influence ---
        $topDomains = $project->citations()
            ->where('is_influenceable', true)
            ->where('surface_bucket', '!=', 'owned')
            ->select('domain', 'surface_bucket', DB::raw('count(*) as n'))
            ->groupBy('domain', 'surface_bucket')
            ->orderByDesc('n')
            ->limit(6)
            ->get();

        foreach ($topDomains as $d) {
            $share = round(($d->n / $totalCitations) * 100, 1);
            $out[] = $this->forDomain($project, $d->domain, $d->surface_bucket, $share, $d->n);
        }

        // --- The headline finding: owned share is tiny ---
        if ($ownedShare < 10) {
            $out[] = [
                'title'       => 'Your own site accounts for only '.$ownedShare.'% of citations',
                'description' => "AI engines cited {$totalCitations} sources when answering your category's "
                    ."prompts. Only {$owned} pointed at {$project->domain}. Publishing more blog posts will "
                    .'not move this — the engines are reading third-party surfaces. Prioritise the '
                    .'marketplace, community and video actions below before any further on-site work.',
                'type'      => 'strategy',
                'surface'   => 'owned',
                'impact'    => 'high',
                'effort'    => 'low',
                'asset'     => $this->strategyAsset($ownedShare),
            ];
        }

        // --- Missing from the buckets that matter most in India ---
        if (($byBucket['video'] ?? 0) === 0) {
            $out[] = [
                'title'       => 'No YouTube citations detected',
                'description' => 'YouTube presence correlates 0.737 with AI visibility across 75,000 brands '
                    .'(Ahrefs) — a stronger signal than branded web mentions or backlinks. Your brand '
                    .'currently earns zero video citations in tracked answers.',
                'type'    => 'video',
                'surface' => 'video',
                'impact'  => 'high',
                'effort'  => 'medium',
                'asset'   => $this->youtubeAsset($project),
            ];
        }

        if (($byBucket['community'] ?? 0) === 0) {
            $out[] = [
                'title'       => 'No community (Reddit/Quora) citations detected',
                'description' => 'Reddit is the single most-cited source across every major AI engine '
                    .'(~40% frequency). Domains with Reddit/Quora mention activity see roughly 4× higher '
                    .'citation chances. You are absent from this surface.',
                'type'    => 'community',
                'surface' => 'community',
                'impact'  => 'high',
                'effort'  => 'medium',
                'asset'   => $this->redditAsset($project),
            ];
        }

        // --- Prompts where the brand never appears ---
        $missing = $this->missingPrompts($project);

        if ($missing->isNotEmpty()) {
            $list = $missing->take(5)->pluck('text')->implode("\n• ");

            $out[] = [
                'title'             => 'Invisible on '.$missing->count().' tracked prompts',
                'description'       => "Your brand was not mentioned once across these buyer-intent prompts:\n• ".$list,
                'type'              => 'content',
                'surface'           => 'owned',
                'impact'            => 'high',
                'effort'            => 'medium',
                'linked_prompt_ids' => $missing->take(10)->pluck('id')->all(),
                'asset'             => $this->contentAsset($project, $missing->take(5)->pluck('text')->all()),
            ];
        }

        // --- Negative sentiment ---
        $negative = $project->mentions()->where('is_brand', true)->where('sentiment', 'negative')->count();

        if ($negative > 0) {
            $out[] = [
                'title'       => "Negative sentiment in {$negative} AI mentions",
                'description' => 'AI engines are describing your brand in negative terms in some answers. '
                    .'This usually traces back to review-site content or unaddressed complaint threads '
                    .'that the models are reading.',
                'type'    => 'review',
                'surface' => 'review',
                'impact'  => 'medium',
                'effort'  => 'medium',
                'asset'   => "Audit steps:\n1. Search your brand + \"review\" / \"complaint\" on Google and note the top 10 results.\n"
                    ."2. Check MouthShut, Trustpilot and marketplace Q&A sections for unanswered negatives.\n"
                    ."3. Respond publicly and factually to each — engines read the response, not just the complaint.\n"
                    ."4. Publish a transparent FAQ addressing the top 3 recurring objections.",
            ];
        }

        return $out;
    }

    protected function missingPrompts(Project $project)
    {
        $mentionedPromptIds = DB::table('mentions')
            ->join('runs', 'runs.id', '=', 'mentions.run_id')
            ->where('mentions.project_id', $project->id)
            ->where('mentions.is_brand', true)
            ->distinct()
            ->pluck('runs.prompt_id');

        return $project->prompts()
            ->where('is_active', true)
            ->whereNotIn('id', $mentionedPromptIds)
            ->get();
    }

    protected function forDomain(Project $project, string $domain, string $bucket, float $share, int $n): array
    {
        $templates = [
            'marketplace' => [
                'title' => "Optimise your {$domain} listing — {$share}% of all citations",
                'desc'  => "AI engines pulled from {$domain} {$n} times when answering your category's prompts. "
                    ."Your listing content on this marketplace is effectively training the answer.",
                'impact' => 'high',
                'effort' => 'low',
                'asset'  => "Marketplace work order for {$domain}:\n"
                    ."1. Rewrite the title to lead with the primary use case, not the brand name.\n"
                    ."2. Convert bullets into complete, quotable sentences — engines lift phrasing verbatim.\n"
                    ."3. Fill every A+ / rich-content module; blank modules mean less extractable text.\n"
                    ."4. Answer the top 10 customer questions in the Q&A section in your own words.\n"
                    ."5. Ensure ingredient/spec tables are text, never images — models cannot read pixels.\n"
                    ."6. Seed 5 detailed reviews mentioning the specific use case you want to be cited for.",
            ],
            'community' => [
                'title' => "Build presence on {$domain} — {$share}% of all citations",
                'desc'  => "{$domain} was cited {$n} times in answers about your category. Community content is "
                    ."the single strongest earned signal for AI citation.",
                'impact' => 'high',
                'effort' => 'medium',
                'asset'  => "Community work order for {$domain} — participate, never spam:\n"
                    ."1. Identify the 3 threads already being cited and read them fully.\n"
                    ."2. Reply from a real, disclosed brand account with genuinely useful detail.\n"
                    ."3. Answer the question first; mention the product only if directly relevant.\n"
                    ."4. Encourage real customers to share experiences — do not fabricate accounts.\n"
                    ."5. Track weekly whether new threads start appearing in your citation graph.\n\n"
                    ."Warning: you are selling community strategy. Getting caught astroturfing ends the brand.",
            ],
            'video' => [
                'title' => "Earn video citations on {$domain} — {$share}% of all citations",
                'desc'  => "{$domain} was cited {$n} times. Video is the highest-correlation signal for AI "
                    ."visibility (0.737 across 75,000 brands).",
                'impact' => 'high',
                'effort' => 'medium',
                'asset'  => "Video work order:\n"
                    ."1. Brief 3 mid-tier creators (10k–100k subs) in your category — they out-cite celebrities.\n"
                    ."2. Title videos as the exact question buyers ask, not as brand names.\n"
                    ."3. Provide full transcripts and timestamped chapters — engines read the transcript.\n"
                    ."4. Include a written description with the key claims spelled out in text.",
            ],
            'review' => [
                'title' => "Strengthen your profile on {$domain} — {$share}% of all citations",
                'desc'  => "{$domain} was cited {$n} times in your category's answers.",
                'impact' => 'medium',
                'effort' => 'low',
                'asset'  => "Review-surface work order:\n"
                    ."1. Claim and fully complete the brand profile.\n"
                    ."2. Respond to every review from the last 12 months, positive and negative.\n"
                    ."3. Ask recent happy customers for reviews that name the specific use case.\n"
                    ."4. Keep specs, pricing and category tags accurate — engines quote these fields.",
            ],
        ];

        $t = $templates[$bucket] ?? [
            'title'  => "Investigate {$domain} — {$share}% of all citations",
            'desc'   => "{$domain} was cited {$n} times in your category's answers.",
            'impact' => 'medium',
            'effort' => 'medium',
            'asset'  => "Review what this source says about your category and whether you can earn a mention there.",
        ];

        return [
            'title'       => $t['title'],
            'description' => $t['desc'],
            'type'        => $bucket,
            'surface'     => $bucket,
            'target_url'  => 'https://'.$domain,
            'impact'      => $t['impact'],
            'effort'      => $t['effort'],
            'asset'       => $t['asset'],
        ];
    }

    protected function strategyAsset(float $ownedShare): string
    {
        return "Budget reallocation guidance\n\n"
            ."Measured owned-domain citation share: {$ownedShare}%\n"
            ."India benchmark across 226 brands: ~4.1%\n\n"
            ."What this means: on-site work (schema, llms.txt, blog volume) targets roughly 4% of the surface "
            ."AI engines actually read. It is necessary but nowhere near sufficient.\n\n"
            ."Suggested split:\n"
            ."• 25% on-site — schema, entity clarity, FAQ blocks, fast pages\n"
            ."• 40% marketplace + review surfaces — highest leverage for D2C\n"
            ."• 25% community and video — Reddit, YouTube, category forums\n"
            ."• 10% digital PR / editorial placements\n\n"
            ."Note on llms.txt: a 300,000-domain study found no statistical correlation with being cited. "
            ."Implement it because it costs nothing, but never sell it as the fix.";
    }

    protected function youtubeAsset(Project $project): string
    {
        return "YouTube citation plan for {$project->brand_name}\n\n"
            ."1. Publish 3 videos titled as literal buyer questions:\n"
            ."   • \"How to choose a {$project->category} in India\"\n"
            ."   • \"{$project->brand_name} vs alternatives — honest comparison\"\n"
            ."   • \"Common mistakes when buying {$project->category}\"\n"
            ."2. Upload a clean transcript for each — the transcript is what gets read and cited.\n"
            ."3. Add chapter timestamps so engines can extract specific segments.\n"
            ."4. Brief 3 mid-tier creators; require a written description, not just a spoken mention.\n"
            ."5. Re-measure in 30 days — video citations typically surface faster than editorial.";
    }

    protected function redditAsset(Project $project): string
    {
        return "Community plan for {$project->brand_name}\n\n"
            ."1. Find the 5 subreddits and Quora topics where your category is actually discussed.\n"
            ."2. Read the threads already cited by AI engines in your report — those are the targets.\n"
            ."3. Participate with a disclosed brand account. Answer thoroughly, sell nothing.\n"
            ."4. Aim for one genuinely useful contribution per week, not a campaign burst.\n"
            ."5. Ask real customers to share honest experiences. Never fabricate accounts.\n\n"
            ."Reddit is the most-cited source across every major engine (~40% frequency), and domains with "
            ."Reddit/Quora activity see ~4× higher citation rates. It is also the fastest way to destroy "
            ."your brand if you astroturf. Participate honestly or not at all.";
    }

    protected function contentAsset(Project $project, array $prompts): string
    {
        $body = "Content work order — prompts where you are invisible\n\n";

        foreach ($prompts as $p) {
            $body .= "PROMPT: {$p}\n"
                ."  → Create a page whose H1 restates this question near-verbatim.\n"
                ."  → Open with a 40–60 word direct answer before any preamble.\n"
                ."  → Include a comparison table naming real alternatives, including competitors.\n"
                ."  → Add FAQPage schema with this exact question.\n\n";
        }

        $body .= "Engines extract self-contained, quotable passages. Marketing preamble before the answer "
            ."is the most common reason a well-ranked page is never cited.";

        return $body;
    }
}
