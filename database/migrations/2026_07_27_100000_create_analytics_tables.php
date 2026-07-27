<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ---------------- GA4 connection per project ----------------
        Schema::create('ga4_connections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('property_id');                 // GA4 numeric property id
            $table->text('service_account_json')->nullable(); // encrypted credentials
            $table->string('currency', 8)->default('INR');
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_synced_at')->nullable();
            $table->text('last_error')->nullable();
            $table->timestamps();

            $table->unique('project_id');
        });

        // ---------------- Daily AI referral traffic ----------------
        Schema::create('ai_traffic_daily', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            // chatgpt | perplexity | gemini | copilot | claude | grok | other_ai | non_ai
            $table->string('engine', 32);
            $table->string('source', 120)->nullable();     // raw GA4 sessionSource
            $table->unsignedInteger('sessions')->default(0);
            $table->unsignedInteger('engaged_sessions')->default(0);
            $table->unsignedInteger('conversions')->default(0);
            $table->decimal('revenue', 14, 2)->default(0);
            $table->decimal('avg_engagement_seconds', 8, 2)->default(0);
            $table->timestamps();

            $table->unique(['project_id', 'date', 'engine', 'source'], 'ai_traffic_unique');
            $table->index(['project_id', 'date']);
        });

        // ---------------- Landing pages AI sends traffic to ----------------
        Schema::create('ai_landing_pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->string('engine', 32);
            $table->string('path', 500);
            $table->unsignedInteger('sessions')->default(0);
            $table->unsignedInteger('conversions')->default(0);
            $table->decimal('revenue', 14, 2)->default(0);
            $table->timestamps();

            $table->index(['project_id', 'date']);
            $table->index(['project_id', 'engine']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_landing_pages');
        Schema::dropIfExists('ai_traffic_daily');
        Schema::dropIfExists('ga4_connections');
    }
};
