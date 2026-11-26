<?php
/**
 * Product selection for llms.txt (since 1.8.0).
 *
 * Ranks WooCommerce products by net revenue instead of units sold, so metre
 * goods and small parts no longer push the real best sellers out of the file.
 * Revenue comes from WooCommerce Analytics (wc_order_product_lookup). When that
 * table has no data for the period (e.g. orders imported without an analytics
 * sync), units sold × current price is used as an estimate.
 *
 * Only product IDs and URLs leave this class — revenue figures are never sent
 * to the Pro API.
 *
 * @package LLMs_Txt_Generator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Selects and orders the products that go into llms.txt / llms-full.txt.
 */
class LLMSTXT_Product_Selector {

	/** Allowed sort modes. */
	const SORTS = array( 'revenue_3', 'revenue_6', 'revenue_12', 'revenue_24', 'sales', 'date' );

	/** Category names that usually hold accessories (only used as a suggestion in the UI). */
	const ACCESSORY_PATTERN = '/kabel|stecker|sicherung|klemme|adapter|befestigung|montage|zubeh|schraube|cable|connector|fuse|clamp|mount|bracket|accessor|spare/iu';

	/** Order statuses that never count as revenue. */
	const IGNORED_STATUSES = array( 'wc-cancelled', 'wc-failed', 'wc-refunded', 'wc-pending', 'wc-checkout-draft', 'wc-trash' );

	/**
	 * Normalised product settings with defaults.
	 *
	 * Defaults are neutral on purpose: a minimum price or excluded categories
	 * would hide most items in shops with a low-price range, so both are off
	 * until the site owner sets them.
	 *
	 * @param array<string,mixed> $opts Plugin settings.
	 * @return array{sort:string,instock_only:bool,min_price:float,exclude_cats:int[],max_llms:int,max_full:int}
	 */
	public static function settings( array $opts ): array {
		$sort = (string) ( $opts['product_sort'] ?? 'revenue_12' );
		return array(
			'sort'         => in_array( $sort, self::SORTS, true ) ? $sort : 'revenue_12',
			'instock_only' => array_key_exists( 'product_instock_only', $opts ) ? (bool) $opts['product_instock_only'] : true,
			'min_price'    => max( 0.0, (float) ( $opts['product_min_price'] ?? 0 ) ),
			'exclude_cats' => array_values( array_filter( array_map( 'intval', (array) ( $opts['product_exclude_cats'] ?? array() ) ) ) ),
			'max_llms'     => min( 500, max( 5, (int) ( $opts['max_products'] ?? 50 ) ) ),
			'max_full'     => min( 500, max( 5, (int) ( $opts['max_products_full'] ?? 30 ) ) ),
		);
	}

	/**
	 * Select products.
	 *
	 * @param array<string,mixed> $opts  Plugin settings.
	 * @param int                 $limit Number of products to return.
	 * @return array{ids:int[],source:string,skipped:array<string,int>}
	 *         source: revenue | estimate | sales | date
	 */
	public static function select( array $opts, int $limit ): array {
		$s     = self::settings( $opts );
		$empty = array( 'ids' => array(), 'source' => 'none', 'skipped' => array() );
		if ( ! function_exists( 'wc_get_product' ) || $limit < 1 ) {
			return $empty;
		}

		$candidates = self::candidates( $s );
		if ( ! $candidates ) {
			return $empty;
		}

		list( $ranked, $source ) = self::rank( $candidates, $s['sort'] );

		$ids     = array();
		$skipped = array( 'min_price' => 0, 'not_visible' => 0 );
		foreach ( $ranked as $id ) {
			if ( count( $ids ) >= $limit ) {
				break;
			}
			$product = wc_get_product( $id );
			if ( ! $product || ! $product->is_visible() ) {
				++$skipped['not_visible'];
				continue;
			}
			if ( $s['min_price'] > 0 && self::gross_price( $product ) < $s['min_price'] ) {
				++$skipped['min_price'];
				continue;
			}
			$ids[] = (int) $id;
		}

		/**
		 * Filters the final, ordered list of product IDs for llms.txt.
		 *
		 * @since 1.8.0
		 * @param int[]  $ids    Product IDs in output order.
		 * @param string $source Ranking source: revenue, estimate, sales or date.
		 * @param array  $s      Normalised product settings.
		 */
		$ids = array_values( array_unique( array_map( 'intval', (array) apply_filters( 'llmstxt_product_list', $ids, $source, $s ) ) ) );

		return array( 'ids' => $ids, 'source' => $source, 'skipped' => $skipped );
	}

