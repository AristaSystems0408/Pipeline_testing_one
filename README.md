# Future Feeding — WordPress Theme Replica

A clean, WordPress-only repository containing the **Future Feeding** custom theme (20 pages, templates, styles, scripts, comparison datasets, and 74 local images).

## Structure
- `wp-content/themes/future-feeding/` — Complete WordPress theme
  - `index.php`, `front-page.php`, `header.php`, `footer.php`, `page.php`, `search.php`, `404.php`, `functions.php`, `style.css`
  - `page-templates/` — 19 dedicated page templates (all 20 pages total)
  - `template-parts/` — Reusable article card & FAQ components
  - `inc/` — Auto page seeder (`page-seeder.php`) and data helpers (`data-helpers.php`)
  - `assets/` — CSS, JS, JSON comparison data, and 74 local images

## Setup for Colleagues (LocalWP / XAMPP / Laragon)
1. Clone this repository:
   ```bash
   git clone <repo-url>
   ```
2. Create a WordPress site using **Local** ([localwp.com](https://localwp.com/)), **XAMPP**, or **Laragon**.
3. Copy `wp-content/themes/future-feeding` into your WordPress site's `wp-content/themes/` folder.
4. In **WP Admin → Appearance → Themes**, activate **Future Feeding**.
   - Activating the theme automatically creates all **20 pages**, assigns templates, sets the homepage, and configures pretty URLs.

## Editing & Syncing Changes
```bash
git pull origin main
# make your edits inside wp-content/themes/future-feeding/
git add .
git commit -m "Describe your change"
git push origin main
```

## Security Notes
- Never commit `wp-config.php`, `.env`, database dumps (`*.sql`), or `wp-content/uploads/` (`.gitignore` already blocks them).
