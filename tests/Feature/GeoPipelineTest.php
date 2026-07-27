<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\Plan;
use App\Models\Project;
use App\Models\User;
use App\Services\CitationClassifier;
use App\Services\MentionExtractor;
use App\Services\RunPipeline;
use App\Services\ScoreCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GeoPipelineTest extends TestCase
{
    use RefreshDatabase;

    protected function makeProject(): Project
    {
        $plan = Plan::create([
            'name' => 'Test', 'slug' => 'test', 'price_inr' => 100, 'price_inr_annual' => 1000,
            'max_projects' => 5, 'max_prompts' => 50, 'max_competitors' => 5, 'max_engines' => 4,
            'runs_per_month' => 5000, 'cadence' => 'weekly', 'action_center' => true,
        ]);

        $org = Organization::create([
            'name' => 'Test Org', 'slug' => 'test-org', 'plan_id' => $plan->id,
            'plan_status' => 'active', 'usage_period_start' => now()->startOfMonth(),
        ]);

        $project = $org->projects()->create([
            'brand_name' => 'Minimalist', 'domain' => 'beminimalist.co', 'category' => 'face serum',
        ]);

        $project->competitors()->create(['name' => 'Plum']);
        $project->prompts()->create(['text' => 'best face serum in India', 'cluster' => 'discovery']);

        return $project;
    }

    public function test_citation_classifier_buckets_india_domains(): void
    {
        $c = new CitationClassifier;

        $this->assertSame('marketplace', $c->bucket('https://www.amazon.in/dp/B01'));
        $this->assertSame('marketplace', $c->bucket('https://www.nykaa.com/serums'));
        $this->assertSame('community', $c->bucket('https://www.reddit.com/r/IndianSkincareAddicts/x'));
        $this->assertSame('video', $c->bucket('https://www.youtube.com/watch?v=abc'));
        $this->assertSame('editorial', $c->bucket('https://www.healthline.com/x'));
        $this->assertSame('other', $c->bucket('https://some-random-blog.xyz/post'));
    }

    public function test_owned_domain_is_detected_including_subdomains(): void
    {
        $c = new CitationClassifier;

        $this->assertSame('owned', $c->bucket('https://beminimalist.co/products', 'beminimalist.co'));
        $this->assertSame('owned', $c->bucket('https://shop.beminimalist.co/x', 'beminimalist.co'));
        $this->assertNotSame('owned', $c->bucket('https://amazon.in/x', 'beminimalist.co'));
    }

    public function test_influenceable_flag_marks_actionable_surfaces(): void
    {
        $c = new CitationClassifier;

        $this->assertTrue($c->isInfluenceable('marketplace'));
        $this->assertTrue($c->isInfluenceable('community'));
        $this->assertTrue($c->isInfluenceable('video'));
        $this->assertFalse($c->isInfluenceable('editorial'));
        $this->assertFalse($c->isInfluenceable('other'));
    }

    public function test_mention_extractor_finds_brand_and_position(): void
    {
        $project = $this->makeProject()->load('competitors');
        $extractor = new MentionExtractor;

        $answer = "Here are options:\n\n1. **Plum** — good value.\n2. **Minimalist** — highly recommended and popular.\n3. **Foxtale** — decent.";

        $mentions = $extractor->extract($answer, $project);
        $byName = collect($mentions)->keyBy('entity_name');

        $this->assertTrue($byName->has('Minimalist'));
        $this->assertSame(2, $byName['Minimalist']['position']);
        $this->assertTrue($byName['Minimalist']['is_brand']);

        $this->assertTrue($byName->has('Plum'));
        $this->assertSame(1, $byName['Plum']['position']);
        $this->assertFalse($byName['Plum']['is_brand']);
    }

    public function test_extractor_does_not_match_substrings(): void
    {
        $project = $this->makeProject();
        $project->update(['brand_name' => 'Plum']);
        $project->setRelation('competitors', collect());

        $mentions = (new MentionExtractor)->extract('Try Plumbing Co for pipes.', $project);

        $this->assertCount(0, $mentions, 'Plum must not match inside "Plumbing".');
    }

    public function test_sentiment_detects_positive_and_negative(): void
    {
        $project = $this->makeProject();
        $project->setRelation('competitors', collect());
        $extractor = new MentionExtractor;

        $pos = $extractor->extract('Minimalist is the best and highly recommended option.', $project);
        $this->assertSame('positive', $pos[0]['sentiment']);

        $neg = $extractor->extract('Minimalist is overpriced and has many complaints.', $project);
        $this->assertSame('negative', $neg[0]['sentiment']);
    }

    public function test_full_sweep_produces_runs_mentions_citations_and_metrics(): void
    {
        config(['geo.driver' => 'mock']);

        $project = $this->makeProject();
        $result = app(RunPipeline::class)->sweep($project);

        $this->assertGreaterThan(0, $result['runs']);
        $this->assertGreaterThan(0, $project->runs()->count());
        $this->assertGreaterThan(0, $project->citations()->count());

        $metric = $project->metrics()->where('engine', 'all')->first();
        $this->assertNotNull($metric);
        $this->assertGreaterThanOrEqual(0, $metric->aiv);
        $this->assertLessThanOrEqual(100, $metric->aiv);
    }

    public function test_aiv_weights_sum_to_one(): void
    {
        $sum = ScoreCalculator::W_PRESENCE + ScoreCalculator::W_PW_SOV
             + ScoreCalculator::W_CITATION + ScoreCalculator::W_SENTIMENT;

        $this->assertEqualsWithDelta(1.0, $sum, 0.0001);
    }

    public function test_plan_run_cap_is_enforced(): void
    {
        config(['geo.driver' => 'mock']);

        $project = $this->makeProject();
        $org = $project->organization;
        $org->plan->update(['runs_per_month' => 2]);
        $org->refresh();

        $result = app(RunPipeline::class)->sweep($project);

        $this->assertLessThanOrEqual(2, $result['runs']);
        $this->assertGreaterThan(0, $result['skipped'], 'Runs beyond the cap must be skipped.');
    }

    public function test_actions_are_generated_after_a_sweep(): void
    {
        config(['geo.driver' => 'mock']);

        $project = $this->makeProject();
        app(RunPipeline::class)->sweep($project);

        $this->assertGreaterThan(0, $project->actions()->count());
        $this->assertNotNull($project->actions()->whereNotNull('asset')->first());
    }
}
