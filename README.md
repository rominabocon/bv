# Bright Vessel Team Intelligence Platform

Laravel 12 API + React 19 SPA that syncs Freedcamp, Airtable PM, Microsoft Graph, and Claude AI into a unified internal dashboard. Surfaces task compliance, team time tracking, client health scoring, and automated alerts.

---

## Data Sources

| Source | What's synced | Role |
|---|---|---|
| **Freedcamp API** | Projects, tasks, statuses, assignees, due dates | Source of truth for all project and task data. Always query Freedcamp directly — never proxy through Airtable for task/project info. |
| **Airtable PM** | Staff records, time log entries | Source of truth for staff metadata (roles, capabilities, active status) and structured time tracking with SOP compliance. |
| **Microsoft Graph** | Email threads, calendar events | Source of truth for email communication and meeting data. |
| **Claude AI** | SOP compliance analysis, email sentiment | AI layer — processes data from other sources, never a source of truth itself. |

### Source-of-truth rules

- **Freedcamp** owns projects and tasks. Get project IDs, task data, and task statuses from the Freedcamp API directly. Do not look up Freedcamp data through Airtable.
- **Airtable PM** owns staff records and time tracking. Do not create parallel local tables that replace it.
- Do not seed fake business data (clients, team members, tasks, time entries).
- Always read `Airtable Docs/Bright_Vessel_PM_documentation.md` before modifying Airtable sync services.

---

## Data Flow

```
Freedcamp + Airtable PM + Microsoft Graph
    → Sync Pipeline
        → PostgreSQL
            → Laravel API
                → React SPA
```

All dashboard queries hit local DB only — no live external API calls at request time.

### Sync pipeline (in order)

1. Microsoft Graph: emails, calendar events
2. Freedcamp API: projects and tasks (direct from Freedcamp, not via Airtable)
3. Airtable PM: staff records, time log entries (SOP-structured)
4. KPI calculation: task completion, time logging, health scores
5. Alert generation
6. Claude AI (when enabled): email sentiment analysis, SOP compliance review

Runs automatically every 4 hours via Laravel's scheduler (`bootstrap/app.php`).

---

## Alert System

11 alerts across 5 categories, all auto-generated on each sync:

| Category | Alert | Source |
|---|---|---|
| **Email** | Unanswered email thread (24h / 48h) | Microsoft Graph |
| **Email** | Silent client (no contact in 14 days) | Microsoft Graph |
| **Email** | Negative sentiment trend (3 consecutive) | Claude AI |
| **Calendar** | Meeting with no follow-up task | Microsoft Graph |
| **Tasks** | Overdue task | Freedcamp |
| **Tasks** | QA bottleneck (stuck >48h) | Freedcamp |
| **Tasks** | Task naming convention violation | Freedcamp |
| **Tasks** | Task completed with zero time logged | Freedcamp + Airtable PM |
| **Time** | SOP compliance below 80% | Airtable PM |
| **Time** | Team member zero hours today | Airtable PM |
| **Financial** | Contract utilization over 120% | Airtable PM + Clients |

**Future phase:** WordPress site monitoring — plugin updates, core version, uptime, SSL expiry.

---

## API Reference

All routes require Sanctum token auth except `/health` and `/auth/login`.

| Controller | Routes |
|---|---|
| **Auth** | `POST /auth/login` · `GET /auth/me` · `POST /auth/logout` |
| **Clients** | `GET /v1/clients` · `GET /v1/clients/{id}` · `PUT /v1/clients/{id}` ★ |
| **Team Members** | `GET /v1/team-members` · `GET /v1/team-members/{id}` · `PUT /v1/team-members/{id}` ★ |
| **Alerts** | `GET /v1/alerts` · `GET /v1/alerts/history` · `PUT /v1/alerts/{id}/dismiss` ★ |
| **KPI** | `GET /v1/kpi/client/{id}` · `GET /v1/kpi/team/{id}` · `GET /v1/kpi/health-scores` |
| **Business Health** | `GET /v1/business-health/summary` · `GET /v1/business-health/profitability` |
| **Sync** | `GET /v1/sync/status` · `GET /v1/sync/history` · `POST /v1/sync/run` ★ |
| **Reports** | `POST /v1/reports/generate` ★ |
| **Settings** | `GET/POST /v1/settings/thresholds` ★ · `GET /v1/settings/test-graph` ★ · `GET /v1/settings/test-freedcamp` ★ · `GET /v1/settings/test-airtable` ★ · `GET /v1/settings/test-claude` ★ |
| **Health** | `GET /health` · `GET /health/verbose` |

