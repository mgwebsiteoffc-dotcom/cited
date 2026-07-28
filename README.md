# Cited — AI Visibility & GEO SaaS

> **Arena session branch** `arena/019fa836-cited` — updated 2026-07-28

A complete multi-tenant SaaS that tracks how AI engines (ChatGPT, Perplexity, Gemini, Google AI Overviews) talk about a brand — and, crucially, **which third-party sources those engines actually read**.

Built with **Laravel 13 · Blade · MySQL · Tailwind 4**, mobile-first.

---

## The product thesis in one paragraph

The AI-visibility monitoring market is already commoditised — 30+ tools, entry prices collapsed from ~$250 to $20/mo, and Semrush/Ahrefs now bundle it free. So this platform does not compete on monitoring. Research across 226 Indian brands (265 non-branded prompts, 5 engines) found only **4.1% of AI citations point at the brand's own website**; the other ~96% sit on Amazon, Nykaa, Flipkart, Reddit and YouTube. The differentiator here is the **Citation Source Graph** — naming the exact pages the engines read — plus an **Action Center** that converts each gap into a copy-paste work order.

---

## Local setup

**Windows + Laragon + VS Code → see [SETUP-WINDOWS.md](SETUP-WINDOWS.md)** for the full walkthrough, or just run `setup.bat` from the project root.

macOS / Linux: run `./setup.sh`.

Both scripts verify your PHP version and extensions, install dependencies, create `.env`, generate the app key, create the database, migrate, seed demo data and build assets — stopping with a clear message if anything is missing.

## Quick start (manual)

```bash
# 1. Install
composer install
npm install

# 2. Configure
cp .env.example .env        # (a working .env is already committed for local dev)
php artisan key:generate

# 3. Database  (MySQL / MariaDB)
mysql -e "CREATE DATABASE geosaas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate --seed

# 4. Assets + serve
npm run build
php artisan serve
```

### Demo logins

| Role | Email | Password |
|---|---|---|
| Super admin | `admin@cited.in` | `password` |
| Agency tenant | `demo@agency.in` | `password` |

The seeder creates a demo brand (Minimalist) with 20 prompts, 160 runs, 921 citations and 7 generated work orders, so no screen is empty on first login.

---

## Engine drivers

`GEO_DRIVER=mock` (default) runs the entire pipeline offline with deterministic, realistic Indian-market answers. It costs nothing and is what the seeder uses.

Set `GEO_DRIVER=live` and add keys to query real engines:

```env
GEO_DRIVER=live
OPENAI_API_KEY=sk-...
PERPLEXITY_API_KEY=pplx-...
GEMINI_API_KEY=...
SERP_PROVIDER_KEY=...
SERP_ENDPOINT=https://google.serper.dev/search
GEO_SAMPLES=2
```

Every engine sits behind `App\Services\Engines\EngineAdapter`. Providers change pricing and break constantly — swapping one is a new class plus a config line, never a business-logic change.

---

## Architecture

```
cron (routes/console.php)
  └─ per-plan cadence: weekly | 2×/week | daily
       │
       ▼
  RunPipeline::sweep()
       ├─ EngineManager  ──► OpenAI | Perplexity | Gemini | SERP  (or MockEngine)
       ├─ MentionExtractor    → brand + competitor mentions, list position, sentiment
       ├─ CitationClassifier  → owned / marketplace / community / video / review / editorial
       ├─ ScoreCalculator     → presence, SoV, position-weighted SoV, citation share, AIV
       └─ ActionGenerator     → ranked work orders with copy-paste assets
```

### The scoring formula (published, fixed)

```
AIV = 100 × ( 0.35·PresenceRate
            + 0.30·PositionWeightedSoV      // Σ 1/log₂(pos+1)
            + 0.20·CitationShare
            + 0.15·SentimentIndex )
```

Live at `/methodology` — publishing the method is itself a trust differentiator, and the page is a GEO asset in its own right.

### Two decisions that protect gross margin

1. **Competitors are scored from the *same* runs as the brand.** A naive build re-runs every prompt per competitor and multiplies COGS by 5. Here they cost zero extra.
2. **Weekly cadence on entry tiers.** Daily multiplies COGS by 7 and buyers can't act that fast. Daily is sold as a premium upgrade.

At 25 prompts × 4 engines × 2 samples × weekly ≈ 800 runs/month ≈ **₹420 COGS** per Starter tenant. The admin dashboard shows live gross margin.

---

## Feature map

### Public site
- Landing page with the 4.1% India finding
- **Free AI visibility audit** — the acquisition engine. Runs a 4-prompt sample, shows the score and who AI names instead, gates the full citation list behind email, and writes a `Lead`.
- Pricing (INR, GST-aware), Methodology, Blog with categories

