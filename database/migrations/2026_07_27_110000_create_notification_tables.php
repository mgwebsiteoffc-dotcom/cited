<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Settings gain typing + encryption so API keys never sit in plaintext.
        Schema::table('settings', function (Blueprint $table) {
            $table->boolean('is_encrypted')->default(false)->after('group');
            $table->string('type', 20)->default('text')->after('is_encrypted');
        });

        // ---------------- Email / WhatsApp templates ----------------
        Schema::create('notification_templates', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();          // welcome, invoice_paid, sweep_complete...
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('channel', 16)->default('both'); // email | whatsapp | both

            // Email
            $table->string('subject')->nullable();
            $table->longText('body_html')->nullable();

            // WhatsApp
            $table->text('whatsapp_body')->nullable();
            $table->string('whatsapp_template_name')->nullable(); // Meta approved template

            $table->json('variables')->nullable();    // available placeholders
            $table->boolean('email_enabled')->default(true);
            $table->boolean('whatsapp_enabled')->default(true);
            $table->boolean('is_system')->default(false); // cannot be deleted
            $table->timestamps();
        });

        // ---------------- Delivery log ----------------
        Schema::create('notification_logs', function (Blueprint $table) {
            $table->id();
            $table->string('template_key')->nullable();
            $table->string('channel', 16);            // email | whatsapp
            $table->string('recipient');
            $table->string('recipient_name')->nullable();
            $table->string('subject')->nullable();
            $table->longText('body')->nullable();

            // sent | simulated | failed | skipped
            $table->string('status', 16)->default('simulated');
            $table->text('error')->nullable();
            $table->string('environment', 20)->nullable();
            $table->string('provider', 32)->nullable();
            $table->string('provider_ref')->nullable();

            $table->nullableMorphs('notifiable');     // org / project / user
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->index(['channel', 'status']);
            $table->index('template_key');
            $table->index('created_at');
        });

        // Brand-level contact details — notifications go to the customer/brand,
        // not just the workspace owner.
        Schema::table('projects', function (Blueprint $table) {
            $table->string('contact_email')->nullable()->after('city');
            $table->string('contact_phone')->nullable()->after('contact_email');
            $table->string('contact_name')->nullable()->after('contact_phone');
            $table->boolean('notifications_enabled')->default(true)->after('contact_name');
        });

        Schema::table('organizations', function (Blueprint $table) {
            $table->string('contact_phone')->nullable()->after('billing_address');
            $table->boolean('notifications_enabled')->default(true)->after('contact_phone');
        });
    }

    public function down(): void
    {
        Schema::table('organizations', function (Blueprint $table) {
            $table->dropColumn(['contact_phone', 'notifications_enabled']);
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['contact_email', 'contact_phone', 'contact_name', 'notifications_enabled']);
        });

        Schema::dropIfExists('notification_logs');
        Schema::dropIfExists('notification_templates');

        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['is_encrypted', 'type']);
        });
    }
};
