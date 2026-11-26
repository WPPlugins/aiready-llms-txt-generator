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
      <a href="<?php echo esc_url( llmstxt_site_url( 'pro' ) ); ?>" target="_blank" class="llmstxt-badge llmstxt-badge--free"><?php esc_html_e( 'Free → Upgrade to Pro', 'aiready-llms-txt-generator' ); ?></a>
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
              <?php
              // v1.8.2: state of the automatic update.
              if ( ! empty( $opts['auto_update'] ) ) :
                $llmstxt_auto = LLMSTXT_Auto_Update::status();
                $llmstxt_why  = [
                  'product' => __( 'product change', 'aiready-llms-txt-generator' ),
                  'stock'   => __( 'stock status change', 'aiready-llms-txt-generator' ),
                  'content' => __( 'page or post change', 'aiready-llms-txt-generator' ),
                  'trash'   => __( 'item removed or restored', 'aiready-llms-txt-generator' ),
                  'nightly' => __( 'nightly run', 'aiready-llms-txt-generator' ),
                ];
                $llmstxt_fmt = get_option( 'date_format' ) . ' ' . get_option( 'time_format' );
              ?>
              <span class="llmstxt-status__meta">
                <?php
                if ( $llmstxt_auto['last_run'] ) {
                  printf(
                    /* translators: 1: date and time, 2: reason of the run */
                    esc_html__( 'Automatic update: last run %1$s (%2$s).', 'aiready-llms-txt-generator' ),
                    esc_html( wp_date( $llmstxt_fmt, $llmstxt_auto['last_run'] ) ),
                    esc_html( $llmstxt_why[ $llmstxt_auto['last_reason'] ] ?? $llmstxt_auto['last_reason'] )
                  );
                  if ( ! $llmstxt_auto['last_ok'] && '' !== $llmstxt_auto['last_error'] ) {
                    echo ' ';
                    /* translators: %s: error message */
                    printf( esc_html__( 'Error during the automatic update: %s', 'aiready-llms-txt-generator' ), esc_html( $llmstxt_auto['last_error'] ) );
                  }
                } else {
                  esc_html_e( 'Automatic update is on – no automatic run yet.', 'aiready-llms-txt-generator' );
                }
                if ( $llmstxt_auto['next'] ) {
                  echo ' ';
                  /* translators: %s: date and time */
                  printf( esc_html__( 'Next run for pending changes: %s.', 'aiready-llms-txt-generator' ), esc_html( wp_date( $llmstxt_fmt, $llmstxt_auto['next'] ) ) );
                } elseif ( $llmstxt_auto['nightly'] ) {
                  echo ' ';
                  /* translators: %s: date and time */
                  printf( esc_html__( 'Next nightly run: %s.', 'aiready-llms-txt-generator' ), esc_html( wp_date( $llmstxt_fmt, $llmstxt_auto['nightly'] ) ) );
                }
                ?>
              </span>
              <?php endif; ?>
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
                  printf( esc_html__( 'Partial result: %d pages captured – your shop did not deliver all pages within the time limit. Products are always complete, they come directly from WooCommerce.', 'aiready-llms-txt-generator' ), (int) ( $llmstxt_pro_meta['pages_crawled'] ?? 0 ) ); // v1.8.1: the old text promised a follow-up run that does not exist ?></em>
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
                <small><?php esc_html_e( 'Uses the llmstxtgenerator.de crawler – Product Drill-Down (price, brand, availability, SKU), intent routing, categories and brands', 'aiready-llms-txt-generator' ); ?></small>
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
              '<a href="' . esc_url( llmstxt_site_url( 'pro' ) ) . '" target="_blank">' . esc_html( str_replace( 'https://', '', llmstxt_site_url( 'pro' ) ) ) . '</a>'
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

        <?php
        // v1.8.0: product selection (WooCommerce only). The hidden marker tells the sanitizer
        // that this is a real form save, so unchecked boxes are read as "off".
        if ( class_exists( 'WooCommerce' ) ) :
          $llmstxt_ps    = LLMSTXT_Product_Selector::settings( $opts );
          $llmstxt_cats  = get_terms( [ 'taxonomy' => 'product_cat', 'hide_empty' => false, 'orderby' => 'name' ] );
          $llmstxt_sugg  = LLMSTXT_Product_Selector::accessory_category_suggestions();
          $llmstxt_last  = get_option( 'llmstxt_last_product_selection', [] );
          $llmstxt_sorts = [
            'revenue_3'  => __( 'Net revenue – last 3 months', 'aiready-llms-txt-generator' ),
            'revenue_6'  => __( 'Net revenue – last 6 months', 'aiready-llms-txt-generator' ),
            'revenue_12' => __( 'Net revenue – last 12 months (recommended)', 'aiready-llms-txt-generator' ),
            'revenue_24' => __( 'Net revenue – last 24 months', 'aiready-llms-txt-generator' ),
            'sales'      => __( 'Units sold (previous behaviour)', 'aiready-llms-txt-generator' ),
            'date'       => __( 'Newest first', 'aiready-llms-txt-generator' ),
          ];
        ?>
        <input type="hidden" name="llmstxt_settings[_llmstxt_form]" value="1">
        <div class="llmstxt-field-group llmstxt-products-settings">
          <label class="llmstxt-label"><?php esc_html_e( 'Product selection', 'aiready-llms-txt-generator' ); ?></label>
          <p class="description"><?php esc_html_e( 'Decides which products your llms.txt lists. Ranking by revenue keeps metre goods and small parts from pushing your best sellers out.', 'aiready-llms-txt-generator' ); ?></p>

          <p>
            <label for="llmstxt_product_sort"><?php esc_html_e( 'Rank by', 'aiready-llms-txt-generator' ); ?></label><br>
            <select id="llmstxt_product_sort" name="llmstxt_settings[product_sort]">
              <?php foreach ( $llmstxt_sorts as $llmstxt_key => $llmstxt_label ) : ?>
                <option value="<?php echo esc_attr( $llmstxt_key ); ?>" <?php selected( $llmstxt_ps['sort'], $llmstxt_key ); ?>><?php echo esc_html( $llmstxt_label ); ?></option>
              <?php endforeach; ?>
            </select>
          </p>

          <p>
            <label>
              <input type="checkbox" name="llmstxt_settings[product_instock_only]" value="1" <?php checked( $llmstxt_ps['instock_only'] ); ?>>
              <?php esc_html_e( 'Only products in stock (leaves out sold-out and backorder items)', 'aiready-llms-txt-generator' ); ?>
            </label>
          </p>

          <p>
            <label for="llmstxt_product_min_price"><?php esc_html_e( 'Minimum price incl. tax', 'aiready-llms-txt-generator' ); ?></label><br>
            <input type="number" id="llmstxt_product_min_price" name="llmstxt_settings[product_min_price]" value="<?php echo esc_attr( (string) $llmstxt_ps['min_price'] ); ?>" min="0" step="0.01" style="width:110px">
            <?php echo esc_html( html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' ) ); ?>
            <span class="description"><?php esc_html_e( '0 = no minimum', 'aiready-llms-txt-generator' ); ?></span>
          </p>

          <p>
            <label for="llmstxt_max_products_full"><?php esc_html_e( 'Products in llms-full.txt', 'aiready-llms-txt-generator' ); ?></label><br>
            <input type="number" id="llmstxt_max_products_full" name="llmstxt_settings[max_products_full]" value="<?php echo (int) $llmstxt_ps['max_full']; ?>" min="5" max="500" style="width:70px">
            <span class="description"><?php esc_html_e( 'Pro mode. The number for llms.txt is set above next to "WooCommerce products"; in free mode llms-full.txt is a copy of llms.txt.', 'aiready-llms-txt-generator' ); ?></span>
          </p>

          <?php if ( ! is_wp_error( $llmstxt_cats ) && $llmstxt_cats ) : ?>
          <fieldset>
            <legend><?php esc_html_e( 'Exclude categories', 'aiready-llms-txt-generator' ); ?></legend>
            <?php if ( $llmstxt_sugg ) : ?>
              <p class="description"><?php esc_html_e( 'Categories marked "suggested" look like accessories. Nothing is excluded until you tick it.', 'aiready-llms-txt-generator' ); ?></p>
            <?php endif; ?>
            <div style="max-height:180px;overflow:auto;border:1px solid #dcdcde;padding:6px 10px;background:#fff">
              <?php foreach ( $llmstxt_cats as $llmstxt_cat ) : ?>
                <label style="display:block">
                  <input type="checkbox" name="llmstxt_settings[product_exclude_cats][]" value="<?php echo (int) $llmstxt_cat->term_id; ?>" <?php checked( in_array( (int) $llmstxt_cat->term_id, $llmstxt_ps['exclude_cats'], true ) ); ?>>
                  <?php echo esc_html( html_entity_decode( $llmstxt_cat->name, ENT_QUOTES, 'UTF-8' ) ); ?>
                  <span class="description">(<?php echo (int) $llmstxt_cat->count; ?>)</span>
                  <?php if ( in_array( (int) $llmstxt_cat->term_id, $llmstxt_sugg, true ) ) : ?>
                    <em class="description"><?php esc_html_e( 'suggested', 'aiready-llms-txt-generator' ); ?></em>
                  <?php endif; ?>
                </label>
              <?php endforeach; ?>
            </div>
          </fieldset>
          <?php endif; ?>

          <?php if ( ! empty( $llmstxt_last['time'] ) ) :
            $llmstxt_src = [
              'revenue'  => __( 'net revenue from WooCommerce Analytics', 'aiready-llms-txt-generator' ),
              'estimate' => __( 'estimate (units sold × current price) – WooCommerce Analytics has no order data for this period', 'aiready-llms-txt-generator' ),
              'sales'    => __( 'units sold', 'aiready-llms-txt-generator' ),
              'date'     => __( 'newest first', 'aiready-llms-txt-generator' ),
              'none'     => __( 'no matching products', 'aiready-llms-txt-generator' ),
            ];
            $llmstxt_skip = (int) ( $llmstxt_last['skipped']['min_price'] ?? 0 );
          ?>
          <p class="description" style="margin-top:8px">
            <?php
            if ( (int) $llmstxt_last['count'] < 1 ) { // v1.9.2: plain sentence when nothing matched
              printf(
                /* translators: %s: date and time */
                esc_html__( 'Last selection: no matching products (%s).', 'aiready-llms-txt-generator' ),
                esc_html( (string) $llmstxt_last['time'] )
              );
            } else {
              printf(
                /* translators: 1: number of products, 2: ranking source, 3: date and time */
                esc_html__( 'Last selection: %1$d products, ranked by %2$s (%3$s).', 'aiready-llms-txt-generator' ),
                (int) $llmstxt_last['count'],
                esc_html( $llmstxt_src[ $llmstxt_last['source'] ] ?? $llmstxt_src['none'] ),
                esc_html( (string) $llmstxt_last['time'] )
              );
            }
            if ( $llmstxt_skip > 0 ) {
              echo ' ';
              printf(
                /* translators: %d: number of products below the minimum price */
                esc_html__( '%d products left out below the minimum price.', 'aiready-llms-txt-generator' ),
                (int) $llmstxt_skip
              );
            }
            ?>
          </p>
          <?php endif; ?>
        </div>
        <?php endif; ?>

        <hr class="llmstxt-hr">

        <!-- Custom sections -->
        <div class="llmstxt-field-group">
          <label class="llmstxt-label" for="llmstxt_custom_sections"><?php esc_html_e( 'Custom sections', 'aiready-llms-txt-generator' ); ?></label>
          <textarea id="llmstxt_custom_sections" name="llmstxt_settings[custom_sections]"
                    rows="5" class="large-text"
                    placeholder="<?php echo esc_attr( '## ' . __( 'My Custom Section', 'aiready-llms-txt-generator' ) . "\n- " . __( 'Item 1', 'aiready-llms-txt-generator' ) . "\n- " . __( 'Item 2', 'aiready-llms-txt-generator' ) ); ?>"><?php echo esc_textarea( $opts['custom_sections'] ?? '' ); ?></textarea>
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
          <p class="description"><?php esc_html_e( 'Changes to products, pages and posts are bundled: one update 10 minutes after the last change, in Pro mode at most every 2 hours. A nightly run also picks up shifts in the revenue ranking.', 'aiready-llms-txt-generator' ); ?></p>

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
        // v1.8.6: 30-day trial keys (plan "trial-business") — show end date and the continue link (same key)
        $is_trial   = ( stripos( (string) ( $opts['pro_plan'] ?? '' ), 'trial' ) !== false );
        $expires    = (string) ( $opts['pro_expires'] ?? '' );
        $expires_ts = $expires !== '' ? strtotime( $expires ) : false;
        if ( $is_trial ) $tier_name = __( '30-day trial active – Pro Business', 'aiready-llms-txt-generator' );
        // v1.9.0: trial over — say so and show the way to continue with the same key
        $trial_over = ( $is_trial && $expires_ts && ( $expires_ts + DAY_IN_SECONDS ) < time() );
        if ( $trial_over ) $tier_name = __( '30-day trial ended', 'aiready-llms-txt-generator' );
        $pro_url    = llmstxt_site_url( 'pro' );
      ?>
      <div class="llmstxt-card llmstxt-card--pro">
        <h3>⚡ <?php echo esc_html( $tier_name ); ?></h3>
        <?php if ( $trial_over ) : ?>
          <p class="llmstxt-tier-meta">
            <?php /* translators: %s: trial end date */
            printf( esc_html__( 'Your trial ended on %s. The files you generated stay online. The same key continues in any plan – nothing has to be set up again.', 'aiready-llms-txt-generator' ), '<strong>' . esc_html( date_i18n( get_option( 'date_format' ), $expires_ts ) ) . '</strong>' ); ?>
          </p>
          <a href="<?php echo esc_url( $pro_url . '?ref=wp-plugin' ); ?>" target="_blank" rel="noopener" class="button button-primary llmstxt-upsell-btn"><?php esc_html_e( 'Continue with the same key →', 'aiready-llms-txt-generator' ); ?></a>
          <p class="description" style="margin-top:8px"><?php esc_html_e( 'Already chosen a plan? Click Verify next to your key to update this card.', 'aiready-llms-txt-generator' ); ?></p>
        <?php elseif ( $is_trial ) : ?>
          <p class="llmstxt-tier-meta">
            <?php if ( $expires_ts ) {
              /* translators: %s: trial end date */
              printf( esc_html__( 'Ends on %s – no payment details, nothing renews.', 'aiready-llms-txt-generator' ), '<strong>' . esc_html( date_i18n( get_option( 'date_format' ), $expires_ts ) ) . '</strong>' );
            } else {
              esc_html_e( 'No payment details, nothing renews.', 'aiready-llms-txt-generator' );
            } ?>
            <?php /* translators: %s: link to the plan page */
            printf( wp_kses( __( '<a href="%s" target="_blank" rel="noopener">Continue afterwards with the same key →</a>', 'aiready-llms-txt-generator' ), [ 'a' => [ 'href' => true, 'target' => true, 'rel' => true ] ] ), esc_url( $pro_url ) ); ?>
          </p>
        <?php endif; ?>
        <?php if ( ! $trial_over ) : // v1.9.1: what a Pro run reads in the plugin, the same in every plan (the per-plan URL limit belongs to the web generator) ?>
          <p class="llmstxt-tier-meta">
            <?php echo esc_html( class_exists( 'WooCommerce' )
              ? __( 'Per run: up to 200 pages plus up to 500 products – in every plan', 'aiready-llms-txt-generator' )
              : __( 'Per run: up to 200 pages – in every plan', 'aiready-llms-txt-generator' ) ); ?>
          </p>
        <?php endif; ?>
        <?php if ( ! $trial_over ) : ?>
        <ul class="llmstxt-feature-list">
          <li>✅ <?php echo $llmstxt_chip; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
          <li><?php esc_html_e( '✅ Intent routing (26 question types)', 'aiready-llms-txt-generator' ); ?></li>
          <li><?php esc_html_e( '✅ Categories and brands as separate sections', 'aiready-llms-txt-generator' ); ?></li>
          <li><?php esc_html_e( '✅ Crawl of your pages: home page, blog, FAQ, legal pages', 'aiready-llms-txt-generator' ); ?></li>
          <li><?php echo esc_html( '✅ ' . $domain_limit ); ?></li>
          <?php if ( $tier === 'agency' ) : ?>
            <li><?php esc_html_e( '✅ REST API access', 'aiready-llms-txt-generator' ); ?></li>
          <?php endif; ?>
        </ul>
        <?php endif; ?>
        <?php if ( $tier === 'solo' ) : ?>
          <p class="description" style="margin-top:12px">
            <?php /* translators: %s: link to upgrade page */
            printf( wp_kses( __( 'Need more? <a href="%s" target="_blank">Upgrade to Pro Business</a> (€9.90/mo incl. VAT: unlimited domains, weekly AI mention monitoring).', 'aiready-llms-txt-generator' ), [ 'a' => [ 'href' => true, 'target' => true ] ] ),
              esc_url( llmstxt_site_url( 'pro' ) ) ); ?>
          </p>
        <?php endif; ?>
        <?php // v1.8.7: full GEO audit on aiready.tools with the stored key — POST handoff (key in the request body, never in a URL)
          $hand_key  = (string) ( $opts['pro_key'] ?? '' );
          $hand_lang = str_starts_with( get_user_locale(), 'de' ) ? 'de' : 'en';
          if ( ! $trial_over && preg_match( '/^LLMS-[A-Z2-9]{4}-[A-Z2-9]{4}-[A-Z2-9]{4}-[A-Z2-9]{4}$/', $hand_key ) ) : ?>
          <form method="post" action="https://llmstxtgenerator.de/api/license.php?action=handoff" target="_blank" rel="noopener" style="margin-top:12px">
            <input type="hidden" name="key" value="<?php echo esc_attr( $hand_key ); ?>">
            <input type="hidden" name="lang" value="<?php echo esc_attr( $hand_lang ); ?>">
            <input type="hidden" name="ref" value="wp-plugin">
            <input type="hidden" name="to" value="<?php echo esc_attr( '/audit.php?url=' . rawurlencode( home_url( '/' ) ) ); ?>">
            <button type="submit" class="button button-primary llmstxt-upsell-btn"><?php esc_html_e( 'Open the full GEO audit on aiready.tools →', 'aiready-llms-txt-generator' ); ?></button>
          </form>
          <p class="description" style="margin-top:6px"><?php esc_html_e( 'All 8 modules, prioritised actions with code templates, live AI mention check. Your key signs you in – no new account.', 'aiready-llms-txt-generator' ); ?></p>
        <?php endif; ?>
        <p class="description" style="margin-top:10px">
          <?php /* translators: %s: link to the free industry FAQ finder on aiready.tools */
          printf( wp_kses( __( '<a href="%s" target="_blank" rel="noopener">Questions your industry asks the AI (FAQ finder, free) →</a>', 'aiready-llms-txt-generator' ), [ 'a' => [ 'href' => true, 'target' => true, 'rel' => true ] ] ),
            esc_url( 'https://aiready.tools/' . ( $hand_lang === 'de' ? 'de/' : '' ) . 'faq?url=' . rawurlencode( wp_parse_url( home_url(), PHP_URL_HOST ) ) . '&ref=wp-plugin' ) ); ?>
        </p>
      </div>
      <?php else : ?>
      <div class="llmstxt-card llmstxt-card--upsell">
        <h3>🚀 <?php esc_html_e( 'Upgrade to Pro', 'aiready-llms-txt-generator' ); ?></h3>
        <p><?php esc_html_e( 'The free version reads your site data. Pro uses our full crawler with:', 'aiready-llms-txt-generator' ); ?></p>
        <ul class="llmstxt-feature-list">
          <li><?php echo $llmstxt_chip; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( '– price, brand, availability and SKU per product', 'aiready-llms-txt-generator' ); ?></li>
          <li><?php esc_html_e( 'Intent routing (26 customer question types)', 'aiready-llms-txt-generator' ); ?></li>
          <li><?php esc_html_e( 'Categories and brands as separate sections', 'aiready-llms-txt-generator' ); ?></li>
          <li><?php esc_html_e( 'llms.txt and llms-full.txt from a crawl of your pages', 'aiready-llms-txt-generator' ); ?></li>
          <li><?php esc_html_e( 'Auto-update on product changes', 'aiready-llms-txt-generator' ); ?></li>
        </ul>
        <div class="llmstxt-tier-overview">
          <div class="llmstxt-tier-row"><strong><?php esc_html_e( 'Pro Solo',     'aiready-llms-txt-generator' ); ?></strong> · <?php esc_html_e( '10 domains/month', 'aiready-llms-txt-generator' ); ?> · <strong>€4.90</strong>/<?php esc_html_e( 'mo', 'aiready-llms-txt-generator' ); ?></div>
          <div class="llmstxt-tier-row"><strong><?php esc_html_e( 'Pro Business', 'aiready-llms-txt-generator' ); ?></strong> · <?php esc_html_e( 'Unlimited domains', 'aiready-llms-txt-generator' ); ?> · <strong>€9.90</strong>/<?php esc_html_e( 'mo', 'aiready-llms-txt-generator' ); ?></div>
          <div class="llmstxt-tier-row"><strong><?php esc_html_e( 'Agency',       'aiready-llms-txt-generator' ); ?></strong> · <?php esc_html_e( 'REST API access', 'aiready-llms-txt-generator' ); ?> · <strong>€19.90</strong>/<?php esc_html_e( 'mo', 'aiready-llms-txt-generator' ); ?></div>
        </div>
        <p class="description" style="margin-top:6px"><?php esc_html_e( 'Yearly plans: €46.80 / €99 / €190 per year incl. VAT.', 'aiready-llms-txt-generator' ); ?></p>
        <?php // v1.8.6: free 30-day trial (Pro Business, no payment details) — same key for plugin, generator and aiready.tools
          $trial_url = 'https://llmstxtgenerator.de/' . ( str_starts_with( get_user_locale(), 'de' ) ? 'test/' : 'en/trial/' ) . '?ref=wp-plugin'; ?>
        <a href="<?php echo esc_url( $trial_url ); ?>" target="_blank" rel="noopener" class="button button-primary llmstxt-upsell-btn">
          <?php esc_html_e( 'Try everything free for 30 days →', 'aiready-llms-txt-generator' ); ?>
        </a>
        <p class="description" style="margin-top:8px">
          <?php esc_html_e( 'Pro Business for 30 days, no payment details, ends automatically. The key also works in the web generator and on aiready.tools.', 'aiready-llms-txt-generator' ); ?>
        </p>
        <a href="<?php echo esc_url( llmstxt_site_url( 'pro' ) ); ?>" target="_blank" class="button llmstxt-upsell-btn" style="margin-top:6px">
          <?php esc_html_e( 'Get Pro – from €4.90/mo incl. VAT →', 'aiready-llms-txt-generator' ); ?>
        </a>
        <p class="description" style="margin-top:10px">
          <?php // v1.8.7: free industry FAQ finder on aiready.tools (no account)
          /* translators: %s: link to the free industry FAQ finder on aiready.tools */
          printf( wp_kses( __( '<a href="%s" target="_blank" rel="noopener">Questions your industry asks the AI (FAQ finder, free) →</a>', 'aiready-llms-txt-generator' ), [ 'a' => [ 'href' => true, 'target' => true, 'rel' => true ] ] ),
            esc_url( 'https://aiready.tools/' . ( str_starts_with( get_user_locale(), 'de' ) ? 'de/' : '' ) . 'faq?url=' . rawurlencode( wp_parse_url( home_url(), PHP_URL_HOST ) ) . '&ref=wp-plugin' ) ); ?>
        </p>
      </div>
      <?php endif; ?>

      <?php // v1.9.0: free AI mention check on llmstxtgenerator.de — the link carries only the host name and is opened on click
        $llmstxt_host  = (string) wp_parse_url( home_url(), PHP_URL_HOST );
        $llmstxt_is_de = str_starts_with( get_user_locale(), 'de' );
        $mention_url   = 'https://llmstxtgenerator.de/' . ( $llmstxt_is_de ? 'tools/ai-visibility-check/' : 'en/tools/ai-visibility-check/' )
                       . '?domain=' . rawurlencode( $llmstxt_host ) . '&ref=wp-plugin' . ( $llmstxt_is_de ? '#nennung' : '#mention' ); ?>
      <div class="llmstxt-card llmstxt-card--mention">
        <h3>🔎 <?php esc_html_e( 'Does an AI name you?', 'aiready-llms-txt-generator' ); ?></h3>
        <p><?php esc_html_e( 'ChatGPT, Claude and Perplexity are asked live for providers in your industry – your name is never in the question. You see who names you and who is named instead. For local businesses the question includes your region.', 'aiready-llms-txt-generator' ); ?></p>
        <a href="<?php echo esc_url( $mention_url ); ?>" target="_blank" rel="noopener" class="button button-primary llmstxt-upsell-btn"><?php esc_html_e( 'Start the AI mention check →', 'aiready-llms-txt-generator' ); ?></a>
        <p class="description" style="margin-top:8px"><?php esc_html_e( 'Free: one question to all three AIs, once a day, no account. Opens llmstxtgenerator.de; only your domain name is passed on, and only when you click.', 'aiready-llms-txt-generator' ); ?></p>
      </div>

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