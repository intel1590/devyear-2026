# DevYear 2026 — Developer Yearbook

A single-owner, full-stack year-in-review application that turns your **public GitHub activity** and manually recorded milestones into an interactive archive. It uses Laravel 12, PHP 8.2+, React, TypeScript, Vite, MySQL, GitHub REST API and Google Gemini.

> **Project status:** enhanced starter / MVP source package. The source is organized and includes the core application flows, but it has not been run against your GitHub account, Gemini key, database, or production host in this environment. Complete the setup and verification checklist before publishing a challenge entry.

## What is included

- Dark, responsive React dashboard with yearly metrics, monthly commit chart, language summary, repository cards, milestone and learning logs, and AI report panel.
- JSON export of the currently loaded archive from the dashboard.
- Laravel API protected by a single-owner bearer token and request throttling.
- GitHub sync for public repositories and commits GitHub explicitly attributes to the configured username.
- MySQL migrations and Eloquent models for repositories, commits, milestones, learning records and AI reports.
- Monthly analytics calculated from stored commit timestamps.
- Server-side Gemini integration with structured JSON output. The Gemini key is never sent to the browser.
- Configuration examples and setup / privacy guidance.

## Important scope and data limitations

- This version deliberately excludes private repositories. Do not change that behavior for an archive intended for public sharing.
- It currently imports repositories and attributable commits. It does **not** import pull requests, issues, code reviews, local commits that were never pushed, or a complete contribution calendar.
- Repositories are selected based on their GitHub `pushed_at` timestamp. Commit pagination is bounded by configuration to avoid unbounded API usage. Very large repositories may therefore be partially imported.
- Commits without a GitHub-linked author login are excluded to avoid incorrectly attributing another person's work to the account owner.
- Repository stars are current counts at sync time, not historical year-end counts.
- Commit counts are not a measure of code quality, productivity, seniority, or skill.
- Milestones and learning records are manual entries. AI summaries are generated from the stored summary data and may need editing; review before sharing.
- This is a single-owner starter, not a multi-tenant SaaS. It has no public share page or account registration flow. Do not expose the protected API token or make the API public.

## Requirements

- PHP 8.2+ and Composer 2
- Node.js 20+ and npm
- MySQL 8+
- GitHub username; a fine-grained token with public repository read access is recommended to improve API rate limits
- Google AI Studio Gemini API key (optional; required only for AI report generation)

## 1. Create the Laravel 12 framework project

The ZIP contains application source files, not Laravel's complete framework skeleton or Composer `vendor` directory. From the extracted `devyear-2026` folder:

```bash
composer create-project laravel/laravel laravel-app "^12.0"
```

Merge the supplied source into the new Laravel project:

- Copy the supplied `backend/app/` folder into `laravel-app/app/`.
- Copy `backend/routes/api.php` and `backend/routes/web.php` into `laravel-app/routes/`.
- Copy `backend/database/migrations/` into `laravel-app/database/migrations/`.
- Copy `backend/bootstrap/app.php` over `laravel-app/bootstrap/app.php` (it registers the API token middleware alias).
- Copy `backend/config/devyear.php` into `laravel-app/config/`.
- **Merge** the `github` and `gemini` entries from supplied `backend/config/services.php` into `laravel-app/config/services.php`; do not remove other Laravel service configuration.
- Copy `backend/tests/Feature/DevYearApiAccessTest.php` into `laravel-app/tests/Feature/`.

Then from `laravel-app/`, keep the `.env` file created by Laravel and add the DevYear variables shown below. Run `php artisan key:generate`. On Windows, use PowerShell normally; no extra shell utility is required.

Create a MySQL database named `devyear`, then configure the `laravel-app/.env` values below. Keep `APP_DEBUG=false` in production.

```dotenv
APP_NAME=DevYear
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=devyear
DB_USERNAME=root
DB_PASSWORD=

DEVYEAR_API_TOKEN=replace-with-a-long-random-secret
GITHUB_USERNAME=your-github-username
GITHUB_TOKEN=your-github-token
GITHUB_MAX_REPOSITORY_PAGES=10
GITHUB_MAX_COMMIT_PAGES=20
GEMINI_API_KEY=
GEMINI_MODEL=gemini-2.5-flash
```

Generate a strong API token, for example:

```bash
php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"
```

Run the database migration and backend:

```bash
php artisan migrate
php artisan serve
```

