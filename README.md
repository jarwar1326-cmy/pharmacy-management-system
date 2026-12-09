# Our Pharmacy Software

Public marketing website for offline-ready pharmacy management and point-of-sale software for Pakistani pharmacies. The website presents medicine inventory, counter billing, customer credit (`Udhar`), and business reports through separate product screenshots.

GitHub repository: https://github.com/jarwar1326-cmy/pharmacy-management-system

## Public website in this folder

This folder contains the public marketing website for **Our Pharmacy Software**. It is built with PHP page templates, shared includes, local CSS/JavaScript, and product screenshots in `images/`. It does not contain the separate pharmacy application's login, database, or management screens; those screens are shown as screenshots only.

### Open locally

1. Copy `our_pharmacy_software/` into the XAMPP `htdocs/` folder and start Apache.
2. Visit `http://localhost/our_pharmacy_software/`.

The public pages do not require a database or external front-end packages.

### Public pages

| Page | File | Purpose |
| --- | --- | --- |
| Home | `index.php` | Product introduction, dashboard preview, key capabilities, and screenshots. |
| Features | `features.php` | Pharmacy workflows, feature summaries, and screenshots. |
| Solutions | `solutions.php` | Owner, POS, and inventory team workflows. |
| Pricing | `pricing.php` | Plan overview and a demo request path; contact for current pricing. |
| About | `about.php` | Product mission, operating principles, and screen previews. |
| Contact | `contact.php` | Demo inquiry form and contact information. The form currently displays a local confirmation; it does not send or store inquiries. |

### Website structure

- `includes/header.php` and `includes/footer.php` are shared by the public pages.
- `includes/screenshot_gallery.php` renders the wide screenshot-and-description sections.
- `assets/css/style.css` contains shared styles, sticky navigation, responsive breakpoints, color themes, and reveal animations.
- `assets/js/theme.js` handles the theme toggle, mobile navigation, and reduced-motion-aware scroll reveals.
- `images/` contains product screenshots used by the public pages. Keep the existing filenames (including spaces and `repots.png`) or update every reference when renaming an image.
- Screenshots published in this repository have been sanitized to remove personal account details and entered credentials.
- `skill.md` is the detailed, current design and implementation guide for this website.

### Keeping website documentation current

Whenever a public website page, shared component, visual style, interaction, or image is changed, update both this README and `skill.md` in the same change. Add a dated entry to the website change log below, and revise `skill.md` so it describes the implementation as it exists now. The root `AGENTS.md` records this as a required maintenance workflow for future coding sessions.

#### Website change log

- **2026-12-08:** Added the public-site guide, page map, local setup steps, and documentation upkeep policy. Current design details are recorded in `skill.md`.
- **2026-12-08:** Rebranded all public website text and shared site chrome as “Our Pharmacy Software.”
- **2026-12-08:** Refreshed shared typography, footer colors, card and image framing, button depth, and motion effects; animations respect reduced-motion preferences.
- **2026-12-08:** Restyled the shared navigation with a floating rounded sticky header, Trebuchet-based type, pill-shaped links, and a responsive dropdown menu.
- **2026-12-09:** Sanitized product screenshots to remove personal account details and entered credentials before public GitHub publication.
- **2026-12-09:** Published the complete public marketing website in the `pharmacy-management-system` GitHub repository.
- **2026-12-09:** Replaced the dashboard preview with the updated user-provided screenshot, anonymized the account identity, and refreshed image references to avoid stale browser caches.

> The remaining sections below describe the separate pharmacy application represented by the screenshots. Its backend and data files are not included in this public website folder.

## Features

- **Dashboard:** Sales and profit summaries, stock and expiry alerts, refill reminders, and inventory charts.
- **POS and sales:** Fast billing, multiple payment methods, partial payments and Udhar, receipts, returns, and refunds.
- **Inventory:** Medicine catalog, batch and expiry tracking, stock levels, and restocking.
- **Customers and suppliers:** Customer profiles, Udhar ledger, supplier balances, purchase receiving, and near-expiry returns.
- **Reports and backups:** Sales and profit reports, CSV exports, and database backup/restore.
- **Access control:** Admin, POS Manager, and Inventory Manager roles with server-side access checks.
- **Responsive interface:** Mobile-friendly pages and persistent light/dark themes. Frontend libraries and icons are bundled locally.

## Technology

- PHP 8+
- Apache (XAMPP supported)
- PDO SQLite (`pdo_sqlite`) and PHP `zip` extensions
- CSV files for persistent data, loaded into an in-memory SQLite/PDO database for each request

MySQL is **not** required at runtime. The optional `scripts/migrate_mysql_to_csv.php` script imports data from a legacy MySQL installation.

> The CSV storage uses a request-wide file lock and is intended for local or single-user deployments. It is not designed for high-concurrency or crash-atomic multi-table writes.

## Source application setup (separate application)

1. Copy the full pharmacy application into your XAMPP `htdocs` directory.
2. Enable `pdo_sqlite` and `zip` in the PHP configuration used by Apache, then restart Apache.
3. Give the web server write access to the `database/`, `data/`, and `uploads/` directories.
4. Optionally set `ZA_ADMIN_PASSWORD` in the Apache/PHP environment **before the first request**. On a fresh database, this creates the initial `admin` account. If it is unset, no default admin password is created.
5. Open `http://localhost/ZA-PharmaCare/login.php`.

The application initializes its CSV database on the first request. Set any secrets in the server environment; never commit them to the repository.

## Environment variables

| Variable | Purpose |
| --- | --- |
| `ZA_ADMIN_PASSWORD` | Optional password for creating the initial `admin` account on a fresh database. |
| `ZA_DEV_MASTER_KEY` | Optional developer master key for the security-lock screen. |
| `ZA_DEV_EMAIL` | Email address used for security-lock alerts. |
| `ZA_DEV_PHONE` | WhatsApp contact used by the security-lock screen. |
| `ZA_DEV_WEBHOOK_URL` | Optional webhook URL for security-lock notifications; supports the `{MSG}` placeholder. |

## Data and backups

Runtime records are stored in `database/*.csv`; generated Excel-compatible reports are stored in `data/`, and uploaded files are stored in `uploads/`. These local data files and uploads are excluded from Git. Use the Admin backup page to export or restore the CSV database.

## User roles

- **Admin:** Full application access and configuration.
- **POS Manager:** Dashboard and point-of-sale.
- **Inventory Manager:** Dashboard, inventory, and restocking.

## License

See the in-app Software License information and contact the project owner for deployment or redistribution terms.
