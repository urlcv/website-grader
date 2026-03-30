# Website Grader

> Part of the [URLCV](https://urlcv.com) free tools suite.

**Live tool:** `https://urlcv.com/tools/website-grader`

---

## What it does

Website Grader generates a high-signal, easy-to-scan website audit from a URL:

- Overall score out of 100 with a clear rating band (Excellent / Strong / Needs Work / Weak)
- Category score cards (Performance, SEO Basics, AI Visibility, Conversion, Trust & Security, Content Quality, Tracking & Data Readiness)
- Top issues (with severity, why it matters, and suggested fix)
- Biggest opportunities (framed as upside)
- A prioritised action plan (Quick wins / Medium effort / High impact)
- Optional lead-capture UI pattern (UI only in v1; no backend wiring)

---

## Technical details

- **Type:** Frontend-only (Alpine.js) — no server POST required
- **Mode:** `frontend`
- **View:** `website-grader::website-grader`
- **Namespace:** `URLCV\WebsiteGrader`
- **Service provider:** `URLCV\WebsiteGrader\Laravel\WebsiteGraderServiceProvider`

### Why v1 does not crawl the website

This v1 is intentionally frontend-first and avoids crawling/fetching HTML because browser cross-origin restrictions make “fetch any site” unreliable without a proxy.

Instead, it produces a **deterministic baseline** using:

- URL hygiene signals (HTTPS, query-string variants, deep paths, etc.)
- A deterministic “maturity” factor derived from a stable hash of the canonical URL (to avoid always penalising everything the same way)
- A structured output model (scores → issues → opportunities → action plan) designed to be extended later with real crawl/Lighthouse/search-console inputs

This makes the tool:

- instant and responsive
- consistent (same URL → same output)
- credible as a prioritisation report
- easy to evolve into a deeper analysis tool later

---

## Scoring model (v1)

### Categories and weights

Overall score is a weighted average of category scores (weights sum to 100):

- **Performance**: 18
- **SEO Basics**: 17
- **AI Visibility**: 18
- **Conversion**: 18
- **Trust & Security**: 10
- **Content Quality**: 12
- **Tracking & Data Readiness**: 7

### Deductions

Each category starts at 100 and receives deterministic deductions based on URL patterns and inferred signals.

Examples (non-exhaustive):

- **Trust** heavily penalises missing HTTPS
- **SEO** penalises query-string variants (canonical risk)
- **AI visibility** penalises ambiguity and deep paths (structure and extractability risk)
- **Conversion** penalises non-buyer-intent paths (e.g. careers) and low “maturity”

### Rating bands

- **Excellent**: 85–100
- **Strong**: 70–84
- **Needs Work**: 50–69
- **Weak**: 0–49

All logic lives in the Alpine component in:

- `resources/views/website-grader.blade.php`

---

## Installation (via the main URLCV app)

Local development uses a Composer **path repository**.

`composer.json` (main app):

```json
"repositories": [
  { "type": "path", "url": "packages/tool-website-grader" }
],
"require": {
  "urlcv/website-grader": "*"
}
```

Then:

```bash
composer update urlcv/website-grader
php artisan tools:sync
php artisan sitemap:generate
```

---

## Future extension ideas

This package is structured so deeper analysis can be added without redesigning the UX:

- Add a backend endpoint to fetch HTML through a safe proxy and extract:
  - title/meta description
  - heading structure
  - canonical tags / robots meta
  - schema presence
  - image alt coverage estimates
- Optionally integrate:
  - Lighthouse/PageSpeed Insights
  - Search Console data (if authenticated)
  - Weekly tracking + change history (lead-capture section becomes real)

