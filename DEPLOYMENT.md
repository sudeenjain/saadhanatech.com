# Deployment & Operations Guide — Shree Saadhana Group of Companies

This package is engineered for standard **cPanel / Apache / PHP 8+ / MySQL 8+** hosting with zero external Composer or Node build steps required on the production server.

---

## 1. Final Folder Structure

```text
public_html/ (or domain document root)
├── .htaccess                     # Clean URLs, security blocks, gzip, caching headers, 404 routing
├── .env.example                  # Environment configuration template (copy to .env)
├── index.php                     # Homepage (Brand intro + 8 storytelling chapters)
├── about.php                     # Group overview page
├── contact.php                   # Corporate contact & routed enquiry page
├── privacy.php                   # Corporate privacy & enquiry notice
├── 404.php                       # Custom 404 error page
├── sitemap.xml.php               # Dynamic XML sitemap (served at /sitemap.xml via .htaccess)
├── robots.txt.php                # Dynamic crawler directives (served at /robots.txt via .htaccess)
├── api/
│   └── enquiry.php               # Validated enquiry handler (CSRF, rate limit, honeypot, SMTP, PDO)
├── businesses/
│   └── division.php              # Reusable modular template for developing & future divisions
├── config/
│   ├── config.php                # Central environment-backed settings loader
│   └── divisions.php             # Multi-business CMS registry (add 5th/6th businesses here)
├── database/
│   └── schema.sql                # MySQL/MariaDB database & enquiries table creation script
├── includes/
│   ├── bootstrap.php             # Session, CSRF, security headers, URL/asset helpers
│   ├── brand-mark.php            # Exact supplied Ribbon-S SVG & parent-brand lockup helpers
│   ├── enquiry-section.php       # Reusable enquiry form UI component
│   ├── footer.php                # Corporate footer
│   ├── header.php                # Sticky adaptive header, mega-menu & mobile overlay
│   └── Mailer.php                # Dependency-free PHP 8 SMTP client (STARTTLS / SSL)
├── electronics-manufacturing/
│   └── index.php                 # Active division landing page (Shree Saadhana Technology)
├── education/
│   └── index.php                 # Developing division landing page
├── construction-development/
│   └── index.php                 # Developing division landing page
├── hospitality/
│   └── index.php                 # Developing division landing page
├── assets/
│   ├── css/                      # Self-hosted fonts.css, tokens.css, base.css, sections.css, pages.css
│   ├── fonts/                    # Self-hosted Manrope & DM Sans .woff2 font subsets
│   ├── images/                   # Brand marks, hero, divisions, genuine Mysuru electronics, process & certificate assets
│   └── js/                       # Self-hosted GSAP + ScrollTrigger, intro.js, navigation.js, storytelling.js, forms.js
└── ../saadhana-enquiry-logs/     # Optional JSONL fallback outside web root when ENQUIRY_LOG_UNSENT_LOCAL=true (never inside public_html)
```

*(Note: Exclude development-only files `.gsd/`, `.impeccable/`, `PRODUCT.md`, `DESIGN.md`, `router.php`, `*.webp.json`, and root `*.pdf` reports when uploading to production public_html, and retain `.htaccess` protections.)*

---

## 2. Database Setup Instructions (MySQL / phpMyAdmin on cPanel)

1. Open **cPanel -> MySQL® Databases** and create a database (e.g. `cpaneluser_saadhana`) and database user with **ALL PRIVILEGES**.
2. Open **cPanel -> phpMyAdmin**, select the newly created database, click **Import**, and upload `database/schema.sql`.
   *(If importing into a pre-created shared cPanel database with a prefixed name, remove or edit the `CREATE DATABASE` / `USE` lines at the top of `schema.sql` to match your cPanel database name.)*
3. Update `.env`:
   ```ini
   DB_ENABLED=true
   DB_HOST=localhost
   DB_PORT=3306
   DB_NAME=your_cpanel_dbname
   DB_USER=your_cpanel_dbuser
   DB_PASS=your_strong_password
   ```

---

## 3. Configuration & Contact Details Setup

