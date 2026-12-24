# Deployment — cPanel Shared Hosting

This guide deploys **Go Deep Africa Safari** to a cPanel host (e.g. `https://godeepafricasafari.com:2083`).

Because `vendor/` and `public/build/` are committed to the repository, the server does **not** need Composer or Node.js — you upload the built project as-is.

---

## 1. Prerequisites (in cPanel)

1. **PHP version** — set to **8.3 or 8.4** (cPanel » *MultiPHP Manager*). Enable the extensions Laravel needs: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `curl`.
2. **MySQL database** — cPanel » *MySQL Databases*: create a database and a user, add the user to the database with **All Privileges**. Note the `dbname`, `username`, `password` (they'll be prefixed with your cPanel account name).

---

## 2. Upload the project

Upload everything **except** local-only files (already handled by `.gitignore`): not `.env`, `node_modules/`, or `database/*.sqlite`.

**Recommended layout** — keep the Laravel app *outside* the public web root:

```
/home/<cpaneluser>/
├── godeepafrica/          ← the whole project (app, vendor, resources, …)
│   ├── app/  config/  routes/  vendor/  …
│   └── public/            ← Laravel's public dir
└── public_html/           ← the domain's document root
```

Then point the site at `godeepafrica/public` using **one** of these:

### Option A — Change the document root (cleanest)
If your host lets you edit the domain's document root (cPanel » *Domains*), set it to:
```
/home/<cpaneluser>/godeepafrica/public
```
Done — nothing else to move.

### Option B — Serve from `public_html`
If the document root must stay `public_html`:
1. Copy the **contents** of `godeepafrica/public/` into `public_html/`.
2. Edit `public_html/index.php` and update the two require paths to point up into the app folder:
   ```php
   require __DIR__.'/../godeepafrica/vendor/autoload.php';
   $app = require_once __DIR__.'/../godeepafrica/bootstrap/app.php';
   ```
3. Keep `public_html/.htaccess` (from the project's `public/.htaccess`).

---

## 3. Environment file

Create `.env` in the project root (copy from `.env.example`) and fill in real values:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://godeepafricasafari.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=<cpaneluser>_godeepafrica
DB_USERNAME=<cpaneluser>_dbuser
DB_PASSWORD=********

MAIL_MAILER=smtp
MAIL_HOST=mail.godeepafricasafari.com
MAIL_PORT=465
MAIL_ENCRYPTION=ssl
MAIL_USERNAME=info@godeepafricasafari.com
MAIL_PASSWORD=********
MAIL_FROM_ADDRESS="info@godeepafricasafari.com"
MAIL_ADMIN_ADDRESS="info@godeepafricasafari.com"

TRANSLATION_API_ENABLED=false
```

Then generate the app key (cPanel » *Terminal*, or via an SSH session):
```bash
php artisan key:generate
```
> No terminal? Generate a key locally with `php artisan key:generate --show` and paste it into `APP_KEY=` in the server's `.env`.

---

## 4. Database

- **With Terminal/SSH:**
  ```bash
  php artisan migrate --force
  php artisan db:seed --force        # first deploy only, to load starter content
  ```
- **Without Terminal:** run `php artisan migrate --seed` locally against a copy, export the SQL (cPanel » *phpMyAdmin* » *Export*) and import it into the cPanel database.

---

## 5. Permissions

Ensure these are writable by the web server (usually `755` dirs / `644` files is enough on cPanel):
```
storage/                 (and all subfolders)
bootstrap/cache/
```
Then link storage so uploaded images are served:
```bash
php artisan storage:link
```
> No Terminal? Create the symlink in cPanel, or copy `storage/app/public` into `public/storage`.

---

## 6. Optimise & cache

```bash
php artisan optimize        # caches config, routes and views
php artisan optimize:clear  # run this instead after each future update
```

---

## 7. Front-end assets

`public/build/` is already committed, so the compiled CSS/JS ship with the project — nothing to build on the server. If you change styles/scripts later, run `npm run build` **locally** and re-upload `public/build/`.

---

## 8. (Optional) Queue & scheduler

Bookings send mail synchronously, so a worker isn't required. If you later move mail/translation warming to the queue (`QUEUE_CONNECTION=database`), add a cron job in cPanel » *Cron Jobs*:
```
* * * * * cd /home/<cpaneluser>/godeepafrica && php artisan schedule:run >> /dev/null 2>&1
```

---

## 9. Post-deploy checklist

- [ ] Home page loads over HTTPS with no errors (`APP_DEBUG=false`).
- [ ] `/zanzibar` and `/safari-circuits/northern` render, maps display.
- [ ] Language switch works (`?lang=fr`, `?lang=sw`, …).
- [ ] Submit a test enquiry — confirm it reaches `MAIL_ADMIN_ADDRESS` and shows in the admin dashboard.
- [ ] Admin login works; create/edit a package and upload an image.
- [ ] `robots.txt` and `/sitemap.xml` resolve.

---

## Updating an existing deployment

```bash
# upload changed files, then:
php artisan migrate --force
php artisan optimize:clear
```

> **Note on OneDrive-synced clones:** if you develop inside a OneDrive folder, `vendor/…/server.php` can appear "deleted" in `git status` when files are dehydrated/offline. It is intact in git and unused in production — do not stage that deletion.

## Updating an existing site with the Kilimanjaro release

- Confirm the Repository Path in cPanel Git Version Control and the Document Root in Domains. If they differ, publish the complete changed public tree, including its hidden rewrite configuration, into the confirmed document root. Preserve the live entry point’s app paths and any web-root storage link. Do not use a mirror with deletion enabled.
- Take a database backup and preserve the existing `.env`, `APP_KEY`, `storage/`, and uploaded media, including `public/images/kilimanjaro/`. Set the application URL to `https://godeepafricasafari.com`. Do not reseed an existing site.
- Run `php artisan migrate --force` for the Kilimanjaro media columns and unique booking submission key, then `php artisan optimize:clear`. The atlas loads `public/js/kilimanjaro-atlas.js` and `public/js/kilimanjaro-elevation.js` when opened. The terrain grid uses SRTM tiles S04E037 and S03E037 from Mapzen. Regenerate it with `node scripts/build-kilimanjaro-terrain.mjs <tile-directory>` when updating terrain data. Existing Vite assets are in `public/build/`.
- To enable Turnstile, set both `TURNSTILE_SITE_KEY` and `TURNSTILE_SECRET_KEY` in production and configure the public hostname in Cloudflare. Verify a booking reaches the admin panel and both configured mail flows, then repeat the same submission and confirm it produces one booking.
- Booking security preflight: keep the unique bookings.submission_key index from
  the existing migration. Use a persistent cache store for rate limits (database
  or Redis on multi-process deployments) and verify Request::ip() reflects the
  visitor rather than an untrusted forwarded header. Keep both Turnstile keys
  outside source control; local development intentionally allows submissions
  without keys. Test a real challenge, stale form recovery, invalid phone/date
  rejection, identical retry (one record, one admin and customer notification
  each), changed request with the same token (rejected), and mobile API retry
  using an idempotency key. Confirm a failed mail notification leaves the inquiry
  in the admin panel. Honeypots and throttling reduce abuse but cannot guarantee
  zero fake requests; monitor logs and adjust controls instead of bulk-deleting
  enquiries.

- Check `/public/kilimanjaro?lang=fr` and the www equivalent for a permanent redirect to the non-www URL with the query preserved. Check both `/cgi-bin/` URLs, `/sitemap.xml`, the retired Safari Styles URL, all seven route pages and the atlas on mobile.
- Confirm published package prices, dates, inclusions, suggested itinerary lengths, summit-rate figures and operating claims in the pricing, group departures, calculator and Why Climb With Us guides before promoting them.

Before this release, the production checks returned HTTP 500 for both hosts’ `/cgi-bin/` and HTTP 200 for `/public/kilimanjaro?lang=fr` on the non-www host. Local Apache 2.4 checks cover both document-root layouts. If the document root is the repository itself, Apache can append a slash to the bare `/public` directory before the canonical redirect. The `/public/` URL and its page paths redirect directly.

The December 4 Search Console summary provides issue totals; a separate drilldown contains all 514 alternate-canonical URL rows. After deploying, inspect the canonical `/kilimanjaro`, its `?lang=fr` alternate and legacy `/public/kilimanjaro`, the two `/cgi-bin/` examples, and the destination and package URLs that Search Console continues to list as 404 or unindexed. Use the individual URL exports for those last groups. Keep language alternates on the existing canonical policy until separately indexable translations are confirmed.

## cPanel Git deployment: checked-in YAML (December 24 website refresh)

The repository now contains `.cpanel.yml` at its root. cPanel runs the
single command `/bin/bash scripts/cpanel-deploy.sh --deploy`. It does not
run on a normal local git commit, and pushing a review branch to GitHub
does not itself deploy cPanel.

### Verify the server layout first

1. In **cPanel > Git Version Control > Manage**, note Repository Path,
   Remote URL (raydanielg/godepasafaris), Checked-Out Branch, HEAD Commit and
   Last Deployed SHA. In **Domains**, verify the actual document root for
   godeepafricasafari.com. Historical maintenance scripts point to
   /home/godeepaf/public_html, but this is not a current hosting verification.
2. Use the recommended document root of the Laravel application's public/
   directory if the host permits it. For an existing root rewrite layout or
   split document root, verify that existing index.php and .htaccess refer
   to the intended app. Avoid exposing project files, server .env or storage.
3. Copy `docs/cpanel-deploy.conf.example` to the account home as
   `~/.godeep-deploy.conf`. Fill the actual APP_ROOT and DOCUMENT_ROOT (the
   script attempts read-only cPanel DomainInfo detection if available), set
   PHP_BIN to the exact PHP 8.3+ CLI if needed, and explicitly allow only the
   verified legacy or split layout. The file is not sourced as a shell script.
4. Back up existing site, database, uploaded media and .env privately. Set
   BACKUP_CONFIRMED=1 only after a backup is available. RUN_MIGRATIONS=0 is
   default; if new migrations are pending, explicitly set it to 1 after
   backup. Do not run seeds, reset database, regenerate APP_KEY, import
   review database or discard runtime uploads.
5. From the cPanel Git checkout, run `bash scripts/cpanel-deploy.sh --check`
   before deployment. This verifies production config, DB migration status,
   PHP, roots, clean Git state and source files without changing them.

For an in-place checkout, clicking **Update from Remote** already updates
the live tracked code. Back up and confirm the chosen branch before pulling.
For separate targets, the deploy script copies **only committed files** from
Git's archive with no mirror deletions. It excludes runtime uploads/media,
database SQLite files, .env and storage, and preserves customized entrypoints,
PHP handler/rewrite files and storage links in the destination. Existing
tracked photos stay tracked; new admin uploads are Git-ignored. A tracked
server edit or preexisting dirty tree still requires review: never use
`git clean -fd` or `git reset --hard` blindly.

### Pull, deploy and prove the correct revision

- Push the approved commit/branch to GitHub first. The cPanel checked-out branch
  must be the approved branch or a main branch into which it has been merged.
- In **Pull or Deploy**, use **Update from Remote**, then compare HEAD SHA with
  the GitHub commit. If cPanel says no committed changes, confirm the branch,
  remote URL, checked-in YAML, clean working tree and last deployed SHA.
- Click **Deploy HEAD Commit** only after those checks. The script clears
  generated Laravel config/route/view/event caches (not sessions, app cache or
  booking records); optional migration requires the explicit backup flag.
- Verify the cPanel deployment log and Last Deployed SHA, then visit
  https://godeepafricasafari.com/deploy-revision.txt to compare the exact
  commit SHA and UTC timestamp. This file is produced only on a successful
  deploy; it contains no credentials. If old content remains, compare the
  real pages, confirm the actual document root and check CDN/browser caches.
- Verify /kilimanjaro, /blog/discover-arusha, /admin/posts/discover-arusha,
  robots.txt, sitemap.xml, real booking challenge and saved inquiry. Configure
  both production Turnstile keys and verify persistent rate-limit cache and
  mail. Only submit Search Console sitemap/recrawl after live verification.

Sources: [cPanel deployment requirements](https://docs.cpanel.net/knowledge-base/web-services/guide-to-git-deployment/),
[cPanel pull deployment setup](https://docs.cpanel.net/knowledge-base/web-services/guide-to-git-set-up-deployment/).
