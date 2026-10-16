<?php
/**
 * Content generator: builds llms.txt from WordPress data (free mode)
 * or triggers the Pro API call (Pro mode).
 *
 * @package LLMs_Txt_Generator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generates llms.txt content from WordPress data or via the Pro API.
 */
class LLMSTXT_Generator {

	/** @var array<string,mixed> Plugin settings. */
	private array $opts;

	/** @var string Site name, cached for title cleaning. */
	private string $site_name;

	/** @var array<string> Cached robots.txt Disallow paths. */
	private array $robots_disallows = array();

	/** @var bool Whether robots.txt has been loaded. */
	private bool $robots_loaded = false;

	public function __construct() {
		$this->opts      = get_option( 'llmstxt_settings', array() );
		$this->site_name = get_bloginfo( 'name' );
	}

	// ── Public entry point ────────────────────────────────────────────────────

	/**
	 * Generate content and persist to file.
	 *
	 * @return bool True on success.
	 */
	public function generate_and_save(): bool {
		$mode = $this->opts['mode'] ?? 'free';

		$ok = ( 'pro' === $mode && ! empty( $this->opts['pro_key'] ) )
			? $this->generate_pro()
			: $this->generate_free();

		// v1.7.2: remember first successful generation + count (used for the one-time review notice)
		if ( $ok ) {
			if ( ! get_option( 'llmstxt_first_generated' ) ) {
				update_option( 'llmstxt_first_generated', time(), false );
			}
			update_option( 'llmstxt_generate_count', (int) get_option( 'llmstxt_generate_count', 0 ) + 1, false );
		}

		return $ok;
	}

	// ── Pro mode (API) ────────────────────────────────────────────────────────

	/**
	 * Generate via the remote API and save the returned files.
	 */
	private function generate_pro(): bool {
		$client = new LLMSTXT_API_Client( $this->opts['pro_key'] );
		$result = $client->generate( home_url(), $this->pro_product_payload() ); // v1.8.0

		if ( is_wp_error( $result ) ) {
			update_option( 'llmstxt_last_error', $result->get_error_message() );
			return false;
		}

		// v1.7.3: filter and domain check run BEFORE anything is written.
		$files = array();
		foreach ( $result as $filename => $content ) {
			$type    = ( 'llms-full.txt' === $filename ) ? 'full' : 'standard';
			$content = $this->sanitize_api_content( (string) $content );
			/** This filter is documented in build_content(). Since 1.7.3 it also runs in Pro mode. */
			$content = (string) apply_filters( 'llmstxt_content', $content, $type );
			$files[] = array( $type, $content );
		}

		foreach ( $files as $file ) {
			$report = self::domain_report( $file[1] );
			if ( $report['conflict'] ) {
				update_option( 'llmstxt_domain_conflict', $report + array( 'time' => current_time( 'mysql' ) ), false );
				update_option(
					'llmstxt_last_error',
					sprintf(
						/* translators: 1: foreign host name(s), 2: host name of this site */
						__( 'Domain conflict: the generated file points to %1$s, but this site runs on %2$s. The file was not written. Run "Generate now" again in a few minutes; if the message persists, check your sitemap for old URLs.', 'aiready-llms-txt-generator' ),
						implode( ', ', $report['hosts'] ? $report['hosts'] : array( $report['source_host'] ) ),
						$report['home']
					)
				);
				return false;
			}
		}

		$written = false;
		foreach ( $files as $file ) {
			if ( LLMSTXT_File_Writer::write( $file[1], $file[0] ) ) {
				$written = true;
				/**
				 * Fires after a llms file has been written.
				 *
				 * @since 1.7.3
				 * @param string $filename 'llms.txt' or 'llms-full.txt'.
				 * @param string $content  Written content.
				 * @param string $mode     'pro' or 'free'.
				 */
				do_action( 'llmstxt_after_write', 'full' === $file[0] ? 'llms-full.txt' : 'llms.txt', $file[1], 'pro' );
			}
		}

		if ( ! $written ) {
			update_option( 'llmstxt_last_error', __( 'API returned data but file could not be written. Check uploads directory permissions.', 'aiready-llms-txt-generator' ) );
			return false;
		}

		update_option( 'llmstxt_last_generated', current_time( 'mysql' ) );
		update_option( 'llmstxt_last_pro_meta', $client->last_meta );   // v1.7.0: Drill-Down counters + partial flag
		update_option( 'llmstxt_generated_host', self::norm_host( home_url() ) );   // v1.7.3: host drift detection
		delete_option( 'llmstxt_domain_conflict' );
		delete_option( 'llmstxt_last_error' );
		return true;
	}

