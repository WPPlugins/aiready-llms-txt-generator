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

		if ( 'pro' === $mode && ! empty( $this->opts['pro_key'] ) ) {
			return $this->generate_pro();
		}

		return $this->generate_free();
	}

	// ── Pro mode (API) ────────────────────────────────────────────────────────

	/**
	 * Generate via the remote API and save the returned files.
	 */
	private function generate_pro(): bool {
		$client = new LLMSTXT_API_Client( $this->opts['pro_key'] );
		$result = $client->generate( home_url() );

		if ( is_wp_error( $result ) ) {
			update_option( 'llmstxt_last_error', $result->get_error_message() );
			return false;
		}

		$written = false;
		foreach ( $result as $filename => $content ) {
			$type    = ( 'llms-full.txt' === $filename ) ? 'full' : 'standard';
			$content = $this->sanitize_api_content( (string) $content );
			if ( LLMSTXT_File_Writer::write( $content, $type ) ) {
				$written = true;
			}
		}

		if ( ! $written ) {
			update_option( 'llmstxt_last_error', __( 'API returned data but file could not be written. Check uploads directory permissions.', 'aiready-llms-txt-generator' ) );
			return false;
		}

		update_option( 'llmstxt_last_generated', current_time( 'mysql' ) );
		delete_option( 'llmstxt_last_error' );
		return true;
	}

	/**
	 * Sanitise content returned by the Pro API.
	 *
	 * Removes site-name suffixes appended by the API to every markdown link
	 * (e.g. "[Page Title – example.com](url)" → "[Page Title](url)") and
	 * replaces non-standard Unicode separators with plain ASCII equivalents.
	 *
	 * @param string $content Raw API response content.
	 * @return string Sanitised content.
	 */
	private function sanitize_api_content( string $content ): string {
		// 1. Strip " – SiteName" / " — SiteName" suffix from markdown link labels.
		//    Pattern: [Any text – suffix](url)  →  [Any text](url)
		//    Matches en dash (U+2013) and em dash (U+2014).
		$site_name = preg_quote( $this->site_name, '/' );
		$content   = preg_replace(
			'/\[([^\]]+?)\s*[\x{2013}\x{2014}]\s*' . $site_name . '\s*\]/u',
			'[$1]',
			$content
		) ?? $content;

		// Also strip bare hostname suffix that the API sometimes appends
		// (e.g. "[Title – example.com]" where site_name doesn't match).
		$host    = wp_parse_url( home_url(), PHP_URL_HOST ) ?? '';
		if ( $host && $host !== $this->site_name ) {
			$host_q  = preg_quote( $host, '/' );
			$content = preg_replace(
				'/\[([^\]]+?)\s*[\x{2013}\x{2014}]\s*' . $host_q . '\s*\]/u',
				'[$1]',
				$content
			) ?? $content;
		}

		// 2. Replace middle dot (U+00B7) separator with plain ASCII " - ".
		$content = str_replace( "\xC2\xB7", '-', $content );

		// 3. Replace en dash (U+2013) and em dash (U+2014) that remain
		//    outside of markdown link labels (e.g. in header/meta lines)
		//    with a plain hyphen.
		$content = str_replace( [ "\xE2\x80\x93", "\xE2\x80\x94" ], '-', $content );

		return $content;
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
				// phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude -- intentional: excludes WooCommerce system pages.
				'exclude'     => $this->get_excluded_page_ids(),
			)
		);

		if ( empty( $pages ) ) {
			return '';
		}

		$lines = array( '## Pages' );
		foreach ( $pages as $page ) {
			$title   = $this->clean_title( $page->post_title );
			$url     = get_permalink( $page );
			$excerpt = $this->get_excerpt( $page );
			$lines[] = "- [{$title}]({$url})" . ( $excerpt ? ": {$excerpt}" : '' );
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
			$title   = $this->clean_title( $post->post_title );
			$url     = get_permalink( $post );
			$excerpt = $this->get_excerpt( $post );
			$date    = get_the_date( 'Y-m-d', $post );
			$line    = "- [{$title}]({$url}) ({$date})";
			if ( $excerpt ) {
				$line .= ": {$excerpt}";
			}
			$lines[] = $line;
		}

		return implode( "\n", $lines );
	}

	// ── Helpers ───────────────────────────────────────────────────────────────

	/**
	 * Strip site-name suffix appended by SEO plugins (e.g. "Page Title – Site Name").
	 * Handles en dash (–), em dash (—), and hyphen (-) as separators.
	 *
	 * @param string $title Raw post_title from database.
	 * @return string Cleaned title.
	 */
	private function clean_title( string $title ): string {
		if ( ! $this->site_name ) {
			return trim( $title );
		}

		// Strip " – Site Name", " — Site Name", " - Site Name" suffix.
		// Uses regex (primary) and explicit string replacement (fallback).
		$escaped = preg_quote( $this->site_name, '/' );
		$result  = preg_replace( '/\s*[\x{2013}\x{2014}\x{007C}\-]\s*' . $escaped . '\s*$/u', '', $title );

		if ( null === $result ) {
			// regex failed – use explicit replacements as fallback
			$result = $title;
		}

		// Explicit fallback: strip common separator + site name combinations.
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
		$text = html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );

		// Replace typographic separators (middle dot, bullet, pipe used as separators)
		// that SEO plugins inject into taglines and excerpts.
		$text = preg_replace( '/\s*[\x{00B7}\x{2022}\x{2019}]\s*/u', ' ', $text ) ?? $text;

		// Strip site-name suffix from taglines too (e.g. "Tagline · Site Name").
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
		// Translated and common "About" page title candidates.
		$candidates = array(
			/* translators: Common title of an "About" page, used to auto-detect it. */
			__( 'About', 'aiready-llms-txt-generator' ),
			'About Us',
			'Über uns',
			'Über mich',
		);

		foreach ( $candidates as $title ) {
			// get_page_by_title() was deprecated in WP 6.2 – use get_posts() instead.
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

		// Fall back to the static front page.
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
