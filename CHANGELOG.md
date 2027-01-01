# Changelog

All notable changes to **Nexura AI Search Optimizer** will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [1.2.1] - 2027-01-01

### Fixed
- IndexNow texts in the dashboard and settings now name the search engines that take part in IndexNow.
- (Pro) The "Apply to Post & Re-Score" button no longer shows before a rewrite is ready.

### Changed
- (Pro) Clearer AI Agent texts about API key storage, model choice, and GEO scores.

### Added
- Video guide on the plugin page (`https://www.youtube.com/watch?v=Gi9wWtlEams`).

---

## [1.2.0] - 2026-12-16

### Security
- Password-protected, private, and draft content can no longer be read through `?format=markdown`, `.md` URLs, or `/llms-full.txt`.
- Users can no longer audit or export reports for posts they are not allowed to edit.

### Fixed
- Allowing an AI bot in `robots.txt` no longer re-opens `/wp-admin/` and other site-wide `Disallow` rules for that bot; rules are skipped when "Discourage search engines" is enabled.
- Resolved a fatal error when the free and Pro versions were installed at the same time.
- "Delete data on uninstall" no longer removes settings of other Nexura plugins.
- The Markdown `Link` HTTP header is now properly sent.
- Fixed duplicate `Product` schema alongside WooCommerce and placeholder SKU/price values.
- Requesting a bulk PDF report in the free version no longer causes an error.

### Changed
- `llms.txt` is now grouped by post type (Pages, Posts, Products) and respects `noindex` from Yoast SEO, Rank Math, SEOPress, and The SEO Framework.
- IndexNow is automatically skipped on staging, local, and non-public sites.
- `Article` schema now includes the featured image and site logo; `FAQPage` schema is only output when a page has two or more questions.
- The scan reminder now only appears on Nexura and content-list screens and can be dismissed permanently.
- Added a dashboard warning when a static `llms.txt` file (for example from another plugin) overrides Nexura's.
- Updated the AI model list for the Pro rewriter to current OpenAI, Claude, and Gemini models.
- Consolidated duplicate "Upgrade" menu items into one.
- Declared tested up to WordPress 7.2; CI now lints PHP 7.4 to 8.4.

---

## [1.1.0] - 2026-11-15

### Added
- `llmstxt.org` v2 HTTP `Link:` discovery headers (`rel="describedby"; type="text/plain"` and `rel="alternate"; type="text/markdown"`) and `.md` URL extension mirror (`/post-slug.md`).
- IndexNow Instant Indexing Protocol (`api.indexnow.org`) with automatic virtual key verification and instant pings for Bing, Microsoft Copilot, and ChatGPT Search.
- `[nexura_ai_summary]` shortcode and Post Editor Meta Box controls for top-of-post AI Key Takeaways (TL;DR) boxes, integrated into `/llms.txt`, `/llms-full.txt`, and `SpeakableSpecification` schema.
- Automatic `FAQPage`, `SpeakableSpecification`, Author E-E-A-T (`description`, `url`, `sameAs`), and external `citation` JSON-LD Schema extraction.
- 2026 Live User-Triggered AI Browsing Agent controls (`ChatGPT-User`, `Claude-User`, `Perplexity-User`) and extended search/training bot directives (`DuckAssistBot`, `Amazonbot`, `YouBot`, `Meta-ExternalAgent`).
- Human AI Referral Traffic Tracker in Pro Bot Analytics to measure real visitor clicks from ChatGPT, Perplexity, Claude, Gemini, Microsoft Copilot, and You.com.
- 2026 AI Models in Pro AI Agent (`gemini-2.5-flash`, `gemini-2.5-pro`, `gemini-2.0-flash`, `gpt-4.1`, `gpt-4.1-mini`, `claude-sonnet-4-20250514`, `claude-3-7-sonnet-latest`) with automatic migration for retired Gemini 1.5 models.
- AI Crawler, WAF & Physical `robots.txt` Health Check diagnostics card on the Dashboard.

### Changed
- Improved live synchronization of Gutenberg Block Editor and Classic TinyMCE Editor when applying 1-Click AI Rewrites from the Post Edit screen.
- Improved request-level static caching for excluded utility page lookups, eliminating N+1 database queries on admin list tables.

### Fixed
- Virtual `robots.txt` syntax compliance (`User-agent: *`), Bot Analytics hook priority on `/llms.txt` and `.md` endpoints, WooCommerce plugin load-order hook registration, and Editor/Author role capabilities for on-page GEO scans.

---

## [1.0.0] - 2026-11-15

### Added
- **Initial Public Release of Nexura AI Search Optimizer**.
- **Community-Standard `/llms.txt` & `/llms-full.txt` Generator**:
  - Dynamically generated using WordPress rewrite rules with zero physical file clutter.
  - Automatically aggregates key pages, posts, and documentation with token-efficient descriptions.
- **Clean Markdown Output Engine (`?format=markdown`)**:
  - Strips HTML navigation menus, sidebars, footers, scripts, and advertisements.
  - Returns lightweight, token-optimized Markdown that AI engines and search crawlers prefer.
- **Evidence-Based GEO Citation Audit Engine**:
  - Princeton research-backed audit factors (BLUF, statistical fact density, heading structure, E-E-A-T, citation authority).
  - On-page score (0–100) with actionable recommendations to maximize AI search citations.
- **Smart AI Bot & Crawler Permissions**:
  - Distinct management for AI search bots (`OAI-SearchBot`, `Claude-SearchBot`, `PerplexityBot`) vs model training scrapers (`GPTBot`, `ClaudeBot`, `Google-Extended`).
  - Native virtual `robots.txt` rules generation.
- **SEO Plugin Compatibility Mode**:
  - 100% zero-conflict integration with Yoast SEO, Rank Math, All in One SEO, SEOPress, and Schema Pro.
- **Single Post/Page Exclusions**:
  - Granular control to exclude sensitive or private pages from `/llms.txt` and AI search indexing.
- **Native WordPress Admin UI/UX**:
  - Clean, accessible admin design supporting all standard WordPress color palettes and Dark Mode.