	/**
	 * Sanitise content returned by the Pro API.
	 *
	 * @param string $content Raw API response content.
	 * @return string Sanitised content.
	 */
	private function sanitize_api_content( string $content ): string {
		$site_name = preg_quote( $this->site_name, '/' );
		$content   = preg_replace(
			'/\[([^\]]+?)\s*[\x{2013}\x{2014}]\s*' . $site_name . '\s*\]/u',
			'[$1]',
			$content
		) ?? $content;

		$host    = wp_parse_url( home_url(), PHP_URL_HOST ) ?? '';
		if ( $host && $host !== $this->site_name ) {
			$host_q  = preg_quote( $host, '/' );
			$content = preg_replace(
				'/\[([^\]]+?)\s*[\x{2013}\x{2014}]\s*' . $host_q . '\s*\]/u',
				'[$1]',
				$content
			) ?? $content;
		}

		$content = str_replace( "\xC2\xB7", '-', $content );
		$content = str_replace( [ "\xE2\x80\x93", "\xE2\x80\x94" ], '-', $content );

		return $content;
	}

	// ── v1.7.3: Domain consistency ───────────────────────────────────────────

	/**
	 * Normalise a URL or host: lowercase, no port, no leading "www.".
	 *
	 * @param string $url_or_host URL or bare host.
	 * @return string
	 */
	public static function norm_host( string $url_or_host ): string {
		$host = str_contains( $url_or_host, '://' ) ? (string) wp_parse_url( $url_or_host, PHP_URL_HOST ) : $url_or_host;
		$host = strtolower( trim( $host, " .\t\n\r" ) );
		return (string) preg_replace( '/^www\./', '', $host );
	}

	/**
	 * Check whether the URLs in a llms.txt belong to the current site.
	 *
	 * A conflict is reported when the "Source:"/"Quelle:" header points to another
	 * host, or when at least half of all linked URLs point to other hosts (typical
	 * after moving a site from a staging to a live domain).
	 *
	 * @param string $content File content.
	 * @return array{home:string,total:int,foreign:int,hosts:array<int,string>,source_host:string,conflict:bool}
	 */
	public static function domain_report( string $content ): array {
		$home    = self::norm_host( home_url() );
		$allowed = (array) apply_filters( 'llmstxt_allowed_hosts', array( $home, 'llmstxtgenerator.de', 'aiready.tools' ) );
		$allowed = array_map( array( __CLASS__, 'norm_host' ), $allowed );

		$source_host = '';
		if ( preg_match( '/(?:Quelle|Source):\s*(https?:\/\/[^\s)]+)/iu', $content, $m ) ) {
			$source_host = self::norm_host( $m[1] );
		}

		preg_match_all( '#https?://[^\s<>"\'()\[\]]+#i', $content, $all );
		$total   = 0;
		$foreign = 0;
		$hosts   = array();
		foreach ( $all[0] as $url ) {
			$host = self::norm_host( $url );
			if ( '' === $host || in_array( $host, array( 'llmstxtgenerator.de', 'aiready.tools' ), true ) ) {
				continue; // generator credit lines are not site links
			}
			++$total;
			if ( ! in_array( $host, $allowed, true ) ) {
				++$foreign;
				$hosts[ $host ] = true;
			}
		}

		$source_bad = ( '' !== $source_host && ! in_array( $source_host, $allowed, true ) );
		$share_bad  = ( $total > 0 && ( $foreign / $total ) >= 0.5 );

		return array(
			'home'        => $home,
			'total'       => $total,
			'foreign'     => $foreign,
			'hosts'       => array_slice( array_keys( $hosts ), 0, 5 ),
			'source_host' => $source_host,
			'conflict'    => $source_bad || $share_bad,
		);
	}

