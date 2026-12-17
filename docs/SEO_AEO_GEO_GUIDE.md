# Omkar Industries — SEO, AEO & GEO Complete Guide & Prompts

This document explains how to implement **SEO** (Search Engine Optimization), **AEO** (Answer Engine Optimization — Google Featured Snippets & FAQs), and **GEO** (Generative Engine Optimization — ChatGPT, Perplexity, Gemini AI citations) in the **Omkar Industries** Laravel project, along with ready-to-use prompts and exact file locations.

---

## 1. Quick Overview: SEO vs AEO vs GEO

| Goal | What It Does | Where It Applies in This Project |
| :--- | :--- | :--- |
| **SEO** | Ranks pages on Google Search | Unique `<title>`, `<meta description>`, `canonical`, `og:*`, 1 `<h1>` per page, `sitemap.xml`, `robots.txt`, WebP images, `alt` tags, breadcrumbs |
| **AEO** | Gets direct answers in Google "People Also Ask" & voice search | 40–60 word direct answers ("What is it?"), structured FAQ blocks, `FAQPage` JSON-LD |
| **GEO** | Gets Omkar Industries cited accurately by ChatGPT / Gemini / Perplexity | Factual `Organization` + `LocalBusiness` + `Product` + `BlogPosting` JSON-LD, verifiable company facts (1977, Ahmedabad, countries served, certificates), no hype words |

---

## 2. Current Project Status (What Exists vs What to Add)

| Item | Current Status | Action Needed |
| :--- | :--- | :--- |
| **Compressed WebP images** | Done (`UploadedImageWebpConverter` + WebP on new uploads) | Run `/convert-images-webp` on live server |
| **Global layout `<title>` & `<meta description>`** | Basic (`resources/views/components/layouts/app.blade.php`) | Add `canonical`, Open Graph (`og:*`), Twitter tags, and per-page editable `meta_title` / `meta_description` |
| **Editable SEO fields** | Exists on `Product` and `Blog` | Add editable SEO fields for Home, About Us, Gallery, Career, Contact, Exhibition, Certificates, Industries |
| **`sitemap.xml` & `robots.txt`** | Missing | Add dynamic `/sitemap.xml` route in `routes/web.php` and `public/robots.txt` |
| **JSON-LD Schema** | Missing | Add `Organization` + `LocalBusiness`, `Product`, `BreadcrumbList`, `BlogPosting`, `FAQPage` |

---

## 3. Step-by-Step Implementation Prompts & How to Apply Each

### Step 1: Technical SEO (Code & Layout — No Design Changes)

**Where to apply:**
- `resources/views/components/layouts/app.blade.php` (head meta tags, canonical, Open Graph, global JSON-LD)
- `routes/web.php` (add dynamic `GET /sitemap.xml` route)
- `public/robots.txt` (allow crawling, block `/admin`, `/login`, `/convert-images-webp`, `/run-backup`, `/run-scheduler`, `/npm-install`, `/cron/*`, and point to `Sitemap: https://omkarind.com/sitemap.xml`)
- Frontend views (`resources/views/frontend/*.blade.php`) — verify single `<h1>`, descriptive `alt`, `loading="lazy"`, breadcrumbs

**Prompt to run in your coding agent:**
```text
Add technical SEO to this Laravel project without changing the visual design:
- Unique editable title (under 60 chars) and meta description (under 155 chars) per page in resources/views/components/layouts/app.blade.php and frontend views
- Ensure one H1 per page, add canonical tags (<link rel="canonical" href="{{ url()->current() }}">), and Open Graph tags (og:title, og:description, og:url, og:type, og:image, og:site_name)
- Add a dynamic GET /sitemap.xml route in routes/web.php (including static pages, active products, active industries, active blogs, active exhibitions) and create public/robots.txt
- Ensure descriptive alt text, loading="lazy", and WebP images across frontend views
- Verify breadcrumbs on inner pages
Give me a before/after table for every URL.
```

---

### Step 2: JSON-LD Structured Data (SEO + AEO + GEO)

**Where to apply:**
- **Site-wide** (`resources/views/components/layouts/app.blade.php`): `Organization` + `LocalBusiness`
- **Product pages** (`resources/views/frontend/product-details.blade.php`): `Product` + `BreadcrumbList` + `FAQPage` (if FAQs exist)
- **Blog detail pages** (`resources/views/frontend/blog-single-details.blade.php`): `BlogPosting` + `BreadcrumbList`
- **Other inner pages**: `BreadcrumbList`

