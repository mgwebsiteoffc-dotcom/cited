<?php

namespace Database\Seeders;

use App\Models\NotificationTemplate;
use Illuminate\Database\Seeder;

class NotificationTemplateSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->templates() as $t) {
            NotificationTemplate::updateOrCreate(['key' => $t['key']], $t);
        }
    }

    protected function templates(): array
    {
        $common = ['app_name', 'support_email', 'support_phone', 'app_url', 'year', 'date'];

        return [
            [
                'key'         => 'welcome',
                'name'        => 'Welcome / signup',
                'description' => 'Sent when a new workspace signs up.',
                'channel'     => 'both',
                'subject'     => 'Welcome to {{ app_name }}, {{ name }}',
                'body_html'   => '<p>Hi {{ name }},</p>
<p>Your {{ app_name }} workspace is ready. You have <strong>{{ trial_days }} days</strong> of full access — no card needed.</p>
<p>Start by adding your brand. We generate a starter prompt set for your category, run it across ChatGPT, Perplexity, Gemini and Google AI Overviews, then show you exactly which sources those engines read.</p>
<p style="margin:24px 0;"><a href="{{ app_url }}/projects/create" style="background:#4f46e5;color:#fff;padding:12px 22px;border-radius:10px;text-decoration:none;display:inline-block;font-weight:600;">Add your first brand</a></p>
<p style="color:#64748b;font-size:13px;">Most Indian brands discover only ~4% of their AI citations point at their own website. Finding out where the other 96% live is the whole point.</p>',
                'whatsapp_body' => "Hi {{ name }}, welcome to {{ app_name }}!\n\nYour workspace is live with {{ trial_days }} days free access.\n\nAdd your first brand to see where ChatGPT, Gemini and Perplexity get their answers about your category:\n{{ app_url }}\n\nQuestions? Just reply here.",
                'whatsapp_template_name' => null,
                'variables'   => array_merge($common, ['name', 'email', 'company', 'trial_days']),
                'is_system'   => true,
            ],
            [
                'key'         => 'report_ready',
                'name'        => 'AI visibility report ready',
                'description' => 'Sent to the brand contact after a sweep completes.',
                'channel'     => 'both',
                'subject'     => '{{ brand_name }}: AI visibility score is {{ aiv }}',
                'body_html'   => '<p>Hi {{ name }},</p>
<p>This week\'s scan for <strong>{{ brand_name }}</strong> is done.</p>
<table cellpadding="0" cellspacing="0" style="width:100%;margin:18px 0;border-collapse:collapse;">
<tr>
<td style="padding:14px;background:#f8fafc;border-radius:10px;width:33%;"><div style="font-size:12px;color:#64748b;">AI Visibility</div><div style="font-size:24px;font-weight:700;color:#0f172a;">{{ aiv }}</div></td>
<td style="width:8px;"></td>
<td style="padding:14px;background:#f8fafc;border-radius:10px;width:33%;"><div style="font-size:12px;color:#64748b;">Presence</div><div style="font-size:24px;font-weight:700;color:#0f172a;">{{ presence }}%</div></td>
<td style="width:8px;"></td>
<td style="padding:14px;background:#f8fafc;border-radius:10px;width:33%;"><div style="font-size:12px;color:#64748b;">Own site cited</div><div style="font-size:24px;font-weight:700;color:#0f172a;">{{ owned_share }}%</div></td>
</tr>
</table>
<p>You have <strong>{{ open_actions }} open work orders</strong> — the specific marketplace listings, community threads and videos the engines are reading instead of your site.</p>
<p style="margin:24px 0;"><a href="{{ report_url }}" style="background:#4f46e5;color:#fff;padding:12px 22px;border-radius:10px;text-decoration:none;display:inline-block;font-weight:600;">View full report</a></p>',
                'whatsapp_body' => "*{{ brand_name }}* — AI visibility update\n\nScore: *{{ aiv }}/100*\nPresence: {{ presence }}%\nYour own site: only {{ owned_share }}% of citations\n\n{{ open_actions }} work orders are waiting.\n\nFull report: {{ report_url }}",
                'variables'   => array_merge($common, ['name', 'brand_name', 'aiv', 'presence', 'sov', 'owned_share', 'open_actions', 'report_url']),
                'is_system'   => true,
            ],
            [
                'key'         => 'visibility_drop',
                'name'        => 'Visibility drop alert',
                'description' => 'Fires when the AI Visibility Score falls sharply week over week.',
                'channel'     => 'both',
                'subject'     => 'Alert: {{ brand_name }} AI visibility dropped {{ drop }}%',
                'body_html'   => '<p>Hi {{ name }},</p>
<p><strong>{{ brand_name }}</strong>\'s AI Visibility Score fell from {{ previous_aiv }} to <strong>{{ aiv }}</strong> — a {{ drop }}% drop.</p>
<p>The usual causes are a competitor publishing new content that engines picked up, a marketplace listing changing, or a model update reshuffling its sources.</p>
<p style="margin:24px 0;"><a href="{{ report_url }}" style="background:#e11d48;color:#fff;padding:12px 22px;border-radius:10px;text-decoration:none;display:inline-block;font-weight:600;">Investigate now</a></p>
<p style="color:#64748b;font-size:13px;">Reminder: AI answers vary between runs. Single-week movements can be noise — we flag it so you can watch, not panic.</p>',
                'whatsapp_body' => "⚠️ *{{ brand_name }}* AI visibility dropped\n\n{{ previous_aiv }} → *{{ aiv }}* ({{ drop }}% down)\n\nCheck what changed: {{ report_url }}",
                'variables'   => array_merge($common, ['name', 'brand_name', 'aiv', 'previous_aiv', 'drop', 'report_url']),
                'is_system'   => true,
            ],
            [
                'key'         => 'invoice_paid',
                'name'        => 'Payment received',
                'description' => 'Sent after a successful payment.',
                'channel'     => 'both',
                'subject'     => 'Payment received — invoice {{ invoice_no }}',
                'body_html'   => '<p>Hi {{ name }},</p>
<p>We\'ve received your payment. Thank you.</p>
<table cellpadding="0" cellspacing="0" style="width:100%;margin:18px 0;font-size:14px;">
<tr><td style="padding:8px 0;color:#64748b;">Invoice</td><td style="padding:8px 0;text-align:right;font-weight:600;">{{ invoice_no }}</td></tr>
<tr><td style="padding:8px 0;color:#64748b;">Plan</td><td style="padding:8px 0;text-align:right;">{{ plan_name }} ({{ billing_cycle }})</td></tr>
<tr><td style="padding:8px 0;color:#64748b;">Subtotal</td><td style="padding:8px 0;text-align:right;">₹{{ amount }}</td></tr>
<tr><td style="padding:8px 0;color:#64748b;">GST</td><td style="padding:8px 0;text-align:right;">₹{{ gst }}</td></tr>
<tr><td style="padding:12px 0;border-top:2px solid #0f172a;font-weight:700;">Total paid</td><td style="padding:12px 0;border-top:2px solid #0f172a;text-align:right;font-weight:700;">₹{{ total }}</td></tr>
</table>
<p>Your plan is active until <strong>{{ expires_at }}</strong>.</p>
<p style="margin:24px 0;"><a href="{{ invoice_url }}" style="background:#4f46e5;color:#fff;padding:12px 22px;border-radius:10px;text-decoration:none;display:inline-block;font-weight:600;">Download invoice</a></p>',
                'whatsapp_body' => "✅ Payment received — ₹{{ total }}\n\nInvoice: {{ invoice_no }}\nPlan: {{ plan_name }} ({{ billing_cycle }})\nActive until: {{ expires_at }}\n\nInvoice: {{ invoice_url }}\n\nThank you!",
                'variables'   => array_merge($common, ['name', 'invoice_no', 'plan_name', 'billing_cycle', 'amount', 'gst', 'total', 'expires_at', 'invoice_url']),
                'is_system'   => true,
            ],
            [
                'key'         => 'payment_failed',
                'name'        => 'Payment failed',
                'description' => 'Sent when a payment attempt fails.',
                'channel'     => 'both',
                'subject'     => 'Payment failed for invoice {{ invoice_no }}',
                'body_html'   => '<p>Hi {{ name }},</p>
<p>Your payment of <strong>₹{{ total }}</strong> for invoice {{ invoice_no }} did not go through.</p>
<p>If money was deducted it will be auto-refunded by your bank within 5–7 working days. No action needed for that.</p>
<p style="margin:24px 0;"><a href="{{ billing_url }}" style="background:#4f46e5;color:#fff;padding:12px 22px;border-radius:10px;text-decoration:none;display:inline-block;font-weight:600;">Try again</a></p>',
                'whatsapp_body' => "❌ Payment failed — ₹{{ total }}\nInvoice: {{ invoice_no }}\n\nIf money was deducted, your bank auto-refunds it in 5-7 working days.\n\nRetry: {{ billing_url }}",
                'variables'   => array_merge($common, ['name', 'invoice_no', 'total', 'billing_url']),
                'is_system'   => true,
            ],
            [
                'key'         => 'trial_ending',
                'name'        => 'Trial ending soon',
                'description' => 'Sent 3 days before the trial expires.',
                'channel'     => 'both',
                'subject'     => 'Your {{ app_name }} trial ends in {{ days_left }} days',
                'body_html'   => '<p>Hi {{ name }},</p>
<p>Your trial ends on <strong>{{ trial_ends }}</strong>. After that, scans pause and reports stop refreshing.</p>
<p>So far we\'ve tracked <strong>{{ prompts }} prompts</strong> for you and found <strong>{{ citations }} sources</strong> the AI engines read about your category.</p>
<p style="margin:24px 0;"><a href="{{ billing_url }}" style="background:#4f46e5;color:#fff;padding:12px 22px;border-radius:10px;text-decoration:none;display:inline-block;font-weight:600;">Choose a plan</a></p>',
                'whatsapp_body' => "Hi {{ name }}, your {{ app_name }} trial ends in *{{ days_left }} days* ({{ trial_ends }}).\n\nWe've tracked {{ prompts }} prompts and {{ citations }} citation sources for you so far.\n\nKeep it running: {{ billing_url }}",
                'variables'   => array_merge($common, ['name', 'days_left', 'trial_ends', 'prompts', 'citations', 'billing_url']),
                'is_system'   => true,
            ],
            [
                'key'         => 'audit_lead',
                'name'        => 'Free audit result',
                'description' => 'Sent to a prospect who runs the public free audit.',
                'channel'     => 'both',
                'subject'     => '{{ brand_name }}: your AI visibility score is {{ score }}/100',
                'body_html'   => '<p>Hi there,</p>
<p>Here\'s what we found for <strong>{{ brand_name }}</strong>:</p>
<p style="font-size:15px;line-height:2;">
Visibility score: <strong>{{ score }}/100</strong><br>
Your brand appeared in <strong>{{ presence }}%</strong> of the AI answers we tested<br>
Only <strong>{{ owned_share }}%</strong> of cited sources were your own website
</p>
<p>That last number is the one that matters. Across 226 Indian brands, owned domains account for roughly 4% of AI citations — the rest sit on Amazon, Nykaa, Reddit and YouTube.</p>
<p style="margin:24px 0;"><a href="{{ app_url }}/register" style="background:#4f46e5;color:#fff;padding:12px 22px;border-radius:10px;text-decoration:none;display:inline-block;font-weight:600;">See the full citation list</a></p>',
                'whatsapp_body' => "*{{ brand_name }}* AI visibility audit\n\nScore: *{{ score }}/100*\nMentioned in {{ presence }}% of AI answers\nOnly {{ owned_share }}% of citations point at your site\n\nFull breakdown: {{ app_url }}/register",
                'variables'   => array_merge($common, ['brand_name', 'domain', 'score', 'presence', 'owned_share']),
                'is_system'   => true,
            ],
            [
                'key'         => 'team_invite',
                'name'        => 'Team member added',
                'description' => 'Sent when an owner adds a team member.',
                'channel'     => 'both',
                'subject'     => '{{ inviter }} added you to {{ workspace }} on {{ app_name }}',
                'body_html'   => '<p>Hi {{ name }},</p>
<p>{{ inviter }} has added you to the <strong>{{ workspace }}</strong> workspace.</p>
<p>Sign in with this email and the temporary password you were given, then change it under Settings.</p>
<p style="margin:24px 0;"><a href="{{ app_url }}/login" style="background:#4f46e5;color:#fff;padding:12px 22px;border-radius:10px;text-decoration:none;display:inline-block;font-weight:600;">Log in</a></p>',
                'whatsapp_body' => "Hi {{ name }}, {{ inviter }} added you to *{{ workspace }}* on {{ app_name }}.\n\nLog in: {{ app_url }}/login",
                'variables'   => array_merge($common, ['name', 'inviter', 'workspace']),
                'is_system'   => true,
            ],
            [
                'key'         => 'test',
                'name'        => 'Test message',
                'description' => 'Used by the "Send test" buttons in admin settings.',
                'channel'     => 'both',
                'subject'     => 'Test message from {{ app_name }}',
                'body_html'   => '<p>This is a test message from <strong>{{ app_name }}</strong>.</p>
<p>If you are reading this, your SMTP configuration works.</p>
<p style="color:#64748b;font-size:13px;">Sent {{ date }} · environment: {{ environment }}</p>',
                'whatsapp_body' => "✅ Test message from {{ app_name }}.\n\nIf you received this, your WhatsApp configuration works.\n\nSent {{ date }} (env: {{ environment }})",
                'variables'   => array_merge($common, ['environment']),
                'is_system'   => true,
            ],
        ];
    }
}