	/**
	 * v1.8.0: ordered product URLs for the Pro API. Only URLs leave the site, never revenue figures.
	 * With WooCommerce active the list is always sent, so the server lists exactly these products
	 * (an empty list means: no products, e.g. when "WooCommerce products" is switched off).
	 *
	 * @return array<string,mixed>
	 */
	private function pro_product_payload(): array {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return array();
		}
		$s    = LLMSTXT_Product_Selector::settings( $this->opts );
		$urls = array();
		if ( ! empty( $this->opts['include_products'] ) ) {
			$sel = LLMSTXT_Product_Selector::select( $this->opts, max( $s['max_llms'], $s['max_full'] ) );
			$urls = LLMSTXT_Product_Selector::payload_items( $sel['ids'] ); // v1.8.1: public product data, the server no longer crawls these pages
			LLMSTXT_Product_Selector::remember( $sel, 'pro' );
		}
		return array(
			'products'          => $urls,
			'product_base'      => LLMSTXT_Product_Selector::product_base_path(),
			'max_products'      => $s['max_llms'],
			'max_products_full' => $s['max_full'],
		);
	}

	// ── Free mode (standalone) ────────────────────────────────────────────────

	/**
	 * Generate from local WordPress data and save.
	 */
	private function generate_free(): bool {
		$content = $this->build_content( 'standard' );

		if ( ! LLMSTXT_File_Writer::write( $content, 'standard' ) ) {
			update_option(
				'llmstxt_last_error',
				__( 'Could not write llms.txt. Check that the uploads directory is writable.', 'aiready-llms-txt-generator' )
			);
			return false;
		}

		// Also cache for /llms-full.txt (same content in free mode).
		LLMSTXT_File_Writer::write( $content, 'full' );

		/** This action is documented in generate_pro(). */
		do_action( 'llmstxt_after_write', 'llms.txt', $content, 'free' );
		update_option( 'llmstxt_generated_host', self::norm_host( home_url() ) );   // v1.7.3
		delete_option( 'llmstxt_domain_conflict' );

		update_option( 'llmstxt_last_generated', current_time( 'mysql' ) );
		delete_option( 'llmstxt_last_error' );
		return true;
	}

	// ── Content builder ───────────────────────────────────────────────────────

	/**
	 * Build the llms.txt string from WordPress data.
	 *
	 * @param string $type 'standard' or 'full'.
	 * @return string The generated content.
	 */
	public function build_content( string $type = 'standard' ): string {
		$name    = $this->site_name;
		$tagline = $this->clean_text( get_bloginfo( 'description' ) );
		$url     = home_url();
		$lang    = $this->detect_language();

		$lines = array();

		// ── Header ─────────────────────────────────────────────────────────
		$lines[] = "# {$name}";
		$lines[] = '';

		if ( $tagline ) {
			$lines[] = "> {$tagline}";
			$lines[] = '';
		}

		// ── About ──────────────────────────────────────────────────────────
		$about   = $this->get_about_page_excerpt();
		$lines[] = '## About';
		$lines[] = $about ? $about : "{$name} – {$tagline}";
		$lines[] = "- URL: {$url}";
		if ( $lang ) {
			$lines[] = "- Language: {$lang}";
		}
		$lines[] = '';

		// ── Products (WooCommerce) ─────────────────────────────────────────
		if ( ! empty( $this->opts['include_products'] ) && class_exists( 'WooCommerce' ) ) {
			$products_section = LLMSTXT_WooCommerce::build_section(
				(int) ( $this->opts['max_products'] ?? 50 )
			);
			if ( $products_section ) {
				$lines[] = $products_section;
				$lines[] = '';
			}
		}

		// ── Pages ─────────────────────────────────────────────────────────
		if ( ! empty( $this->opts['include_pages'] ) ) {
			$pages_section = $this->build_pages_section();
			if ( $pages_section ) {
				$lines[] = $pages_section;
				$lines[] = '';
			}
		}

		// ── Blog / Posts ──────────────────────────────────────────────────
		if ( ! empty( $this->opts['include_posts'] ) ) {
			$posts_section = $this->build_posts_section();
			if ( $posts_section ) {
				$lines[] = $posts_section;
				$lines[] = '';
			}
		}

		// ── Custom sections ───────────────────────────────────────────────
		$custom = trim( $this->opts['custom_sections'] ?? '' );
		if ( $custom ) {
			$lines[] = $custom;
			$lines[] = '';
		}

		// ── Contact ───────────────────────────────────────────────────────
		$admin_email = get_option( 'admin_email' );
		$lines[]     = '## Contact';
		$lines[]     = "- Email: {$admin_email}";
		$lines[]     = "- Website: {$url}";
		$lines[]     = '';

		// ── Footer ────────────────────────────────────────────────────────
		$lines[] = '---';
		$lines[] = '> Generated by [LLMs.txt Generator](https://llmstxtgenerator.de/)';
		$lines[] = '> Updated: ' . current_time( 'Y-m-d' );

		$content = implode( "\n", $lines );

		/**
		 * Filters the generated llms.txt content.
		 *
		 * @param string $content The generated content.
		 * @param string $type    'standard' or 'full'.
		 */
		return (string) apply_filters( 'llmstxt_content', $content, $type );
	}

	// ── Section builders ──────────────────────────────────────────────────────

	/**
	 * Build the ## Pages section.
	 */
	private function build_pages_section(): string {
		$pages = get_pages(
			array(
				'post_status' => 'publish',
				'number'      => 20,
				'sort_column' => 'menu_order',
				// phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
				'exclude'     => $this->get_excluded_page_ids(),
			)
		);

		if ( empty( $pages ) ) {
			return '';
		}

		$lines = array( '## Pages' );
		foreach ( $pages as $page ) {
			$url = get_permalink( $page );
			// Skip noindexed and manually excluded URLs.
			if ( $this->is_noindexed( $page->ID ) || $this->is_url_excluded( (string) $url ) ) {
				continue;
			}
			$title   = $this->clean_title( $page->post_title );
			$excerpt = $this->get_excerpt( $page );
			$lines[] = "- [{$title}]({$url})" . ( $excerpt ? ": {$excerpt}" : '' );
		}

		// Return empty if only header.
		if ( count( $lines ) <= 1 ) {
			return '';
		}

		return implode( "\n", $lines );
	}

	/**
	 * Build the ## Blog section.
	 */
	private function build_posts_section(): string {
		$max   = (int) ( $this->opts['max_posts'] ?? 20 );
		$posts = get_posts(
			array(
				'post_status' => 'publish',
				'numberposts' => $max,
				'orderby'     => 'date',
				'order'       => 'DESC',
				'post_type'   => 'post',
			)
		);

		if ( empty( $posts ) ) {
			return '';
		}

		$lines = array( '## Blog' );
		foreach ( $posts as $post ) {
			$url = get_permalink( $post );
			// Skip noindexed and manually excluded URLs.
			if ( $this->is_noindexed( $post->ID ) || $this->is_url_excluded( (string) $url ) ) {
				continue;
			}
			$title   = $this->clean_title( $post->post_title );
			$excerpt = $this->get_excerpt( $post );
			$date    = get_the_date( 'Y-m-d', $post );
			$line    = "- [{$title}]({$url}) ({$date})";
			if ( $excerpt ) {
				$line .= ": {$excerpt}";
			}
			$lines[] = $line;
		}

		// Return empty if only header.
		if ( count( $lines ) <= 1 ) {
			return '';
		}

		return implode( "\n", $lines );
	}

	// ── noindex detection ─────────────────────────────────────────────────────

	/**
	 * Check whether a post is marked noindex by any supported SEO plugin
	 * or by WordPress core.
	 *
	 * Supports: WordPress core, Yoast SEO, Rank Math, SEOPress, All in One SEO.
	 *
	 * @param int $post_id Post ID.
	 * @return bool True if the post should be excluded from llms.txt.
	 */
	private function is_noindexed( int $post_id ): bool {

		// ── 1. WordPress core: "Discourage search engines" ─────────────────
		if ( '0' === get_option( 'blog_public' ) ) {
			return true;
		}

		// ── 2. Yoast SEO ───────────────────────────────────────────────────
		if ( defined( 'WPSEO_VERSION' ) ) {
			$robots = get_post_meta( $post_id, '_yoast_wpseo_meta-robots-noindex', true );
			if ( '1' === (string) $robots ) {
				return true;
			}
		}

		// ── 3. Rank Math ───────────────────────────────────────────────────
		if ( defined( 'RANK_MATH_VERSION' ) ) {
			$robots = get_post_meta( $post_id, 'rank_math_robots', true );
			if ( is_array( $robots ) && in_array( 'noindex', $robots, true ) ) {
				return true;
			}
		}

		// ── 4. SEOPress ────────────────────────────────────────────────────
		if ( defined( 'SEOPRESS_VERSION' ) ) {
			// Global noindex.
			$global = get_post_meta( $post_id, '_seopress_robots_index', true );
			if ( 'yes' === $global ) {
				return true;
			}
			// Per-post noindex string (SEOPress Pro stores "noindex").
			$str = get_post_meta( $post_id, '_seopress_robots_noindex', true );
			if ( 'yes' === $str || '1' === (string) $str ) {
				return true;
			}
		}

		// ── 5. All in One SEO (AIOSEO) ─────────────────────────────────────
		if ( defined( 'AIOSEO_VERSION' ) ) {
			$robots = get_post_meta( $post_id, '_aioseo_robots_default', true );
			// AIOSEO stores per-post override in _aioseo_robots_noindex.
			$noindex = get_post_meta( $post_id, '_aioseo_robots_noindex', true );
			if ( '1' === (string) $noindex || true === $noindex ) {
				return true;
			}
		}

		return false;
	}

	// ── URL exclusion (manual list + robots.txt) ──────────────────────────────

	/**
	 * Check whether a URL should be excluded based on the user's exclude list
	 * or robots.txt Disallow rules.
	 *
	 * @param string $url Full URL of the page.
	 * @return bool True if the URL should be excluded.
	 */
	private function is_url_excluded( string $url ): bool {
		$path = wp_parse_url( $url, PHP_URL_PATH ) ?? '/';

		// ── Manual exclude list ────────────────────────────────────────────
		$raw = trim( $this->opts['exclude_urls'] ?? '' );
		if ( $raw ) {
			foreach ( preg_split( '/\r\n|\r|\n/', $raw ) as $pattern ) {
				$pattern = trim( $pattern );
				if ( '' === $pattern || str_starts_with( $pattern, '#' ) ) {
					continue; // skip empty lines and comments
				}
				if ( $this->url_matches_pattern( $path, $pattern ) ) {
					return true;
				}
			}
		}

		// ── robots.txt Disallow rules ──────────────────────────────────────
		if ( ! empty( $this->opts['respect_robots_txt'] ) ) {
			foreach ( $this->get_robots_disallows() as $disallow ) {
				if ( '' !== $disallow && $this->url_matches_pattern( $path, $disallow ) ) {
					return true;
				}
			}
		}

		return false;
	}

	/**
	 * Match a URL path against a pattern that may contain a wildcard (*).
	 *
	 * @param string $path    URL path (e.g. /shop/product/).
	 * @param string $pattern Pattern (e.g. /shop/*, /private/).
	 * @return bool
	 */
	private function url_matches_pattern( string $path, string $pattern ): bool {
		// Exact match.
		if ( $path === $pattern ) {
			return true;
		}

		// Prefix match: /shop/ matches /shop/anything.
		if ( str_ends_with( $pattern, '/' ) && str_starts_with( $path, $pattern ) ) {
			return true;
		}

		// Wildcard match: convert * to regex.
		if ( str_contains( $pattern, '*' ) ) {
			$regex = '#^' . str_replace( '\*', '.*', preg_quote( $pattern, '#' ) ) . '#';
			if ( preg_match( $regex, $path ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Fetch and parse Disallow rules from the site's robots.txt.
	 * Results are cached per request (not persisted).
	 *
	 * @return string[] Array of disallowed path patterns.
	 */
	private function get_robots_disallows(): array {
		if ( $this->robots_loaded ) {
			return $this->robots_disallows;
		}

		$this->robots_loaded    = true;
		$this->robots_disallows = array();

		$robots_url = home_url( '/robots.txt' );
		$response   = wp_remote_get(
			$robots_url,
			array(
				'timeout'    => 5,
				'user-agent' => 'LLMsTxt-Generator/' . LLMSTXT_VERSION,
			)
		);

		if ( is_wp_error( $response ) ) {
			return $this->robots_disallows;
		}

		$body = wp_remote_retrieve_body( $response );
		if ( empty( $body ) ) {
			return $this->robots_disallows;
		}

		$in_relevant_block = false; // track User-agent: * blocks
		foreach ( preg_split( '/\r\n|\r|\n/', $body ) as $line ) {
			$line = trim( $line );

			// Detect User-agent: * block.
			if ( stripos( $line, 'user-agent:' ) === 0 ) {
				$agent             = trim( substr( $line, 11 ) );
				$in_relevant_block = ( '*' === $agent );
				continue;
			}

			// Only collect Disallow lines from User-agent: * blocks.
			if ( $in_relevant_block && stripos( $line, 'disallow:' ) === 0 ) {
				$path = trim( substr( $line, 9 ) );
				if ( '' !== $path ) {
					$this->robots_disallows[] = $path;
				}
			}
		}

		return $this->robots_disallows;
	}

	// ── Helpers ───────────────────────────────────────────────────────────────

	/**
	 * Strip site-name suffix appended by SEO plugins.
	 *
	 * @param string $title Raw post_title from database.
	 * @return string Cleaned title.
	 */
	private function clean_title( string $title ): string {
		if ( ! $this->site_name ) {
			return trim( $title );
		}

		$escaped = preg_quote( $this->site_name, '/' );
		$result  = preg_replace( '/\s*[\x{2013}\x{2014}\x{007C}\-]\s*' . $escaped . '\s*$/u', '', $title );

		if ( null === $result ) {
			$result = $title;
		}

		$separators = array( ' \xe2\x80\x93 ', ' \xe2\x80\x94 ', ' | ', ' - ' );
		foreach ( $separators as $sep ) {
			$suffix = $sep . $this->site_name;
			if ( str_ends_with( $result, $suffix ) ) {
				$result = substr( $result, 0, -strlen( $suffix ) );
				break;
			}
		}

		return trim( $result );
	}

	/**
	 * Sanitize plain text: decode HTML entities, strip tags.
	 *
	 * @param string $text Raw text that may contain HTML entities.
	 * @return string Clean plain text.
	 */
	private function clean_text( string $text ): string {
		$text = LLMSTXT_Product_Selector::plain( $text ); // v1.8.4: paragraphs and list items keep their separation
		$text = preg_replace( '/\s*[\x{00B7}\x{2022}\x{2019}]\s*/u', ' ', $text ) ?? $text;

		if ( $this->site_name ) {
			$escaped = preg_quote( $this->site_name, '/' );
			$text    = preg_replace( '/\s*[\x{2013}\x{2014}\x{00B7}\x{007C}\-]\s*' . $escaped . '\s*$/u', '', $text ) ?? $text;
		}

		return trim( $text );
	}

	/**
	 * Find an "About" page and return its excerpt.
	 */
	private function get_about_page_excerpt(): string {
		$candidates = array(
			/* translators: Common title of an "About" page, used to auto-detect it. */
			__( 'About', 'aiready-llms-txt-generator' ),
			'About Us',
			'Über uns',
			'Über mich',
		);

		foreach ( $candidates as $title ) {
			$results = get_posts(
				array(
					'post_type'              => 'page',
					'post_status'            => 'publish',
					'title'                  => $title,
					'posts_per_page'         => 1,
					'no_found_rows'          => true,
					'ignore_sticky_posts'    => true,
					'update_post_meta_cache' => false,
					'update_post_term_cache' => false,
				)
			);
			if ( ! empty( $results ) ) {
				return $this->get_excerpt( $results[0], 200 );
			}
		}

		$front_id = (int) get_option( 'page_on_front' );
		if ( $front_id ) {
			$front = get_post( $front_id );
			if ( $front ) {
				return $this->get_excerpt( $front, 200 );
			}
		}

		return '';
	}

	/**
	 * Return a plain-text excerpt for a post, trimmed to $max_chars.
	 *
	 * @param \WP_Post $post      Post object.
	 * @param int      $max_chars Maximum character count.
	 */
	private function get_excerpt( WP_Post $post, int $max_chars = 120 ): string {
		if ( $post->post_excerpt ) {
			return $this->clean_text( $post->post_excerpt );
		}

		$content = $this->clean_text( $post->post_content ?? '' );
		$content = preg_replace( '/\s+/', ' ', trim( $content ) ) ?? '';

		if ( strlen( $content ) > $max_chars ) {
			$content = substr( $content, 0, $max_chars );
			$last_sp = strrpos( $content, ' ' );
			if ( $last_sp ) {
				$content = substr( $content, 0, $last_sp );
			}
			$content .= '…';
		}

		return $content;
	}

	/**
	 * Return an array of page IDs to exclude from the Pages section.
	 * Covers WooCommerce system pages and the site's privacy policy page.
	 *
	 * @return int[]
	 */
	private function get_excluded_page_ids(): array {
		$ids = array();

		$option_keys = array(
			'woocommerce_cart_page_id',
			'woocommerce_checkout_page_id',
			'woocommerce_myaccount_page_id',
			'woocommerce_shop_page_id',
			'woocommerce_terms_page_id',
			'wp_page_for_privacy_policy',
		);

		foreach ( $option_keys as $key ) {
			$id = (int) get_option( $key, 0 );
			if ( $id > 0 ) {
				$ids[] = $id;
			}
		}

		return array_unique( $ids );
	}

	/**
	 * Map the WordPress locale to a human-readable language name.
	 */
	private function detect_language(): string {
		$locale = get_locale();
		$map    = array(
			'de_DE' => 'German',
			'de_AT' => 'German',
			'de_CH' => 'German',
			'en_US' => 'English',
			'en_GB' => 'English',
			'fr_FR' => 'French',
			'es_ES' => 'Spanish',
			'it_IT' => 'Italian',
			'nl_NL' => 'Dutch',
			'pl_PL' => 'Polish',
			'pt_BR' => 'Portuguese',
		);

		return $map[ $locale ] ?? '';
	}
}
