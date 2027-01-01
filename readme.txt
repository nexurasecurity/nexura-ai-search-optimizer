=== Nexura AI Search Optimizer – LLMs.txt, GEO Audit & AI Crawler Control ===
Contributors: nexurasecurity, freemius
Tags: llms.txt, ai seo, geo, ai search, chatgpt
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Generate llms.txt, serve clean Markdown to AI agents, control AI crawlers in robots.txt and audit posts so AI search can quote and cite them.

== Description ==

AI assistants such as ChatGPT Search, Perplexity, Claude and Google AI Overviews now answer many questions directly and link to the pages they quote. **Nexura AI Search Optimizer** helps your WordPress site become one of those cited sources, a practice called **Generative Engine Optimization (GEO)** or **AI SEO**.

It sets up the technical basics in about a minute and then shows you, post by post, what to improve.

**Watch the full video guide (6 minutes):**

https://www.youtube.com/watch?v=Gi9wWtlEams

**What it does, in the free version:**

* **llms.txt and llms-full.txt generator** – creates `/llms.txt` (a Markdown index of your best content, grouped into Pages, Posts and Products) and `/llms-full.txt` (full text) following the llmstxt.org format. Updates automatically when you publish.
* **Clean Markdown for AI agents** – every post is also available as lightweight Markdown at `?format=markdown` or `/your-post.md`, without menus, sidebars, scripts or ads. Discovery `<link>` tags and HTTP `Link` headers tell agents where to find it.
* **AI crawler control (robots.txt)** – allow AI *search* bots (OAI-SearchBot, Claude-SearchBot, PerplexityBot, Googlebot, Applebot) and live answer bots (ChatGPT-User, Claude-User, Perplexity-User) while optionally blocking AI *training* scrapers (GPTBot, ClaudeBot, Google-Extended, Applebot-Extended, Meta-ExternalAgent, Bytespider, CCBot). Allowed bots keep your existing site-wide rules, so nothing private is opened up.
* **GEO content audit** – scores each post out of 100 on the signals that make content easier for AI to quote: a direct answer up front, facts and figures, clear headings and lists, sources, structured data and filler words. Every score comes with plain-language fixes.
* **Batch scanning** – scan all unscanned posts, pages and products from the content lists, with a GEO score column right in the list table.
* **AI Fix prompt** – one click builds a ready-to-paste rewrite prompt for ChatGPT, Claude or Gemini based on that post's weak spots.
* **Key Takeaways (TL;DR) box** – add a short summary in the editor or with `[nexura_ai_summary]`. It is shown at the top of the post and used in llms.txt and structured data.
* **Structured data that plays nicely with SEO plugins** – adds Article, WebPage, FAQPage and BreadcrumbList JSON-LD only when no SEO plugin handles schema, so you never get duplicates.
* **IndexNow** – notifies Bing and Copilot instantly when you publish or update. Automatically skipped on staging and local sites.
* **Single-post PDF report** – a printable GEO audit report for any post.
* **Setup wizard** – a five-step wizard, or one click for recommended settings.

**Respects your choices:** password-protected posts, drafts, excluded pages, WooCommerce cart/checkout/account pages and posts set to *noindex* in Yoast SEO, Rank Math, SEOPress or The SEO Framework are never published to llms.txt, Markdown, schema or IndexNow.

= Works with Yoast SEO, Rank Math, AIOSEO and SEOPress =

Nexura is a companion to your SEO plugin, not a replacement. Your SEO plugin keeps handling titles, meta descriptions and XML sitemaps for Google; Nexura handles the AI side. It detects Yoast SEO, Rank Math, All in One SEO, SEOPress, The SEO Framework, Slim SEO and Schema Pro and does not output duplicate structured data or touch your meta tags.

= Nexura Pro =

