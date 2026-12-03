# johnlambrides.com

Static personal site built with [Astro](https://astro.build). The output is plain HTML, CSS and images — no database, no CMS, and no JavaScript sent to the browser.

## Work on it

```bash
npm install
```

```bash
npm run dev
```

```bash
npm run build
```

`npm run build` writes the finished site to `dist/`.

## Where things live

| What | Where |
| --- | --- |
| Page copy | `src/pages/*.astro` |
| Resume entries | `src/data/resume.ts` |
| Name, email, phone, nav, social links | `src/data/site.ts` |
| Colours, type, spacing (design tokens) | `src/styles/global.css` |
| Hero photos and logo | `src/assets/` |
| Home hero data overlay | `src/components/HomeHud.astro` |
| Security headers, HTTPS redirect | `public/.htaccess` |
| Contact form handler | `public/contact.php` |

## Deploy to SiteGround

The workflow in `.github/workflows/deploy.yml` builds on every push and uploads to SiteGround only when run by hand with **deploy** ticked.

One-time setup:

1. In SiteGround Site Tools → Devs → SSH Keys Manager, create a key and note the hostname, username and port (18765).
2. In this repo: Settings → Secrets and variables → Actions, add:
   - `SG_SSH_KEY` — the private key
   - `SG_SSH_PASSPHRASE` — the password SiteGround asked for when creating the key
   - `SG_SSH_HOST` — the SSH hostname
   - `SG_SSH_USER` — the SSH username
   - `SG_SSH_PORT` — `18765`
   - `SG_REMOTE_PATH` — e.g. `www/johnlambrides.com/public_html`
3. On the server, copy `contact-config.example.php` to `contact-config.php` in `public_html` and fill it in. It is never in git and deploys never overwrite it.

Manual alternative: run `npm run build` and upload the contents of `dist/` to `public_html`.

## Email stays on Google

Mail for the domain is handled by Google Workspace and is independent of web hosting. When the domain is pointed at SiteGround, copy the existing Google MX records, the `google-site-verification` TXT record and any Google CNAMEs exactly, and add SiteGround's sending servers to the SPF record so contact-form messages are not marked as spam.
