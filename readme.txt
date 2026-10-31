=== LLMs.txt Generator & AI Visibility by aiready.tools ===
Contributors: aireadytools
Tags: llms.txt, ai visibility, woocommerce, generative engine optimization, chatgpt
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 8.0
Stable tag: 1.8.6
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

llms.txt with real product data, prices and stock – plus an AI Visibility Score, live AI mention check and GEO audit. Free, no account.

== Description ==

**Most llms.txt plugins – and now your SEO plugin too – write a list of links. AI assistants cannot recommend a shop from a list of links.**

This plugin writes what ChatGPT, Claude and Perplexity actually need to recommend you: your products with **real prices, availability, brand and SKU** straight from WooCommerce, your categories, and the pages that answer customer questions. It then measures whether it worked.

= What you get that a link list cannot give you =

* **Product data, not URLs** – prices, stock status, brands, SKUs and short descriptions in llms.txt and llms-full.txt. Free mode already includes product names, prices, categories and stock.
* **AI Visibility Score (0–100)** – five measured sub-scores: Schema.org coverage, llms.txt health, AI crawler access in robots.txt, noindex compliance, content quality (Pro). Every check shows the measured value, not just a traffic light.
* **Does any AI mention you?** – the connected platform asks ChatGPT, Claude and Perplexity one real industry question *without your brand name in it* and shows whether you are named and who is named instead (free, once a day, on aiready.tools).
* **GEO audit of your whole site** – 8 analysis modules on aiready.tools with a prioritised action plan and ready-to-paste snippets; the plugin links straight to it.
* **Drill-down & intent routing (Pro)** – your top products in depth and 26 customer question types mapped to the right pages.
* **Weekly monitoring (Pro Business)** – asks the AI engines every week and e-mails you only when something changes.

**Honest about results:** nobody can guarantee that an AI will cite you. The plugin makes you readable and measurable; whether mentions follow depends on your content and your market. That is why everything above is **free to try for 30 days** – no payment details, ends by itself, the same key continues in any plan afterwards.

**Free for every WordPress site:** generation, serving at `/llms.txt` and `/llms-full.txt` via rewrite rules (no physical file), auto-regeneration via WP-Cron, noindex detection (Yoast, Rank Math, SEOPress, AIOSEO), robots.txt respect, REST webhook for CI/CD, German and English UI. No account, and in free mode no data leaves your server.

= Free features =

* Generates llms.txt from WordPress pages, posts, and WooCommerce products with prices and stock status
* Serves `/llms.txt` and `/llms-full.txt` via WordPress rewrite rules — no physical file needed
* Auto-regenerates when posts or products are saved
* Custom Markdown sections appended to output
* Works with any WordPress theme
* SEO plugin noindex detection (Yoast, Rank Math, SEOPress, AIOSEO) — noindexed pages excluded automatically
* URL exclusion list with wildcard support
* Optional respect for robots.txt Disallow rules
* Full German (de_DE) and English translation support

= Pro features (via llmstxtgenerator.de API) =

The Pro mode offloads generation to a dedicated crawling API. This enables features that require full-page analysis beyond what WordPress data alone provides:

* **Product Drill-Down:** Price, brand, availability and SKU of your top-selling products, taken straight from WooCommerce (since 1.8.1) — so your llms.txt states your real prices
* **Intent Routing:** 26 customer question types (price, comparison, availability, installation, warranty…) mapped to the correct pages on your site
* **Categories and brands:** Product categories, brands, calculators and guides as separate sections
* **Crawl of your other pages:** Home page, blog, FAQ and legal pages are crawled and described in llms.txt and llms-full.txt
* **Priority email support**

= Pro tiers — pick the right size =

* **Pro Solo — €4.90/month** · up to 500 URLs per generation · 10 domains/month · ideal for small WordPress sites and single shops
* **Pro Business — €9.90/month** · up to 2,000 URLs · unlimited domains · automatic cron updates · weekly AI mention monitoring (1 domain, 10 questions) · ideal for established shops
* **Agency — €19.90/month** · up to 10,000 URLs · REST API access · monitoring for 3 domains · white-label PDF reports · ideal for agencies managing multiple client sites

GEO audits on aiready.tools are **unlimited in every paid plan** (fair use) and free once per domain and day without an account.

