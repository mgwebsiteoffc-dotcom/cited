<?php

namespace Tests\Feature;

use App\Models\AiTrafficDaily;
use App\Models\Ga4Connection;
use App\Models\Organization;
use App\Models\Plan;
use App\Models\Project;
use App\Models\User;
use App\Services\Analytics\AiSourceMap;
use App\Services\Analytics\Ga4SyncService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalyticsTest extends TestCase
{
    use RefreshDatabase;

    protected function project(): Project
    {
        $plan = Plan::create([
            'name' => 'T', 'slug' => 't-'.uniqid(), 'price_inr' => 1, 'price_inr_annual' => 1,
            'max_projects' => 5, 'max_prompts' => 10, 'max_competitors' => 2, 'max_engines' => 2,
            'runs_per_month' => 100, 'cadence' => 'weekly',
        ]);

        $org = Organization::create([
            'name' => 'O', 'slug' => 'o-'.uniqid(), 'plan_id' => $plan->id, 'plan_status' => 'active',
        ]);

        User::create([
            'organization_id' => $org->id, 'name' => 'U', 'email' => 'u'.uniqid().'@x.com',
            'password' => 'password', 'role' => 'owner',
        ]);

        return $org->projects()->create(['brand_name' => 'Brand', 'domain' => 'brand.in']);
    }

    public function test_ai_source_map_classifies_engines(): void
    {
        $this->assertSame('chatgpt', AiSourceMap::classify('chatgpt.com'));
        $this->assertSame('chatgpt', AiSourceMap::classify('chat.openai.com'));
        $this->assertSame('perplexity', AiSourceMap::classify('perplexity.ai'));
        $this->assertSame('gemini', AiSourceMap::classify('gemini.google.com'));
        $this->assertSame('claude', AiSourceMap::classify('claude.ai'));
        $this->assertSame('copilot', AiSourceMap::classify('copilot.microsoft.com'));
    }

    public function test_non_ai_sources_are_not_misclassified(): void
    {
        $this->assertSame('non_ai', AiSourceMap::classify('google'));
        $this->assertSame('non_ai', AiSourceMap::classify('facebook.com'));
        $this->assertSame('non_ai', AiSourceMap::classify('(direct)'));
        $this->assertSame('non_ai', AiSourceMap::classify(''));
    }

    /** Google organic must never be counted as Gemini AI traffic. */
    public function test_google_organic_is_not_counted_as_gemini(): void
    {
        $this->assertSame('non_ai', AiSourceMap::classify('google.com'));
        $this->assertSame('gemini', AiSourceMap::classify('gemini.google.com'));
    }

    public function test_demo_sync_generates_traffic_across_engines(): void
    {
        $project = $this->project();

        Ga4Connection::create([
            'project_id' => $project->id, 'property_id' => '123', 'is_active' => true,
        ]);

        $result = app(Ga4SyncService::class)->sync($project, 30);

        $this->assertGreaterThan(0, $result['sessions']);
        $this->assertGreaterThan(0, $project->aiTraffic()->count());

        $engines = AiTrafficDaily::where('project_id', $project->id)
            ->aiOnly()->distinct()->pluck('engine');

        $this->assertContains('chatgpt', $engines->all());
        $this->assertGreaterThanOrEqual(3, $engines->count());
    }

    public function test_ai_traffic_converts_better_than_non_ai(): void
    {
        $project = $this->project();
        Ga4Connection::create(['project_id' => $project->id, 'property_id' => '1', 'is_active' => true]);

        app(Ga4SyncService::class)->sync($project, 30);

        $ai = AiTrafficDaily::where('project_id', $project->id)->aiOnly()
            ->selectRaw('SUM(sessions) s, SUM(conversions) c')->first();

        $non = AiTrafficDaily::where('project_id', $project->id)->where('engine', 'non_ai')
            ->selectRaw('SUM(sessions) s, SUM(conversions) c')->first();

        $aiCvr = $ai->s > 0 ? $ai->c / $ai->s : 0;
        $nonCvr = $non->s > 0 ? $non->c / $non->s : 0;

        $this->assertGreaterThan($nonCvr, $aiCvr, 'AI traffic should convert better — visitors arrive pre-qualified.');
    }

    public function test_sync_without_connection_throws(): void
    {
        $this->expectException(\RuntimeException::class);

        app(Ga4SyncService::class)->sync($this->project());
    }

    public function test_analytics_page_shows_connect_screen_when_unconfigured(): void
    {
        $project = $this->project();
        $user = $project->organization->users()->first();

        $this->actingAs($user)
            ->get("/projects/{$project->id}/analytics")
            ->assertOk()
            ->assertSee('Connect Google Analytics');
    }

    public function test_analytics_is_tenant_isolated(): void
    {
        $a = $this->project();
        $b = $this->project();

        $userA = $a->organization->users()->first();

        $this->actingAs($userA)
            ->get("/projects/{$b->id}/analytics")
            ->assertForbidden();
    }

    public function test_credentials_are_encrypted_at_rest(): void
    {
        $project = $this->project();
        $json = '{"type":"service_account","client_email":"x@y.iam.gserviceaccount.com","private_key":"SECRET"}';

        Ga4Connection::create([
            'project_id' => $project->id, 'property_id' => '9', 'service_account_json' => $json,
        ]);

        $raw = \DB::table('ga4_connections')->where('project_id', $project->id)->value('service_account_json');

        $this->assertStringNotContainsString('SECRET', $raw, 'Service-account keys must never be stored in plaintext.');
        $this->assertSame($json, $project->ga4Connection->service_account_json);
    }
}
