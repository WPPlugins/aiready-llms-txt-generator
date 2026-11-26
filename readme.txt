=== LLMs.txt Generator & AI Visibility ===
Contributors: aireadytools
Tags: llms.txt, ai visibility, woocommerce, generative engine optimization, chatgpt
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 8.0
Stable tag: 1.9.2
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

llms.txt with real product data, prices and stock – plus an AI Visibility Score, live AI mention check and GEO audit. Free, no account.

== Description ==

**Most llms.txt plugins – and now your SEO plugin too – write a list of links. AI assistants cannot recommend a shop from a list of links.**

This plugin writes what ChatGPT, Claude and Perplexity actually need to recommend you: your products with **real prices, availability, brand and SKU** straight from WooCommerce, your categories, and the pages that answer customer questions. It then measures whether it worked.

= What you get that a link list cannot give you =

* **Product data, not URLs** – prices, stock status, brands, SKUs and short descriptions in llms.txt and llms-full.txt. Free mode already includes product names, prices, categories and stock.
* **AI Visibility Score (0–100)** – five measured sub-scores: Schema.org coverage, llms.txt health, AI crawler access in robots.txt, noindex compliance, content quality (Pro). Every check shows the measured value, not just a traffic light.
* **Does any AI mention you?** – the connected platform asks ChatGPT, Claude and Perplexity one real industry question *without your brand name in it* and shows whether you are named and who is named instead (free, once a day; the plugin has a button for it). For local businesses the question includes your town or region. Pro checks five questions and shows separately how often you are named **with web search** and **from training knowledge alone**, and whether your own domain is cited as a source.
* **Which questions does your industry ask the AI? (free)** – the FAQ finder on aiready.tools writes 15 typical customer questions for your topic, shows the Google search demand of each core term and further questions people ask on Google, checks every question against the text of your own pages and suggests where the answer belongs. Answer drafts only contain what is verifiably written on your site, with the source quote.
* **GEO audit of your whole site** – 8 analysis modules on aiready.tools with a prioritised action plan and ready-to-paste snippets; the plugin links straight to it.
* **Drill-down & intent routing (Pro)** – your top products in depth and 26 customer question types mapped to the right pages.
* **Weekly monitoring (Pro Business)** – asks the AI engines every week and e-mails you only when something changes.

**Honest about results:** nobody can guarantee that an AI will cite you. The plugin makes you readable and measurable; whether mentions follow depends on your content and your market. That is why everything above is **free to try for 30 days** – no payment details, ends by itself, the same key continues in any plan afterwards.

**Free for every WordPress site:** generation, `/llms.txt` and `/llms-full.txt` written to your site root and also served via rewrite rules (nothing to upload), auto-regeneration via WP-Cron, noindex detection (Yoast, Rank Math, SEOPress, AIOSEO), robots.txt respect, REST webhook for CI/CD, German and English UI. No account, and in free mode no data leaves your server.

= Free features =

* Generates llms.txt from WordPress pages, posts, and WooCommerce products with prices and stock status
* Writes `llms.txt` and `llms-full.txt` to your WordPress root directory and also serves them via rewrite rules — nothing to upload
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

* **Pro Solo — €4.90/month or €46.80/year incl. VAT** · 10 domains/month · ideal for small WordPress sites and single shops
* **Pro Business — €9.90/month or €99/year incl. VAT** · unlimited domains · automatic cron updates · weekly AI mention monitoring (1 domain, 10 questions, e-mail when something changes) · WebMCP package (beta) · ideal for established shops
* **Agency — €19.90/month or €190/year incl. VAT** · REST API access · monitoring for 3 domains (30 questions) · share of voice against three competitors of your choice · monthly white-label PDF report · ideal for agencies managing multiple client sites