### AI revenue attribution (GA4) — the churn fix
- **Connect GA4** with a service account (read-only Viewer access, stored encrypted at rest)
- Pulls AI referral sessions, conversions and revenue by `sessionSource`, plus the landing pages AI cites
- **The loop**: pairs weekly AI Visibility Score against weekly AI-sourced revenue and reports a Pearson correlation — the answer to *"we improved the score, so what?"*, which is the question that ends most AI-visibility subscriptions around month four
- CVR comparison: AI traffic vs everything else (AI visitors arrive pre-qualified by the assistant's recommendation)
- **Demo mode**: leave credentials blank and the platform generates realistic traffic so the whole report is explorable before wiring real GA4

Three deliberate accuracy decisions:
1. **We classify on raw `sessionSource`, not GA4's native `ai-assistant` channel.** That channel (added 13 May 2026) misses Claude and Perplexity and isn't retroactive; ours works backwards through your retention window.
2. **Partial weeks are excluded from the correlation.** A two-day week pairs a full visibility score against a fraction of the revenue and drags the coefficient toward nonsense.
3. **Dark traffic is disclosed, not hidden.** Mobile AI apps strip the referrer header, so some AI visits land in GA4 as `(direct)` and are unrecoverable. The UI says so instead of quietly inflating the number.

### Payments (Razorpay)
- INR checkout — UPI, cards, netbanking, wallets
- GST-inclusive invoicing with sequential invoice numbers
- **Server-side signature verification** on the browser callback (never trust the client success handler)
- **HMAC-verified webhook** as the authoritative source of truth — the browser callback can be lost to a closed tab or dropped network; the webhook guarantees a paying customer gets provisioned
- **Idempotent activation** — webhooks retry, and double-activating must not grant double time
- **Renewals extend from the existing expiry**, not from today, so early renewal never burns days
- Demo mode activates without keys so the flow is testable locally

### Tenant app
- **Project dashboard** — AIV score, presence, SoV, position; the headline "your site is X% of citations" callout; citation source graph; competitor SoV; per-engine breakdown; SVG trend
- **Citation sources** — every cited URL, bucketed and filterable, flagged "you can fix this"
- **Action center** — ranked work orders with copy-paste assets (marketplace listing rewrite, Reddit angle, YouTube brief). Plan-gated.
- **Prompts** — cluster-balanced management (discovery / comparison / use-case / price / trust)
- **Client report** — printable, white-labelled with the agency's logo and colour
- Billing with Razorpay integration point + GST invoices; team management (unlimited seats)

### Super admin control panel — everything configurable, no redeploy

All credentials and platform config live in the database (encrypted where secret) and override `.env` at runtime via `SettingsServiceProvider`. A non-developer can rotate an SMTP password or swap an AI key without SSH access.

| Group | What it holds |
|---|---|
| **General** | Site name, tagline, support email/phone, meta description, announcement banner |
| **SMTP / Email** | Driver, host, port, username, password, encryption, from address/name + **send test email** |
| **WhatsApp** | Provider (Meta Cloud / Twilio / Gupshup / Interakt), phone ID, business ID, token, API URL, sender + **send test** and **verify credentials** |
| **AI engine keys** | Driver (mock/live), samples per prompt, OpenAI / Perplexity / Gemini / SERP keys and models |
| **Payment gateway** | Razorpay key/secret/webhook secret, Stripe keys, GST %, currency, trial length |
| **Notification delivery** | Live vs simulate, per-channel toggles, test recipients, BCC admin |

Secrets are encrypted with the app key, shown as `••••` with a **SET** badge, and **submitting a blank secret keeps the existing value** rather than wiping it. There is an explicit *Clear* button when you actually mean to remove one.

### Email + WhatsApp on every event

Nine editable templates ship seeded: `welcome`, `report_ready`, `visibility_drop`, `invoice_paid`, `payment_failed`, `trial_ending`, `audit_lead`, `team_invite`, `test`.

Each has an HTML email body, a WhatsApp body, per-channel on/off switches, an optional **Meta-approved template name** (required to message contacts outside WhatsApp's 24-hour window), and a live preview rendered with sample data — including a WhatsApp chat-bubble mock.

**Recipient routing** is deliberate: a brand's own contact details win over the workspace owner, so an agency managing ten clients sends each report to that client. Blank brand contact falls back to the owner, so nothing is silently dropped. Per-brand and per-workspace mute switches are respected.

#### The development guard

Nothing is delivered unless **both** are true:

1. `APP_ENV=production`
2. The super admin has flipped **Delivery mode → Live**

Until then every message is fully rendered, written to the delivery log with status `simulated`, and shown behind an orange banner on every admin screen plus a persistent top strip. Each log row records the environment it ran in, so there's an audit trail of exactly what *would* have been sent.

This means the whole notification suite — and client copy review — can be built and demoed with zero risk of a half-finished template reaching a real customer. The moment the app moves to production and the toggle flips, the same code path sends live to the brand's contact email and WhatsApp number.

### Super admin (`/admin`)
- Dashboard: MRR, revenue, workspaces, trials, **live gross-margin watch** (provider spend vs MRR)
- **Users** — full CRUD, enable/disable, role management, and **impersonation** for support
- **Plans** — full CRUD over every limit and feature flag (prompts, engines, cadence, run caps, white-label, action center, API)
- **Workspaces** — inspect any tenant, change plan/status, reset run usage
- **Blog** — posts + categories, draft/publish, SEO meta
- **Leads** — audit funnel pipeline with CSV export
- **Settings** — platform-wide key/value config

---

## Mobile-first implementation

Not a desktop layout squeezed down:

- Bottom tab bar on mobile (Overview / Sources / Actions / Prompts), sidebar on desktop
- Every tap target ≥ 44px via the `.tap` utility
- 16px inputs to prevent iOS zoom-on-focus
- `env(safe-area-inset-bottom)` handling for notched devices
- Horizontal scroll containers for tables instead of cramped reflow
- Charts are pure CSS/SVG — no JS charting library, so first paint is fast on 3G
- `viewport-fit=cover`, theme-color driven by the tenant's white-label colour

---

## Multi-tenancy

`EnsureTenant` middleware resolves the org, rolls the monthly usage window, and shares the white-label config with every view. Every controller re-checks `organization_id` ownership — verified by tests that assert one tenant gets a 403 on another's project, both on read and delete.

---

## Tests

```bash
php artisan test
```

**58 passing (147 assertions)** covering:
- India domain classification and owned-subdomain detection
- Substring safety (`Plum` must not match inside `Plumbing`)
- List-position extraction and sentiment rubric
- Full sweep → runs → mentions → citations → metrics
- AIV weights summing to 1.0
- Plan run-cap enforcement and project limits
- **Cross-tenant isolation** (projects, analytics, invoices — read + delete)
- Action-center plan gating
- AI source classification, including that `google.com` organic is never miscounted as Gemini
- GA4 credentials encrypted at rest (asserts the raw DB column contains no plaintext key)
- AI traffic converts better than non-AI
- GST maths, idempotent activation, renewal stacking
- Webhook signature rejection and valid-signature activation
- **Nothing sends outside production**, even with the live toggle on
- **Nothing sends when delivery mode is off**, even in production
- Email delivers when both gates open; simulated messages still log full content
- Indian phone normalisation (`9876543210` / `09876543210` / `+91 98765 43210` → `919876543210`)
- Brand contact beats workspace owner; mute switches respected
- Secrets encrypted at rest; blank secret submit never wipes a live credential

---

## Key files

| Path | Purpose |
|---|---|
| `app/Services/RunPipeline.php` | Orchestrates the whole sweep |
| `app/Services/CitationClassifier.php` | India-weighted surface taxonomy — the core IP |
| `app/Services/ScoreCalculator.php` | AIV maths + competitor rollup |
| `app/Services/ActionGenerator.php` | Gaps → executable work orders |
| `app/Services/Engines/` | Swappable provider adapters |
| `database/seeders/DatabaseSeeder.php` | 304-prompt India corpus (8 verticals, incl. Hinglish) |
| `config/geo.php` | Engines, sampling, credentials, GST |
| `app/Services/Analytics/AiSourceMap.php` | AI referrer → engine classification |
| `app/Services/Analytics/Ga4Client.php` | GA4 Data API v1beta over REST (no gRPC dependency) |
| `app/Services/Analytics/Ga4SyncService.php` | Pulls sessions, conversions, revenue, landing pages |
| `app/Services/Billing/RazorpayService.php` | Orders, signature verification, idempotent activation |
| `app/Support/SettingsRegistry.php` | Declarative field definitions — add a setting in one line |
| `app/Providers/SettingsServiceProvider.php` | Overlays DB settings onto runtime config |
| `app/Services/Notifications/NotificationService.php` | The dev-mode guard and dual-channel dispatch |
| `app/Services/Notifications/WhatsAppService.php` | Meta / Twilio / Gupshup / Interakt senders |
| `app/Services/Notifications/Recipients.php` | Brand-contact-first recipient resolution |

---

## Production checklist

- [ ] `GEO_DRIVER=live` + provider keys; run the provider bake-off first (DataForSEO vs SearchApi vs Scrapingdog) — unit economics hinge on this choice
- [ ] `php artisan schedule:work` (or a system cron) for automated sweeps
- [ ] Queue worker + move sweeps to jobs once past ~50 tenants
- [ ] Add `RAZORPAY_KEY`, `RAZORPAY_SECRET`, `RAZORPAY_WEBHOOK_SECRET`
- [ ] Register the webhook in the Razorpay dashboard → `https://yourdomain/webhooks/razorpay`, events `payment.captured` and `payment.failed`
- [ ] Connect GA4 per brand and schedule a nightly sync
- [ ] Fill SMTP + WhatsApp credentials in Admin → Settings, use **Send test** on both
- [ ] Set `APP_ENV=production`, then flip Admin → Settings → Notification delivery → **Live**
- [ ] Confirm the orange dev banner disappears and shows green "Live delivery is ON"
- [ ] `APP_DEBUG=false`, real `APP_KEY`, HTTPS
- [ ] `php artisan storage:link` for white-label logo uploads
- [ ] Partition `runs` and `citations` by month before they get large

---

## Known scope boundaries

Deliberately **not** built (per the blueprint's "won't do in year one"):
AI content generation, 10+ engine coverage, enterprise SSO/SOC 2, and a self-hosted crawler. Each is either commoditised, vanity, or a six-month detour.