★ = admin-only (requires `role.admin` middleware)

### Authentication & Roles

- Token-based auth via Laravel Sanctum
- Two roles: `admin` (full access) and `viewer` (read-only)
- Admin users can write data, run syncs, manage settings
- Viewer users see dashboards and reports only
- Create users via `php artisan tip:create-user`

---

## Prerequisites

- PHP 8.3+
- Composer 2
- Node.js 20+
- PostgreSQL 16
- Redis

---

## Setup

```zsh
git clone <repo-url>
cd bright-vessel-tip
composer install
npm install
cp .env.example .env
php artisan key:generate
```

### Environment variables

```
DB_*

MICROSOFT_GRAPH_TENANT_ID
MICROSOFT_GRAPH_CLIENT_ID
MICROSOFT_GRAPH_CLIENT_SECRET
MICROSOFT_GRAPH_EMAIL_SINCE
MICROSOFT_GRAPH_EMAIL_SINGLE_USER
MICROSOFT_GRAPH_CALENDAR_SINGLE_USER

FREEDCAMP_API_KEY
FREEDCAMP_API_SECRET

CLAUDE_API_KEY
CLAUDE_MODEL
CLAUDE_BASE_URL
CLAUDE_ENABLED

AIRTABLE_API_KEY
AIRTABLE_BASE_ID_PM
AIRTABLE_ALLOWED_DIVISIONS
AIRTABLE_ALLOWED_CLIENTS
AIRTABLE_ALLOWED_CLIENT_DOMAINS
AIRTABLE_ALLOWED_CLIENT_EMAILS

ADMIN_PASSWORD
TIP_SYNC_SCOPE
```

### Migrate and run

```zsh
php artisan migrate
php artisan db:seed
composer run dev
```

---

## Artisan Commands

| Command | Description |
|---|---|
| `php artisan tip:sync` | Run full sync pipeline manually |
| `php artisan tip:audit-clients` | Inspect a specific client's data scope |
| `php artisan tip:inspect-tables` | Debug Airtable PM table schemas |
| `php artisan tip:create-user` | Create a new dashboard user |
| `php artisan claude:sop` | Manually trigger SOP compliance check |

## Scheduled Sync

```zsh
* * * * * cd /path/to/bright-vessel-tip && php artisan schedule:run >> /dev/null 2>&1
```

---

## Tests

```zsh
php artisan test --compact
```

Covers Auth, Clients, Team Members, Alerts, KPI, Business Health, Sync, Settings, Authorization, and Health controllers.

65 tests, 144 assertions.

---

## Current Project Status (March 12, 2026)

### What's done

- Full Laravel 12 API + React 19 SPA scaffolded and working
- Auth (Sanctum), RBAC (admin/viewer), all API routes wired
- Airtable PM sync: **28 team members** synced with `airtable_record_id` linkage
- Airtable PM time sync: **236 time entries** synced from the single project "Wordpress Management Site (Monthly Website Update)"
- SOP compliance tracking: 53/236 entries (22%) are SOP-compliant
- CRM module fully removed (was Airtable CRM — no longer needed)
- Helm financials fully removed
- 6 orphaned DB tables dropped (airtable_accounts, airtable_deals, airtable_invoices, airtable_projects, airtable_subscriptions, helm_financials)
- All junk/fake data purged — only real synced data remains
- 65 tests, 144 assertions — all passing
- `ClientDomainParserService` built — extracts client domains from time entry descriptions
- `app:backfill-clients` command built and dry-run verified — ready to execute

### What's in progress