**What a Pro run reads in the plugin – the same in every plan:** up to 200 pages per run (home page first, then content pages, categories and brands) plus up to 500 WooCommerce products, whose data the plugin sends from your shop. Up to 20 Pro runs per licence key and day. The URL limits of 500 / 2,000 / 10,000 per plan apply to the web generator at llmstxtgenerator.de, not to the plugin.

GEO audits on aiready.tools are **unlimited in every paid plan** (fair use) and free once per domain and day without an account.

**Try before you buy:** a free 30-day trial unlocks Pro Business – in the plugin, in the web generator and on aiready.tools – with no payment details. It ends automatically; the same key then continues in any plan. Start it at [llmstxtgenerator.de/en/trial/](https://llmstxtgenerator.de/en/trial/) (German: [/test/](https://llmstxtgenerator.de/test/)).

The plugin auto-detects which tier your licence key belongs to and displays the active tier in the admin sidebar after key verification.

Get your Pro key at [llmstxtgenerator.de/pro/](https://llmstxtgenerator.de/pro/)

= AI Visibility Score (overview card, since 1.4.0) =

* **Lighthouse-style 0-100 score** with 5 weighted sub-scores
* **Schema.org Coverage** (30%) — checks Product schema on WooCommerce products
* **llms.txt Health** (25%) — file exists, has sections, fresh, has llms-full.txt
* **AI Crawler Access** (15%) — robots.txt allows the training and search crawlers of OpenAI, Anthropic, Perplexity, Google, Apple and Meta (weighted)
* **Content Quality** (15%, Pro) — title length, meta-description, H1, alt-tags, OG-tags
* **noindex Compliance** (15%) — Yoast/RankMath/AIOSEO noindex pages excluded from llms.txt
* **Smart Recommendations** — top 3 actionable fixes with one-click buttons

= AI Visibility Score Detail Page (NEW in 1.5.0) =

A dedicated drill-down page accessible via **LLMs.txt → AI Visibility Score**:

* **Schema.org drill-down** — table of every sampled product with @type / price / offers status, plus direct edit links for products with missing markup
* **llms.txt diagnostic grid** — every health check (exists, hasTitle, hasSections, hasEnoughPages, fresh, hasFullVersion) with raw values and tooltip explanations
* **Crawler matrix** — eleven scored AI agents (GPTBot, OAI-SearchBot, ClaudeBot, Claude-SearchBot, Claude-User, PerplexityBot, Google-Extended, Applebot-Extended, Meta-ExternalAgent, Bytespider, CCBot) with allow/block status, ChatGPT-User and Perplexity-User for information, plus an auto-generated robots.txt snippet for the blocked ones, with one-click copy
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

In free mode, no data leaves your server. In Pro mode, the plugin transmits your public website URL, your licence key and (since 1.8.0) the selected products with name, price, availability, brand, SKU and short description — only information your shop already shows publicly. No revenue or sales figures, no customer data and no personal data of your visitors are transmitted. The buttons for the full GEO audit and the FAQ finder open aiready.tools, the measuring platform of the same provider; the AI mention check button opens llmstxtgenerator.de. The plugin adds a suggested text to the WordPress privacy policy guide (Settings → Privacy). See "External services" below for details.

== External services ==

In **free mode**, this plugin operates entirely on your own server. No data is sent to any external service.

In **Pro mode**, this plugin connects to the llmstxtgenerator.de API to generate an AI-optimised llms.txt file for your site, and (since 1.5.0) to fetch detailed Content Quality data for the AI Visibility Score detail page.

* **What the service does:** Crawls your public website and generates a structured llms.txt and llms-full.txt with product drill-down, intent routing, categories and brands. For the score detail page, it crawls 10–50 sample pages (depending on your tier) to score titles, meta-descriptions, H1, alt-tags and OG-tags per page.
* **What data is sent:** Your public website URL and your Pro licence key. Since 1.8.0 also the ranked list of the selected product URLs, and since 1.8.1 for each selected product its name, price, currency, availability, brand, SKU and short description — data your shop already displays publicly. Revenue and sales figures, customer data and personal data of your visitors are never transmitted.
* **When data is sent:** Only in Pro mode: when you verify your licence key, click "Generate Now" or "Re-Crawl now"; when the AI Visibility Score is computed (cached for six hours); and, if automatic updates are enabled, when a regeneration runs after content changes (bundled, at least two hours apart), during the nightly run between 01:00 and 04:00 site time and after a change of the site address.
* **Service provider:** llmstxtgenerator.de, operated by André Hülsmann, Steinstr. 13, D-37242 Bad Sooden-Allendorf, Germany.
* **Terms of service:** https://llmstxtgenerator.de/agb/
* **Privacy policy:** https://llmstxtgenerator.de/datenschutz/

**aiready.tools** (same provider, the measuring platform belonging to llmstxtgenerator.de) is only contacted when you click one of its buttons in the plugin:

* **What the service does:** Shows the full GEO audit of your domain (Pro keys) and the free industry FAQ finder.
* **What data is sent:** When you click "Open the full GEO audit", your Pro licence key is sent in the request body (never in a URL) to llmstxtgenerator.de, which signs you in on aiready.tools with a one-time token. The FAQ finder link contains the host name of your site and the marker `ref=wp-plugin`. Nothing is sent without a click.
* **Service provider:** aiready.tools, operated by André Hülsmann, Steinstr. 13, D-37242 Bad Sooden-Allendorf, Germany.
* **Terms of service:** https://aiready.tools/terms
* **Privacy policy:** https://aiready.tools/privacy.php

**AI mention check button (since 1.9.0):** opens the free mention check on llmstxtgenerator.de (same provider) in a new tab. The link contains the host name of your site and the marker `ref=wp-plugin`. Nothing is sent without a click.

**Providers behind these services:** the live AI mention check, the FAQ finder and the FAQ answer drafts on llmstxtgenerator.de and aiready.tools send your domain, the industry questions and excerpts of your public page text – never personal data of your visitors – to OpenAI, Anthropic and Perplexity via their official APIs. For search demand and the questions people ask on Google, the FAQ finder sends short search terms derived from the questions (for example "solar panels") and your topic to DataForSEO (https://dataforseo.com/, terms: https://dataforseo.com/terms-of-service/, privacy: https://dataforseo.com/privacy-policy/). The plugin itself does not contact any of these providers.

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

The plugin reads the same amount in every plan (up to 200 pages plus up to 500 WooCommerce products per run). The plans differ in what comes with it:

* **Pro Solo (€4.90/month)** — small WordPress sites and single shops. Includes drill-down, intent routing and 10 domains/month.
* **Pro Business (€9.90/month)** — established shops. Adds unlimited domains, automatic cron updates and weekly AI mention monitoring for one domain.
* **Agency (€19.90/month)** — large operations or agencies managing multiple client sites. REST API access, monitoring for 3 domains, white-label PDF.

Audits on aiready.tools are unlimited in all paid plans (fair use).

The plugin accepts all three key types and automatically detects which tier you bought.

= Can I try Pro before buying? =

Yes. The free 30-day trial gives you a Pro Business key with no payment details and no subscription – it simply ends after 30 days. Enter the key in the plugin like any Pro key; the sidebar shows the end date. To continue afterwards, pick a plan on llmstxtgenerator.de – the same key is unlocked again, nothing has to be set up twice.

= How do I see which tier my key belongs to? =

After clicking "Verify" with your Pro key, the admin sidebar shows your active tier (Pro Solo / Pro Business / Agency). The information comes directly from the licensing API.

= What data does the plugin send? =

In free mode, none – everything runs on your own server. In Pro mode, only your public website URL, your licence key and publicly visible product data (name, price, availability, brand, SKU, short description) are sent to the llmstxtgenerator.de API — never revenue figures or customer data. The plugin stores no personal data and adds a suggested text to the WordPress privacy policy guide (Settings → Privacy). Whether your site as a whole meets the GDPR depends on your own setup; the plugin describes its own part.

= How do I trigger regeneration from an external system? =

Enable a webhook secret in Settings > Advanced. Then POST to `/wp-json/llmstxt/v1/regenerate` with the header `X-LLMSTXT-Key: your-secret`.

= Which files does the plugin write on my server? =

`llms.txt` and `llms-full.txt` in the WordPress root directory, so that crawlers and CDN setups that bypass WordPress can read them, and a copy of both in `wp-content/uploads/llmstxt/`. It also adds a three-line block to the `.htaccess` file in the WordPress root (between its own markers) that declares UTF-8 for these two files. Deactivating the plugin removes the `.htaccess` block; deleting the plugin also removes the files.

= What happens when I deactivate or delete the plugin? =

Deactivating removes the rewrite rules and stops scheduled regeneration. Deleting the plugin additionally removes all stored options and generated files from your server.

== Screenshots ==

1. Plugin page — the llms.txt generator at the top (file status, Generate now, preview), the AI Visibility Score below, plan and tools in the sidebar
2. Settings — content to include, product selection, custom Markdown sections, automatic updates, webhook secret and URL exclusions with wildcards
3. AI Visibility Score card — 0–100 dial with five clickable sub-scores and the top three recommendations
4. Score detail page — larger dial, export as JSON or CSV ZIP, Re-Crawl (Pro) and all five drill-down sections with tables, check grids and snippet box
5. Content quality drill-down (Pro) — title length, meta description, H1, alt-tag ratio and Open Graph tags for every sampled page
6. Score history (Pro) — the last 30 days with daily snapshots and the change against the previous week

== Changelog ==

= 1.9.2 =
* **Plugin header cleaned up.** "Tested up to" is now declared in the readme only, as Plugin Check requires.
* **Uninstall removes everything.** Deleting the plugin now also removes the stored AI Visibility Score, its details and history, the time of the last re-crawl, the state of the review notice and the result of the last Pro run. Before, these seven options stayed in the database.
* **Links follow your language.** With an English admin language, the links to the Pro plans and to the Schema.org guide now open the English pages. Before, they opened the German ones.
* **Status line shows the lines of llms.txt.** After a Pro run it showed the line count of llms-full.txt.
* **Smaller corrections.** The placeholder of the custom sections field can be translated; the crawler table no longer breaks agent names and status across lines; when no product matched, the product selection says so in a plain sentence.
* Code hygiene for Plugin Check: one input is now cleaned with `absint()`, and eight database and security notices are documented in the code. No change to generation or the data the plugin sends.

= 1.9.1 =
* **Corrected texts: how much a Pro run reads.** The readme and the Pro card named URL limits of 500 / 2,000 / 10,000 per plan. Those limits belong to the web generator at llmstxtgenerator.de. In the plugin a Pro run reads the same amount in every plan: up to 200 pages plus up to 500 WooCommerce products, whose data the plugin sends from your shop. The Pro card shows this instead of a URL limit, and the plan overview names what the plans differ in.
* No change to generation or the data the plugin sends.

= 1.9.0 =
* **AI mention check from the plugin.** A new card in the sidebar (Free and Pro) opens the free mention check for your domain: ChatGPT, Claude and Perplexity are asked for providers in your industry without your name in the question. For local businesses the question includes the region. The link carries only your domain name and is opened on click.
* **Crawler check rewritten.** robots.txt is now read group by group. Before, a `Disallow: /` for any later bot could mark the AI crawlers listed above it as blocked, and a block for all bots (`User-agent: *`) was not detected. Your crawler score can change after the update.
* **More agents.** The crawler matrix now covers eleven scored agents, including the search crawlers OAI-SearchBot and Claude-SearchBot and Claude-User, with the weights of the audit on aiready.tools. ChatGPT-User and Perplexity-User are listed for information: their providers state that robots.txt rules may not apply to fetches a user asked for.
* **Trial ended.** After a 30-day trial the Pro card says so and links to the plans; the same key continues.
* **Corrected texts.** The readme said that no physical file is needed. The plugin writes llms.txt and llms-full.txt to the WordPress root and adds a UTF-8 rule for both files to .htaccess; this is now described in the FAQ. The upgrade card no longer lists "rating": ratings are not part of the product data.
* Yearly plans, the monitoring details of Business and Agency and the regional mention check are described. FAQ finder links carry the marker `ref=wp-plugin`. Screenshot captions are English only.
* **Recommendations in the site language (Pro).** In Pro mode the recommendations under the score came from the server in English. They now appear in the language of the signed-in user, and the links to the tools follow that language too.
* German translation for the new texts included.

= 1.8.9 =
* **Button labels wrap.** On narrow screens and in German the label of the "full GEO audit" button ran past the button. Long labels now wrap inside the button.
* **Description updated.** The FAQ finder (search demand per question, questions from Google, suggested place for each answer) and the separate mention rates with web search and from training knowledge are now described.
* **"External services" completed.** The FAQ finder on aiready.tools now also uses DataForSEO for search demand; this and the page excerpts sent to the AI providers are listed. The plugin itself still sends nothing new.

= 1.8.8 =
* **Shorter name.** The plugin is now called "LLMs.txt Generator & AI Visibility" (same slug, nothing to reinstall).
* **Licence key never in a URL.** Key verification now sends the key in the request body, and the "continue" link for trial keys no longer carries the key.
* **Prices with VAT note.** Prices in the plugin and in this readme now say "incl. VAT".
* **Privacy policy text.** The plugin adds a suggested text to the WordPress privacy policy guide (Settings → Privacy).
* **"External services" completed.** aiready.tools (opened by the audit and FAQ buttons) and the AI providers behind the mention check and FAQ finder are now listed. What is sent has not changed.
* German translation for the new texts included.

= 1.8.7 =
* **Full GEO audit from the plugin.** Pro users get a button that opens the complete audit of their own domain on aiready.tools, signed in with the stored key – the key travels in the request body, never in a URL.
* **Industry FAQ finder.** Free and Pro cards link to the free FAQ finder on aiready.tools: 15 typical questions of your industry, checked against your own site text, with answer drafts that only use what your site says.
* **Shorter changelog.** The readme now lists the last 12 versions; the full history is in changelog-full.txt inside the plugin folder and at llmstxtgenerator.de/changelog/ (wordpress.org limits this section to 5,000 words).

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

= Older versions =
* The full history (1.0.0 – 1.7.3) is in changelog-full.txt inside the plugin folder and at https://llmstxtgenerator.de/changelog/

== Upgrade Notice ==

= 1.9.2 =
Maintenance release: uninstall removes all stored options, links follow the admin language, the status line shows the line count of llms.txt, smaller text and layout corrections. No change to generation or the data the plugin sends.

= 1.9.1 =
Corrected texts: the Pro card and the readme state what a Pro run reads in the plugin (up to 200 pages plus up to 500 products, the same in every plan). No change to generation or the data the plugin sends.

= 1.9.0 =
New AI mention check card, crawler check rewritten (more agents, robots.txt read group by group – your crawler score can change), notice when a trial has ended, corrected texts. No change to generation or the data the plugin sends.

= 1.8.9 =
Button labels wrap inside the button, updated description and complete list of the services behind the FAQ finder. No change to generation or the data the plugin sends. Safe upgrade.

= 1.8.8 =
Licence key no longer in URLs, prices with VAT note, privacy policy suggestion and a complete list of external services. No change to generation or the data sent. Safe upgrade.

= 1.8.7 =
New buttons only (full GEO audit for Pro keys, free industry FAQ finder) and a shorter changelog. No change to generation or the data sent. Safe upgrade.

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