	/**
	 * Candidate product IDs after stock and category filters.
	 *
	 * @param array $s Normalised settings.
	 * @return int[]
	 */
	private static function candidates( array $s ): array {
		$tax = array(
			array(
				'taxonomy' => 'product_visibility',
				'field'    => 'name',
				'terms'    => array( 'exclude-from-catalog' ),
				'operator' => 'NOT IN',
			),
		);
		if ( $s['exclude_cats'] ) {
			$tax[] = array(
				'taxonomy'         => 'product_cat',
				'field'            => 'term_id',
				'terms'            => $s['exclude_cats'],
				'operator'         => 'NOT IN',
				'include_children' => true,
			);
		}
		$args = array(
			'post_type'              => 'product',
			'post_status'            => 'publish',
			'has_password'           => false,
			'posts_per_page'         => -1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
			'suppress_filters'       => false,
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- runs only on (re)generation, not per request.
			'tax_query'              => $tax,
		);
		if ( $s['instock_only'] ) {
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- runs only on (re)generation.
			$args['meta_query'] = array(
				array(
					'key'   => '_stock_status',
					'value' => 'instock',
				),
			);
		}

		/**
		 * Filters the WP_Query arguments used to collect candidate products.
		 *
		 * @since 1.8.0
		 * @param array $args WP_Query arguments.
		 * @param array $s    Normalised product settings.
		 */
		$args = (array) apply_filters( 'llmstxt_product_query_args', $args, $s );

		$q = new WP_Query( $args );
		return array_map( 'intval', (array) $q->posts );
	}

	/**
	 * Order candidates. Returns [ordered IDs, source].
	 *
	 * Products with a score come first (highest first); the rest follow by the
	 * estimate, so new or unsold items never outrank proven sellers. Ties are
	 * broken by the older product first — creation date is never a tie-breaker
	 * in favour of new items.
	 *
	 * @param int[]  $ids  Candidate IDs.
	 * @param string $sort Sort mode.
	 * @return array{0:int[],1:string}
	 */
	private static function rank( array $ids, string $sort ): array {
		if ( 'date' === $sort ) {
			$dates = self::post_dates( $ids );
			arsort( $dates );
			return array( array_map( 'intval', array_keys( $dates ) ), 'date' );
		}

		$estimate = self::estimates( $ids, 'sales' === $sort );
		$source   = 'sales' === $sort ? 'sales' : 'estimate';
		$primary  = array();

		if ( 0 === strpos( $sort, 'revenue_' ) ) {
			$months  = (int) substr( $sort, 8 );
			$primary = self::revenue( $ids, $months );
			if ( $primary ) {
				$source = 'revenue';
			}
		}

		$score = array();
		foreach ( $ids as $id ) {
			$score[ $id ] = array( $primary[ $id ] ?? 0.0, $estimate[ $id ] ?? 0.0, -$id );
		}
		uasort(
			$score,
			static function ( $a, $b ) {
				return array( $b[0], $b[1], $b[2] ) <=> array( $a[0], $a[1], $a[2] );
			}
		);
		return array( array_map( 'intval', array_keys( $score ) ), $source );
	}