Backend: `http://127.0.0.1:8000` (run the Laravel server from `laravel-app/`).

## 2. Start the React frontend

In another terminal:

```bash
cd frontend
npm install
npm run dev
```

Vite proxies `/api` to `http://127.0.0.1:8000` for local development. If your backend uses another address, update `frontend/vite.config.ts`. Open `http://localhost:5173`.

In the dashboard Settings, enter your GitHub username and the exact `DEVYEAR_API_TOKEN` configured on the backend. The token is stored in this browser's local storage for this single-user MVP. Use a trusted personal device and do not deploy this authentication design as a public multi-user service.

## 3. Sync GitHub data

Click **Save settings**, then **Sync GitHub**. The backend fetches public repositories owned by the account and commit pages for repositories pushed during the selected year. Only commits with a matching GitHub author login are counted.

The GitHub token remains on the backend. Do not put it in `frontend/.env`, React code, screenshots, or a public repository. Never commit `.env` files.

## 4. Add personal context

Use the Milestones and Learning Log sections to add accomplishments that GitHub cannot infer, such as:

- Released an open-source package (include its public repository URL).
- Completed a course or learned a framework.
- Built a demo or shipped a personal project.
- Presented, wrote, mentored, or contributed outside GitHub.

Keep employer, client, customer, and confidential project details out of the public archive.

## 5. Generate the Gemini review

Add `GEMINI_API_KEY` to the backend `.env`, restart the backend, and click **Generate AI review**. Laravel sends a compact archive summary to Gemini, not source code or API credentials. Review all AI statements before sharing; remove or correct anything unsupported by the source data.

## 6. API endpoints

All endpoints except `/api/health` require `Authorization: Bearer <DEVYEAR_API_TOKEN>`.

| Method | Endpoint | Purpose |
|---|---|---|
| GET | `/api/health` | Health check |
| GET | `/api/dashboard?year=2026` | Archive analytics and personal records |
| POST | `/api/github/sync` | Sync public GitHub data; JSON body: `{"username":"yourname","year":2026}` |
| GET | `/api/repositories` | Stored repositories |
| GET | `/api/commits?year=2026` | Stored commit records |
| GET / POST / DELETE | `/api/milestones` | Manage personal milestones |
| GET / POST / DELETE | `/api/learning-records` | Manage learning records |
| POST | `/api/ai/generate-review` | Generate a Gemini report; JSON body: `{"year":2026}` |
| GET | `/api/ai/review?year=2026` | Retrieve saved report |

## 7. Before deploying

1. Use HTTPS and set `APP_DEBUG=false`.
2. Use a strong, unique `DEVYEAR_API_TOKEN`; rotate it if exposed.
3. Restrict CORS to your actual frontend origin (publish Laravel's CORS config if needed and set `allowed_origins`).
4. Configure production MySQL backups and Laravel log monitoring.
5. Keep GitHub and Gemini credentials in the host's secret/environment settings, never in Git.
6. Do not expose the single-owner API publicly. Add proper user authentication (for example Laravel Sanctum), ownership scoping on every record, and explicit archive publishing controls before supporting other users.
7. Review the public archive and AI report for confidential details before recording a demo.

## 8. Verification checklist

- [ ] `GET /api/health` returns `{"status":"ok","app":"DevYear"}`.
- [ ] Protected endpoints return HTTP 401 without the bearer token.
- [ ] The dashboard loads after entering the correct token.
- [ ] GitHub sync succeeds for the intended account.
- [ ] A sample repository and attributable commit appear in the dashboard.
- [ ] Monthly commit counts reconcile with the stored commit records.
- [ ] A milestone and learning record can be added and remain after refresh.
- [ ] Gemini report generation succeeds and does not contain unsupported claims.
- [ ] JSON export downloads and contains the loaded archive.
- [ ] Mobile layout is checked on a real phone.
- [ ] Production deployment uses HTTPS and no secrets are committed.

## Project structure

```text
devyear-2026/
├── backend/       # Laravel application source to merge into Laravel 12 skeleton
├── frontend/      # React + TypeScript + Vite app
├── docs/          # Architecture and release checklist
└── README.md
```

## Challenge submission reminder

Before submitting to DEV, verify the live challenge page's exact submission template and judging criteria. A valid entry should include a public source repository and a deployed project URL, demo video, or screenshots as specified by the challenge.