1. Copy `.env.example` to `.env` inside the project root (`.htaccess` denies all direct HTTP requests to `.env`).
2. Update `APP_URL` to your exact HTTPS domain (`https://www.yourdomain.com`).
3. Fill in verified corporate contact values:
   - `GROUP_CONTACT_EMAIL`
   - `GROUP_CONTACT_PHONE`
   - `GROUP_WHATSAPP_NUMBER` (digits with country code, e.g. `91...`)
   - `GROUP_OFFICE_ADDRESS`
4. Optionally configure division-specific recipient mailboxes (`ENQUIRY_EMAIL_ELECTRONICS`, `ENQUIRY_EMAIL_EDUCATION`, `ENQUIRY_EMAIL_DEVELOPMENT`, `ENQUIRY_EMAIL_HOSPITALITY`). Any empty division recipient automatically falls back to `GROUP_CONTACT_EMAIL`.

---

## 4. SMTP Email Delivery Setup (cPanel Email or Workspace SMTP)

1. In cPanel **Email Accounts**, create or select your corporate mailbox (e.g. `enquiries@yourdomain.com`) and view **Connect Devices** for exact SMTP host & port.
2. Edit `.env`:
   ```ini
   SMTP_ENABLED=true
   SMTP_HOST=mail.yourdomain.com
   SMTP_PORT=465
   SMTP_ENCRYPTION=ssl
   SMTP_USERNAME=enquiries@yourdomain.com
   SMTP_PASSWORD=your_email_password
   SMTP_FROM_EMAIL=enquiries@yourdomain.com
   SMTP_FROM_NAME="Shree Saadhana Group"
   ```
   *(For port `587` STARTTLS, set `SMTP_PORT=587` and `SMTP_ENCRYPTION=tls`. Leave `SMTP_ALLOW_SELF_SIGNED=false` in production unless your shared host uses a mismatched mail-server hostname certificate.)*
3. Confirm outbound port 465/587 access is permitted by your hosting plan. If `SMTP_ENABLED=false` or credentials are incomplete, `api/enquiry.php` stays honest about unconfigured mail delivery rather than fabricating confirmation. If you want unsent fallback logging while configuring SMTP, set `ENQUIRY_LOG_UNSENT_LOCAL=true` and point `ENQUIRY_LOG_DIR` to an absolute path **outside** `public_html`.

---

## 5. Adding a 5th or 6th Business Division Later

Open `config/divisions.php` and append a new array entry keyed by the desired URL slug (e.g. `'renewable-energy'`). That single entry automatically adds the division to:
- The Header `OUR BUSINESSES` mega-menu and Mobile navigation overlay
- Homepage Section 03 scroll showcase chapters and jump rail
- Homepage Section 07 convergence panels
- Corporate & Contact enquiry routing categories
- `/sitemap.xml`
- Live URL routing at `/<slug>/` via `businesses/division.php` and `.htaccess`

---

## 6. Post-Deployment Verification Checklist

- [ ] Confirm HTTPS redirect and clean URLs (`/electronics-manufacturing/`, `/education/`, `/construction-development/`, `/hospitality/`).
- [ ] Verify `.env`, `/config/config.php`, `/database/schema.sql`, and `/uploads/` return `403 Forbidden` over HTTP.
- [ ] Verify `/non-existent-test-url` returns HTTP `404` with the corporate recovery page, and `/privacy.php` loads cleanly.
- [ ] Test the Opening Brand Intro on a fresh incognito session, test **Skip Intro**, reload to confirm session-skip works, and verify `prefers-reduced-motion` disables blocking animations.
- [ ] Submit a live test enquiry on `/contact.php` and verify both SMTP email inbox receipt and `enquiries` table row insertion in phpMyAdmin.
- [ ] Inspect `/sitemap.xml` and `/robots.txt`.

---

## 7. Backup Recommendations

- Schedule weekly **cPanel -> Backup Wizard** full home directory + MySQL backups (or automated JetBackup snapshots if provided by your host).
- Retain off-server encrypted backups of `.env`, `uploads/enquiry-logs/`, and `shree_saadhana_db` SQL dumps prior to adding new divisions or upgrading PHP versions.
