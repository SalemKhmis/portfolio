# Salem Khmis — International Potter & Ceramic Artist Portfolio

A multilingual (**English**, **French**, **Arabic with full RTL**) international portfolio website built for **Salem Khmis**, a Tunisian professional potter, ceramic artist, workshop manager, and pottery instructor with more than 15 years of hands-on experience.

## Technology Stack

- **Backend**: Laravel 12 (PHP 8.2+) — database-free architecture (`SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`)
- **Frontend**: Vue 3 (`<script setup>`) + Inertia.js (`inertiajs/inertia-laravel` + `@inertiajs/vue3`)
- **Styling**: Tailwind CSS v3 with warm earthy design tokens and CSS logical properties for seamless LTR/RTL support
- **Build Tool**: Vite 5

## Pages & Multilingual Routes

Every route is localized under `/{locale}` (`en` default, `fr`, `ar` RTL), with `/` redirecting to `/en` (or the active session locale):

- `/{locale}` — Home (hero video, stats, skills preview, featured ceramics, international career section)
- `/{locale}/about` — Biography, career progression, craftsmanship philosophy, full skills
- `/{locale}/experience` — Career timeline (*Maher Khmis Pottery* — 7 years; *Art de Porterie* — 8 years)
- `/{locale}/portfolio` — Filterable 7-category ceramic gallery with accessible Lightbox modal
- `/{locale}/process` — 6-stage pottery production storytelling (clay preparation to kiln firing)
- `/{locale}/teaching` — Practical pottery instruction & training modules for art schools and studios
- `/{locale}/production` — Workshop management, team supervision, custom development, and `100+ cups/day` capability
- `/{locale}/contact` — Validated contact form (CSRF + rate limit + honeypot), contact channels, and PDF CV download
- `/sitemap.xml` — Dynamic multilingual XML sitemap with `hreflang` alternates

## Local Installation

```bash
# 1. Install PHP dependencies
composer install

# 2. Create environment file & generate application key
cp .env.example .env
php artisan key:generate

# 3. Install frontend dependencies & build assets
npm install
npm run build

# 4. Start local development server
php artisan serve
# Optional: run Vite dev server in another terminal for HMR
npm run dev
```

No SQL database is required to run the site.

## Replacing Placeholders Before Publishing

### 1. Contact Details & CV PDF
Update your real contact channels in `.env` (see [config/portfolio.php](config/portfolio.php)):

```dotenv
CONTACT_RECIPIENT_EMAIL="your-real-email@example.com"
SALEM_WHATSAPP_DISPLAY="+216 XX XXX XXX"
SALEM_WHATSAPP_URL="https://wa.me/216XXXXXXXX"
SALEM_LINKEDIN_URL="https://www.linkedin.com/in/your-profile"
```

Replace the placeholder PDF resume at:
- `public/media/cv/salem-khmis-cv-placeholder.pdf` (keeping the filename, or updating `cv_path` in `config/portfolio.php`).

### 2. Workshop Photos & Videos
All media currently uses temporary royalty-free stock pottery visuals stored in `public/media/` and mapped centrally in `app/Data/MediaManifest.php`. See [public/media/README.md](public/media/README.md) for the exact folder-by-folder replacement guide.

### 3. Copy & Translations
All English, French, and Arabic text lives in:
- `lang/en/portfolio.php`
- `lang/fr/portfolio.php`
- `lang/ar/portfolio.php`

## Configuring SMTP Mail for the Contact Form

In local development, `MAIL_MAILER=log` writes submitted inquiries to `storage/logs/laravel.log`. To deliver real emails in production, update `.env`:

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.your-provider.com
MAIL_PORT=587
MAIL_USERNAME=your-smtp-username
MAIL_PASSWORD=your-smtp-password
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="Salem Khmis Portfolio"
CONTACT_RECIPIENT_EMAIL="salem-real-email@yourdomain.com"
```

The contact form endpoint (`POST /{locale}/contact`) validates inputs via `App\Http\Requests\ContactRequest`, enforces CSRF and `throttle:5,1` rate limiting, filters bots via a hidden honeypot field, and dispatches `App\Mail\ContactInquiryMail`.

## Running Tests

```bash
php artisan test
```

## Production Deployment Checklist

1. Set `APP_ENV=production`, `APP_DEBUG=false`, and `APP_URL=https://yourdomain.com` in `.env`.
2. Update `public/robots.txt` so `Sitemap:` uses your full `https://yourdomain.com/sitemap.xml` URL.
3. Run:
   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci && npm run build
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
4. Ensure `storage/` and `bootstrap/cache/` are writable by your web server user.

## Deploying to Vercel

This project includes [vercel.json](vercel.json), [api/index.php](api/index.php), and [.vercelignore](.vercelignore) so Vercel runs Vite (`npm run build` into `public/`) and routes PHP requests through `vercel-php@0.7.4` instead of looking for a static `dist/` folder.

1. In your Vercel project settings (**Settings → Build and Deployment**), leave Framework Preset as **Other** (handled by `vercel.json`).
2. Add the required Environment Variables in **Settings → Environment Variables**:
   - `APP_KEY` — copy your generated `base64:...` key from `.env` (or run `php artisan key:generate --show`)
   - `APP_URL` — your Vercel deployment URL (e.g. `https://your-project.vercel.app`)
   - `CONTACT_RECIPIENT_EMAIL` (and optional `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`)
3. Push to GitHub (`git push -u origin main`) to trigger the deployment.
