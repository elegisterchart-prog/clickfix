<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## Deployment targets

This project is ready to deploy on Render or Railway using the included Docker setup.

### Render deployment

Create a new `Web Service` on Render using the repository and select the Docker runtime.

Use these environment variables in the Render dashboard:

```bash
APP_NAME=ClickFix
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-render-domain.onrender.com
APP_KEY=base64:generate_a_new_key_here
TECHNICIAN_ACCESS_CODE=CHANGE_ME

DB_CONNECTION=pgsql
DB_HOST=aws-0-ap-northeast-1.pooler.supabase.com
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres.your_project_ref
DB_PASSWORD=your_supabase_password
DB_SSLMODE=require

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=lax
CACHE_STORE=database
```

You can also use the included `render.yaml` file as a starting point.

### Railway deployment

This project is also ready to deploy on Railway using the included `Dockerfile` and `railway.json` files.

Required Railway environment variables:

```bash
APP_NAME=ClickFix
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-railway-domain.up.railway.app
APP_KEY=base64:generate_a_new_key_here
TECHNICIAN_ACCESS_CODE=CHANGE_ME

DB_CONNECTION=pgsql
DB_HOST=aws-0-ap-northeast-1.pooler.supabase.com
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres.your_project_ref
DB_PASSWORD=your_supabase_password
DB_SSLMODE=require
SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=lax
CACHE_STORE=database
```

Then deploy the repo to Railway and it will automatically build with Docker and run the migrations on start.

## Production deployment notes

This project is configured for a PHP + Laravel deployment with a PostgreSQL database such as Supabase.

### Product image uploads

Admins can upload JPG, PNG, or WebP product images up to 10 MB; HEIC is not supported. Files are stored on Laravel's public disk under `storage/app/public/products`; after updating locally, run `php artisan migrate` and run `php artisan storage:link` once. The Docker startup command runs migrations and creates the public storage link automatically. In production, mount persistent storage at `storage/app/public` so uploads survive container replacement.

### PromptPay QR payments

Set `PROMPTPAY_ID` in the server environment to the mobile number or citizen ID that should receive payment. The cart and order-detail pages generate a local EMV PromptPay QR with the order amount; the QR payload is generated by the PHP application and is not sent to an external QR service. The QR displays the payable amount, but it does not verify bank transfer completion automatically. Add a transfer-slip workflow or bank-payment webhook before marking orders as paid automatically.

### Website AI chat

