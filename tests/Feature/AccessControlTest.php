<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    protected function tenant(string $email = 'a@a.com'): User
    {
        $plan = Plan::create([
            'name' => 'P', 'slug' => 'p-'.uniqid(), 'price_inr' => 1, 'price_inr_annual' => 1,
            'max_projects' => 2, 'max_prompts' => 10, 'max_competitors' => 2, 'max_engines' => 2,
            'runs_per_month' => 100, 'cadence' => 'weekly',
        ]);

        $org = Organization::create([
            'name' => 'Org '.$email, 'slug' => 'org-'.uniqid(), 'plan_id' => $plan->id,
            'plan_status' => 'active',
        ]);

        return User::create([
            'organization_id' => $org->id, 'name' => 'T', 'email' => $email,
            'password' => 'password', 'role' => 'owner',
        ]);
    }

    public function test_guest_is_redirected_from_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_tenant_cannot_reach_super_admin(): void
    {
        $this->actingAs($this->tenant())->get('/admin')->assertForbidden();
    }

    public function test_super_admin_can_reach_admin_panel(): void
    {
        $admin = User::create([
            'name' => 'Root', 'email' => 'root@x.com', 'password' => 'password', 'role' => 'super_admin',
        ]);

        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    /** The critical multi-tenant boundary. */
    public function test_tenant_cannot_view_another_tenants_project(): void
    {
        $userA = $this->tenant('a@x.com');
        $userB = $this->tenant('b@x.com');

        $projectB = $userB->organization->projects()->create([
            'brand_name' => 'Secret Brand', 'domain' => 'secret.in',
        ]);

        $this->actingAs($userA)->get("/projects/{$projectB->id}")->assertForbidden();
    }

    public function test_tenant_cannot_delete_another_tenants_project(): void
    {
        $userA = $this->tenant('a2@x.com');
        $userB = $this->tenant('b2@x.com');

        $projectB = $userB->organization->projects()->create([
            'brand_name' => 'Secret', 'domain' => 'secret2.in',
        ]);

        $this->actingAs($userA)->delete("/projects/{$projectB->id}")->assertForbidden();
        $this->assertDatabaseHas('projects', ['id' => $projectB->id]);
    }

    public function test_project_limit_is_enforced_by_plan(): void
    {
        $user = $this->tenant('lim@x.com');
        $org = $user->organization;

        $org->projects()->create(['brand_name' => 'One', 'domain' => 'one.in']);
        $org->projects()->create(['brand_name' => 'Two', 'domain' => 'two.in']);

        $this->actingAs($user)
            ->post('/projects', ['brand_name' => 'Three', 'domain' => 'three.in'])
            ->assertSessionHas('error');

        $this->assertSame(2, $org->projects()->count());
    }

    public function test_action_center_is_gated_on_plan_flag(): void
    {
        $user = $this->tenant('gate@x.com');
        $project = $user->organization->projects()->create([
            'brand_name' => 'G', 'domain' => 'g.in',
        ]);

        // Plan has action_center = false by default in this factory.
        $this->actingAs($user)
            ->get("/projects/{$project->id}/actions")
            ->assertOk()
            ->assertSee('Action center is on Growth');
    }

    public function test_public_pages_are_reachable_without_auth(): void
    {
        foreach (['/', '/pricing', '/methodology', '/blog', '/free-audit'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
