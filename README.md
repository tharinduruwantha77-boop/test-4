# Safe Future Foundation (Surakshitha Hetak) — New Editable Website

A modern, animated, trilingual (**English / සිංහල / தமிழ்**) and fully editable rebuild of **safefuturefoundation.com** using **HTML, CSS, JavaScript, and PHP** — containing all original text, contact info, bank details, team profiles, certifications, beneficiary stories, and **all 58 photos & videos** inside `assets/`.

## Key Features
- **Trilingual Translate Button (`EN` | `සිංහල` | `தமிழ்`)**: Instant full-site switching for headings, menus, team bios, specializations, projects, objectives, services, bank details, UI buttons, and beneficiary stories.
- **Editable Website (2 Ways!)**:
  1. **On-Page Live Edit Mode** — Click the floating **Edit Site** button in the bottom-right corner to edit any text inline (in the currently selected language), upload/replace/add/delete **photos & videos**, edit certificates, contact/bank details, and beneficiary cases.
  2. **PHP Admin Dashboard (`admin.php`)** — Password-protected CMS to upload real photo & video files into `uploads/`, edit EN/SI/TA translations side-by-side, manage beneficiaries, change password, backup JSON, or reset defaults.
- **Standalone HTML Support**: Double-click `index.html` (or `donation.html`) directly in any browser without a server — everything works offline (edits save to browser `localStorage`, and you can click **Export JSON** to save `site-data.json`).
- **Modern Media Gallery**: Toggle between the signature **Infinite Marquee Slider** (hover/drag/touch pause) and **Responsive Grid View**, filter by **All Media / Photos / Videos**, and open any photo or video in a full-screen **Lightbox**.
- **All Original Bugs Fixed**:
  - Certificates 5, 6, and 7 now open their own images instead of certificate 4.
  - Contact links match the visible contact info (`070 215 4129` and `sugathlaggoda@gmail.com`). You can change them anytime in **Edit Site → Contact & Bank**.

## Folder Structure
- `index.html` — Standalone main website HTML file
- `donation.html` — Standalone donation & beneficiaries page
- `index.php` / `donation.php` — PHP server versions synced with `data/site-data.json`
- `login.php` — Admin login page
- `admin.php` — Full PHP admin dashboard
- `api.php` — Secure JSON & file upload API (CSRF + MIME validation)
- `auth.php` — Session & password hash helper
- `css/style.css` — Modern emerald & gold theme with responsive layout & animations
- `js/app.js` — Translator, marquee/grid gallery, lightbox & live inline editor
- `js/default-data.js` — Embedded data fallback for `file://` preview
- `data/site-data.json` — Live site data & EN/SI/TA translations
- `data/default-data.json` — Factory default backup
- `assets/` — All 58 original photos and videos
- `uploads/` — New photos & videos uploaded through PHP Admin

## How to Run with PHP
1. Upload the entire `safe-future-website` folder to any PHP 8.x host (cPanel / LiteSpeed / Apache / XAMPP `htdocs/`).
2. Ensure `data/` and `uploads/` are writable (`chmod 755` or `775`).
3. Visit `index.php` for the website, `donation.php` for the donation page, and `login.php` for the admin dashboard.
4. **Default Admin Login**:
   - Username: `admin`
   - Password: `pipu123`
   - Note: The floating **Edit Site** button also prompts for `pipu123` when not logged in via `login.php`. You can change the admin password anytime under **Admin → Security & Backup**.

## Note on Original Site Contact Info
On the original website (`safefuturefoundation.com`), the visible contact text showed `070 215 4129` and `sugathlaggoda@gmail.com`, while the underlying HTML links pointed to `+94770736111` and `safefuture@gmail.com`. This rebuild defaults to the visible values (`070 215 4129` / `sugathlaggoda@gmail.com`), and you can update them anytime in the editor or `admin.php`.
