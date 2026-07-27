<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ---------------- Plans ----------------
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('price_inr')->default(0);      // monthly, in rupees
            $table->unsignedInteger('price_inr_annual')->default(0);
            $table->unsignedInteger('max_projects')->default(1);
            $table->unsignedInteger('max_prompts')->default(25);
            $table->unsignedInteger('max_competitors')->default(3);
            $table->unsignedInteger('max_engines')->default(4);
            $table->unsignedInteger('runs_per_month')->default(800);
            $table->enum('cadence', ['weekly', 'twice_weekly', 'daily'])->default('weekly');
            $table->boolean('white_label')->default(false);
            $table->boolean('action_center')->default(false);
            $table->boolean('api_access')->default(false);
            $table->boolean('is_agency')->default(false);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // ---------------- Organizations (tenants) ----------------
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->foreignId('plan_id')->nullable()->constrained('plans')->nullOnDelete();
            $table->enum('plan_status', ['trialing', 'active', 'past_due', 'cancelled'])->default('trialing');
            $table->enum('billing_cycle', ['monthly', 'annual'])->default('monthly');
            $table->timestamp('trial_ends_at')->nullable();
            $table->timestamp('plan_expires_at')->nullable();
            $table->boolean('is_agency')->default(false);
            $table->string('gstin')->nullable();
            $table->string('billing_address')->nullable();
            // white label
            $table->string('brand_logo')->nullable();
            $table->string('brand_color')->default('#4f46e5');
            $table->string('brand_name')->nullable();
            $table->unsignedInteger('runs_used_this_month')->default(0);
            $table->date('usage_period_start')->nullable();
            $table->timestamps();
        });

        // ---------------- Users ----------------
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['super_admin', 'owner', 'member'])->default('owner');
            $table->boolean('is_active')->default(true);
            $table->string('avatar')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();

            $table->index(['organization_id', 'role']);
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        // ---------------- Projects (a tracked brand) ----------------
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->string('brand_name');
            $table->string('domain');
            $table->string('category')->nullable();
            $table->string('country')->default('IN');
            $table->string('city')->nullable();
            $table->json('aliases')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_run_at')->nullable();
            $table->decimal('latest_aiv', 5, 2)->default(0);
            $table->timestamps();

            $table->index(['organization_id', 'is_active']);
        });

        // ---------------- Competitors ----------------
        Schema::create('competitors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('domain')->nullable();
            $table->json('aliases')->nullable();
            $table->timestamps();

            $table->index('project_id');
        });

        // ---------------- Prompts ----------------
        Schema::create('prompts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->text('text');
            $table->enum('cluster', ['discovery', 'comparison', 'use_case', 'price_value', 'trust'])
                  ->default('discovery');
            $table->string('language', 12)->default('en');
            $table->boolean('is_active')->default(true);
            $table->enum('source', ['auto', 'manual', 'corpus'])->default('manual');
            $table->timestamps();

            $table->index(['project_id', 'is_active']);
        });

        // ---------------- Runs (prompt x engine x sample) ----------------
        Schema::create('runs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('prompt_id')->constrained()->cascadeOnDelete();
            $table->string('engine', 32);           // chatgpt | perplexity | gemini | google_aio
            $table->unsignedTinyInteger('sample_no')->default(1);
            $table->enum('status', ['queued', 'running', 'done', 'failed'])->default('queued');
            $table->longText('raw_response')->nullable();
            $table->text('error')->nullable();
            $table->decimal('cost_usd', 10, 6)->default(0);
            $table->timestamp('run_at')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'engine', 'run_at']);
            $table->index(['prompt_id', 'engine']);
        });

        // ---------------- Mentions ----------------
        Schema::create('mentions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('run_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('entity_name');
            $table->boolean('is_brand')->default(false);   // true = the tracked brand
            $table->unsignedSmallInteger('position')->nullable();
            $table->enum('sentiment', ['positive', 'neutral', 'negative'])->default('neutral');
            $table->text('rationale')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'is_brand']);
            $table->index('run_id');
        });

        // ---------------- Citations ----------------
        Schema::create('citations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('run_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->text('url');
            $table->string('domain');
            // owned | marketplace | community | video | review | editorial | directory | other
            $table->string('surface_bucket', 32)->default('other');
            $table->boolean('is_influenceable')->default(false);
            $table->text('anchor_context')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'surface_bucket']);
            $table->index(['project_id', 'domain']);
        });

        // ---------------- Daily metrics rollup ----------------
        Schema::create('metrics_daily', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('engine', 32)->default('all');
            $table->date('date');
            $table->decimal('presence_rate', 5, 2)->default(0);
            $table->decimal('sov', 5, 2)->default(0);
            $table->decimal('pw_sov', 5, 2)->default(0);
            $table->decimal('citation_share', 5, 2)->default(0);
            $table->decimal('sentiment_index', 5, 2)->default(0);
            $table->decimal('aiv', 5, 2)->default(0);
            $table->decimal('avg_position', 5, 2)->nullable();
            $table->unsignedInteger('total_runs')->default(0);
            $table->timestamps();

            $table->unique(['project_id', 'engine', 'date']);
            $table->index(['project_id', 'date']);
        });

        // ---------------- Competitor metrics ----------------
        Schema::create('competitor_metrics_daily', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('competitor_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->decimal('presence_rate', 5, 2)->default(0);
            $table->decimal('sov', 5, 2)->default(0);
            $table->decimal('avg_position', 5, 2)->nullable();
            $table->timestamps();

            $table->unique(['competitor_id', 'date']);
        });

        // ---------------- Action Center ----------------
        Schema::create('actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('type', 48);            // marketplace | community | video | schema | content | review
            $table->string('surface', 32);
            $table->text('target_url')->nullable();
            $table->enum('impact', ['high', 'medium', 'low'])->default('medium');
            $table->enum('effort', ['low', 'medium', 'high'])->default('medium');
            $table->enum('status', ['open', 'in_progress', 'done', 'dismissed'])->default('open');
            $table->json('linked_prompt_ids')->nullable();
            $table->longText('asset')->nullable();   // copy-paste deliverable
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'status']);
        });

        // ---------------- Blog (super admin CMS) ----------------
        Schema::create('blog_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('body')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->unsignedInteger('views')->default(0);
            $table->timestamps();

            $table->index(['status', 'published_at']);
        });

        // ---------------- Leads (free audit funnel) ----------------
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('domain');
            $table->string('brand_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('category')->nullable();
            $table->decimal('audit_score', 5, 2)->nullable();
            $table->json('audit_payload')->nullable();
            $table->enum('status', ['new', 'contacted', 'converted', 'lost'])->default('new');
            $table->timestamps();
        });

        // ---------------- Invoices ----------------
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('plan_id')->nullable()->constrained()->nullOnDelete();
            $table->string('invoice_no')->unique();
            $table->unsignedInteger('amount_inr');
            $table->unsignedInteger('gst_inr')->default(0);
            $table->unsignedInteger('total_inr');
            $table->enum('status', ['pending', 'paid', 'failed', 'refunded'])->default('pending');
            $table->string('gateway')->default('razorpay');
            $table->string('gateway_ref')->nullable();
            $table->enum('billing_cycle', ['monthly', 'annual'])->default('monthly');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        // ---------------- Settings ----------------
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->longText('value')->nullable();
            $table->string('group')->default('general');
            $table->timestamps();
        });

        // ---------------- Prompt corpus (seeded India library) ----------------
        Schema::create('corpus_prompts', function (Blueprint $table) {
            $table->id();
            $table->string('vertical', 64);
            $table->text('text');
            $table->enum('cluster', ['discovery', 'comparison', 'use_case', 'price_value', 'trust'])
                  ->default('discovery');
            $table->string('language', 12)->default('en');
            $table->timestamps();

            $table->index('vertical');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('corpus_prompts');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('leads');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('blog_categories');
        Schema::dropIfExists('actions');
        Schema::dropIfExists('competitor_metrics_daily');
        Schema::dropIfExists('metrics_daily');
        Schema::dropIfExists('citations');
        Schema::dropIfExists('mentions');
        Schema::dropIfExists('runs');
        Schema::dropIfExists('prompts');
        Schema::dropIfExists('competitors');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
        Schema::dropIfExists('organizations');
        Schema::dropIfExists('plans');
    }
};
