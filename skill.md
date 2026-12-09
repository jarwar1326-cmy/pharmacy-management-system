# Our Pharmacy Software — Website Design & Maintenance Guide

> **Purpose:** Persistent source of truth for the public website's visual design, pages, components, local image usage, responsive behavior, and interactions. Update this document together with `README.md` whenever the website changes.
>
> **Last updated:** 2026-12-09

Public website source: `https://github.com/jarwar1326-cmy/pharmacy-management-system`

## 1. Website scope

This folder contains the public marketing website for **Our Pharmacy Software** only. The app screenshots in `images/` are illustrative product previews; the app's sign-in, database, POS, inventory, and reporting backends are not implemented by these public pages.

Primary local URL: `http://localhost/our_pharmacy_software/`

### Page map

| Route | Responsibility | Main imagery |
| --- | --- | --- |
| `index.php` | Main marketing landing page, dashboard hero, product benefits, feature overview, and demo calls to action. | `images/dashboard.png`, `images/inventory.png`, `images/POS.png` |
| `features.php` | Detailed inventory, POS, customer, reporting, purchasing, alert, backup, access, and offline-readiness feature descriptions. | `images/inventory.png`, `images/POS.png`, `images/sales history.png`, `images/repots.png` |
| `solutions.php` | Workflows explained for owners, POS staff, and inventory staff. | Dashboard, POS, and inventory screenshots |
| `pricing.php` | Starter, Professional, and Enterprise plan overview. Pricing is presented as custom; direct visitors to contact for current pricing. | `images/repots.png`, `images/sales history.png` |
| `about.php` | Mission, product principles, and product interface overview. | Dashboard, settings, and POS screenshots |
| `contact.php` | Demo inquiry form, contact channels, and a preview of the demo topics. The form currently displays a local confirmation only; it is not connected to email or persistent storage. | Settings and reports screenshots |

## 2. Visual direction

- **Brand character:** Professional pharmacy software; approachable, trustworthy, clear, and colorful without reducing legibility.
- **Website name:** Use “Our Pharmacy Software” for the logo text, browser titles, page copy, alt text, and website footer. Do not use the former public-site name in visible website content.
- **Layout:** Spacious marketing sections with clear headings, short explanatory copy, rounded cards, and generous white space.
- **Primary palette:** Teal/green (`#087f69`, darker hover `#086653`), navy text (`#17213a`), white surfaces, soft mint backgrounds, and warm orange (`#ef7d35`) plus violet/blue accents.
- **Key CSS tokens:** `--primary`, `--primary-dark`, `--primary-soft`, `--orange`, `--text`, `--muted`, `--line`, `--surface`, `--background`, and `--navy` in `assets/css/style.css`.
- **Page color:** The home hero, inner page heroes, screenshot rows, feature icons, statistics, and CTA use restrained mint, orange, violet, and blue gradients/accents. Keep text contrast high.
- **Typography:** Local system font stacks prefer Inter/Aptos where installed, then Segoe UI, Tahoma, and Arial. The navigation uses Trebuchet MS with a friendly rounded character; headings use a display-oriented stack, large tight tracking, and readable 14–18px body text. No external font download is required.
- **Shapes and depth:** The sticky header is a floating, rounded panel with a soft shadow; its desktop links are pills and its mobile dropdown has a rounded edge. Other buttons and trust badges use pill shapes, cards use 10–24px radii, and buttons/product image frames/cards have visible soft-color outlines and layered shadows. The footer uses a deep navy-to-teal gradient with a slim multicolor accent and high-contrast links.
- **Dark mode:** Keep the warm charcoal/green-tinted dark surfaces and light text. Theme preference is stored in browser `localStorage` under `za-theme`.

## 3. Shared site components

- `includes/header.php`: Shared logo, rounded sticky page navigation, theme toggle, mobile menu, and Book a demo CTA. Set `$page` before including to highlight the current navigation item. Desktop links use a pill navigation group; the compact menu opens as a shadowed dropdown below the sticky header.
- `includes/footer.php`: Shared demo CTA, product/company/contact links, and copyright.
- `includes/screenshot_gallery.php`: Shared wide image-and-description rows. Before including, set `$galleryTitle`, `$galleryDescription`, and `$screenshots`.
- `assets/css/style.css`: Shared site, page, screenshot gallery, color mode, and responsive styles.
- `assets/js/theme.js`: Theme toggle, mobile menu, and scroll reveal behavior.

