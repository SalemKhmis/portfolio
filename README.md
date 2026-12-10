# Salem Khmis — International Potter & Ceramic Artist Portfolio

A dynamic, multilingual (**English**, **French**, **Arabic with full RTL**) frontend portfolio built with **Vue 3**, **Vue Router**, **Tailwind CSS v3**, and **Vite 5** for **Salem Khmis**, a Tunisian professional potter, ceramic artist, workshop manager, and pottery instructor with more than 15 years of hands-on experience.

> Note: The earlier Laravel + Inertia version is preserved in Git on branch `backup/laravel-inertia` (tag `v1-laravel-inertia`).

## Technology Stack

- **Frontend Framework**: Vue 3 (`<script setup>`) + Vue Router 4
- **Styling & Animations**: Tailwind CSS v3 + CSS logical properties (full LTR/RTL) + `IntersectionObserver` scroll-reveal transitions
- **Build & Hosting**: Vite 5 (`dist/` output), ready for zero-config static SPA deployment on **Vercel**

## Pages & Multilingual Routes

- `/{locale}` (`en`, `fr`, `ar`) — Home (hero video, experience metrics, skills preview, featured ceramics, international opportunities)
- `/{locale}/about` — Biography, career progression, craftsmanship philosophy, full skills list
- `/{locale}/experience` — Career timeline (*Maher Khmis Pottery* — 7 years; *Art de Porterie* — 8 years)
- `/{locale}/portfolio` — Interactive 7-category ceramic gallery with category counts & accessible Lightbox modal
- `/{locale}/process` — Interactive 6-stage pottery storytelling (clay preparation to kiln firing)
- `/{locale}/teaching` — Practical pottery instruction & training modules for art schools and studios
- `/{locale}/production` — Workshop management, team supervision, custom development, and `100+ cups/day` capability
- `/{locale}/contact` — Validated contact form (Web3Forms / Formspree / `mailto:` fallback), contact channels, and PDF CV download

## Local Development

```bash
# 1. Install dependencies
npm install

# 2. Optional: configure contact details & form API key
cp .env.example .env

# 3. Start Vite dev server
npm run dev

# 4. Build production bundle into dist/
npm run build
```

## Replacing Placeholders & Enabling Contact Form Delivery

1. **Contact Info & Contact Form API**:
   Set these environment variables in `.env` (locally) or **Vercel → Project Settings → Environment Variables**:
   - `VITE_CONTACT_EMAIL`
   - `VITE_WHATSAPP_DISPLAY` and `VITE_WHATSAPP_URL`
   - `VITE_LINKEDIN_URL`
   - `VITE_WEB3FORMS_KEY` (free key from web3forms.com) **or** `VITE_FORMSPREE_ENDPOINT` (when omitted, the form opens the visitor's email client via `mailto:`)
2. **Photos, Videos & CV PDF**:
   Replace files in `public/media/` using the exact same filenames (see `public/media/README.md` and `src/data/mediaManifest.js`).
3. **Translations**:
   Edit `src/data/locales/en.js`, `src/data/locales/fr.js`, and `src/data/locales/ar.js`.

## Deploying to Vercel

[vercel.json](vercel.json) is configured for a standard Vite SPA (`framework: "vite"`, `outputDirectory: "dist"`, and SPA route rewrites to `/index.html`).

1. In Vercel **Settings → General → Build & Development Settings**, set **Framework Preset** to **Vite** (or clear overrides so `vercel.json` is used — make sure **Output Directory** is NOT pinned to `public`).
2. Add your `VITE_*` variables in **Settings → Environment Variables**.
3. Push to GitHub (`git push`).
