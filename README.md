# Shree Saadhana Group of Companies — Official Corporate Website

Corporate web application for **Shree Saadhana Group of Companies**, unifying established electronics manufacturing operations (**Shree Saadhana Technology**, Hebbal Industrial Estate, Mysuru, est. 2015) with developing group expansion ventures across Education, Design & Land Development, and Hotels & Hospitality.

## Architecture & Tech Stack
- **Frontend**: Semantic HTML5, modular CSS3 (`tokens.css`, `base.css`, `sections.css`, `pages.css`), self-hosted `Manrope` & `DM Sans` fonts, GSAP + ScrollTrigger choreography, and authentic SVG Ribbon-S brand animations.
- **Backend**: PHP 8+, dependency-free SMTP TLS/SSL mailer (`includes/Mailer.php`), CSRF + rate-limit + honeypot enquiry endpoint (`api/enquiry.php`), optional MySQL PDO storage (`database/schema.sql`), and environment configuration (`.env.example`).
- **Extensible Divisions**: Adding a new division entry to `config/divisions.php` automatically populates navigation menus, homepage chapters, enquiry routing, `/sitemap.xml`, and clean division URLs via `businesses/division.php`.

## Deployment
See [`DEPLOYMENT.md`](DEPLOYMENT.md) for cPanel setup, `.env` configuration, SMTP setup, MySQL schema import, and verification checklist.
