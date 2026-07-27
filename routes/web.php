<?php

use App\Http\Controllers\Admin\AdminBlogController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminLeadController;
use App\Http\Controllers\Admin\AdminNotificationController;
use App\Http\Controllers\Admin\AdminOrganizationController;
use App\Http\Controllers\Admin\AdminPlanController;
use App\Http\Controllers\Admin\AdminSettingController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\App\ActionController;
use App\Http\Controllers\App\AnalyticsController;
use App\Http\Controllers\App\BillingController;
use App\Http\Controllers\App\CitationController;
use App\Http\Controllers\App\DashboardController;
use App\Http\Controllers\App\ProjectController;
use App\Http\Controllers\App\PromptController;
use App\Http\Controllers\App\ReportController;
use App\Http\Controllers\App\SettingsController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Site\SiteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public marketing site
|--------------------------------------------------------------------------
*/
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/pricing', [SiteController::class, 'pricing'])->name('pricing');
Route::get('/methodology', [SiteController::class, 'methodology'])->name('methodology');
Route::get('/blog', [SiteController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [SiteController::class, 'post'])->name('blog.show');
Route::get('/free-audit', [SiteController::class, 'auditForm'])->name('audit');
Route::post('/free-audit', [SiteController::class, 'runAudit'])->name('audit.run')->middleware('throttle:10,1');

/*
|--------------------------------------------------------------------------
| Razorpay webhook — public, signature-verified, CSRF-exempt
|--------------------------------------------------------------------------
*/
Route::post('/webhooks/razorpay', [BillingController::class, 'webhook'])->name('webhooks.razorpay');

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Tenant application
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'tenant'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Projects
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}', [DashboardController::class, 'show'])->name('projects.show');
    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
    Route::post('/projects/{project}/run', [ProjectController::class, 'run'])->name('projects.run')->middleware('plan');

    // Prompts
    Route::get('/projects/{project}/prompts', [PromptController::class, 'index'])->name('prompts.index');
    Route::post('/projects/{project}/prompts', [PromptController::class, 'store'])->name('prompts.store');
    Route::patch('/projects/{project}/prompts/{prompt}/toggle', [PromptController::class, 'toggle'])->name('prompts.toggle');
    Route::delete('/projects/{project}/prompts/{prompt}', [PromptController::class, 'destroy'])->name('prompts.destroy');

    // Citation source graph
    Route::get('/projects/{project}/citations', [CitationController::class, 'index'])->name('citations.index');

    // Action center
    Route::get('/projects/{project}/actions', [ActionController::class, 'index'])->name('actions.index');
    Route::patch('/projects/{project}/actions/{action}', [ActionController::class, 'updateStatus'])->name('actions.status');
    Route::post('/projects/{project}/actions/regenerate', [ActionController::class, 'regenerate'])->name('actions.regenerate');

    // Reports
    Route::get('/projects/{project}/report', [ReportController::class, 'show'])->name('reports.show');

    // AI revenue analytics (GA4)
    Route::get('/projects/{project}/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
    Route::post('/projects/{project}/analytics', [AnalyticsController::class, 'store'])->name('analytics.store');
    Route::post('/projects/{project}/analytics/sync', [AnalyticsController::class, 'sync'])->name('analytics.sync');
    Route::delete('/projects/{project}/analytics', [AnalyticsController::class, 'destroy'])->name('analytics.destroy');

    // Billing
    Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
    Route::post('/billing/subscribe', [BillingController::class, 'subscribe'])->name('billing.subscribe');
    Route::post('/billing/callback/{invoice}', [BillingController::class, 'callback'])->name('billing.callback');
    Route::get('/billing/invoice/{invoice}', [BillingController::class, 'invoice'])->name('billing.invoice');

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password');
    Route::put('/settings/branding', [SettingsController::class, 'updateBranding'])->name('settings.branding');
    Route::post('/settings/members', [SettingsController::class, 'inviteMember'])->name('settings.members.invite');
    Route::delete('/settings/members/{user}', [SettingsController::class, 'removeMember'])->name('settings.members.remove');

    Route::post('/stop-impersonating', [AdminUserController::class, 'stopImpersonating'])->name('impersonate.stop');
});