**Prompt to run in your coding agent:**
```text
Add JSON-LD structured data to this Laravel project:
- Organization + LocalBusiness (site-wide in resources/views/components/layouts/app.blade.php)
- Product (in resources/views/frontend/product-details.blade.php)
- BreadcrumbList (on inner pages)
- BlogPosting (in resources/views/frontend/blog-single-details.blade.php)
Use only facts visible on the page. Do not invent prices, ratings, or reviews.
Address: Plot No.2, Durga Estate, Saijpur Bogha, Naroda Road, Ahmedabad.
Then tell me how to validate it.
```

**How to validate after adding:**
1. Open **Google Rich Results Test**: https://search.google.com/test/rich-results and test your live product/blog/home URLs.
2. Open **Schema.org Validator**: https://validator.schema.org/ and verify zero errors on `Organization`, `LocalBusiness`, `Product`, `BreadcrumbList`, and `BlogPosting`.

---

### Step 3: Product Page Content (AEO + GEO)

**How to apply:**
1. Copy your real machine specs from your brochure/datasheet.
2. Run the prompt below for each machine (e.g., *Vertical Band Saw*, *Horizontal Band Saw*, *Portable Saw Mill*).
3. Paste the generated content into **Admin Panel -> Products -> Edit** (description, specs table, applications, and FAQs).
4. Replace any `[NEEDED]` placeholders with real factory data before publishing.

**Prompt:**
```text
Write an English product page for [MACHINE NAME], made by Omkar Industries, Ahmedabad.
Real specs: [PASTE SPECS]
Include:
- A 40-60 word direct answer "What is it?"
- Who it is for
- Applications
- Specs table
- How to choose a model
- Installation and spare parts
- 6 FAQs
Use only the data I gave. Mark anything missing as [NEEDED].
```

---

### Step 4: 25 Buyer Questions for India & Africa (AEO + GEO)

**How to apply:**
1. Run this prompt for each flagship machine with real factory facts (motor HP, power phase, delivery days, export ports/countries, warranty, spare parts).
2. Add the best answers to **Admin Panel -> FAQs** and/or the product's FAQ section.

**Prompt:**
```text
List 25 questions Indian and African buyers ask before buying a [MACHINE NAME].
Group them: price, capacity, power, maintenance, delivery, export.
Answer each in 40-60 words, direct answer first.
Facts: [PASTE FACTS].
If a fact is missing, ask me instead of guessing.
```

---

### Step 5: About Us Page Rewrite (GEO / AI Assistants)

**How to apply:**
1. Gather real facts: founding year (1977), city (Ahmedabad, Gujarat, India), machines manufactured, countries exported to, ISO/CE/NSIC/other certificate numbers, and contact details.
2. Run the prompt below and update **Admin Panel -> Website Pages -> About Us** (or `resources/views/frontend/about-us.blade.php`).

**Prompt:**
```text
Rewrite our About page so people and AI assistants can state clearly who we are.
Open with one factual paragraph: name, what we make, city, founding year, countries served.
Then milestones, certifications, and contact details.
No unprovable words like "world leading".
Facts: [PASTE FACTS AND CERTIFICATE NUMBERS]
```

---

### Step 6: Comparison Blog Posts (SEO + AEO + GEO)

**How to apply:**
1. Run the prompt for high-intent buyer topics (e.g., *Horizontal vs Vertical Band Saw*, *How to Choose a Sawmill Machine for Hardwood in Africa*, *Band Saw Blade Maintenance Guide*).
2. Publish in **Admin Panel -> Blogs -> Create** with a short `meta_title` (< 60 chars), `meta_description` (< 155 chars), WebP featured image, and internal links to `/our-product/...`.

**Prompt:**
```text
Write an 800-1200 word blog: "[TITLE, e.g. Horizontal vs Vertical Band Saw]".
Include a short answer at the top, a comparison table, practical selection tips, FAQs, and links to our product pages.
Our real experience: [NOTES, PHOTOS, CASES].
```

---

## 4. Recommended Execution Order

1. **Technical SEO + JSON-LD (Steps 1 & 2)** — Ask your coding agent to implement Step 1 & Step 2 in the codebase first (no design changes).
2. **Validate Technical Setup** — Check `/sitemap.xml`, `/robots.txt`, Rich Results Test, and PageSpeed/Lighthouse.
3. **Update About Us (Step 5)** — Gives AI engines a clean, factual entity profile for Omkar Industries.
4. **Upgrade Product Pages + Buyer FAQs (Steps 3 & 4)** — Add "What is it?" direct answers, specs tables, and India/Africa buyer FAQs.
5. **Publish Comparison Blogs (Step 6)** — Publish 1–2 practical guides per month linking back to your product pages.
6. **Submit Sitemap** — Submit `https://omkarind.com/sitemap.xml` in **Google Search Console** and **Bing Webmaster Tools**.
