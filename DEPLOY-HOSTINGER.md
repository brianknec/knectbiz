# Deploying knectbiz.com via Hostinger File Manager

Git deployment is currently disabled on your Hostinger plan. Use this 3-step upload whenever you deploy updates:

1. **Back up & open `public_html`:** Log in to Hostinger hPanel → **Files** → **File Manager** → open `public_html`. (Keep your existing backup safe before replacing files.)
2. **Upload the zip:** Drag and drop `knectbiz-public_html.zip` directly into `public_html`.
3. **Extract to `public_html`:** Right-click `knectbiz-public_html.zip` → **Extract** into `.` (the root of `public_html`), then delete the zip file and refresh `https://knectbiz.com` on your phone to verify.

## What's inside `knectbiz-public_html.zip`
- `index.html` & `styles.css` — Redesigned black & blue homepage (<400 words)
- `our-work/index.html` — Portfolio showcase (Wave Dancer Charters, Myrl's Country, Outdoor & Lure Shops)
- `checkup/index.html` — Free 14-Point Website Checkup page
- `fishing/index.html` — Niche silo page for Fishing Charters & Guides
- `hunting/index.html` — Niche silo page for Hunting Outfitters & Ranches
- `websites-for-roofers-and-contractors/index.html` — Niche silo page for Roofers, HVAC & Local Contractors
- `unsubscribe/index.html` — Plain unsubscribe page (200 OK)
- `assets/look-counter.js` & `api/track-look.php` — Lightweight, non-PII preview-page look counter (Rules 7.1–7.1.6)