/*
|--------------------------------------------------------------------------
| Super admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'super_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Users
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::patch('/users/{user}/toggle', [AdminUserController::class, 'toggle'])->name('users.toggle');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{user}/impersonate', [AdminUserController::class, 'impersonate'])->name('users.impersonate');

    // Plans
    Route::get('/plans', [AdminPlanController::class, 'index'])->name('plans.index');
    Route::get('/plans/create', [AdminPlanController::class, 'create'])->name('plans.create');
    Route::post('/plans', [AdminPlanController::class, 'store'])->name('plans.store');
    Route::get('/plans/{plan}/edit', [AdminPlanController::class, 'edit'])->name('plans.edit');
    Route::put('/plans/{plan}', [AdminPlanController::class, 'update'])->name('plans.update');
    Route::delete('/plans/{plan}', [AdminPlanController::class, 'destroy'])->name('plans.destroy');

    // Organizations
    Route::get('/organizations', [AdminOrganizationController::class, 'index'])->name('organizations.index');
    Route::get('/organizations/{organization}', [AdminOrganizationController::class, 'show'])->name('organizations.show');
    Route::put('/organizations/{organization}', [AdminOrganizationController::class, 'update'])->name('organizations.update');
    Route::delete('/organizations/{organization}', [AdminOrganizationController::class, 'destroy'])->name('organizations.destroy');

    // Blog
    Route::get('/blog', [AdminBlogController::class, 'index'])->name('blog.index');
    Route::get('/blog/create', [AdminBlogController::class, 'create'])->name('blog.create');
    Route::post('/blog', [AdminBlogController::class, 'store'])->name('blog.store');
    Route::get('/blog/{post}/edit', [AdminBlogController::class, 'edit'])->name('blog.edit');
    Route::put('/blog/{post}', [AdminBlogController::class, 'update'])->name('blog.update');
    Route::delete('/blog/{post}', [AdminBlogController::class, 'destroy'])->name('blog.destroy');
    Route::get('/blog-categories', [AdminBlogController::class, 'categories'])->name('blog.categories');
    Route::post('/blog-categories', [AdminBlogController::class, 'storeCategory'])->name('blog.categories.store');
    Route::delete('/blog-categories/{category}', [AdminBlogController::class, 'destroyCategory'])->name('blog.categories.destroy');

    // Leads
    Route::get('/leads', [AdminLeadController::class, 'index'])->name('leads.index');
    Route::get('/leads/export', [AdminLeadController::class, 'export'])->name('leads.export');
    Route::get('/leads/{lead}', [AdminLeadController::class, 'show'])->name('leads.show');
    Route::put('/leads/{lead}', [AdminLeadController::class, 'update'])->name('leads.update');
    Route::delete('/leads/{lead}', [AdminLeadController::class, 'destroy'])->name('leads.destroy');

    // Notifications
    Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/logs', [AdminNotificationController::class, 'logs'])->name('notifications.logs');
    Route::post('/notifications/logs/clear', [AdminNotificationController::class, 'clearLogs'])->name('notifications.clearLogs');
    Route::get('/notifications/logs/{log}', [AdminNotificationController::class, 'showLog'])->name('notifications.log');
    Route::get('/notifications/{template}', [AdminNotificationController::class, 'edit'])->name('notifications.edit');
    Route::put('/notifications/{template}', [AdminNotificationController::class, 'update'])->name('notifications.update');
    Route::get('/notifications/{template}/preview', [AdminNotificationController::class, 'preview'])->name('notifications.preview');
    Route::post('/notifications/{template}/test', [AdminNotificationController::class, 'test'])->name('notifications.test');

    // Settings
    Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
    Route::post('/settings/clear-secret', [AdminSettingController::class, 'clearSecret'])->name('settings.clearSecret');
    Route::post('/settings/test-email', [AdminSettingController::class, 'testEmail'])->name('settings.testEmail');
    Route::post('/settings/test-whatsapp', [AdminSettingController::class, 'testWhatsApp'])->name('settings.testWhatsApp');
    Route::post('/settings/verify-whatsapp', [AdminSettingController::class, 'verifyWhatsApp'])->name('settings.verifyWhatsApp');
    Route::post('/settings/clear-cache', [AdminSettingController::class, 'clearCache'])->name('settings.cache');
});