	/**
	 * Net revenue per product (variations roll up to the parent) for the last N months.
	 *
	 * @param int[] $ids    Candidate IDs.
	 * @param int   $months Period in months.
	 * @return array<int,float> Only products with revenue > 0.
	 */
	private static function revenue( array $ids, int $months ): array {
		global $wpdb;
		$lookup = $wpdb->prefix . 'wc_order_product_lookup';
		$stats  = $wpdb->prefix . 'wc_order_stats';
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- read-only check, result not cacheable across requests.
		if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $lookup ) ) !== $lookup ) {
			return array();
		}
		$since  = gmdate( 'Y-m-d H:i:s', strtotime( '-' . max( 1, $months ) . ' months' ) );
		$ignore = implode( ',', array_fill( 0, count( self::IGNORED_STATUSES ), '%s' ) );
		$out    = array();
		$wanted = array_flip( $ids );

		// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter -- table names from $wpdb->prefix; values prepared.
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT l.product_id AS id, SUM(l.product_net_revenue) AS rev
				   FROM {$lookup} l
				   JOIN {$stats} s ON s.order_id = l.order_id
				  WHERE l.date_created >= %s
				    AND s.status NOT IN ({$ignore})
				  GROUP BY l.product_id
				 HAVING rev > 0",
				array_merge( array( $since ), self::IGNORED_STATUSES )
			)
		);
		// phpcs:enable

		foreach ( (array) $rows as $r ) {
			$id = (int) $r->id;
			if ( isset( $wanted[ $id ] ) ) {
				$out[ $id ] = (float) $r->rev;
			}
		}
		return $out;
	}

	/**
	 * Estimate per product: units sold × current price (or units only).
	 *
	 * @param int[] $ids        Candidate IDs.
	 * @param bool  $units_only Return units sold instead of the revenue estimate.
	 * @return array<int,float>
	 */
	private static function estimates( array $ids, bool $units_only ): array {
		global $wpdb;
		$out = array();
		foreach ( array_chunk( $ids, 1000 ) as $chunk ) {
			$in = implode( ',', array_fill( 0, count( $chunk ), '%d' ) );
			// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- one %d placeholder per id is built above and filled by prepare().
			$rows = $wpdb->get_results(
				$wpdb->prepare(
					"SELECT p.ID AS id,
					        CAST(COALESCE(ts.meta_value, 0) AS DECIMAL(20,4)) AS units,
					        CAST(COALESCE(pr.meta_value, 0) AS DECIMAL(20,4)) AS price
					   FROM {$wpdb->posts} p
					   LEFT JOIN {$wpdb->postmeta} ts ON ts.post_id = p.ID AND ts.meta_key = 'total_sales'
					   LEFT JOIN {$wpdb->postmeta} pr ON pr.post_id = p.ID AND pr.meta_key = '_price'
					  WHERE p.ID IN ({$in})",
					$chunk
				)
			);
			// phpcs:enable
			foreach ( (array) $rows as $r ) {
				$out[ (int) $r->id ] = $units_only ? (float) $r->units : (float) $r->units * (float) $r->price;
			}
		}
		return $out;
	}

	/**
	 * Post dates for the "newest first" mode.
	 *
	 * @param int[] $ids Candidate IDs.
	 * @return array<int,string>
	 */
	private static function post_dates( array $ids ): array {
		global $wpdb;
		$out = array();
		foreach ( array_chunk( $ids, 1000 ) as $chunk ) {
			$in = implode( ',', array_fill( 0, count( $chunk ), '%d' ) );
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- one %d placeholder per id is built above and filled by prepare().
			$rows = $wpdb->get_results( $wpdb->prepare( "SELECT ID AS id, post_date AS d FROM {$wpdb->posts} WHERE ID IN ({$in})", $chunk ) );
			foreach ( (array) $rows as $r ) {
				$out[ (int) $r->id ] = (string) $r->d . sprintf( '%012d', (int) $r->id );
			}
		}
		return $out;
	}

	/**
	 * v1.8.1: public product data for the Pro API, so the server does not have to crawl
	 * product pages. Only what the shop already shows publicly — never revenue or sales figures.
	 *
	 * @param int[] $ids Product IDs in output order.
	 * @return array<int,array<string,string>>
	 */
	public static function payload_items( array $ids ): array {
		$items = array();
		foreach ( $ids as $id ) {
			$product = wc_get_product( $id );
			$url     = $product ? get_permalink( $id ) : '';
			if ( ! $product || ! $url ) {
				continue;
			}
			$price = $product->is_type( 'variable' )
				? (float) $product->get_variation_price( 'min', true )
				: (float) wc_get_price_to_display( $product );
			$stock = array(
				'instock'     => 'InStock',
				'outofstock'  => 'OutOfStock',
				'onbackorder' => 'BackOrder',
			);
			$items[] = array(
				'url'          => $url,
				'name'         => self::plain( $product->get_name() ),
				'price'        => $price > 0 ? number_format( $price, 2, '.', '' ) : '',
				'currency'     => get_woocommerce_currency(),
				'availability' => $stock[ $product->get_stock_status() ] ?? '',
				'brand'        => self::brand( $product ),
				'sku'          => (string) $product->get_sku(),
				'desc'         => self::description( $product ),
			);
		}
		return $items;
	}

	/**
	 * Brand from WooCommerce Brands (9.6+), common brand plugins or a "Marke"/"Brand" attribute.
	 *
	 * @param WC_Product $product Product.
	 */
	private static function brand( WC_Product $product ): string {
		foreach ( array( 'product_brand', 'pwb-brand', 'yith_product_brand' ) as $tax ) {
			if ( taxonomy_exists( $tax ) ) {
				$terms = get_the_terms( $product->get_id(), $tax );
				if ( is_array( $terms ) && $terms ) {
					return self::plain( $terms[0]->name );
				}
			}
		}
		foreach ( array( 'marke', 'brand', 'hersteller', 'manufacturer' ) as $attr ) {
			$value = $product->get_attribute( $attr );
			if ( '' !== $value ) {
				return self::plain( $value );
			}
		}
		return '';
	}

	/**
	 * SEO meta description (Yoast, Rank Math, SEOPress) if it holds plain text, else the short
	 * description, else the description — cut after a whole sentence, max. 300 characters.
	 *
	 * @param WC_Product $product Product.
	 */
	private static function description( WC_Product $product ): string {
		$id = $product->get_id();
		foreach ( array( '_yoast_wpseo_metadesc', 'rank_math_description', '_seopress_titles_desc' ) as $key ) {
			$raw = (string) get_post_meta( $id, $key, true );
			// v1.8.4: only template variables (%%excerpt%%, %title%) disqualify a description. Before, any
			// "%" did – so "20 % more runtime" was discarded and the raw short description was used instead.
			if ( '' !== $raw && preg_match( '/%%?[a-z][a-z0-9_]*%%?/i', $raw ) && '_yoast_wpseo_metadesc' === $key && function_exists( 'wpseo_replace_vars' ) ) {
				$raw = (string) wpseo_replace_vars( $raw, get_post( $id ) );
			}
			$meta = self::plain( $raw );
			if ( '' !== $meta && ! preg_match( '/%%?[a-z][a-z0-9_]*%%?/i', $meta ) ) {
				return self::cut( $meta );
			}
		}
		$text = self::plain( $product->get_short_description() );
		if ( '' === $text ) {
			$text = self::plain( $product->get_description() );
		}
		return self::cut( $text );
	}

	/**
	 * Plain text: no tags, no shortcodes, entities decoded, whitespace collapsed.
	 *
	 * Since 1.8.4 block boundaries become separators: wp_strip_all_tags() glued list items and
	 * paragraphs together ("…LeistungsgewichtBifazial: …"). A list item ends with ". " unless it
	 * already ends with punctuation; paragraphs, line breaks and cells become a space.
	 *
	 * @param string $text Raw text.
	 */
	public static function plain( string $text ): string {
		$text = strip_shortcodes( $text );
		$text = (string) preg_replace( '#</li\s*>#i', "\x1F", $text );
		$text = (string) preg_replace( '#<br\s*/?>|</?(?:p|div|ul|ol|li|h[1-6]|tr|td|th|dd|dt|blockquote|section|article|table)\b[^>]*>#i', ' ', $text );
		$text = html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		$text = trim( (string) preg_replace( '/[ \t\r\n\f\v]+/u', ' ', $text ) );
		$text = (string) preg_replace( '/\s*\x1F\s*/u', '. ', $text );
		$text = (string) preg_replace( '/([.!?:;])\. /u', '$1 ', $text . ' ' );
		return trim( (string) preg_replace( '/\s+/u', ' ', $text ) );
	}

	/**
	 * Cut to max. 300 characters, preferably after a full sentence.
	 *
	 * @param string $text Plain text.
	 */
	private static function cut( string $text ): string {
		if ( mb_strlen( $text ) <= 300 ) {
			return $text;
		}
		$part = mb_substr( $text, 0, 300 );
		$dot  = max( (int) mb_strrpos( $part, '. ' ), (int) mb_strrpos( $part, '! ' ), (int) mb_strrpos( $part, '? ' ) );
		if ( $dot > 120 ) {
			return mb_substr( $part, 0, $dot + 1 );
		}
		$space = (int) mb_strrpos( $part, ' ' );
		return rtrim( mb_substr( $part, 0, $space > 0 ? $space : 300 ), ' ,;:–-' ) . ' …';
	}

	/**
	 * Store the outcome of the last selection for the settings page.
	 *
	 * @param array  $sel  Result of select().
	 * @param string $mode 'free' or 'pro'.
	 */
	public static function remember( array $sel, string $mode ): void {
		update_option(
			'llmstxt_last_product_selection',
			array(
				'source'  => (string) ( $sel['source'] ?? 'none' ),
				'count'   => count( (array) ( $sel['ids'] ?? array() ) ),
				'skipped' => (array) ( $sel['skipped'] ?? array() ),
				'mode'    => $mode,
				'time'    => current_time( 'mysql' ),
			),
			false
		);
	}

	/**
	 * Gross price (incl. tax) as shown to customers; for variable products the lowest variation price.
	 *
	 * @param WC_Product $product Product.
	 */
	public static function gross_price( WC_Product $product ): float {
		$price = $product->get_price();
		if ( '' === $price || null === $price ) {
			return 0.0;
		}
		return (float) wc_get_price_including_tax( $product, array( 'price' => (float) $price ) );
	}

	/**
	 * Product categories whose name looks like accessories — offered as a suggestion only.
	 *
	 * @return int[] Term IDs.
	 */
	public static function accessory_category_suggestions(): array {
		$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) );
		if ( is_wp_error( $terms ) ) {
			return array();
		}
		$out = array();
		foreach ( $terms as $t ) {
			if ( preg_match( self::ACCESSORY_PATTERN, $t->name . ' ' . $t->slug ) ) {
				$out[] = (int) $t->term_id;
			}
		}
		return $out;
	}

	/**
	 * Path of the WooCommerce product permalink base, e.g. "/produkt/". Empty if not determinable.
	 */
	public static function product_base_path(): string {
		if ( ! function_exists( 'wc_get_permalink_structure' ) ) {
			return '';
		}
		$base = (string) ( wc_get_permalink_structure()['product_rewrite_slug'] ?? '' );
		$base = trim( preg_replace( '#%[^%]+%#', '', $base ), '/' );
		return '' === $base ? '' : '/' . $base . '/';
	}
}
