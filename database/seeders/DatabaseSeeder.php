<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\CorpusPrompt;
use App\Models\Ga4Connection;
use App\Models\Organization;
use App\Models\Plan;
use App\Models\Post;
use App\Models\Setting;
use App\Models\User;
use App\Services\RunPipeline;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->plans();
        $this->call(NotificationTemplateSeeder::class);
        $this->corpus();
        $this->settings();
        $this->blog();
        $this->demoTenant();
    }

    // ---------------------------------------------------------------
    protected function plans(): void
    {
        $plans = [
            [
                'name' => 'Starter', 'slug' => 'starter',
                'description' => 'One brand, weekly tracking. For a single D2C brand getting started.',
                'price_inr' => 4999, 'price_inr_annual' => 49990,
                'max_projects' => 1, 'max_prompts' => 25, 'max_competitors' => 3,
                'max_engines' => 4, 'runs_per_month' => 800, 'cadence' => 'weekly',
                'action_center' => false, 'white_label' => false, 'api_access' => false,
                'is_agency' => false, 'sort_order' => 1,
            ],
            [
                'name' => 'Growth', 'slug' => 'growth',
                'description' => 'More prompts, twice-weekly runs, and the Action Center.',
                'price_inr' => 12999, 'price_inr_annual' => 129990,
                'max_projects' => 2, 'max_prompts' => 75, 'max_competitors' => 5,
                'max_engines' => 4, 'runs_per_month' => 4800, 'cadence' => 'twice_weekly',
                'action_center' => true, 'white_label' => false, 'api_access' => false,
                'is_agency' => false, 'is_featured' => true, 'sort_order' => 2,
            ],
            [
                'name' => 'Agency', 'slug' => 'agency',
                'description' => 'Five client workspaces with white-label reports.',
                'price_inr' => 29999, 'price_inr_annual' => 299990,
                'max_projects' => 5, 'max_prompts' => 300, 'max_competitors' => 5,
                'max_engines' => 4, 'runs_per_month' => 19200, 'cadence' => 'twice_weekly',
                'action_center' => true, 'white_label' => true, 'api_access' => true,
                'is_agency' => true, 'sort_order' => 3,
            ],
            [
                'name' => 'Managed GEO', 'slug' => 'managed',
                'description' => 'Platform plus our team executing the work orders monthly.',
                'price_inr' => 75000, 'price_inr_annual' => 750000,
                'max_projects' => 10, 'max_prompts' => 500, 'max_competitors' => 8,
                'max_engines' => 4, 'runs_per_month' => 40000, 'cadence' => 'daily',
                'action_center' => true, 'white_label' => true, 'api_access' => true,
                'is_agency' => true, 'sort_order' => 4,
            ],
        ];

        foreach ($plans as $p) {
            Plan::updateOrCreate(['slug' => $p['slug']], $p);
        }
    }

    // ---------------------------------------------------------------
    /**
     * The India prompt corpus — the real moat.
     *
     * Placeholders {category}, {brand} and {city} are substituted at
     * project-creation time so onboarding takes minutes, not hours.
     */
    protected function corpus(): void
    {
        $templates = [
            'discovery' => [
                'best {category} in India',
                'top {category} brands in India 2026',
                'most popular {category} for daily use',
                'which {category} should I buy in India',
                'best {category} available online in India',
                'top rated {category} on Amazon India',
                'newly launched {category} brands India',
                'best {category} for beginners India',
                'best {category} in {city}',
            ],
            'comparison' => [
                '{brand} vs competitors which is better',
                'compare top {category} brands in India',
                'is {brand} better than other {category} brands',
                '{category} brand comparison India 2026',
                'difference between budget and premium {category}',
                'alternatives to {brand} in India',
                'homegrown vs international {category} brands India',
            ],
            'use_case' => [
                'best {category} for sensitive use',
                'best {category} for Indian weather conditions',
                'which {category} works best for daily routine',
                'best {category} for gifting in India',
                'best {category} for first time buyers',
                'best {category} for long term use',
            ],
            'price_value' => [
                'best {category} under 500 rupees',
                'best {category} under 1000 rupees in India',
                'most affordable {category} India',
                'best value for money {category} India',
                'is {brand} worth the price',
                'cheapest reliable {category} in India',
            ],
            'trust' => [
                'is {brand} a good brand',
                '{brand} reviews India',
                'is {brand} safe to use',
                'who owns {brand}',
                'is {brand} genuine or fake',
                '{brand} customer complaints',
                'is {brand} made in India',
            ],
        ];

        $verticals = [
            'skincare_beauty', 'supplements_nutrition', 'home_kitchen',
            'audio_wearables', 'baby_care', 'apparel_fashion',
            'b2b_saas', 'local_services',
        ];

        foreach ($verticals as $v) {
            foreach ($templates as $cluster => $list) {
                foreach ($list as $t) {
                    CorpusPrompt::firstOrCreate(
                        ['vertical' => $v, 'text' => $t, 'cluster' => $cluster],
                        ['language' => 'en']
                    );
                }
            }
        }

        // A few Hinglish variants — Indian buyers genuinely search this way.
        $hinglish = [
            ['best {category} kaunsa hai India mein', 'discovery'],
            ['{brand} accha hai ya nahi', 'trust'],
            ['sasta aur accha {category} India', 'price_value'],
        ];

        foreach ($verticals as $v) {
            foreach ($hinglish as [$t, $cluster]) {
                CorpusPrompt::firstOrCreate(
                    ['vertical' => $v, 'text' => $t, 'cluster' => $cluster],
                    ['language' => 'hi-Latn']
                );
            }
        }
    }

    // ---------------------------------------------------------------
    protected function settings(): void
    {
        // Registry defaults first, so every field has a sane starting value.
        foreach (\App\Support\SettingsRegistry::fields() as $key => $def) {
            if (isset($def['default']) && ! Setting::where('key', $key)->exists()) {
                Setting::put($key, $def['default'], $def['group'] ?? 'general', false, $def['type'] ?? 'text');
            }
        }

        foreach ([
            'site_name'        => 'Cited',
            'site_tagline'     => 'Earned AI visibility for Indian brands',
            'support_email'    => 'hello@cited.in',
            'support_phone'    => '+91',
            'meta_description' => 'See which sources ChatGPT, Gemini and Perplexity actually read about your category — and get the work order to fix it.',
            'footer_text'      => 'Prices in INR, GST extra.',
        ] as $k => $v) {
            Setting::put($k, $v);
        }
    }

    // ---------------------------------------------------------------
    protected function blog(): void
    {
        $cat = BlogCategory::firstOrCreate(
            ['slug' => 'ai-visibility'],
            ['name' => 'AI Visibility', 'description' => 'How AI engines decide which brands to name.']
        );

        BlogCategory::firstOrCreate(
            ['slug' => 'india-data'],
            ['name' => 'India Data', 'description' => 'Original research on Indian brands in AI search.']
        );

        Post::firstOrCreate(
            ['slug' => 'why-your-brand-is-invisible-in-chatgpt'],
            [
                'blog_category_id' => $cat->id,
                'title'   => 'Why your brand is invisible in ChatGPT even though you rank #1 on Google',
                'excerpt' => 'Ranking first on Google does not mean AI engines will name you. They read a different set of sources — and for Indian brands, 96% of those sources are not your website.',
                'body'    => '<p>Every week we hear the same thing from Indian D2C founders: "We rank number one on Google for our category. Why does ChatGPT never mention us?"</p>
<h2>Because AI reads different sources</h2>
<p>Traditional SEO optimises for a ranking position on a results page. AI engines synthesise an answer from a pool of sources — and that pool looks nothing like the top ten blue links.</p>
<p>We measured 226 Indian brands across five AI platforms over 265 non-branded prompts. Only <strong>4.1%</strong> of brand citations pointed back at the brand\'s own website. The other 95.9% sat on Amazon, Nykaa, Flipkart, Myntra, Reddit, YouTube and editorial sites.</p>
<h2>The categories where this is worst</h2>
<ul>
<li>Baby Care: 1.7% owned-domain share</li>
<li>Audio &amp; Wearables: 2.1%</li>
<li>Skincare &amp; Beauty: 2.8%</li>
</ul>
<p>B2B SaaS fares better — HR and payroll tools hit 10% — because product documentation functions as canonical reference material. But even there, nine out of ten citations are third-party.</p>
<h2>What actually correlates with AI visibility</h2>
<p>Ahrefs studied 75,000 brands and found YouTube presence correlates 0.737 with AI visibility. Branded web mentions came in at 0.66–0.71. Backlinks — the currency of traditional SEO — managed just 0.218.</p>
<p>Reddit is the single most-cited source across every major engine, appearing in roughly 40% of answers. Domains with active Reddit and Quora presence see around 4× higher citation rates.</p>
<h2>And what does not</h2>
<p>A study of 300,000 domains found <em>no</em> statistical correlation between having an llms.txt file and being cited by LLMs. Implement it — it costs nothing — but be sceptical of anyone selling it as the fix.</p>
<h2>What to do instead</h2>
<p>Stop optimising exclusively for the 4%. Audit which third-party surfaces the engines actually cite in your category, then work those surfaces: marketplace listing copy, review responses, honest community participation, and video with proper transcripts.</p>',
                'status'       => 'published',
                'published_at' => now()->subDays(3),
                'meta_title'   => 'Why your brand is invisible in ChatGPT | Cited',
                'meta_description' => 'Only 4.1% of AI citations for Indian brands point at their own website. Here is what actually drives AI visibility.',
            ]
        );
    }

    // ---------------------------------------------------------------
    protected function demoTenant(): void
    {
        // Super admin
        User::updateOrCreate(
            ['email' => 'admin@cited.in'],
            [
                'name'     => 'Super Admin',
                'password' => 'password',
                'role'     => 'super_admin',
                'organization_id' => null,
            ]
        );

        $agencyPlan = Plan::where('slug', 'agency')->first();

        $org = Organization::updateOrCreate(
            ['slug' => 'demo-agency'],
            [
                'name'               => 'Demo Agency',
                'plan_id'            => $agencyPlan->id,
                'plan_status'        => 'active',
                'plan_expires_at'    => now()->addYear(),
                'is_agency'          => true,
                'brand_name'         => 'Demo Agency',
                'brand_color'        => '#4f46e5',
                'usage_period_start' => now()->startOfMonth(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'demo@agency.in'],
            [
                'organization_id' => $org->id,
                'name'            => 'Agency Owner',
                'password'        => 'password',
                'role'            => 'owner',
            ]
        );

        // Demo brand with data so the dashboard is not empty on first login.
        $project = $org->projects()->firstOrCreate(
            ['domain' => 'beminimalist.co'],
            [
                'brand_name' => 'Minimalist',
                'category'   => 'face serum',
                'country'    => 'IN',
                'city'       => 'Ghaziabad',
                'aliases'    => ['Be Minimalist'],
            ]
        );

        foreach (['The Derma Co', 'Dot & Key', 'Foxtale', 'Deconstruct'] as $c) {
            $project->competitors()->firstOrCreate(['name' => $c]);
        }

        if ($project->prompts()->count() === 0) {
            $corpus = CorpusPrompt::where('vertical', 'skincare_beauty')->limit(20)->get();

            foreach ($corpus as $c) {
                $project->prompts()->create([
                    'text' => str_replace(
                        ['{brand}', '{category}', '{city}'],
                        ['Minimalist', 'face serum', 'Ghaziabad'],
                        $c->text
                    ),
                    'cluster'  => $c->cluster,
                    'language' => $c->language,
                    'source'   => 'corpus',
                ]);
            }
        }

        // Generate a few days of history so trends render.
        if ($project->runs()->count() === 0) {
            $pipeline = app(RunPipeline::class);
            $pipeline->sweep($project);
        }

        // Backfill visibility metrics across past weeks so the visibility↔revenue
        // correlation has enough paired points to be meaningful.
        $todayMetric = $project->metrics()->where('engine', 'all')->latest('date')->first();

        if ($todayMetric) {
            for ($w = 1; $w <= 6; $w++) {
                $date = now()->subWeeks($w)->toDateString();

                if ($project->metrics()->where('engine', 'all')->where('date', $date)->exists()) {
                    continue;
                }

                // Score trends upward over time, so earlier weeks are lower.
                $factor = 1 - ($w * 0.075);

                $project->metrics()->create([
                    'engine'          => 'all',
                    'date'            => $date,
                    'presence_rate'   => round($todayMetric->presence_rate * $factor, 2),
                    'sov'             => round($todayMetric->sov * $factor, 2),
                    'pw_sov'          => round($todayMetric->pw_sov * $factor, 2),
                    'citation_share'  => round($todayMetric->citation_share * $factor, 2),
                    'sentiment_index' => $todayMetric->sentiment_index,
                    'aiv'             => round($todayMetric->aiv * $factor, 2),
                    'avg_position'    => $todayMetric->avg_position,
                    'total_runs'      => $todayMetric->total_runs,
                ]);
            }
        }

        // GA4 in demo mode — no credentials, generated traffic.
        Ga4Connection::firstOrCreate(
            ['project_id' => $project->id],
            ['property_id' => '000000000', 'currency' => 'INR', 'is_active' => true]
        );

        if ($project->aiTraffic()->count() === 0) {
            app(\App\Services\Analytics\Ga4SyncService::class)->sync($project, 45);
        }
    }
}