Screenshot entries have `src`, `alt`, `title`, and `description`; optionally add `points` for a concise feature list. Escape dynamic text in PHP output. Use descriptive alt text that explains what the screen shows.

## 4. Screenshot and product-preview design

- Use the supplied local screenshots; do not hotlink external product imagery.
- The home hero uses the anonymized `images/dashboard.png` screenshot as a large product preview beside the hero copy; account labels in published screenshots must not expose personal names.
- Every public page includes its own relevant screenshot gallery. Keep each screenshot large and place its explanation beside it on desktop, with the image first and text second. Alternate the image/text order for even rows.
- The gallery description should explain the screen's purpose. Add up to three short benefits using the optional `points` list.
- Keep screenshots in their original aspect ratio and inside a rounded, lightly tinted frame. On phones, stack the image above its explanation.
- Existing source files include names with spaces and a misspelled filename (`images/repots.png`). Preserve the exact path or update all PHP references if an asset is renamed.
- `images/login.png` is a screenshot asset, not a request to add a login form to the public site. Keep the public pages marketing-focused.
- Before publishing screenshots, remove any personal names, usernames, or entered credentials while preserving the original image filenames and layout.

## 5. Responsive behavior

- **Wide desktop:** Content container is approximately 1180px; hero uses a text-and-product-preview split; gallery screenshots use a wider image column and explanatory side panel.
- **At 1050px:** Simplify navigation and collapse multi-column layouts as needed.
- **At 760px:** Use a compact menu, stack hero and screenshot rows, simplify grids, and make forms single-column.
- **At 420px:** Tighten page gutters and typography; keep cards, images, and buttons within viewport width.
- Keep the translucent, shadowed header pinned to the top while scrolling; the mobile dropdown must remain attached below it.
- Keep the longer “Our Pharmacy Software” wordmark compact on narrow phones so it does not collide with the theme and menu controls.
- Check that pages do not introduce horizontal scrolling. The report preview's floating cards must stay inside the viewport on mobile.

## 6. Interactions and accessibility

- The color-mode button toggles the `html.dark-theme` class and preserves the selected theme.
- The shared header stays sticky during page scroll and displays a soft shadow; active navigation links use a filled pill state.
- The mobile menu communicates its state with `aria-expanded`.
- Scroll reveals use `IntersectionObserver`; elements animate into view once as they enter the viewport. The hero content also eases in on page load, while cards and buttons lift subtly on hover/focus.
- Respect `prefers-reduced-motion: reduce`: disable reveal movement and hero entrance animations and reduce transitions/animations.
- Keep visible keyboard focus, semantic headings, useful link text, and descriptive image alt text.
- Do not claim a working application feature, plan price, trial, customer count, or contact submission unless the implementation and product owner confirm it.

## 7. Content and implementation conventions

- Keep the public site unauthenticated; never turn the marketing page into the application's login screen unless explicitly requested.
- Describe only product capabilities supported by the actual application README or confirmed implementation.
- Be transparent that the current contact form does not deliver or persist submissions; do not present its local confirmation as a delivered inquiry.
- Keep PHP pages as simple templates and share common header, footer, and screenshot-gallery rendering through `includes/`.
- Use local assets. The public website pages should not need a database or external front-end package to render.
- Preserve existing screenshot filenames and relative links. Bump CSS/JS query versions in all pages when necessary to avoid stale browser caches.

## 8. Required documentation workflow

Before changing the website, read `README.md` and this file. For every website implementation change:

1. Update `README.md` in the same change with a dated entry in the **Website change log** and any affected page/setup/asset documentation.
2. Update this file in the same change so the page map, colors, screenshots, interactions, and responsive rules match the new implementation.
3. If a new public page or shared component is added, document its route and purpose here and in the README.
4. Validate PHP syntax with `C:\xampp\php\php.exe -l` for the changed PHP files. For visual or asset changes, open the affected local page and verify the image loads and the desktop/mobile layout remains usable.

Root `AGENTS.md` repeats this workflow as persistent repository guidance for future coding sessions.
