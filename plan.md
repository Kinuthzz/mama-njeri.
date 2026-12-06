# Mama Njeri's Kitchen — Build Plan

## Implementation approach and structure

Build a single-page, responsive restaurant site using plain HTML, CSS, and browser JavaScript, with a PHP reservation endpoint and a local MySQL schema for XAMPP. Keep the requested source languages in separate folders and keep image files local so the site remains portable in the public repository and when copied into `xampp/htdocs`. Serve the repository root through Apache/XAMPP, with a small root `index.php` entry point that forwards visitors to `html/index.html`. The page submits reservations asynchronously to the PHP endpoint; browser validation improves usability, while the server repeats all validation and inserts with prepared statements. Use session-backed CSRF protection, an empty honeypot, and environment/config defaults that work with a fresh local XAMPP installation. Include setup instructions and a sample environment file, but no production credentials.

Project structure: `html/` contains the one-page semantic document; `css/` contains responsive layout and visual design; `javascript/` contains navigation, gallery, and client-side form behavior; `php/` contains database access and reservation handling; `database/` contains the importable MySQL schema; `images/` contains local food and restaurant photographs with source notes. The root contains a redirect entry point, XAMPP setup documentation, Git ignore rules, and project planning/progress files.

## Design direction

With the referenced `index.html` unavailable in the workspace, the design starts from the restaurant identity and the requested Kenyan food focus rather than claiming a pixel-level match. Candidate styles: contemporary Nairobi fireside editorial, probability 0.07; minimalist white bistro, probability 0.03; vintage roadside café, probability 0.05. Choose **contemporary Nairobi fireside editorial**.

**Design Movement:** A warm contemporary Kenyan restaurant editorial with fireside hospitality and subtle East African textile references.

**Core Principles:** Make the food photography the emotional anchor; keep useful booking and visiting details effortless to find; balance generous editorial whitespace with tactile, handmade accents; preserve legibility at every viewport.

**Color Philosophy:** Deep forest green signals a grounded, leafy kitchen; toasted cream and pale oat evoke maize meal and warm paper; tomato-red and marigold accents add the lively warmth of the hearth. Use the ownable signature color **Mkaa Green** (`#17392F`) for the primary identity.

**Layout Paradigm:** A wide, asymmetric image-led hero with a narrow vertical story note; offset editorial blocks; a hand-set menu board; and a long, horizontal gallery rhythm that collapses into a simple mobile scroll.

**Signature Elements:** A compact circular sun-and-flame emblem beside the wordmark; fine kitenge-inspired dashes in section dividers; small pill-shaped menu labels in marigold.

**Interaction Philosophy:** Keep interactions calm and direct: a visible reservation call-to-action, a clearly operable mobile menu, and a concise inline reservation response without losing form context.

**Animation:** Use short opacity/translation transitions for menu and gallery details only; prefer reduced-motion settings when requested by the device; do not delay content or booking controls.

**Typography System:** Pair Georgia or a system serif for expressive headlines with a clean system sans-serif for body copy, controls, and detailed menus. Use measured line lengths, tabular numerals for prices, and strong section-heading contrast.

**Brand Essence:** An easygoing Nairobi table for flame-grilled favourites and generous everyday Kenyan cooking; **welcoming, generous, rooted**.

**Brand Voice:** Warm, specific, and unhurried. Headline example: “A little taste of home.” CTA example: “Save a place at the table.”

**Wordmark & Logo:** Use an original circular sun/flame monogram paired with a two-line typographic wordmark, not a third-party image or default icon font.

**Signature Brand Color:** Mkaa Green (`#17392F`).

## Project structure

- `index.php`: portable root entry point forwarding to the page under `html/`.
- `html/index.html`: accessible single-page content and booking form.
- `css/style.css`: responsive design system, layout, and motion preferences.
- `javascript/app.js`: mobile navigation, date constraints, validation, reservation submission, and gallery dialog.
- `php/config.php`, `php/database.php`, `php/reservations.php`: local connection settings, prepared database connection, and validation/insertion endpoint.
- `database/schema.sql`: creates the database and reservation table in MySQL/MariaDB.
- `images/`: downloaded, optimized site photos and a source/usage note.
- `README.md`, `.env.example`, `.gitignore`, `manus-routes.json`, `plan.md`, `TODO.md`: installation, repository hygiene, route declaration, and progress tracking.