The free version is fully functional with no limits on posts. [Nexura Pro](https://checkout.freemius.com/plugin/42525/plan/73995/) adds automation for busy sites and agencies:

* **1-click AI rewriter** using your own OpenAI, Anthropic Claude or Google Gemini API key (you pay the provider directly, no markup).
* **Scheduled weekly audits** with email alerts when content drops in score.
* **Site-wide results table** and **CSV / PDF export** for client reporting.
* **WooCommerce AI shopping data** – product specs, stock and price in llms.txt and Markdown.
* **AI bot and AI referral analytics** – see visits from AI crawlers and clicks from chatgpt.com, perplexity.ai, claude.ai, gemini.google.com and copilot.microsoft.com.
* **Priority email support.**

= External services =

This plugin connects to outside services only in these cases:

1. **Freemius** (licensing, opt-in and updates) – https://freemius.com/ – [Terms](https://freemius.com/terms/), [Privacy](https://freemius.com/privacy/). Site URL, WordPress and PHP version, plugin list and plugin version are sent **only if you opt in** or activate a Pro license. You can skip the opt-in and use every free feature.
2. **IndexNow** – `https://api.indexnow.org/indexnow` – [Terms](https://www.indexnow.org/terms). When IndexNow is enabled and a public post is published or updated, your host name, your IndexNow key and the post URL are sent. No visitor data is sent. Turn it off under *AI Search Optimizer > Advanced*.
3. **AI providers (Pro only, bring your own key)** – if you add an API key to the Pro AI rewriter, the post content you choose to rewrite is sent from your server directly to that provider: [OpenAI terms](https://openai.com/policies/terms-of-use/) / [privacy](https://openai.com/policies/privacy-policy/), [Anthropic terms](https://www.anthropic.com/legal/commercial-terms) / [privacy](https://www.anthropic.com/legal/privacy), [Google Gemini API terms](https://ai.google.dev/gemini-api/terms). Nothing passes through Nexura servers.

== Installation ==

1. Go to **Plugins > Add New**, search for **Nexura AI Search Optimizer**, then click **Install Now** and **Activate**.
2. Choose whether to opt in to Freemius usage data, or click **Skip**.
3. In the Setup Wizard, click **Activate Best-Practice Defaults & Finish**, or step through the five screens.
4. Visit `https://your-site.com/llms.txt` to see your AI index.
5. Open **Posts** and click **Scan Unscanned** to get a GEO score for every post.

== Frequently Asked Questions ==

= What is llms.txt? =

`/llms.txt` is a proposed standard (llmstxt.org): a plain Markdown file at the root of your site that lists your most useful pages with short descriptions, so AI tools can understand your site without parsing heavy HTML. `/llms-full.txt` contains the full text.

= Yoast SEO or AIOSEO already makes an llms.txt file. Do I need this? =

If another plugin writes a physical `llms.txt` file to your root folder, your web server serves that file first. Nexura's dashboard warns you when it finds one, so you can choose which generator to keep. Nexura adds more than the file itself: Markdown versions of every post, AI crawler rules, GEO audits, schema and IndexNow.

= Will it conflict with my SEO plugin? =

No. When Yoast SEO, Rank Math, AIOSEO, SEOPress, The SEO Framework, Slim SEO or Schema Pro is active, Nexura does not print its own JSON-LD and never changes titles, descriptions or sitemaps.

= What is the difference between OAI-SearchBot, ChatGPT-User and GPTBot? =

* `OAI-SearchBot` indexes pages for ChatGPT Search results, which link back to you.
* `ChatGPT-User` fetches a page when a person asks ChatGPT about it.
* `GPTBot` collects content for training future models.

You can allow the first two for visibility and block the third if you do not want your content used for training. Anthropic (Claude-SearchBot, Claude-User, ClaudeBot) and Perplexity follow the same pattern.

= Does it change my robots.txt file? =

It only adds rules to WordPress's virtual robots.txt through the standard `robots_txt` filter. It never writes files. If a physical `robots.txt` exists in your root folder, the dashboard tells you, because that file replaces the virtual one.

= Is the GEO score a guarantee of AI citations? =

No tool can guarantee that. The score checks signals that research on generative engines (for example the 2024 GEO paper by Aggarwal et al., Princeton and Georgia Tech) links to higher visibility: direct answers, statistics, citations, clear structure and structured data. Treat it as a checklist.

= Will it slow down my site? =

No. llms.txt is generated once and cached, Markdown is only built when an agent requests it, and nothing extra loads for normal visitors except two small `<link>` tags.

= Does it work with WooCommerce? =

Yes. Products are included in llms.txt and Markdown, and cart, checkout and account pages are excluded automatically. WooCommerce keeps printing its own product schema.

= Does it work with caching plugins and CDNs? =

Yes. Nexura clears its cache when you publish and sends standard `Cache-Control` headers. If you use Cloudflare's AI bot blocking, make sure the search bots you want are allowed there too.

= How do I upgrade to Pro? =

Go to **AI Search Optimizer > Upgrade** in your dashboard, or use the [checkout page](https://checkout.freemius.com/plugin/42525/plan/73995/).

== Screenshots ==

1. Dashboard with llms.txt, Markdown and robots.txt status, the AI crawler health check and a quick GEO audit.
2. GEO audit with the score breakdown and step-by-step fixes.
3. GEO score column and batch scanning in the Posts list.
4. AI crawler settings: allow AI search bots, block training scrapers.
5. llms.txt settings: post types, summary and limits.
6. Setup wizard with one-click recommended settings.

== Changelog ==

= 1.2.1 =
* Fixed: IndexNow texts in the dashboard and settings now name the search engines that take part in IndexNow.
* Fixed (Pro): the "Apply to Post & Re-Score" button no longer shows before a rewrite is ready.
* Improved (Pro): clearer AI Agent texts about API key storage, model choice and GEO scores.
* Added: video guide on the plugin page.

= 1.2.0 =
* Security: password-protected, private and draft content can no longer be read through `?format=markdown`, `.md` URLs or `/llms-full.txt`.
* Fixed: allowing an AI bot in robots.txt no longer re-opens `/wp-admin/` and other site-wide `Disallow` rules for that bot. Rules are skipped when "Discourage search engines" is on.
* Fixed: a fatal error when the free and Pro versions were installed at the same time.
* Fixed: "Delete data on uninstall" could also remove settings of other Nexura plugins.
* Fixed: the Markdown `Link` HTTP header was never sent.
* Fixed: duplicate Product schema next to WooCommerce, and placeholder SKU/price values.
* Fixed: users could audit or export reports for posts they are not allowed to edit.
* Fixed: requesting a bulk PDF report in the free version caused an error.
* Improved: llms.txt is grouped by post type and respects "noindex" from Yoast SEO, Rank Math, SEOPress and The SEO Framework.
* Improved: IndexNow is skipped on staging, local and non-public sites.
* Improved: Article schema now includes the featured image and site logo; FAQ schema only when a page has two or more questions.
* Improved: the scan reminder only appears on Nexura and content-list screens and can be dismissed for good.
* Improved: warns when a static llms.txt file (for example from another plugin) overrides Nexura's.
* Improved: AI model list for the Pro rewriter updated to current OpenAI, Claude and Gemini models.
* Improved: one "Upgrade" menu item instead of two.
* Compatibility: declared tested up to WordPress 7.2; CI now lints PHP 7.4 to 8.4.

= 1.1.0 =
* Added: llmstxt.org discovery headers and `.md` URLs.
* Added: IndexNow instant indexing.
* Added: `[nexura_ai_summary]` Key Takeaways box.
* Added: FAQPage, Speakable and author schema.
* Added: controls for live AI fetchers (ChatGPT-User, Claude-User, Perplexity-User) and more search/training bots.
* Added: AI crawler and robots.txt health check.

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.2.1 =
Small fixes: correct IndexNow information and a cleaner AI rewrite window in Pro.

= 1.2.0 =
Important privacy and robots.txt fixes: protected content is no longer exposed as Markdown, and allowing AI bots no longer opens /wp-admin/ to them. Update recommended.
