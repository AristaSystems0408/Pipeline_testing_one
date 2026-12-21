# Future Feeding — WordPress Theme Replica

A faithful **20-page WordPress theme** replicating [futurefeeding.com](https://www.futurefeeding.com/), including its typography (`gelica` & `sofia-pro`), `#fffcf4` cream palette, pastel organic blobs, animations & transitions, interactive Formula & Baby Food comparison tables, FAQ tabs, video modal, mobile drawer, and all 74 local media assets.

## Structure
- `wp-content/themes/future-feeding/` — Custom WordPress theme
  - `front-page.php`, `header.php`, `footer.php`, `page.php`, `search.php`, `404.php`
  - `inc/page-seeder.php` — Automatically creates all **20 pages** with parent hierarchy, assigned templates, static front page, and `/%postname%/` permalinks on theme activation
  - `inc/data-helpers.php` — Articles, experts, recalls, and JSON loaders
  - `page-templates/` — 19 dedicated page templates (completing all 20 pages)
  - `assets/css/` — `future-feeding.css` & `comparison.css`
  - `assets/js/` — `future-feeding.js` & `comparison.js`
  - `assets/data/` — `formula-comparison.json` (18 formulas), `baby-food-comparison.json` (11 baby foods), `legal.json`
  - `assets/images/` — 74 local images & SVGs

## 20 Pages Included
1. `/` (`front-page.php`) — Home
2. `/feeding-milestones/` — Feeding Milestones Hub
3. `/feeding-milestones/0-6-months/` — 0–6 Months
4. `/feeding-milestones/6-12-months/` — 6–12 Months
5. `/feeding-milestones/1-3-years/` — 1–3 Years
6. `/feeding-milestones/3-years/` — 3+ Years
7. `/formula-comparison/` — Formula Comparison (interactive)
8. `/formula-comparison/how-we-built-the-formula-comparison/` — How We Built This
9. `/formula-comparison/choosing-a-formula/` — Choosing a Formula
10. `/baby-food-comparison/` — Baby Food Comparison (interactive)
11. `/baby-food-comparison/how-we-built-the-baby-food-comparison/` — How We Built This
12. `/baby-food-comparison/choosing-baby-food/` — Choosing Baby Food
13. `/articles-and-guides/` — Articles & Guides Hub (live filters)
14. `/news-and-recalls/` — News & Recalls
15. `/our-expert-contributors/` — Our Expert Contributors Hub
16. `/our-expert-contributors/erin-moore/` — Erin Moore Profile
17. `/our-editorial-standards/` — Our Editorial Standards
18. `/our-transparency-policy/` — Our Transparency Policy
19. `/privacy-policy/` — Privacy Policy
20. `/terms/` — Terms of Use

## How to Run Locally in WordPress
1. Install **Local** (localwp.com), **XAMPP**, or **Laragon** and create a new WordPress site.
2. Copy `wp-content/themes/future-feeding` into your WordPress site's `wp-content/themes/` directory.
3. In **WP Admin → Appearance → Themes**, activate **Future Feeding**.
4. Theme activation automatically seeds all 20 pages, assigns their templates, sets the static homepage, and flushes permalinks.
