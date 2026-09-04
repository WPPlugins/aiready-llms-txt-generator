<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<?php
  // v1.7.0: Product Drill-Down badge (DE/EN) + result of the last Pro generation
  // v1.7.1: HTML/CSS chip instead of a scaled SVG image (readable at every size)
  $llmstxt_chip     = '<span class="llmstxt-dd-chip" role="img" aria-label="' . esc_attr__( 'Product Drill-Down (Pro)', 'aiready-llms-txt-generator' ) . '"><i></i>' . esc_html__( 'Product Drill-Down', 'aiready-llms-txt-generator' ) . '<span class="pro">PRO</span></span>';
  $llmstxt_pro_meta = ( $mode === 'pro' ) ? (array) get_option( 'llmstxt_last_pro_meta', [] ) : [];
?>
<div class="wrap llmstxt-wrap">

  <div class="llmstxt-header">
    <div class="llmstxt-header__logo">
      <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" width="36" height="36">
        <rect x="2" y="4"  width="28" height="4" rx="2" fill="url(#g)"/>
        <rect x="2" y="12" width="22" height="4" rx="2" fill="url(#g)" opacity=".7"/>
        <rect x="2" y="20" width="26" height="4" rx="2" fill="url(#g)" opacity=".5"/>
        <rect x="2" y="28" width="18" height="2" rx="1" fill="url(#g)" opacity=".3"/>
        <defs><linearGradient id="g" x1="0" y1="0" x2="30" y2="0">
          <stop stop-color="#60a5fa"/><stop offset="1" stop-color="#34d399"/>
        </linearGradient></defs>
      </svg>
    </div>
    <div>
      <h1 class="llmstxt-header__title">LLMs.txt Generator</h1>
      <p class="llmstxt-header__sub"><?php esc_html_e( 'Make your site visible to ChatGPT, Claude & Perplexity', 'aiready-llms-txt-generator' ); ?></p>
    </div>
    <?php if ( $mode === 'pro' ) : ?>
      <span class="llmstxt-badge llmstxt-badge--pro">⚡ <?php esc_html_e( 'Pro', 'aiready-llms-txt-generator' ); ?></span>
    <?php else : ?>
      <a href="https://llmstxtgenerator.de/pro/" target="_blank" class="llmstxt-badge llmstxt-badge--free"><?php esc_html_e( 'Free → Upgrade to Pro', 'aiready-llms-txt-generator' ); ?></a>
    <?php endif; ?>
  </div>


  <div class="llmstxt-layout">

    <!-- ── Main column ── -->
    <div class="llmstxt-main">

      <!-- v1.5.3: Generator-Hero card moved to TOP (primary plugin function = llms.txt generation) -->
      <div class="llmstxt-card llmstxt-card--hero" id="llmstxt-status-card">
        <h2><?php esc_html_e( 'File Status', 'aiready-llms-txt-generator' ); ?></h2>
        <div class="llmstxt-status">
          <?php if ( LLMSTXT_File_Writer::exists() ) : ?>
            <div class="llmstxt-status__indicator llmstxt-status__indicator--ok"></div>
            <div class="llmstxt-status__info">
              <strong><?php esc_html_e( 'llms.txt is live', 'aiready-llms-txt-generator' ); ?></strong>
              <span class="llmstxt-status__meta">
                <?php if ( ! empty( $file_info['updated'] ) ) : ?>
                  <?php /* translators: %s: date and time of last update */
                printf( esc_html__( 'Last updated: %s', 'aiready-llms-txt-generator' ), esc_html( $file_info['updated'] ) ); ?>
                  &nbsp;·&nbsp;
                  <?php /* translators: %d: number of lines in the generated file */
                  printf( esc_html__( '%d lines', 'aiready-llms-txt-generator' ), (int) ( $file_info['lines'] ?? 0 ) ); ?>
                <?php endif; ?>
              </span>
              <?php if ( $mode === 'pro' && ! empty( $llmstxt_pro_meta ) ) : ?>
              <span class="llmstxt-status__meta llmstxt-dd-result">
                <?php echo $llmstxt_chip; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts above ?>
                <?php if ( (int) ( $llmstxt_pro_meta['products_total'] ?? 0 ) > 0 ) :
                  /* translators: 1: products with price/brand/availability, 2: products found */
                  printf( esc_html__( '%1$d of %2$d products written with price, brand and availability.', 'aiready-llms-txt-generator' ), (int) ( $llmstxt_pro_meta['products_with_data'] ?? 0 ), (int) $llmstxt_pro_meta['products_total'] );
                else :
                  esc_html_e( 'No product pages found in the crawl.', 'aiready-llms-txt-generator' );
                endif; ?>
                <?php if ( ! empty( $llmstxt_pro_meta['partial'] ) ) : ?>
                  <em><?php /* translators: %d: number of crawled pages */
                  printf( esc_html__( 'Partial result: %d pages captured – your server answered slowly, remaining pages follow on the next run.', 'aiready-llms-txt-generator' ), (int) ( $llmstxt_pro_meta['pages_crawled'] ?? 0 ) ); ?></em>
                <?php endif; ?>
              </span>
              <?php endif; ?>
            </div>
            <a href="<?php echo esc_url( $site_url ); ?>" target="_blank" class="button button-secondary"><?php esc_html_e( 'View →', 'aiready-llms-txt-generator' ); ?></a>
          <?php else : ?>
            <div class="llmstxt-status__indicator llmstxt-status__indicator--warn"></div>
            <div class="llmstxt-status__info">
              <strong><?php esc_html_e( 'Not generated yet', 'aiready-llms-txt-generator' ); ?></strong>
            </div>
          <?php endif; ?>
        </div>
        <div class="llmstxt-actions">
          <button id="llmstxt-btn-generate" class="button button-primary">
            <?php esc_html_e( '⚡ Generate Now', 'aiready-llms-txt-generator' ); ?>
          </button>
          <button id="llmstxt-btn-preview" class="button button-secondary">
            <?php esc_html_e( '👁 Preview', 'aiready-llms-txt-generator' ); ?>
          </button>
          <span id="llmstxt-msg" class="llmstxt-msg"></span>
        </div>

        <!-- Preview pane (hidden by default) -->
        <div id="llmstxt-preview-pane" style="display:none">
          <div class="llmstxt-preview-bar">
            <span><?php esc_html_e( 'Preview', 'aiready-llms-txt-generator' ); ?></span>
            <button id="llmstxt-preview-close" class="button-link"><?php esc_html_e( 'Close', 'aiready-llms-txt-generator' ); ?></button>
          </div>
          <pre id="llmstxt-preview-content" class="llmstxt-preview"></pre>
        </div>
      </div>

      <?php
      // v1.5.3: AI Visibility Score now SECONDARY — moved below the generator hero.
      // The plugin's primary function is llms.txt generation; the score is a complementary insight.
      $score = LLMSTXT_Visibility_Score::get();
      include LLMSTXT_DIR . 'admin/templates/visibility-score-card.php';
      ?>

      <!-- Settings form -->
      <form method="post" action="options.php" class="llmstxt-card">
        <?php settings_fields( 'llmstxt_settings_group' ); ?>

        <h2><?php esc_html_e( 'Settings', 'aiready-llms-txt-generator' ); ?></h2>

        <!-- Mode selector -->
        <div class="llmstxt-field-group">
          <label class="llmstxt-label"><?php esc_html_e( 'Mode', 'aiready-llms-txt-generator' ); ?></label>
          <div class="llmstxt-radio-group">
            <label class="llmstxt-radio <?php echo ( ( $opts['mode'] ?? 'free' ) === 'free' ) ? 'llmstxt-radio--active' : ''; ?>">
              <input type="radio" name="llmstxt_settings[mode]" value="free" <?php checked( ( $opts['mode'] ?? 'free' ), 'free' ); ?>>
              <span class="llmstxt-radio__label">
                <strong><?php esc_html_e( 'Free', 'aiready-llms-txt-generator' ); ?></strong>
                <small><?php esc_html_e( 'Generates from your WordPress data locally', 'aiready-llms-txt-generator' ); ?></small>
              </span>
            </label>
            <label class="llmstxt-radio <?php echo ( ( $opts['mode'] ?? 'free' ) === 'pro' ) ? 'llmstxt-radio--active' : ''; ?>">
              <input type="radio" name="llmstxt_settings[mode]" value="pro" <?php checked( ( $opts['mode'] ?? 'free' ), 'pro' ); ?>>
              <span class="llmstxt-radio__label">
                <strong><?php esc_html_e( 'Pro', 'aiready-llms-txt-generator' ); ?> ⚡</strong>
                <small><?php esc_html_e( 'Uses the llmstxtgenerator.de crawler – Product Drill-Down (price, brand, availability, rating, SKU), intent routing, 5 formats', 'aiready-llms-txt-generator' ); ?></small>
              </span>
            </label>
          </div>
        </div>

        <!-- Pro key -->
        <div class="llmstxt-field-group llmstxt-pro-only" <?php echo ( ( $opts['mode'] ?? 'free' ) !== 'pro' ) ? 'style="display:none"' : ''; ?>>
          <label class="llmstxt-label" for="llmstxt_pro_key"><?php esc_html_e( 'Pro Licence Key', 'aiready-llms-txt-generator' ); ?></label>
          <div class="llmstxt-key-row">
            <input type="text" id="llmstxt_pro_key" name="llmstxt_settings[pro_key]"
                   value="<?php echo esc_attr( $opts['pro_key'] ?? '' ); ?>"
                   placeholder="LLMS-XXXX-XXXX-XXXX-XXXX"
                   class="regular-text" autocomplete="off">
            <button type="button" id="llmstxt-btn-verify" class="button">
              <?php esc_html_e( 'Verify', 'aiready-llms-txt-generator' ); ?>
            </button>
          </div>
          <p class="description">
            <?php printf(
              // translators: %s: link to the Pro key purchase page
              esc_html__( 'Get your Pro key at %s', 'aiready-llms-txt-generator' ),
              '<a href="https://llmstxtgenerator.de/pro/" target="_blank">llmstxtgenerator.de/pro/</a>'
            ); ?>
          </p>
          <span id="llmstxt-key-status" class="llmstxt-key-status"></span>
        </div>

        <hr class="llmstxt-hr">

        <!-- Content settings -->
        <h3><?php esc_html_e( 'Content to include', 'aiready-llms-txt-generator' ); ?></h3>
        <div class="llmstxt-checkboxes">
          <label>
            <input type="checkbox" name="llmstxt_settings[include_pages]" value="1" <?php checked( $opts['include_pages'] ?? true ); ?>>
            <?php esc_html_e( 'Pages', 'aiready-llms-txt-generator' ); ?>
          </label>
          <label>
            <input type="checkbox" name="llmstxt_settings[include_posts]" value="1" <?php checked( $opts['include_posts'] ?? true ); ?>>
            <?php esc_html_e( 'Blog posts', 'aiready-llms-txt-generator' ); ?>
            <span class="llmstxt-sub-field">
              <?php esc_html_e( 'Max:', 'aiready-llms-txt-generator' ); ?>
              <input type="number" name="llmstxt_settings[max_posts]" value="<?php echo (int) ( $opts['max_posts'] ?? 20 ); ?>" min="5" max="100" style="width:60px">
            </span>
          </label>
          <?php if ( class_exists( 'WooCommerce' ) ) : ?>
          <label>
            <input type="checkbox" name="llmstxt_settings[include_products]" value="1" <?php checked( $opts['include_products'] ?? true ); ?>>
            <?php esc_html_e( 'WooCommerce products', 'aiready-llms-txt-generator' ); ?>
            <span class="llmstxt-sub-field">
              <?php esc_html_e( 'Max:', 'aiready-llms-txt-generator' ); ?>
              <input type="number" name="llmstxt_settings[max_products]" value="<?php echo (int) ( $opts['max_products'] ?? 50 ); ?>" min="5" max="500" style="width:60px">
            </span>
          </label>
          <?php endif; ?>
        </div>

        <hr class="llmstxt-hr">

        <!-- Custom sections -->
        <div class="llmstxt-field-group">
          <label class="llmstxt-label" for="llmstxt_custom_sections"><?php esc_html_e( 'Custom sections', 'aiready-llms-txt-generator' ); ?></label>
          <textarea id="llmstxt_custom_sections" name="llmstxt_settings[custom_sections]"
                    rows="5" class="large-text"
                    placeholder="## My Custom Section&#10;- Item 1&#10;- Item 2"><?php echo esc_textarea( $opts['custom_sections'] ?? '' ); ?></textarea>
          <p class="description"><?php esc_html_e( 'Add extra Markdown sections that will be appended to your llms.txt.', 'aiready-llms-txt-generator' ); ?></p>
        </div>

        <hr class="llmstxt-hr">

        <!-- Advanced -->
        <h3><?php esc_html_e( 'Advanced', 'aiready-llms-txt-generator' ); ?></h3>
        <div class="llmstxt-checkboxes">
          <label>
            <input type="checkbox" name="llmstxt_settings[auto_update]" value="1" <?php checked( $opts['auto_update'] ?? true ); ?>>
            <?php esc_html_e( 'Auto-regenerate when posts/products are updated', 'aiready-llms-txt-generator' ); ?>
          </label>

        </div>

        <div class="llmstxt-field-group" style="margin-top:16px">
          <label class="llmstxt-label" for="llmstxt_webhook_secret"><?php esc_html_e( 'Webhook secret', 'aiready-llms-txt-generator' ); ?></label>
          <input type="text" id="llmstxt_webhook_secret" name="llmstxt_settings[webhook_secret]"
                 value="<?php echo esc_attr( $opts['webhook_secret'] ?? '' ); ?>"
                 class="regular-text" autocomplete="off">
          <p class="description"><?php esc_html_e( 'Optional: allows external regeneration via REST API POST /wp-json/llmstxt/v1/regenerate', 'aiready-llms-txt-generator' ); ?></p>
        </div>

        <hr class="llmstxt-hr">

        <!-- URL exclusions -->
        <h3><?php esc_html_e( 'URL Exclusions', 'aiready-llms-txt-generator' ); ?></h3>
        <div class="llmstxt-field-group">
          <label class="llmstxt-label" for="llmstxt_exclude_urls"><?php esc_html_e( 'Exclude URLs / Patterns', 'aiready-llms-txt-generator' ); ?></label>
          <textarea id="llmstxt_exclude_urls" name="llmstxt_settings[exclude_urls]"
                    rows="5" class="large-text"
                    placeholder="/private/&#10;/intern/*&#10;/checkout/"><?php echo esc_textarea( $opts['exclude_urls'] ?? '' ); ?></textarea>
          <p class="description"><?php esc_html_e( 'One URL path per line. Supports wildcards: /shop/* excludes all shop sub-pages. Lines starting with # are ignored.', 'aiready-llms-txt-generator' ); ?></p>
        </div>

        <div class="llmstxt-checkboxes" style="margin-top:12px">
          <label>
            <input type="checkbox" name="llmstxt_settings[respect_robots_txt]" value="1" <?php checked( $opts['respect_robots_txt'] ?? false ); ?>>
            <?php esc_html_e( 'Respect robots.txt Disallow rules (automatically excludes blocked paths)', 'aiready-llms-txt-generator' ); ?>
          </label>
        </div>

        <hr class="llmstxt-hr">

        <!-- noindex info -->
        <div class="llmstxt-field-group">
          <p class="description">
            <strong><?php esc_html_e( 'SEO plugin noindex detection:', 'aiready-llms-txt-generator' ); ?></strong>
            <?php esc_html_e( 'Pages and posts marked as noindex in Yoast SEO, Rank Math, SEOPress, or All in One SEO are automatically excluded from llms.txt — no configuration needed.', 'aiready-llms-txt-generator' ); ?>
          </p>
        </div>

        <?php submit_button( __( 'Save Settings', 'aiready-llms-txt-generator' ) ); ?>
      </form>

      <!-- v1.5.3: Bottom score-refresh card — so users don't have to scroll back up -->
      <div class="llmstxt-card llmstxt-card--bottom-refresh">
        <div class="llmstxt-bottom-refresh">
          <div>
            <strong><?php esc_html_e( 'AI Visibility Score', 'aiready-llms-txt-generator' ); ?></strong>
            <span class="description"><?php esc_html_e( 'Re-check your score after making changes to your site or settings.', 'aiready-llms-txt-generator' ); ?></span>
          </div>
          <button type="button" class="button button-primary llmstxt-bottom-refresh__btn" id="llmstxt-bottom-refresh-btn">
            <span class="dashicons dashicons-update" aria-hidden="true"></span>
            <span class="llmstxt-bottom-refresh__label"><?php esc_html_e( 'Refresh Score', 'aiready-llms-txt-generator' ); ?></span>
          </button>
        </div>
      </div>

    </div>

    <!-- ── Sidebar ── -->
    <div class="llmstxt-sidebar">

      <?php if ( $mode === 'pro' ) :
        $tier      = $opts['pro_tier']     ?? 'pro';
        $max_urls  = (int) ( $opts['pro_max_urls'] ?? 0 );
        $tier_name = $tier === 'solo'   ? __( 'Pro Solo Active',     'aiready-llms-txt-generator' )
                   : ( $tier === 'agency' ? __( 'Agency Active',     'aiready-llms-txt-generator' )
                                          : __( 'Pro Business Active', 'aiready-llms-txt-generator' ) );
        $domain_limit = $tier === 'solo' ? __( '10 domains/month', 'aiready-llms-txt-generator' ) : __( 'Unlimited domains', 'aiready-llms-txt-generator' );
      ?>
      <div class="llmstxt-card llmstxt-card--pro">
        <h3>⚡ <?php echo esc_html( $tier_name ); ?></h3>
        <?php if ( $max_urls ) : ?>
          <p class="llmstxt-tier-meta">
            <?php /* translators: %s: URL limit number, formatted with thousands separator */
            printf( esc_html__( 'URL limit: %s per generation', 'aiready-llms-txt-generator' ),
              '<strong>' . esc_html( number_format_i18n( $max_urls ) ) . '</strong>'
            ); ?>
          </p>
        <?php endif; ?>
        <ul class="llmstxt-feature-list">
          <li>✅ <?php echo $llmstxt_chip; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
          <li><?php esc_html_e( '✅ Intent routing (26 question types)', 'aiready-llms-txt-generator' ); ?></li>
          <li><?php esc_html_e( '✅ Competitor comparison tables', 'aiready-llms-txt-generator' ); ?></li>
          <li><?php esc_html_e( '✅ 5 file formats (llms.txt, llms-full.txt, robots, JSON, CSV)', 'aiready-llms-txt-generator' ); ?></li>
          <li><?php echo esc_html( '✅ ' . $domain_limit ); ?></li>
          <?php if ( $tier === 'agency' ) : ?>
            <li><?php esc_html_e( '✅ REST API access', 'aiready-llms-txt-generator' ); ?></li>
          <?php endif; ?>
        </ul>
        <?php if ( $tier === 'solo' ) : ?>
          <p class="description" style="margin-top:12px">
            <?php /* translators: %s: link to upgrade page */
            printf( wp_kses( __( 'Need more? <a href="%s" target="_blank">Upgrade to Pro Business</a> (€9.90/mo, 2,000 URLs).', 'aiready-llms-txt-generator' ), [ 'a' => [ 'href' => true, 'target' => true ] ] ),
              esc_url( 'https://llmstxtgenerator.de/pro/' ) ); ?>
          </p>
        <?php endif; ?>
      </div>
      <?php else : ?>
      <div class="llmstxt-card llmstxt-card--upsell">
        <h3>🚀 <?php esc_html_e( 'Upgrade to Pro', 'aiready-llms-txt-generator' ); ?></h3>
        <p><?php esc_html_e( 'The free version reads your site data. Pro uses our full crawler with:', 'aiready-llms-txt-generator' ); ?></p>
        <ul class="llmstxt-feature-list">
          <li><?php echo $llmstxt_chip; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( '– price, brand, availability, rating and SKU per product', 'aiready-llms-txt-generator' ); ?></li>
          <li><?php esc_html_e( 'Intent routing (26 customer question types)', 'aiready-llms-txt-generator' ); ?></li>
          <li><?php esc_html_e( 'Competitor comparison tables', 'aiready-llms-txt-generator' ); ?></li>
          <li><?php esc_html_e( '5 file formats incl. llms-full.txt', 'aiready-llms-txt-generator' ); ?></li>
          <li><?php esc_html_e( 'Auto-update on product changes', 'aiready-llms-txt-generator' ); ?></li>
        </ul>
        <div class="llmstxt-tier-overview">
          <div class="llmstxt-tier-row"><strong><?php esc_html_e( 'Pro Solo',     'aiready-llms-txt-generator' ); ?></strong> · <?php esc_html_e( '500 URLs',    'aiready-llms-txt-generator' ); ?> · <strong>€4.90</strong>/<?php esc_html_e( 'mo', 'aiready-llms-txt-generator' ); ?></div>
          <div class="llmstxt-tier-row"><strong><?php esc_html_e( 'Pro Business', 'aiready-llms-txt-generator' ); ?></strong> · <?php esc_html_e( '2,000 URLs',  'aiready-llms-txt-generator' ); ?> · <strong>€9.90</strong>/<?php esc_html_e( 'mo', 'aiready-llms-txt-generator' ); ?></div>
          <div class="llmstxt-tier-row"><strong><?php esc_html_e( 'Agency',       'aiready-llms-txt-generator' ); ?></strong> · <?php esc_html_e( '10,000 URLs', 'aiready-llms-txt-generator' ); ?> · <strong>€19.90</strong>/<?php esc_html_e( 'mo', 'aiready-llms-txt-generator' ); ?></div>
        </div>
        <a href="https://llmstxtgenerator.de/pro/" target="_blank" class="button button-primary llmstxt-upsell-btn">
          <?php esc_html_e( 'Get Pro – from €4.90/mo →', 'aiready-llms-txt-generator' ); ?>
        </a>
      </div>
      <?php endif; ?>

      <!-- v1.5.3: URLs with clear file labels + full path no longer truncated -->
      <div class="llmstxt-card">
        <h3><?php esc_html_e( 'Your llms.txt URLs', 'aiready-llms-txt-generator' ); ?></h3>
        <div class="llmstxt-url-list">
          <div class="llmstxt-url-item">
            <div class="llmstxt-url-item__head">
              <strong class="llmstxt-url-item__label">📄 llms.txt</strong>
              <a href="<?php echo esc_url( home_url( '/llms.txt' ) ); ?>" target="_blank" class="button button-secondary llmstxt-url-item__btn"><?php esc_html_e( 'Open →', 'aiready-llms-txt-generator' ); ?></a>
            </div>
            <p class="llmstxt-url-item__desc"><?php esc_html_e( 'Compact overview for AI crawlers (main pages, products, categories).', 'aiready-llms-txt-generator' ); ?></p>
            <code class="llmstxt-url-item__path"><?php echo esc_html( home_url( '/llms.txt' ) ); ?></code>
          </div>
          <div class="llmstxt-url-item">
            <div class="llmstxt-url-item__head">
              <strong class="llmstxt-url-item__label">📑 llms-full.txt</strong>
              <a href="<?php echo esc_url( home_url( '/llms-full.txt' ) ); ?>" target="_blank" class="button button-secondary llmstxt-url-item__btn"><?php esc_html_e( 'Open →', 'aiready-llms-txt-generator' ); ?></a>
            </div>
            <p class="llmstxt-url-item__desc"><?php esc_html_e( 'Full site listing — every indexed page with title and H1.', 'aiready-llms-txt-generator' ); ?></p>
            <code class="llmstxt-url-item__path"><?php echo esc_html( home_url( '/llms-full.txt' ) ); ?></code>
          </div>
        </div>
        <p class="description" style="margin-top:10px"><?php esc_html_e( 'Link these in your robots.txt and site footer for maximum AI visibility.', 'aiready-llms-txt-generator' ); ?></p>
      </div>

      <div class="llmstxt-card">
        <h3><?php esc_html_e( 'Documentation', 'aiready-llms-txt-generator' ); ?></h3>
        <ul class="llmstxt-links">
          <li><a href="https://llmstxtgenerator.de/wissen/llms-txt-einrichten/" target="_blank"><?php esc_html_e( '📖 Setup guide (DE)', 'aiready-llms-txt-generator' ); ?></a></li>
          <li><a href="https://llmstxtgenerator.de/en/knowledge/setup-llmstxt/" target="_blank"><?php esc_html_e( '📖 Setup guide (EN)', 'aiready-llms-txt-generator' ); ?></a></li>
          <li><a href="https://llmstxtgenerator.de/api-docs/" target="_blank"><?php esc_html_e( '🔌 API docs', 'aiready-llms-txt-generator' ); ?></a></li>
          <li><a href="mailto:info@llmstxtgenerator.de"><?php esc_html_e( '✉️ Support', 'aiready-llms-txt-generator' ); ?></a></li>
        </ul>
      </div>

    </div>
  </div>
</div>