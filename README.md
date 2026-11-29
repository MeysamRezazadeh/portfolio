# meysamrezazadeh.com

[![CI](https://github.com/MeysamRezazadeh/portfolio/actions/workflows/ci.yml/badge.svg)](https://github.com/MeysamRezazadeh/portfolio/actions/workflows/ci.yml)

The source of my portfolio at [meysamrezazadeh.com](https://meysamrezazadeh.com): one page that shows how I work, the products I have built, and an on-call assistant you can ask about them.

![Screenshot of the site](public/og-image.png)

## What it does

- **Live problem search.** The hero is a canvas that branches through every possible cause of a problem until it finds the one nobody checks.
- **Projects with real demos.** Each featured product has screen recordings of the real app and an "under the hood" view of how it is built.
- **On-call assistant.** Press `/` to ask questions. It answers from a small knowledge base and can scroll the page, open a project or start the debugging drill.
- **Playground.** A few Three.js scenes (galaxy, physics, an aim trainer, particles), loaded only when they come into view.
- **Contact form** with optional Telegram and email notifications, and a CV download.

## Stack

- Laravel 13 and Livewire 4
- Blade, plain CSS and vanilla JavaScript, built with Vite
- PostgreSQL, Redis and Horizon for queues
- OpenAI for the assistant
- Pest for tests

## Running locally

With Docker:

```bash
cp .env.example .env
make build && make up && make setup
```

Then open http://localhost:8080.

Without Docker:

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run dev
php artisan serve
```

Useful environment variables:

| Variable | Purpose |
|---|---|
| `OPENAI_API_KEY` | Enables the on-call assistant. Without it, the console still runs its local commands. |
| `TELEGRAM_BOT_TOKEN`, `TELEGRAM_CHAT_ID` | Optional notifications for contact messages. |

## Content

Page content lives in code so it can be reviewed like everything else:

- `config/portfolio.php` for experience, education, the timeline and quotes
- `database/seeders/ProjectSeeder.php` for projects
- `database/seeders/KnowledgeBaseSeeder.php` for what the assistant knows
- `resources/cv/` for the CV source and PDF

## Tests

```bash
php artisan test
```

## Deployment

GitHub Actions runs the tests on every push. When they pass on `main`, the deploy workflow builds the app, uploads it to the server over SSH and activates it as a new release. Server-specific configuration is not part of this repository.

## License

The code is MIT licensed. The written content, images and recordings of my projects are not covered by the license.