**Try before you buy:** a free 30-day trial unlocks Pro Business – in the plugin, in the web generator and on aiready.tools – with no payment details. It ends automatically; the same key then continues in any plan. Start it at [llmstxtgenerator.de/en/trial/](https://llmstxtgenerator.de/en/trial/) (German: [/test/](https://llmstxtgenerator.de/test/)).

The plugin auto-detects which tier your licence key belongs to and displays the active tier and URL limit in the admin sidebar after key verification.

Get your Pro key at [llmstxtgenerator.de/pro/](https://llmstxtgenerator.de/pro/)

= AI Visibility Score (overview card, since 1.4.0) =

* **Lighthouse-style 0-100 score** with 5 weighted sub-scores
* **Schema.org Coverage** (30%) — checks Product schema on WooCommerce products
* **llms.txt Health** (25%) — file exists, has sections, fresh, has llms-full.txt
* **AI Crawler Access** (15%) — robots.txt allows GPTBot, ClaudeBot, PerplexityBot etc.
* **Content Quality** (15%, Pro) — title length, meta-description, H1, alt-tags, OG-tags
* **noindex Compliance** (15%) — Yoast/RankMath/AIOSEO noindex pages excluded from llms.txt
* **Smart Recommendations** — top 3 actionable fixes with one-click buttons

= AI Visibility Score Detail Page (NEW in 1.5.0) =

A dedicated drill-down page accessible via **LLMs.txt → AI Visibility Score**:

* **Schema.org drill-down** — table of every sampled product with @type / price / offers status, plus direct edit links for products with missing markup
* **llms.txt diagnostic grid** — every health check (exists, hasTitle, hasSections, hasEnoughPages, fresh, hasFullVersion) with raw values and tooltip explanations
* **Crawler matrix** — six AI bots (GPTBot, ClaudeBot, PerplexityBot, Google-Extended, Bytespider, CCBot) with allow/block status, plus an auto-generated robots.txt snippet for the blocked ones, with one-click copy
* **Content Quality breakdown (Pro)** — 10/25/50 sample pages (Solo / Business / Agency) × 5 checks each (title length, meta description, H1, alt-tag ratio, Open-Graph tags) — every cell shows the precise value, not just pass/fail
* **noindex conflicts** — every page flagged noindex by Yoast / Rank Math / AIOSEO / SEOPress / WooCommerce, with source badge and a flag whether the page still appears in your llms.txt
* **30-day score history (Pro)** — SVG sparkline of your visibility score with daily snapshots, 7-day delta, and tier-coloured data points
* **Export** — JSON dump of the full audit, or a ZIP archive containing five separate CSVs (one per sub-score) for sharing with clients, agencies, or your reporting pipeline
* **Re-Crawl now (Pro)** — force a fresh Pro-API crawl with a 30-minute cooldown
* **Clickable sub-score bars** on the main page jump directly to the matching drill-down section

= What is llms.txt? =

llms.txt is an open standard (llmstxt.org) — a structured Markdown file in your site root that tells AI systems who you are, what you offer, and where to find your key content. Early adopters gain a significant advantage as AI assistants increasingly cite structured sources over unstructured web pages.

= WooCommerce support =

When WooCommerce is active, the plugin automatically includes your product catalog with names, prices, categories, stock status, and short descriptions. WooCommerce system pages (cart, checkout, my account) are automatically excluded.

= Privacy =

In free mode, no data leaves your server. In Pro mode, the plugin transmits your public website URL, your licence key and (since 1.8.0) the selected products with name, price, availability, brand, SKU and short description — only information your shop already shows publicly. No revenue or sales figures, no customer data and no personal data of your visitors are transmitted. See "External services" below for details.

== External services ==

In **free mode**, this plugin operates entirely on your own server. No data is sent to any external service.

In **Pro mode**, this plugin connects to the llmstxtgenerator.de API to generate an AI-optimised llms.txt file for your site, and (since 1.5.0) to fetch detailed Content Quality data for the AI Visibility Score detail page.

* **What the service does:** Crawls your public website and generates a structured llms.txt and llms-full.txt with product drill-down, intent routing, categories and brands. For the score detail page, it crawls 10–50 sample pages (depending on your tier) to score titles, meta-descriptions, H1, alt-tags and OG-tags per page.
* **What data is sent:** Your public website URL and your Pro licence key. Since 1.8.0 also the ranked list of the selected product URLs, and since 1.8.1 for each selected product its name, price, currency, availability, brand, SKU and short description — data your shop already displays publicly. Revenue and sales figures, customer data and personal data of your visitors are never transmitted.
* **When data is sent:** Only in Pro mode: when you verify your licence key, click "Generate Now" or "Re-Crawl now"; when the AI Visibility Score is computed (cached for six hours); and, if automatic updates are enabled, when a regeneration runs after content changes (bundled, at least two hours apart), during the nightly run between 01:00 and 04:00 site time and after a change of the site address.
* **Service provider:** llmstxtgenerator.de, operated by André Hülsmann, Steinstr. 13, D-37242 Bad Sooden-Allendorf, Germany.
* **Terms of service:** https://llmstxtgenerator.de/agb/
* **Privacy policy:** https://llmstxtgenerator.de/datenschutz/

== Installation ==

1. Upload the `aiready-llms-txt-generator` folder to `/wp-content/plugins/`
2. Activate the plugin through **Plugins > Installed Plugins** in WordPress
3. Click **LLMs.txt** in the admin sidebar
4. Click **⚡ Generate Now** — your `/llms.txt` is live immediately
5. Optional: switch to **Pro** mode and enter your licence key (Solo, Business or Agency) for enhanced output

= Minimum requirements =

* WordPress 6.0 or higher
* PHP 8.0 or higher

== Frequently Asked Questions ==

= Does this slow down my website? =

No. The llms.txt file is served via a lightweight rewrite rule and cached for one hour. Regeneration runs asynchronously via WP-Cron after content changes, not during the page load.

= Does it work without WooCommerce? =

Yes — it works with any WordPress site and includes pages and blog posts. WooCommerce product data is automatically included when WooCommerce is detected.

= What is the difference between llms.txt and llms-full.txt? =

`llms.txt` is a concise summary optimised for most AI assistants. `llms-full.txt` contains extended descriptions and is intended for AI crawlers that fetch additional context. Both files are generated and served automatically.

= How does the AI Visibility Score detail page work? =

The detail page (added in 1.5.0) is a separate sub-menu under LLMs.txt. The main settings page keeps the score as a compact card; the detail page lets you drill down into each sub-score individually — every product, every check, every blocked crawler is visible with the underlying value, not just a percentage. Re-Crawl on demand (Pro), export the audit as JSON or as a ZIP of five CSVs, and watch the 30-day history sparkline build up automatically (snapshots are recorded with every score computation, every 6 hours).

= Which Pro tier do I need? =

It depends on your site size:

* **Pro Solo (€4.90/month)** — small WordPress sites and single shops up to 500 URLs. Includes drill-down, intent routing and 10 domains/month.
* **Pro Business (€9.90/month)** — established shops with up to 2,000 URLs. Adds unlimited domains, automatic cron updates and weekly AI mention monitoring for one domain.
* **Agency (€19.90/month)** — large operations or agencies managing multiple client sites. Up to 10,000 URLs, REST API access, monitoring for 3 domains, white-label PDF.

Audits on aiready.tools are unlimited in all paid plans (fair use).

The plugin accepts all three key types and automatically detects which tier you bought.

= Can I try Pro before buying? =

Yes. The free 30-day trial gives you a Pro Business key with no payment details and no subscription – it simply ends after 30 days. Enter the key in the plugin like any Pro key; the sidebar shows the end date. To continue afterwards, pick a plan on llmstxtgenerator.de – the same key is unlocked again, nothing has to be set up twice.

= How do I see which tier my key belongs to? =

After clicking "Verify" with your Pro key, the admin sidebar shows your active tier (Pro Solo / Pro Business / Agency) and the URL limit per generation. The information comes directly from the licensing API.

= Is the plugin GDPR-compliant? =

Yes. In free mode, no data leaves your server. In Pro mode, only your public website URL, your licence key and publicly visible product data (name, price, availability, brand, SKU, short description) are sent to the llmstxtgenerator.de API — never revenue figures or customer data. The plugin stores no personal data.

= How do I trigger regeneration from an external system? =

Enable a webhook secret in Settings > Advanced. Then POST to `/wp-json/llmstxt/v1/regenerate` with the header `X-LLMSTXT-Key: your-secret`.

= What happens when I deactivate or delete the plugin? =

Deactivating removes the rewrite rules and stops scheduled regeneration. Deleting the plugin additionally removes all stored options and generated files from your server.

== Screenshots ==

1. Plugin-Dashboard — der llms.txt-Generator als zentrale Hero-Karte ganz oben (Dateistatus, Jetzt-generieren, Vorschau), darunter der KI-Sichtbarkeitsscore als ergänzende Übersicht; rechts die Tier-Erkennung (Pro Business) mit aktiven Features / Plugin dashboard — the llms.txt generator as the hero card at the top (file status, generate now, preview), with the AI Visibility Score as a complementary overview below; tier detection (Pro Business) with active features on the right
2. Einstellungen — einzubeziehende Inhalte (Seiten, Posts, WooCommerce-Produkte), benutzerdefinierte Markdown-Sektionen, Auto-Regenerate, Webhook-Secret und URL-Exclusions mit Wildcard-Support / Settings — included content (pages, posts, WooCommerce products), custom Markdown sections, auto-regenerate, webhook secret, and URL exclusions with wildcard support
3. AI Visibility Score Übersichtskarte — Lighthouse-artiger Halbkreis-Dial 0–100 mit fünf klickbaren Sub-Score-Bars (Schema.org Coverage, llms.txt Health, AI Crawler Access, Content Quality Pro, noindex Compliance) und den Top-3-Empfehlungen / AI Visibility Score overview card — Lighthouse-style half-circle dial 0–100 with five clickable sub-score bars (Schema.org Coverage, llms.txt Health, AI Crawler Access, Content Quality Pro, noindex Compliance) and the top three recommendations
4. AI Visibility Score Detail-Seite (NEU in 1.5.0) — Header mit größerem Dial, Tier-Label und Action-Buttons (Export JSON, Export CSV als ZIP, Re-Crawl Pro), darunter alle fünf Drilldown-Sektionen mit Tabellen, Check-Grids und Snippet-Box / AI Visibility Score detail page (NEW in 1.5.0) — header with larger dial, tier label and action buttons (Export JSON, Export CSV ZIP, Re-Crawl Pro), followed by all five drilldown sections with tables, check grids and snippet box
5. Content-Qualität-Drilldown (Pro) — pro Stichproben-Seite werden Titel-Länge, Meta-Description, H1, Alt-Tag-Quote und Open-Graph-Tags einzeln bewertet (10/25/50 Seiten je nach Tier) / Content quality drilldown (Pro) — per sampled page, title length, meta description, H1, alt-tag ratio and Open Graph tags are scored individually (10/25/50 pages by tier)
6. Score-History-Sparkline (Pro) — SVG-Diagramm der letzten 30 Tage mit täglichen Snapshots, tier-farbcodierten Datenpunkten und Delta zur Vorwoche / Score history sparkline (Pro) — SVG chart of the last 30 days with daily snapshots, tier-coloured data points and delta vs. previous week

== Changelog ==

= 1.8.6 =
* **New name and description.** The plugin is now "LLMs.txt Generator & AI Visibility by aiready.tools" (same slug, nothing to reinstall). The description now says plainly what sets it apart from link-list generators: real product data, a measured score, the live AI mention check and the GEO audit – and that nobody can guarantee AI citations.
* **Five hard-coded English messages are now translatable** (loading/retry/network messages in the score pages, usage-data error) and translated into German, plus three previously missing key-error strings. Checked the whole UI for English text on German installs.
* **Audit limits removed from the texts:** audits on aiready.tools are unlimited in all paid plans (fair use).
* **Free 30-day trial.** The sidebar in Free mode now offers the trial (Pro Business, no payment details, ends automatically) next to the Pro plans. The trial is started on llmstxtgenerator.de; the key works in the plugin like any Pro key.
* **Trial keys are recognised.** With a trial key the Pro card shows "30-day trial active – Pro Business", the end date and a link to continue with the same key. Key verification now stores the licence end date.
* German translation for the new texts included. No change to generation, crawling or the data sent.

= 1.8.5 =
* **Accurate Pro feature list.** The plugin page and this readme no longer promise competitor comparison tables and five file formats. In Pro mode the plugin requests llms.txt and llms-full.txt; comparison tables and the other formats belong to the web generator on llmstxtgenerator.de. The list now names what Pro mode delivers: product data, intent routing, categories and brands, and the crawl of your other pages.
* **"External services" completed.** Since 1.8.0/1.8.1 Pro mode also sends the ranked product URLs and the public product data (name, price, availability, brand, SKU, short description). The readme now lists this data and every occasion on which it is sent, including automatic and nightly runs and the Pro score check. What is sent has not changed.
* German translation for the changed texts included.

= 1.8.4 =
* **Clean product descriptions.** List items and paragraphs from WooCommerce short descriptions were glued together ("…weightBifacial: …"). They are now separated, in Pro and Free mode, and in page and post excerpts as well.
* **SEO descriptions with a percent sign are used.** A Yoast, Rank Math or SEOPress description such as "20 % more runtime" was discarded because of the "%" and the raw short description was sent instead. Only real template variables (`%%excerpt%%`, `%title%`) are skipped now; Yoast templates are resolved where Yoast is active.

= 1.8.3 =
* **German translation on sites set to "Deutsch (Sie)".** The plugin ships its German texts in the formal form, but loaded them only for `de_DE`. Sites using `de_DE_formal` (and `de_AT`) fell back to the incomplete language pack and showed all newer texts in English. Both now use the bundled translation.
* After "Generate now" only the first status line is updated; the Product Drill-Down and automatic-update lines keep their content.

= 1.8.2 =
* **Automatic updates are bundled and quota-aware.** Previously every save started its own regeneration – and WooCommerce saves the product with every order to lower the stock, so a busy shop could use up the daily Pro quota by midday and keep an outdated file until midnight. Now changes mark the file as outdated and one regeneration runs 10 minutes after the last change (at the latest 60 minutes after the first one). In Pro mode automatic runs are at least 2 hours apart.
* **Only changes that are visible in llms.txt count:** name, price, sale dates, stock status, descriptions, visibility, categories, SKU and attributes. A stock quantity changing from 12 to 11 no longer triggers a run; a product selling out does.
* **Nightly run** at a fixed time between 01:00 and 04:00 (spread per site) picks up shifts in the revenue ranking from new orders.
* **Status on the plugin page:** last automatic run with reason, errors if any, and the next scheduled run.
* Readme: removed two duplicated changelog entries (1.6.3, 1.6.4).
= 1.8.1 =
* **Pro mode: product data comes straight from WooCommerce.** The plugin now sends name, price, availability, brand, SKU and short description of the selected products — only what your shop already shows publicly, never revenue or sales figures. The generator no longer has to crawl product pages, so on slow shops the time limit is left for your other pages. In 1.8.0 slow shops could end up with products only and no home page, blog, FAQ or legal pages.
* **The home page is always fetched first**, so the file title and description never depend on the crawl budget.
* **Honest partial-result notice.** The old text said the remaining pages would follow on the next run — there is no such follow-up run. The notice now says what happened and that products are always complete.
* **German interface texts are complete again.** WordPress only used the language pack from translate.wordpress.org, so texts added since 1.7.3 appeared in English. The plugin now loads its bundled translations; the German texts consistently use the formal "Sie".
= 1.8.0 =
* **Products are now ranked by net revenue instead of units sold.** Until now the product list followed WooCommerce "popularity" (units sold), so metre goods and small parts pushed the real best sellers out of llms.txt — 5,000 metres of cable counted as 5,000 sales. The plugin now uses the net revenue from WooCommerce Analytics for the last 3, 6, 12 or 24 months (default 12). Cancelled, failed and refunded orders do not count. If the analytics tables hold no data for the period, units sold × current price is used as an estimate; the settings page shows which source was used.
* **New filters:** only products in stock (default on), minimum price incl. tax (default off), exclude product categories. Accessory-like categories are suggested but never excluded automatically. Products hidden from the catalogue are always left out. New products never win a tie against proven sellers.
* **Separate limits** for llms.txt and llms-full.txt (default 50 / 30).
* **Pro mode:** the plugin sends the ranked list of product URLs to the generator — no revenue figures leave your site. The server crawls exactly these products first, so the list no longer depends on the crawl budget or sitemap order.
* **New developer filters** `llmstxt_product_query_args` and `llmstxt_product_list`.
= 1.7.4 =
* **Fix: icons on the plugin screens showed as broken images** on some sites. WordPress replaces emoji with images from s.w.org on Windows; where that external request is blocked (privacy or consent plugins, CSP, offline admin), the icons broke. The plugin screens now let the browser draw them natively — no external request. Other admin screens are unchanged.

= 1.7.3 =
* **Domain check before writing (Pro mode).** Before the llms.txt is saved, the plugin checks that its links belong to this site. If the "Source" line or at least half of all links point to another domain (typical after moving from a staging to a live domain), the file is not written and an error notice explains what to do.
* **Automatic regeneration after a domain move.** Changing the site address in Settings → General triggers a new generation. Moves done via WP-CLI, migration plugins or a database import are detected as well (checked at most every 6 hours, so a failing run never uses up the API quota).
* **`llmstxt_content` now also runs in Pro mode.** Previously the filter only applied to the free generator; Pro files were written unfiltered. Existing snippets that post-process the files can now use the filter directly.
* **New action `llmstxt_after_write`** ( `$filename`, `$content`, `$mode` ) for your own checks, logs or cache purges.
* Server side (no update needed for these): product titles now come from the product name without a site-name suffix, HTML entities are decoded, duplicate URLs are removed and sitemap URLs of other domains are ignored.
= 1.7.2 =
- **One-time review request in the plugin admin.** Seven days after your first successful generation, a single dismissible notice on the plugin's own pages asks for an honest review on WordPress.org – with "Maybe later" (asks again after 30 days) and "Already rated / don't ask again" (never again). It is never shown on other admin screens and never blocks anything. The plugin now remembers the date of the first generation and a generation counter; both options are removed on uninstall.
- German translation for the new strings included.

= 1.7.1 =
- Product Drill-Down badge in the admin is now an HTML/CSS chip instead of a scaled SVG image – readable at every size (the 1.7.0 image rendered too small). No functional changes.

= 1.7.0 =
- **Product Drill-Down now delivered in Pro mode.** The Pro crawler reads the Product structured data (JSON-LD from WooCommerce, Yoast, Rank Math) of every product page and writes price, brand, availability, rating and SKU into `llms.txt` (`Title (URL): 19.90 EUR · Brand · InStock – description`) and `llms-full.txt` (**Product / Price / Availability / Brand / Rating / Model** block) – the same format the web generator uses. Previously the Pro output contained only title, description and schema type.
- The admin page shows the result of the last Pro generation: "X of Y products written with price, brand and availability", plus a notice when the server delivered a partial result because your site answered slowly.
- API timeout raised from 60 to 90 seconds (the server guarantees a reply within ~50 s, delivering a partial file instead of a timeout).
- New Product Drill-Down badge (DE/EN) in the plugin UI.

= 1.6.4 =
- **WordPress 7.1 compatibility verified — "Tested up to" bumped from 7.0 to 7.1.** The plugin was run through a full test cycle on a fresh WordPress 7.1 install (PHP 8.3, WooCommerce 11.0, `WP_DEBUG` on): activation and rewrite rules, `/llms.txt` and `/llms-full.txt` delivery, both admin pages, every AJAX endpoint (generate, preview, key verification, score refresh, score details, re-crawl gate, notice dismiss), the JSON/CSV score export, the REST regeneration webhook, WooCommerce product output with prices/SKU/stock, and the WP-Cron auto-regeneration — zero PHP notices, zero JavaScript console errors. Plugin Check reports 0 errors.
- No functional code changes. Safe upgrade.

= 1.6.3 =
- **New: optional review request.** A friendly, one-time admin notice invites engaged site owners to leave a WordPress.org review. It appears only on the plugin's own admin pages, only to administrators, and only after 14 days of use. Fully dismissible and never shown again once dismissed — in line with the WordPress.org plugin guidelines. Three new translatable strings were added (German included; de_DE.mo recompiled).
- No functional changes to generation, scoring, or the API. Safe upgrade.

= 1.6.2 =
* **i18n fix — mixed-language main page corrected.** 27 strings on the plugin's main page had no German translation and therefore showed up in English on German installs, producing a mixed German/English UI. Now translated: the Pro sidebar tier labels ("Pro Business aktiv", "Unbegrenzte Domains", "URL-Limit: %s pro Generierung", "REST-API-Zugang"), the entire URL-exclusions section, the SEO-plugin noindex-detection notice, the score-card strings ("Wichtigste Empfehlung", "alle anzeigen", "Score aktualisieren", "Prüfen Sie Ihren Score erneut…"), the tier-overview rows, and the llms.txt URL descriptions. de_DE.po grew from 222 to 249 entries, de_DE.mo recompiled.
* No functional code changes — translation-only release. Safe upgrade.

= 1.6.1 =
* **WordPress.org discovery optimisation.** Reworked the plugin tags to the five terms that actually drive llms.txt-related searches (`llms.txt, chatgpt, ai, schema, woocommerce`) and rewrote the short description to lead with the two strongest hooks — the AI Visibility Score and "free for any WP site" — within the 150-character limit. No code or behaviour change; this only affects how the plugin is found and presented in the directory.
* **Refreshed screenshots — generator first.** Screenshot 1 now leads with the llms.txt generator (File Status + Generate Now as a hero card at the top) instead of the AI Visibility Score; the score follows below as a complementary overview, matching the actual v1.5.3+ admin layout. The settings screenshot now shows a masked licence key, and the captions were corrected (the former "Schema drilldown" caption now correctly describes the Content Quality drilldown).
* No functional code changes. Safe upgrade.

= 1.6.0 =
* **Minor version bump – WordPress 7.0 compatibility verified.** WordPress 7.0 has been released today (May 20, 2026, introducing the AI foundation across the platform). The plugin was live-tested on a real WP 7.0 install at authortools.de: Plugin Main Page, Score Detail Page (incl. cache-miss loading screen), AJAX endpoints, REST API and frontend `/llms.txt` and `/llms-full.txt` outputs all work without regressions. `Tested up to` is now honestly bumped from 6.9 to 7.0 in both the plugin header and readme.txt.
* **i18n: JavaScript step messages now translatable.** The 6 loading-screen step messages cycled through by score-detail.js ("Checking Schema.org markup on sample products…", "Reading llms.txt and llms-full.txt…", "Probing AI crawler access (GPTBot, Claude, Perplexity)…", "Auditing content quality (Pro)…", "Compiling noindex compliance report…", "Almost done…") used to be hardcoded English strings in the JS file. v1.6.0 routes them through `wp_localize_script`: 6 new `__()` calls in `llmstxtAdmin.strings.loadingSteps`, the JS falls back gracefully to English if the localized array is missing. German translations added in de_DE.po (222 entries, was 216), de_DE.mo recompiled.
* **Combined effect:** German WordPress users now see the entire loading screen – titles, body text, AND the cycling step messages – in German. Other locale translators can pick up de_DE.po as a template to translate the 6 new strings into their language.
* No other functional changes. Safe upgrade.

= 1.5.9 =
* **i18n: German translation for the loading screen.** The v1.5.5 Loading-Screen on the "AI Visibility Score" detail page was rendered in English even on German WordPress installs because the new strings ("Computing AI Visibility Score…", "Analyzing your Schema.org markup…", "Starting…", "The page will reload automatically…" etc.) had never been added to the de_DE.po file. v1.5.9 closes that gap — 5 new strings translated, de_DE.mo recompiled (216 entries). German users now see the loading screen fully localized.
* The 6 step messages cycled through by JavaScript ("Checking Schema.org markup on sample products…", "Reading llms.txt…", "Probing AI crawler access (GPTBot, Claude, Perplexity)…" etc.) are still English — they are JS-hardcoded and need a wp_localize_script refactor planned for v1.6.0.
* No functional code changes.

= 1.5.8 =
* **Plugin Check residual cleanup:** Fixes the final 7 errors that remained after v1.5.7 — 6× MissingTranslatorsComment (the translators-comments now sit INSIDE printf() directly before the translation function, not on the line before printf), 1× mismatched_tested_up_to_header (the plugin-file header still said 7.0 while readme.txt already said 6.9), and CRLF/LF line-ending normalization in two admin files.
* **Plugin Check verdict:** 19 → 0 ERRORS, 177 → ~5 WARNINGS (remaining warnings are False-Positives or accepted by design).
* No functional code changes.

= 1.5.7 =
* **Compatibility correction:** Reverted "Tested up to" from 7.0 back to 6.9. The 7.0 bump in v1.5.4 was a premature version assumption – WordPress 7.0 has not been released yet (current stable is 6.9.4). The plugin works correctly against 6.9.x; the false 7.0 declaration is corrected to comply with the WordPress.org plugin directory rules.
* No functional code changes from v1.5.6.

= 1.5.6 =
* **Code Quality:** Cleaned up all 19 errors reported by the official WordPress.org Plugin Check tool. The plugin now passes the WP.org review without ERRORS in Allgemein, Plugin-Repository, Security, Performance and Accessibility categories.
* **i18n:** Added "translators:" comments above all 8 `__()`/`esc_html__()`/`_n()` calls that contain `%d`/`%s`/`%1\$d` placeholders, so translators understand what each placeholder means.
* **Security:** All 7 output-escape gaps in the score detail templates fixed. Numeric `%d`-printf arguments are now properly `(int)` cast and the sub-score-link `href` attribute is wrapped in `esc_url()`.
* **Filesystem:** `@unlink()` replaced with WordPress' `wp_delete_file()` for the score-export ZIP. The unavoidable `readfile()` and `fopen('php://temp')` calls (no WP_Filesystem equivalent for streaming downloads or in-memory PHP streams) are now annotated with phpcs:ignore + justification.
* No user-visible behaviour change. Safe upgrade from v1.5.5.

= 1.5.5 =
* **UX fix:** Clicking "AI Visibility Score" in the sub-menu no longer shows a blank page for many seconds. When the details cache is empty (first visit or after 15-min TTL expiry), the page now renders a clear loading screen with a circular spinner, animated progress bar and rotating status messages ("Checking Schema.org markup on sample products…", "Reading llms.txt…", etc.). The detail data is fetched asynchronously and the page reloads automatically when ready. Previously the page render blocked synchronously for up to 60 seconds during the first compute (10 local HTTP probes for Schema sampling + 1 Pro API crawl) with no visual feedback, making the plugin look broken.
* No backend or API changes — pure UX improvement around the existing detail-page render flow.

= 1.5.4 =
* **Compatibility:** Tested with WordPress 7.0 (released May 20, 2026) including the new "Modern" admin theme. No code changes required ‒ all custom admin UI (AI Visibility Score card, Score Detail page, settings panels) continues to work correctly in the new theme.
* No functional changes from 1.5.3.

= 1.5.3 =
* **UX:** Score-refresh button in the AI Visibility Score card header is now a clearly labelled secondary button ("Refresh") instead of a tiny icon — the loading state (spinner + "Refreshing…" label) is much easier to see.
* **UX:** Added a second score-refresh control at the bottom of the main column, so users can re-check the score after editing settings without scrolling back up.
* **UX:** The "Your llms.txt URLs" sidebar card now labels each file clearly (📄 llms.txt — compact overview · 📑 llms-full.txt — full page listing) with one-line descriptions, and the full URL path is no longer truncated by an ellipsis cut.
* **UX:** Generator card (File Status + Generate Now button) moved to the TOP of the main column as a prominent hero card — the plugin's primary purpose is llms.txt generation, so it now leads the UI. The AI Visibility Score card moves below it, complementary rather than dominant. Score-card recommendation list reduced from 3 to 1 with a "see all" link to the detail page, keeping the card itself compact.
* No backend or API changes — purely UI/UX refinements based on user feedback.

= 1.5.2 =
* **Critical bugfix:** Generate failed with "Pro or Agency licence required" even after a valid Pro key was successfully verified. Root cause: `sanitize_settings()` was wiping the verified-tier metadata (`pro_tier`, `pro_max_urls`, `pro_verified_at`, `pro_email_mask`) on every `update_option()` call from `ajax_save_key` because it read these fields from the OLD database state (pre-update). The plugin then submitted the stale, empty key on Generate. Fix: accept `pro_*` values from `\` first (the freshly-set ajax values), fall back to `\` only when `\` is missing them (normal Settings-form save without hidden pro_* fields).
* Tier-whitelist in `ajax_save_key` now includes `business` — the license API returns `business` for Pro Business plans, which was previously silently downgraded to `pro` causing UI label mismatches.
* `in_array(..., 'mode')` check now uses strict comparison (third argument `true`) to defend against PHP 7 loose-comparison quirks where `0 == 'free'` could evaluate truthy.
* API client surfaces the actual server-provided error message on HTTP 401 (e.g., "Key not found", "Missing X-LLMSTXT-Key header") instead of a generic "Invalid key" message, making misconfigurations much faster to diagnose.

= 1.5.1 =
* **UX-Fix — AI Visibility Score now top of main column**: Score card moved from bottom of main column (below Settings form) to the very top, directly under the plugin header. The feature was hard to find — users had to scroll past File Status, Settings, Content selection, Custom Sections, Advanced, URL Exclusions and Save Settings before the score appeared. It is now the first thing visible.
* **Fix — stale "Last error" banner removed**: A red "Last error: ..." notice could persist at the top of the page from stale `llmstxt_last_error` option values left behind by earlier versions, even when the licence was valid and no error had occurred. The option is now cleaned up on every page render and no longer displayed.
* Internal: `\$last_err` variable kept in template scope for backward compatibility but is now always empty (the plugin never sets the underlying option).

= 1.5.0 =
* **NEW: AI Visibility Score detail page** — dedicated sub-menu under LLMs.txt → AI Visibility Score with full drill-down for every sub-score
* **NEW: Schema.org product table** — every sampled product listed with @type / price / offers status and direct WordPress edit links for products with missing markup
* **NEW: llms.txt diagnostic grid** — six health checks visualised individually (exists, hasTitle, hasSections, hasEnoughPages, fresh, hasFullVersion) with tooltip explanations
* **NEW: Crawler matrix with snippet generator** — six AI bots listed with allow/block status; for blocked bots, a copy-paste-ready robots.txt snippet is generated automatically
* **NEW: Content Quality breakdown (Pro)** — 10/25/50 sample pages by tier (Solo/Business/Agency) × 5 per-page checks (title length, meta description, H1, alt-tag ratio, Open-Graph tags); each cell shows the actual value, not just pass/fail
* **NEW: noindex conflicts table** — every noindex-flagged page (Yoast, Rank Math, AIOSEO, SEOPress, WooCommerce) listed with source badge and a flag whether it currently appears in llms.txt
* **NEW: 30-day score history sparkline (Pro)** — SVG chart with daily snapshots, tier-coloured data points, and delta vs. 7 days ago
* **NEW: Export JSON / Export CSV (ZIP)** — full audit downloadable as a single JSON file or as a ZIP archive containing five separate CSVs, one per sub-score
* **NEW: Re-Crawl now button (Pro)** — force a fresh Pro-API crawl with a 30-minute cooldown to prevent abuse
* **NEW: Clickable sub-score bars on the main card** — jump from the overview directly to the matching drilldown section via auto-scroll and focus highlight
* Improved: Score history is now recorded automatically for all users (Free and Pro). Free users do not see the chart but their data is preserved if they upgrade later.
* Improved: Detail-page cache TTL is shorter than the main card (15 min vs. 6 h) so debugging remains responsive.
* Internal: New backend API endpoint `visibility-score-details.php` for Pro Content Quality crawls.
* Internal: 25+ new translation strings added to `de_DE.po` (full DE coverage of detail page).

= 1.4.8 =
* Updated screenshots to reflect v1.4.7+ UI: Pro Business active dashboard, settings panel with custom sections and URL exclusions, and the new AI Visibility Score introduced in 1.4.0.
* Removed outdated WooCommerce-section and tier-comparison screenshots — both are now covered by the main dashboard view.
* Removed orphaned screenshot-5 reference that had no corresponding image file.

= 1.4.7 =
* Layout fix: AI Visibility Score card moved to END of main column (after generator settings) — llms.txt generator is the primary feature, score is supplementary.
= 1.4.6 =
* **Spec-conform main card restored**: AI Visibility Score is back as the main card above the file status section, exactly as designed in the v1.4.0 spec — SVG half-circle dial on the left, five sub-score bars on the right (Schema.org Coverage 30%, llms.txt Health 25%, AI Crawler Access 15%, Content Quality 15% Pro, noindex Compliance 15%), and the top three recommendations below as boxes with action buttons (Read guide / Re-generate now / Show snippet).
* Card sized to ~380–420px so file status, generator form and the llms.txt / llms-full.txt URL list stay visible in the same 1200×800 viewport without scrolling.
* The minimal sidebar widget from 1.4.5 is removed — the sidebar contains only the Pro card, "Your llms.txt URLs", and Documentation again.

= 1.4.5 =
* **Plugin focus restored**: AI Visibility Score is no longer the dominant element on the plugin page. The Visibility Score card has been moved out of the main content area into the right sidebar (where the Pro card, "Your llms.txt URLs", and Documentation cards live), as a small widget showing the score, tier, top recommendation, and a "Learn more" link.
* The plugin page now opens with the file status (llms.txt is live / size / modified / pages count), generator form, and llms.txt / llms-full.txt URL list immediately visible — exactly as in versions before 1.4.0.
* Sub-score bars and detail breakdown were removed from the sidebar widget — they belong on a dedicated detail page (planned for 1.5.x).

= 1.4.4 =
* **Spec-conform layout**: Visibility Score card now matches the original spec — half-circle dial on the left, five sub-score bars on the right, and the top three recommendations as one-line items below. Card height kept compact (around 320px) so the file status, generator form, llms.txt and llms-full.txt sections stay visible above the fold without scrolling.
* Removed the v1.4.3 "Show details" toggle — full content is shown immediately, in a smaller and tighter format. Sub-score bars are 6px high, recommendation rows are single-line with truncation.

= 1.4.3 =
* **UX rebuild**: AI Visibility Score card now opens in a compact single-row view (score, tier, recommendation count, refresh, "Show details"). The full sub-scores and recommendations only appear after the user clicks "Show details". This puts the file status, generator form, llms.txt and llms-full.txt sections back at the top of the screen where users expect them.
* Score card detail view restyled: thinner sub-score bars, smaller recommendation rows, footer condensed to a single line.

= 1.4.2 =
* **Layout fix**: AI Visibility Score card was rendered inside the page header flex container, which pushed file status, generator form and llms.txt sections below the visible area. The card is now a standalone section between header and main layout — all existing plugin features (llms.txt status, generator, Pro key, WooCommerce integration) are visible again.
* **AJAX fix**: Re-generate / Generate-now buttons in the Visibility Score recommendations returned "Network error". The button JS sent the security nonce under the wrong parameter name (_nonce instead of nonce), causing WordPress to reject the request with 403. Aligned the Visibility Score JS and the refresh-score handler with the plugin nonce convention.

= 1.4.1 =
* **Hotfix**: Fixed PHP fatal error on the AI Visibility Score card. The template called a helper function before its conditional declaration, causing a critical-error notice on first render. The helper now uses the existing static class method.

= 1.4.0 =
* **NEW**: AI Visibility Score — Lighthouse-style 0-100 score with 5 sub-scores (Schema.org Coverage, llms.txt Health, AI Crawler Access, Content Quality, noindex Compliance)
* **NEW**: Smart Recommendations — top 3 actionable fixes with one-click action buttons (re-generate, copy robots.txt snippet, etc.)
* **NEW**: Multi-SEO-plugin noindex detection — recognises Yoast, RankMath, AIOSEO and excludes flagged pages from llms.txt
* **NEW**: WooCommerce Schema.org sampling — checks up to 10 products for valid Product schema with price
* **NEW**: Pro mode calls llmstxtgenerator.de API for full Content Quality crawl (10 sample pages: titles, meta, H1, alt-tags, OG-tags)
* Improved: Score is cached for 6 hours; manual refresh button bypasses cache
* Improved: Free mode delivers a real local score (no paywall) — re-distributes Pro-only weight across other sub-scores

= 1.3.0 =
* Added: Three Pro tiers (Solo €4.90, Business €9.90, Agency €19.90 per month) — plugin auto-detects which tier your licence belongs to
* Added: Tier-aware admin sidebar — shows active tier name (Pro Solo / Pro Business / Agency) and URL limit per generation after key verification
* Added: New options stored after Pro key verification (`pro_plan`, `pro_tier`, `pro_max_urls`, `pro_email_mask`, `pro_verified_at`) so the dashboard can render tier-specific UI without re-querying the API
* Added: Tier overview card in upsell sidebar — visualises Solo/Business/Agency at a glance with prices and URL limits
* Changed: Upgrade-CTA price updated from "from €7.90/mo" to "from €4.90/mo" (Solo entry tier)
* Changed: Pro mode label clarifies that Solo, Business or Agency keys are all accepted
* Improved: Existing customers with previous Pro/Agency keys (€7.90 / €29) continue to work unchanged — backward compatibility preserved at the licensing API
* Internal: New localized strings (`tierSolo`, `tierBusiness`, `tierAgency`, `urlLimit`, `saving`) added to `wp_localize_script` for translators

= 1.2.7 =
* Added: noindex detection — pages/posts marked noindex in Yoast SEO, Rank Math, SEOPress, or All in One SEO are automatically excluded from llms.txt
* Added: URL exclusion list — manually exclude specific URLs or path patterns (supports wildcards, e.g. /shop/*)
* Added: robots.txt Disallow respect — optionally exclude all paths blocked by robots.txt Disallow rules for User-agent: *
* Fixed: Pro licence key is now automatically saved and settings reloaded after successful key verification — no separate "Save Settings" click required
* Fixed: Plugin URLs corrected to non-www canonical (llmstxtgenerator.de/agb/ and llmstxtgenerator.de/datenschutz/)

= 1.2.5 =
* Fixed: German umlauts and all non-ASCII characters now display correctly — Apache serves text/plain as ISO-8859-1 by default; plugin now inserts a FilesMatch rule into .htaccess on activation and on every generate to declare UTF-8 charset for llms.txt and llms-full.txt
* Fixed: .htaccess rule is removed cleanly on plugin deactivation and uninstall

= 1.2.4 =
* Fixed: Plugin now always writes physical llms.txt and llms-full.txt to the WordPress site root so AI crawlers and external checkers (e.g. llmstxtgenerator.de) can access them directly — independent of rewrite rules or caching plugins
* Fixed: Uninstall now also removes root copies of llms.txt and llms-full.txt

= 1.2.3 =
* Fixed: Middle dot (·) used by SEO plugins as tagline separator no longer appears in output
* Fixed: Robust fallback in title cleaning: uses both regex and explicit str_replace to handle all separator variants (–, —, |, -)
* Fixed: Page and post titles stripped of SEO-plugin-appended site-name suffix
* Fixed: HTML entities in WooCommerce prices and descriptions decoded correctly
* Fixed: /llms-full.txt now cached in free mode
* Fixed: Free mode reports error when uploads directory not writable
* Fixed: Pro mode API URL corrected (www → non-www) to prevent POST redirect stripping auth headers
* Fixed: Key verification correctly rejects invalid keys

= 1.2.0 =
* Added: External services documentation in readme (llmstxtgenerator.de API)
* Removed: "Write physical file to site root" option — llms.txt is served dynamically via rewrite rules; no ABSPATH writes required

= 1.1.0 =
* Fixed: Pro mode "Generate Now" now uses correct API endpoint and response format
* Added: Full German (de_DE) translation for all UI strings, including JavaScript labels
* Added: `uninstall.php` for clean removal of all plugin data
* Changed: File I/O now uses WP_Filesystem API instead of direct PHP functions
* Changed: Replaced deprecated `get_page_by_title()` with `get_posts()` equivalent
* Changed: Minimum PHP version raised to 8.0 to reflect actual code requirements
* Improved: All JavaScript labels are now served via `wp_localize_script` — fully translatable
* Improved: Plugin header updated with all recommended fields

= 1.0.0 =
* Initial release
* Free standalone mode for WordPress + WooCommerce
* Pro API mode with product drill-down
* Auto-regeneration on content changes
* Custom Markdown sections support
* REST API webhook endpoint for external triggers

== Upgrade Notice ==

= 1.8.6 =
New name and description, free 30-day trial card, trial keys recognised with end date, five hard-coded English messages now translated. No change to generation or the data sent. Safe upgrade.

= 1.8.5 =
Corrected Pro feature list and a complete description of the data sent in Pro mode. No functional changes. Safe upgrade.

= 1.8.4 =
Cleaner product descriptions in llms.txt: no more glued list items, and SEO descriptions containing "%" are used. Safe upgrade.

= 1.8.3 =
Complete German texts on sites using "Deutsch (Sie)" and Austrian German. Safe upgrade.

= 1.8.2 =
Automatic updates are bundled (one run after a burst of changes, at most every 2 hours in Pro mode) plus a nightly run – no more used-up daily quota from orders. Recommended for all shops.

= 1.8.1 =
Fixes missing pages on slow shops in Pro mode (products no longer need to be crawled), corrects the partial-result notice and restores complete German texts. Recommended for everyone on 1.8.0.

= 1.8.0 =
Products ranked by net revenue instead of units sold, with in-stock, minimum price and category filters. Recommended for all WooCommerce shops.

= 1.7.4 =
Fixes broken icons on the plugin screens when images from s.w.org are blocked. Safe upgrade.

= 1.7.3 =
Domain check before writing, automatic regeneration after a domain move, `llmstxt_content` filter now also in Pro mode. Recommended for everyone.

= 1.7.2 =
Adds a single, dismissible review request on the plugin pages (7 days after first generation). No functional changes – safe upgrade.

= 1.6.4 =
WordPress 7.1 compatibility verified; "Tested up to" bumped to 7.1. No functional changes — safe upgrade.

= 1.6.3 =
New: a polite, one-time, fully dismissible review request on the plugin's own admin pages (admins only, after 14 days of use). No functional changes. Safe upgrade.

= 1.6.2 =
i18n fix: the main plugin page is now fully German on German installs (27 previously-English strings translated). No functional changes — safe upgrade.

= 1.6.1 =
Directory discovery tune-up and refreshed, generator-first screenshots. No functional changes — safe upgrade.

= 1.5.5 =
UX fix for the AI Visibility Score detail page: clear loading indicator with progress bar and status messages instead of a blank page during first computation. Safe upgrade ‒ no API or settings changes.

= 1.5.4 =
WordPress 7.0 compatibility tested. No functional changes from 1.5.3 ‒ safe upgrade.

= 1.5.3 =
* **UX:** Score-refresh button in the AI Visibility Score card header is now a clearly labelled secondary button ("Refresh") instead of a tiny icon — the loading state (spinner + "Refreshing…" label) is much easier to see.
* **UX:** Added a second score-refresh control at the bottom of the main column, so users can re-check the score after editing settings without scrolling back up.
* **UX:** The "Your llms.txt URLs" sidebar card now labels each file clearly (📄 llms.txt — compact overview · 📑 llms-full.txt — full page listing) with one-line descriptions, and the full URL path is no longer truncated by an ellipsis cut.
* **UX:** Generator card (File Status + Generate Now button) moved to the TOP of the main column as a prominent hero card — the plugin's primary purpose is llms.txt generation, so it now leads the UI. The AI Visibility Score card moves below it, complementary rather than dominant. Score-card recommendation list reduced from 3 to 1 with a "see all" link to the detail page, keeping the card itself compact.
* No backend or API changes — purely UI/UX refinements based on user feedback.

= 1.5.2 =
* **Critical bugfix:** Generate failed with "Pro or Agency licence required" even after a valid Pro key was successfully verified. Root cause: `sanitize_settings()` was wiping the verified-tier metadata (`pro_tier`, `pro_max_urls`, `pro_verified_at`, `pro_email_mask`) on every `update_option()` call from `ajax_save_key` because it read these fields from the OLD database state (pre-update). The plugin then submitted the stale, empty key on Generate. Fix: accept `pro_*` values from `\` first (the freshly-set ajax values), fall back to `\` only when `\` is missing them (normal Settings-form save without hidden pro_* fields).
* Tier-whitelist in `ajax_save_key` now includes `business` — the license API returns `business` for Pro Business plans, which was previously silently downgraded to `pro` causing UI label mismatches.
* `in_array(..., 'mode')` check now uses strict comparison (third argument `true`) to defend against PHP 7 loose-comparison quirks where `0 == 'free'` could evaluate truthy.
* API client surfaces the actual server-provided error message on HTTP 401 (e.g., "Key not found", "Missing X-LLMSTXT-Key header") instead of a generic "Invalid key" message, making misconfigurations much faster to diagnose.

= 1.5.3 =
* **UX:** Score-refresh button in the AI Visibility Score card header is now a clearly labelled secondary button ("Refresh") instead of a tiny icon — the loading state (spinner + "Refreshing…" label) is much easier to see.
* **UX:** Added a second score-refresh control at the bottom of the main column, so users can re-check the score after editing settings without scrolling back up.
* **UX:** The "Your llms.txt URLs" sidebar card now labels each file clearly (📄 llms.txt — compact overview · 📑 llms-full.txt — full page listing) with one-line descriptions, and the full URL path is no longer truncated by an ellipsis cut.
* **UX:** Generator card (File Status + Generate Now button) moved to the TOP of the main column as a prominent hero card — the plugin's primary purpose is llms.txt generation, so it now leads the UI. The AI Visibility Score card moves below it, complementary rather than dominant. Score-card recommendation list reduced from 3 to 1 with a "see all" link to the detail page, keeping the card itself compact.
* No backend or API changes — purely UI/UX refinements based on user feedback.

= 1.5.3 =
UX refinements: clearer score-refresh buttons (top + new bottom), labelled URL list with full paths, generator card promoted to a prominent hero at the top. No backend changes — pure UI polish.

= 1.5.2 =
**Critical bugfix.** If you previously saw "Pro or Agency licence required" when generating with a valid Pro key, upgrade to 1.5.2 and re-verify your key in the plugin settings.

= 1.5.1 =
UX cleanup: AI Visibility Score is now the first card on the plugin page (was hidden below settings). Stale "Last error" banner from old installs is removed.

= 1.5.0 =
Major feature release: AI Visibility Score detail page with drill-down for every sub-score, 30-day score history (Pro), JSON/CSV-ZIP export, and Re-Crawl button (Pro). No breaking changes.

= 1.3.0 =
Three Pro tiers (Solo €4.90, Business €9.90, Agency €19.90/mo) with tier-aware admin UI. Existing Pro/Agency keys continue to work — no action required for current users.

= 1.1.0 =
Fixes Pro mode generation error. Update recommended for all Pro users.

= 1.0.0 =
Initial release.