The floating chat widget uses the Laravel endpoint at `/ai/chat/message`; the LLM API key is sent only from the server and must never be added to browser code. Set `LLM_API_URL`, `LLM_MODEL`, and `LLM_API_KEY` in the server environment (or the deployment platform's secret variables) to your own model server and model identifier. For an OpenAI-compatible server:

```dotenv
LLM_API_URL=https://your-model-host.example/v1/chat/completions
LLM_API_KEY=your-server-side-secret
LLM_MODEL=your-custom-model-id
```

For an Ollama server, use its chat endpoint and the name of the model you created:

```dotenv
LLM_PROVIDER=ollama
LLM_API_URL=http://127.0.0.1:11434/api/chat
LLM_MODEL=your-local-model-name
```

For Cloudflare Workers AI, use the account OpenAI-compatible endpoint and a Cloudflare API token:

```dotenv
LLM_PROVIDER=cloudflare
LLM_API_URL=https://api.cloudflare.com/client/v4/accounts/YOUR_ACCOUNT_ID/ai/v1/chat/completions
LLM_API_KEY=YOUR_CLOUDFLARE_API_TOKEN
LLM_MODEL=@cf/meta/llama-3.3-70b-instruct-fp8-fast
```

For the included Docker setup, Ollama is available to the app container at `http://ollama:11434/api/chat`. Start both services with `docker compose up -d --build`, then create the custom model once inside the Ollama container:

```bash
docker compose exec ollama ollama pull llama3.2:latest
docker compose cp ollama/Modelfile.clickfix ollama:/tmp/Modelfile.clickfix
docker compose exec ollama ollama create clickfix-assistant -f /tmp/Modelfile.clickfix
```

The app sends the configured model identifier as-is and does not switch to a provider-recommended model. Ensure your model server is reachable from PHP; `127.0.0.1` only works when Ollama runs in the same host/network namespace. For local setup, install dependencies with `composer install`, copy `.env.example` to `.env`, configure the database and LLM values, then run `php artisan key:generate`, `php artisan migrate`, and `php artisan serve`. The public endpoint is rate-limited; adjust the `ai-chat` limiter in `AppServiceProvider` if the expected traffic requires a different limit.

### Required environment variables

Set these in the deployment platform environment settings (Render, Railway, VPS, or Cloud Run):

```bash
APP_NAME=ClickFix
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.example
APP_KEY=base64:...generate_with_php_artisan_key_generate...
TECHNICIAN_ACCESS_CODE=CHANGE_ME

DB_CONNECTION=pgsql
DB_HOST=aws-0-ap-northeast-1.pooler.supabase.com
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres.your_project_ref
DB_PASSWORD=your_supabase_password
DB_SSLMODE=require

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=lax
CACHE_STORE=database
```

### Deploy checklist

1. Copy `.env.example` to `.env` locally and fill in real values.
2. Generate Laravel app key:
   ```bash
   php artisan key:generate
   ```
   Run this only when `APP_KEY` is empty; changing it invalidates existing sessions.
3. Configure `APP_KEY` once in the hosting platform's secret manager. Do not generate a new key on every deploy.
4. Take a database backup, then run database migrations:
   ```bash
   php artisan migrate --force
   ```
5. Configure the server to serve the Laravel app on HTTPS and use the correct `APP_URL`.
6. Verify `/up`, login, registration, AI error handling, and repair assignment before routing traffic.
7. Do not run sample account seeders in production or commit `.env`/secret values to a public Git repository.

Changing `APP_KEY` invalidates existing sessions and may make previously encrypted application data unreadable. If a key or session cookie may have been exposed, rotate it deliberately, expect users to sign in again, and verify any encrypted data dependencies first.

### Recommended hosting pattern

- App runtime: Render, Railway, VPS, or Cloud Run
- Database: Supabase Postgres
- Static assets: served by the Laravel app or CDN

## Running locally with PHP

If you want to run this application on another machine, use the local PHP built-in server or your preferred web server.

1. Copy the example environment file if you need a local `.env`:
   ```bash
   cp .env.example .env
   ```

2. Generate the app key and run migrations:
   ```bash
   php artisan key:generate
   php artisan migrate --force
   ```
   Run `key:generate` only when `APP_KEY` is empty.

3. Start the app:
   ```bash
   php artisan serve --host=127.0.0.1 --port=8000
   ```

4. Open the app in your browser:
   ```text
   http://127.0.0.1:8000
   ```

## Autorun

Double-click `autorun.bat` on Windows or run `./autorun.sh` on Linux/macOS.

It will:

- copy `.env.example` to `.env` if needed
- generate `APP_KEY` only when it is empty
- run database migrations and stop if they fail
- start the PHP built-in server

Open the app in your browser:
   ```text
   http://127.0.0.1:8000
   ```

The Dockerfile is used by the configured hosting platforms. No local Docker Compose file or Fly.io GitHub Actions workflow is currently included.

## Deploying to Fly.io

The Fly.io configuration uses SQLite on a persistent volume and can be deployed manually.

1. Create a Fly.io account and install the CLI locally:

```bash
flyctl auth login
```

2. Create your app and choose a region. Example:

```bash
flyctl apps create clickfix-app --region sin
```

3. Create the persistent volume for SQLite data:

```bash
flyctl volumes create laravel_sqlite --region sin --size 1
```

4. Configure the required Fly secrets, including `APP_KEY`, and verify `APP_URL`.
5. Deploy manually:

```bash
flyctl deploy
```

The app is configured to use SQLite in production and stores its database files under `/var/www/html/database`, which is mounted to a Fly volume.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
