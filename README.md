# CompliSight — ISO 27001 Compliance Dashboard

A Laravel + Tailwind CSS dashboard for tracking **ISO/IEC 27001:2022** certification readiness: Annex A controls, ISMS policies, the risk register, and a full audit trail — wrapped in a dark, FinSight-style control room UI.

![Dashboard](docs/screenshots/dashboard.png)

## Features

- **Authentication** — login, register, logout (the first registered user becomes `Admin`)
- **Dashboard** — compliance score, certification readiness forecast, live activity stream, policy-coverage gauge, getting-started checklist, and per-theme Annex A progress
- **Annex A Controls** — all 93 ISO/IEC 27001:2022 controls (Organizational 37, People 8, Physical 14, Technological 34) with search, theme/status filters, and inline status updates
- **Policies** — ISMS document library with statuses (Active / Draft / Under Review), review dates, create & delete
- **Risk Register** — likelihood × impact scoring, severity badges, treatment status
- **Audit Log** — every compliance event recorded automatically as certification evidence

## Stack

- Laravel 13 (PHP 8.4), SQLite by default
- Tailwind CSS 4 via Vite (no JS framework — server-rendered Blade)

## Getting started

```bash
composer install
npm install

cp .env.example .env
php artisan key:generate

touch database/database.sqlite
php artisan migrate --seed

npm run build       # or: npm run dev
php artisan serve
```

Open http://127.0.0.1:8000 and sign in with the demo account:

| Email | Password |
|---|---|
| `demo@example.com` | `password` |

…or register a fresh account of your own.

## Tests

```bash
php artisan test
```

Covers the auth flow (register, login, logout, guests redirected), dashboard rendering, the 93-control seeder, and inline control status updates.