**Client backfill from descriptions** — The "Wordpress Management Site" project is an umbrella project. Each time entry is work on a specific client's website. The client domain is embedded in the description text:

```
OPS: hallmartcollectibles.com | Monthly Update | 2026-03 | updated + after video…
OPS: glesilver.com | Monthly Update | 2026-01 | updated + before/after video…
```

The `ClientDomainParserService` extracts these domains. Dry-run results:
- **70 clients** will be auto-created from parsed domains
- **110 time entries** will be linked to those clients
- **126 entries** have no parseable domain (generic descriptions) — will remain unlinked

**Next steps to complete this:**

1. Run `php artisan app:backfill-clients` (no `--dry-run`) to create the 70 clients and link entries
2. Hook `ClientDomainParserService` into `AirtablePMTimeSyncService` so future syncs also auto-link `client_id`
3. Verify `BusinessHealthController` endpoints return real data
4. Run tests, Pint

### What's not started

- Freedcamp task sync (API configured, no data synced yet — `freedcamp_tasks` table is empty)
- Microsoft Graph sync (email + calendar)
- Claude AI processing layer (SOP compliance analysis, sentiment)
- KPI calculation pipeline
- Alert generation
- Frontend dashboard UI (React components exist but show empty state)
- WordPress site monitoring (future phase)

### Database state

| Table | Rows | Notes |
|---|---|---|
| `time_entries` | 236 | Single project, all member-linked, all client_id=NULL (pending backfill) |
| `team_members` | 28 | Real staff from Airtable PM |
| `settings` | 10 | App thresholds |
| `users` | 1 | Admin (Judd) |
| `clients` | 0 | Pending backfill (70 will be created) |
| Everything else | 0 | Clean slate |

### Single-project scope

The `.env` is narrowed to one Airtable PM project:

```
AIRTABLE_PM_TIME_PROJECTS="Wordpress Management Site (Monthly Website Update)"
```

All 236 time entries come from this project. Within it, ~70 different client websites are being maintained. The `ClientDomainParserService` extracts the client domain from each entry's description to create and link Client records.

---

## Team Onboarding Chat Prompt

Copy-paste this into a new AI chat session to get a developer up to speed:

```
I'm picking up work on the Bright Vessel Team Intelligence Platform (TIP).

Read AGENTS.md and README.md first — they contain data source ownership rules and project conventions.

Current state:
- Laravel 12 API + React 19 SPA, PostgreSQL, Sanctum auth, admin/viewer RBAC
- Airtable PM sync is working: 28 team members + 236 time entries from one umbrella project
- CRM and Helm modules were fully removed
- 65 tests passing (144 assertions)
- All data is real (no fakes/seeds) — synced from Airtable PM base appdFb2kcgiuwzxbQ

Where we left off:
- ClientDomainParserService is built (app/Services/ClientDomainParserService.php)
- app:backfill-clients command is built and dry-run verified (70 clients, 110 entries linked)
- NEEDS TO BE RUN: `php artisan app:backfill-clients` to create Client records and link time_entries.client_id
- THEN: Hook ClientDomainParserService into AirtablePMTimeSyncService so future syncs also resolve client_id from descriptions
- THEN: Verify BusinessHealthController endpoints return real data after clients exist

After that, the remaining work is:
1. Freedcamp task sync (API is configured, FreedcampApiClient exists, freedcamp_tasks table is empty)
2. Microsoft Graph sync (email + calendar — config exists, services exist, no data yet)
3. Claude AI layer (SOP analysis, sentiment — disabled via CLAUDE_ENABLED=false)
4. KPI calculation pipeline
5. Alert generation
6. Frontend dashboard components (React + recharts — scaffolded but showing empty state)

Key rules:
- Freedcamp API is source of truth for projects/tasks — never proxy through Airtable
- Airtable PM is source of truth for staff and time tracking
- Never use env() outside config files — always config()
- Run vendor/bin/pint --dirty --format agent after PHP changes
- Run php artisan test --compact before finalizing
- Do not create fake/seed business data
- Use php artisan make: commands to create new files
```
