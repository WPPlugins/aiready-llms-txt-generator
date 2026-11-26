<?php
/**
 * Visibility Score calculator.
 *
 * Free mode: computes locally using WP data + remote checks of llms.txt/robots.txt.
 * Pro mode: calls the backend API for a fuller score (incl. content quality).
 *
 * @package aiready-llms-txt-generator
 * @since   1.4.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class LLMSTXT_Visibility_Score {

	const CACHE_KEY         = 'llmstxt_visibility_score';
	const CACHE_TTL         = 6 * HOUR_IN_SECONDS;
	const DETAILS_CACHE_KEY = 'llmstxt_visibility_score_details';
	const DETAILS_CACHE_TTL = 15 * MINUTE_IN_SECONDS;
	const HISTORY_KEY       = 'llmstxt_score_history';
	const HISTORY_MAX_DAYS  = 30;
	const RECRAWL_KEY       = 'llmstxt_last_recrawl';
	const RECRAWL_COOLDOWN  = 30 * MINUTE_IN_SECONDS;

	/**
	 * Get cached score or compute fresh.
	 */
	public static function get( bool $force_refresh = false ): array {
		if ( ! $force_refresh ) {
			$cached = get_option( self::CACHE_KEY );
			if ( is_array( $cached ) && isset( $cached['computed_at'] )
				&& ( time() - $cached['computed_at'] ) < self::CACHE_TTL ) {
				// v1.9.0: recommendation texts follow the language of the current user, not the language at caching time.
				if ( 'api' === ( $cached['source'] ?? '' ) ) {
					$cached['recommendations'] = self::localize_recommendations( $cached );
				} elseif ( isset( $cached['subScores'] ) && is_array( $cached['subScores'] ) ) {
					$cached['recommendations'] = self::build_recommendations( $cached['subScores'] );
				}
				return $cached;
			}
		}
		return self::compute();
	}

	/**
	 * Compute the score.
	 */
	public static function compute(): array {
		$opts = get_option( 'llmstxt_settings', [] );
		$mode = $opts['mode'] ?? 'free';
		$key  = $opts['pro_key'] ?? '';
		$plan = $opts['pro_plan'] ?? 'free';

		$site_url = home_url();

		// Pro: try backend API first.
		if ( $mode === 'pro' && $key ) {
			$api_result = self::call_backend( $site_url, $key );
			if ( $api_result && isset( $api_result['total'] ) ) {
				$api_result['recommendations'] = self::localize_recommendations( $api_result ); // v1.9.0
				$api_result['computed_at'] = time();
				$api_result['source']      = 'api';
				update_option( self::CACHE_KEY, $api_result );
				self::append_snapshot( (int) $api_result['total'], $api_result['tier'] ?? 'critical' );
				return $api_result;
			}
			// Fall through to local on API error.
		}

		// Free / fallback: compute locally.
		$result = self::compute_local( $site_url );
		$result['computed_at'] = time();
		$result['source']      = 'local';
		$result['plan']        = $plan;
		update_option( self::CACHE_KEY, $result );
		self::append_snapshot( (int) $result['total'], $result['tier'] ?? 'critical' );
		return $result;
	}

	/**
	 * Pro mode (v1.9.0): the server sends its recommendations in English. Rebuild their texts from the
	 * recommendation id so that they appear in the site language. Unknown ids are passed through unchanged.
	 */
	private static function localize_recommendations( array $api ): array {
		$subs  = (array) ( $api['subScores'] ?? [] );
		$local = [];
		foreach ( self::build_recommendations( $subs ) as $rec ) {
			$local[ (string) $rec['id'] ] = $rec;
		}
		$out = [];
		foreach ( (array) ( $api['recommendations'] ?? [] ) as $rec ) {
			if ( ! is_array( $rec ) ) continue;
			$id = (string) ( $rec['id'] ?? '' );
			if ( 'add-schema-org' === $id ) {
				$missing = array_slice( array_map( 'strval', (array) ( $subs['schemaOrg']['missingTypes'] ?? [] ) ), 0, 3 );
				$rec['title'] = $missing
					/* translators: %s: comma-separated list of Schema.org types, e.g. "Product, FAQPage" */
					? sprintf( __( 'Add Schema.org markup: %s', 'aiready-llms-txt-generator' ), implode( ', ', $missing ) )
					: __( 'Improve Schema.org coverage', 'aiready-llms-txt-generator' );
				$rec['description'] = __( 'AI assistants need Schema.org Product markup with price to recommend your products.', 'aiready-llms-txt-generator' );
				if ( isset( $rec['action']['text'] ) ) {
					$rec['action']['text'] = __( 'Read guide', 'aiready-llms-txt-generator' );
				}
				// v1.9.2: the guide link follows the language of the current user as well.
				if ( str_contains( (string) ( $rec['action']['href'] ?? '' ), '/wissen/schema-org-online-shops' ) ) {
					$rec['action']['href'] = llmstxt_site_url( 'schema-guide' );
				}
			} elseif ( isset( $local[ $id ] ) ) {
				$rec = $local[ $id ];
			}
			$out[] = $rec;
		}
		return $out;
	}

	/**
	 * Call backend API.
	 */
	private static function call_backend( string $url, string $key ): ?array {
		$response = wp_remote_post( LLMSTXT_API_URL . 'visibility-score.php', [
			'timeout' => 30,
			'headers' => [ 'Content-Type' => 'application/json' ],
			'body'    => wp_json_encode( [
				'url'  => $url,
				'key'  => $key,
				'mode' => 'pro',
			] ),
		] );
		if ( is_wp_error( $response ) ) return null;
		if ( wp_remote_retrieve_response_code( $response ) !== 200 ) return null;
		$body = json_decode( wp_remote_retrieve_body( $response ), true );
		return is_array( $body ) ? $body : null;
	}

	/**
	 * Compute score locally using WP data and remote file checks.
	 */
	private static function compute_local( string $url ): array {
		$schema_org    = self::sub_schema_org( $url );
		$llms_txt      = self::sub_llms_txt_health( $url );
		$crawler       = self::sub_crawler_access( $url );
		$noindex       = self::sub_noindex_compliance( $url );

		$sub_scores = [
			'schemaOrg'         => $schema_org,
			'llmsTxtHealth'     => $llms_txt,
			'crawlerAccess'     => $crawler,
			'contentQuality'    => [ 'score' => null, 'note' => 'Pro-only feature' ],
			'noindexCompliance' => $noindex,
		];

		// Free: redistribute the 15 % weight from contentQuality.
		$weights = [
			'schemaOrg'         => 0.35,
			'llmsTxtHealth'     => 0.30,
			'crawlerAccess'     => 0.20,
			'contentQuality'    => 0.0,
			'noindexCompliance' => 0.15,
		];

		$total = 0.0;
		foreach ( $weights as $k => $w ) {
			$total += ( $sub_scores[ $k ]['score'] ?? 0 ) * $w;
		}
		$total = (int) round( $total );

		return [
			'total'           => $total,
			'tier'            => self::tier( $total ),
			'color'           => self::tier_color( $total ),
			'subScores'       => $sub_scores,
			'recommendations' => self::build_recommendations( $sub_scores ),
		];
	}

	/**
	 * Sub-score: Schema.org coverage (local check on a few sample products).
	 */
	private static function sub_schema_org( string $url ): array {
		// If WooCommerce active, check N products for ld+json product schema.
		if ( ! class_exists( 'WooCommerce' ) ) {
			// Without WC: fetch home and check for any JSON-LD.
			$body = self::fetch( $url );
			$has  = (bool) preg_match( '/<script[^>]+application\/ld\+json/i', $body );
			return [
				'score'              => $has ? 70 : 30,
				'productsTotal'      => 0,
				'productsWithSchema' => $has ? 1 : 0,
				'note'               => $has ? 'JSON-LD detected on homepage' : 'No JSON-LD on homepage',
			];
		}

		// WC: sample up to 10 products.
		$products = wc_get_products( [
			'limit'  => 10,
			'status' => 'publish',
			'return' => 'ids',
		] );

		if ( empty( $products ) ) {
			return [ 'score' => 100, 'productsTotal' => 0, 'productsWithSchema' => 0, 'note' => 'No products to check' ];
		}

		$with = 0;
		$total = count( $products );
		foreach ( $products as $pid ) {
			$plink = get_permalink( $pid );
			if ( ! $plink ) continue;
			$body = self::fetch( $plink );
			if ( preg_match( '/"@type":\s*"Product"/i', $body )
				&& preg_match( '/"price"/i', $body ) ) {
				$with++;
			}
		}
		$score = $total > 0 ? (int) round( $with / $total * 100 ) : 0;

		return [
			'score'              => $score,
			'productsTotal'      => $total,
			'productsWithSchema' => $with,
			'note'               => "$with of $total sampled products have valid Product schema.",
		];
	}

	/**
	 * Sub-score: llms.txt health.
	 */
	private static function sub_llms_txt_health( string $url ): array {
		$base   = rtrim( $url, '/' );
		$score  = 0;
		$checks = [];

		$llms = self::fetch( "$base/llms.txt" );
		if ( ! $llms ) {
			return [ 'score' => 0, 'checks' => [ 'exists' => false ] ];
		}
		$checks['exists'] = true; $score += 25;

		if ( preg_match( '/^# /m', $llms ) ) { $checks['hasTitle'] = true; $score += 15; }
		if ( preg_match( '/^## (Pages|Documentation|Products)/im', $llms ) ) {
			$checks['hasSections'] = true; $score += 15;
		}
		$page_count = preg_match_all( '/^- \[/m', $llms );
		if ( $page_count >= 5 ) { $checks['hasEnoughPages'] = true; $score += 15; }
		$checks['pageCount'] = $page_count;

		// Freshness via Last-Modified.
		$head = wp_remote_head( "$base/llms.txt", [ 'timeout' => 5 ] );
		if ( ! is_wp_error( $head ) ) {
			$lm = wp_remote_retrieve_header( $head, 'last-modified' );
			if ( $lm ) {
				$age_days = (int) round( ( time() - strtotime( $lm ) ) / 86400 );
				$checks['ageDays'] = $age_days;
				if ( $age_days < 7 ) { $checks['fresh'] = true; $score += 15; }
			}
		}

		// llms-full.txt bonus.
		$full = self::fetch( "$base/llms-full.txt" );
		if ( $full ) { $checks['hasFullVersion'] = true; $score += 15; }

		return [ 'score' => min( 100, $score ), 'checks' => $checks ];
	}

	/**
	 * Sub-score: AI crawler accessibility from robots.txt.
	 */
	private static function sub_crawler_access( string $url ): array {
		$robots = self::fetch( rtrim( $url, '/' ) . '/robots.txt' );
		if ( ! $robots ) {
			return [ 'score' => 50, 'note' => 'robots.txt not found — neutral score' ];
		}

		// v1.9.0: documented AI agents, weighted like the aiready.tools engine (critical 3, high 2, medium 1, low 0.5).
		$bots = [
			'GPTBot'             => 3,
			'OAI-SearchBot'      => 3,
			'ClaudeBot'          => 3,
			'Claude-SearchBot'   => 3,
			'PerplexityBot'      => 3,
			'Google-Extended'    => 3,
			'Claude-User'        => 2,
			'Applebot-Extended'  => 2,
			'Meta-ExternalAgent' => 2,
			'Bytespider'         => 1,
			'CCBot'              => 0.5,
		];
		// User-triggered fetchers: listed for information, not scored. OpenAI and Perplexity state that
		// robots.txt rules may not apply to fetches a user asked for.
		$info_bots = [ 'ChatGPT-User', 'Perplexity-User' ];
		$rules     = self::parse_robots( $robots );
		$allowed   = [];
		$earned    = 0.0;
		$weight    = 0.0;
		foreach ( $bots as $bot => $w ) {
			$ok              = ! self::robots_blocks( $rules, $bot );
			$allowed[ $bot ] = $ok;
			$weight         += $w;
			if ( $ok ) $earned += $w;
		}
		$info = [];
		foreach ( $info_bots as $bot ) {
			$info[ $bot ] = ! self::robots_blocks( $rules, $bot );
		}
		$allowed_count = count( array_filter( $allowed ) );
		$score = (int) round( $earned / $weight * 100 );

		// Bonus: explicit Allow on /llms.txt
		if ( preg_match( '/Allow:\s*\/llms\.txt/i', $robots ) ) {
			$score = min( 100, $score + 10 );
		}

		return [
			'score'        => $score,
			'bots'         => $allowed,
			'allowedCount' => $allowed_count,
			'totalBots'    => count( $bots ),
			'infoBots'     => $info,
		];
	}

	/**
	 * Parse robots.txt into groups (v1.9.0): [ lowercase user-agent => [ 'allow' => [], 'disallow' => [] ] ].
	 * Consecutive User-agent lines share the rules that follow; a User-agent line after rules starts a new group.
	 */
	private static function parse_robots( string $robots ): array {
		$rules    = [];
		$agents   = [];
		$in_rules = false;
		foreach ( preg_split( '/\r\n|\r|\n/', $robots ) as $line ) {
			$line = trim( (string) preg_replace( '/#.*$/', '', (string) $line ) );
			if ( '' === $line ) continue;
			if ( preg_match( '/^user-agent\s*:\s*(.+)$/i', $line, $m ) ) {
				if ( $in_rules ) {
					$agents   = [];
					$in_rules = false;
				}
				$agents[] = strtolower( trim( $m[1] ) );
				continue;
			}
			if ( preg_match( '/^(allow|disallow)\s*:\s*(.*)$/i', $line, $m ) ) {
				$in_rules = true;
				foreach ( $agents as $agent ) {
					$rules[ $agent ][ strtolower( $m[1] ) ][] = trim( $m[2] );
				}
			}
		}
		return $rules;
	}

	/**
	 * True if the whole site is closed to this agent (v1.9.0): its own group, otherwise the "*" group,
	 * has "Disallow: /" without an "Allow: /" of the same length.
	 */
	private static function robots_blocks( array $rules, string $bot ): bool {
		$group    = $rules[ strtolower( $bot ) ] ?? ( $rules['*'] ?? [] );
		$disallow = (array) ( $group['disallow'] ?? [] );
		$allow    = (array) ( $group['allow'] ?? [] );
		$closed   = in_array( '/', $disallow, true ) || in_array( '/*', $disallow, true );
		return $closed && ! in_array( '/', $allow, true ) && ! in_array( '/*', $allow, true );
	}

	/**
	 * Sub-score: noindex compliance.
	 */
	private static function sub_noindex_compliance( string $url ): array {
		$llms = self::fetch( rtrim( $url, '/' ) . '/llms.txt' );
		if ( ! $llms ) return [ 'score' => 100, 'note' => 'No llms.txt to check' ];

		// Heuristic: Look for typical noindex paths (cart, checkout, login).
		$bad_paths = [ '/cart', '/checkout', '/my-account', '/login', '/wp-admin', '/wp-login' ];
		$found_bad = [];
		foreach ( $bad_paths as $p ) {
			if ( stripos( $llms, $p ) !== false ) $found_bad[] = $p;
		}

		// If WP can detect noindex via SEO plugins, count those too.
		$wp_noindex_count = self::count_wp_noindex_pages();
		$wp_noindex_in_llms = self::count_wp_noindex_in_llms( $llms );

		if ( empty( $found_bad ) && $wp_noindex_in_llms === 0 ) {
			return [
				'score'           => 100,
				'badEntries'      => [],
				'wpNoindexTotal'  => $wp_noindex_count,
				'wpNoindexInLlms' => 0,
			];
		}

		$total_bad = count( $found_bad ) + $wp_noindex_in_llms;
		$score     = max( 0, 100 - $total_bad * 20 );

		return [
			'score'           => $score,
			'badEntries'      => $found_bad,
			'wpNoindexTotal'  => $wp_noindex_count,
			'wpNoindexInLlms' => $wp_noindex_in_llms,
		];
	}

	/**
	 * Count WordPress posts/pages flagged noindex by Yoast / RankMath / AIOSEO.
	 */
	private static function count_wp_noindex_pages(): int {
		global $wpdb;
		$meta_keys = [ '_yoast_wpseo_meta-robots-noindex', 'rank_math_robots', '_aioseo_noindex' ];
		$count = 0;
		foreach ( $meta_keys as $mk ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- fixed meta keys, no user input; the count is part of the score, which is cached as a whole.
			$c = (int) $wpdb->get_var( $wpdb->prepare(
				"SELECT COUNT(DISTINCT post_id) FROM {$wpdb->postmeta}
				 WHERE meta_key = %s AND meta_value != '' AND meta_value != '0'",
				$mk
			) );
			$count += $c;
		}
		return $count;
	}

	/**
	 * Count noindex pages whose URL appears in llms.txt content.
	 */
	private static function count_wp_noindex_in_llms( string $llms ): int {
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- fixed meta keys, no user input; the count is part of the score, which is cached as a whole.
		$ids = $wpdb->get_col( "
			SELECT DISTINCT pm.post_id FROM {$wpdb->postmeta} pm
			WHERE pm.meta_key IN ( '_yoast_wpseo_meta-robots-noindex', 'rank_math_robots', '_aioseo_noindex' )
			AND pm.meta_value != '' AND pm.meta_value != '0'
			LIMIT 50
		" );
		if ( empty( $ids ) ) return 0;
		$count = 0;
		foreach ( $ids as $id ) {
			$link = get_permalink( (int) $id );
			if ( $link && stripos( $llms, untrailingslashit( $link ) ) !== false ) {
				$count++;
			}
		}
		return $count;
	}

	/**
	 * Build the top-3 smart recommendations.
	 */
	private static function build_recommendations( array $subs ): array {
		$recs = [];

		if ( ( $subs['schemaOrg']['score'] ?? 100 ) < 70 ) {
			$missing = ( $subs['schemaOrg']['productsTotal'] ?? 0 )
				- ( $subs['schemaOrg']['productsWithSchema'] ?? 0 );
			$recs[] = [
				'id'          => 'add-schema-org',
				'title'       => sprintf(
					/* translators: %d = number of products */
					_n(
						'Add Schema.org Product markup to %d product',
						'Add Schema.org Product markup to %d products',
						max( 1, $missing ),
						'aiready-llms-txt-generator'
					),
					max( 1, $missing )
				),
				'description' => __( 'AI assistants need Schema.org Product markup with price to recommend your products.', 'aiready-llms-txt-generator' ),
				'severity'    => 'high',
				'action'      => [
					'type' => 'link',
					'href' => llmstxt_site_url( 'schema-guide' ),
					'text' => __( 'Read guide', 'aiready-llms-txt-generator' ),
				],
			];
		}

		if ( ( $subs['llmsTxtHealth']['score'] ?? 100 ) < 70 ) {
			$age = $subs['llmsTxtHealth']['checks']['ageDays'] ?? 999;
			$recs[] = [
				'id'          => 'regenerate-llmstxt',
				'title'       => $age === 999
					? __( 'Generate your llms.txt now', 'aiready-llms-txt-generator' )
					: sprintf(
						/* translators: %d = days */
						__( 'Re-generate your llms.txt — last update %d days ago', 'aiready-llms-txt-generator' ),
						$age
					),
				'description' => __( 'A fresh llms.txt helps AI crawlers index your latest content.', 'aiready-llms-txt-generator' ),
				'severity'    => 'medium',
				'action'      => [
					'type' => 'plugin-action',
					'method' => 'generate',
					'text' => __( 'Generate now', 'aiready-llms-txt-generator' ),
				],
			];
		}

		if ( ( $subs['crawlerAccess']['score'] ?? 100 ) < 100 ) {
			$blocked = array_keys( array_filter(
				$subs['crawlerAccess']['bots'] ?? [],
				fn( $v ) => ! $v
			) );
			if ( ! empty( $blocked ) ) {
				$recs[] = [
					'id'          => 'allow-ai-bots',
					'title'       => sprintf(
						/* translators: %d = number of bots */
						_n(
							'Allow %d AI crawler in robots.txt',
							'Allow %d AI crawlers in robots.txt',
							count( $blocked ),
							'aiready-llms-txt-generator'
						),
						count( $blocked )
					),
					'description' => __( 'Currently blocked: ', 'aiready-llms-txt-generator' )
						. implode( ', ', $blocked ),
					'severity'    => 'medium',
					'action'      => [
						'type'    => 'show-snippet',
						'snippet' => implode( "\n\n", array_map( fn( $b ) => "User-agent: $b\nAllow: /", $blocked ) ), // v1.9.0: the bots that are actually blocked
						'text'    => __( 'Show snippet', 'aiready-llms-txt-generator' ),
					],
				];
			}
		}

		if ( ( $subs['noindexCompliance']['score'] ?? 100 ) < 100 ) {
			$count = ( $subs['noindexCompliance']['wpNoindexInLlms'] ?? 0 )
				+ count( $subs['noindexCompliance']['badEntries'] ?? [] );
			$recs[] = [
				'id'          => 'fix-noindex',
				'title'       => sprintf(
					/* translators: %d = number of pages */
					_n(
						'%d noindex page still appears in llms.txt',
						'%d noindex pages still appear in llms.txt',
						max( 1, $count ),
						'aiready-llms-txt-generator'
					),
					max( 1, $count )
				),
				'description' => __( 'Pages flagged noindex should be excluded from llms.txt to avoid mixed signals.', 'aiready-llms-txt-generator' ),
				'severity'    => 'medium',
				'action'      => [
					'type'   => 'plugin-action',
					'method' => 'generate',
					'text'   => __( 'Re-generate now', 'aiready-llms-txt-generator' ),
				],
			];
		}

		if ( ! isset( $subs['contentQuality']['score'] ) || $subs['contentQuality']['score'] === null ) {
			$recs[] = [
				'id'          => 'upgrade-to-pro',
				'title'       => __( 'Upgrade to Pro to see Content Quality details', 'aiready-llms-txt-generator' ),
				'description' => __( 'Pro mode crawls 10 sample pages and scores titles, meta, H1 and OG-tags.', 'aiready-llms-txt-generator' ),
				'severity'    => 'low',
				'action'      => [
					'type' => 'link',
					'href' => llmstxt_site_url( 'pro' ),
					'text' => __( 'See Pro plans', 'aiready-llms-txt-generator' ),
				],
			];
		}

		// Sort by severity then take top 3.
		$severity_order = [ 'high' => 0, 'medium' => 1, 'low' => 2 ];
		usort( $recs, fn( $a, $b ) =>
			( $severity_order[ $a['severity'] ] ?? 9 )
			<=> ( $severity_order[ $b['severity'] ] ?? 9 )
		);
		return array_slice( $recs, 0, 3 );
	}

	/**
	 * HTTP GET wrapper, returns body or empty string.
	 */
	private static function fetch( string $url ): string {
		$response = wp_remote_get( $url, [
			'timeout'   => 7,
			'sslverify' => false,
			'headers'   => [ 'User-Agent' => 'LLMSTXT-Visibility-Score/1.0' ],
		] );
		if ( is_wp_error( $response ) ) return '';
		if ( wp_remote_retrieve_response_code( $response ) !== 200 ) return '';
		return (string) wp_remote_retrieve_body( $response );
	}

	/**
	 * Tier label by score.
	 */
	public static function tier( int $score ): string {
		if ( $score >= 90 ) return 'excellent';
		if ( $score >= 70 ) return 'good';
		if ( $score >= 40 ) return 'needs-attention';
		return 'critical';
	}

	/**
	 * Tier color by score.
	 */
	public static function tier_color( int $score ): string {
		return [
			'excellent'       => '#34d399',
			'good'            => '#f59e0b',
			'needs-attention' => '#fb923c',
			'critical'        => '#f87171',
		][ self::tier( $score ) ];
	}

	// ─────────────────────────────────────────────────────────────────────────
	// v1.5.0 — Detail page methods
	// ─────────────────────────────────────────────────────────────────────────

	/**
	 * Get detailed per-item breakdown for the detail page.
	 * Returns same struct as get() PLUS a 'details' key per sub-score.
	 *
	 * @since 1.5.0
	 */
	public static function get_details( bool $force_refresh = false ): array {
		if ( ! $force_refresh ) {
			$cached = get_option( self::DETAILS_CACHE_KEY );
			if ( is_array( $cached ) && isset( $cached['computed_at'] )
				&& ( time() - $cached['computed_at'] ) < self::DETAILS_CACHE_TTL ) {
				return $cached;
			}
		}
		return self::compute_details();
	}

	/**
	 * Compute fresh detail data. Always runs the base score first to ensure
	 * the aggregate is in sync with the per-item details.
	 *
	 * @since 1.5.0
	 */
	public static function compute_details(): array {
		$base = self::compute(); // updates main cache + history snapshot

		$opts = get_option( 'llmstxt_settings', [] );
		$mode = $opts['mode'] ?? 'free';
		$key  = $opts['pro_key'] ?? '';
		$tier = $opts['pro_tier'] ?? 'free';

		$details = [
			'schemaOrg'         => self::detail_schema_org( $tier ),
			'llmsTxtHealth'     => self::detail_llms_txt(),
			'crawlerAccess'     => self::detail_crawler(),
			'contentQuality'    => null, // filled below for Pro
			'noindexCompliance' => self::detail_noindex(),
		];

		if ( $mode === 'pro' && $key ) {
			$details['contentQuality'] = self::detail_content_quality( $key, $tier );
		}

		$result = array_merge( $base, [
			'details'     => $details,
			'computed_at' => time(),
		] );

		update_option( self::DETAILS_CACHE_KEY, $result );
		return $result;
	}

	/**
	 * Schema.org details: per-product schema status.
	 *
	 * Sample size by tier:
	 *  - free / solo : 10 products
	 *  - business    : 25
	 *  - agency      : 50
	 *
	 * @since 1.5.0
	 * @return array<int, array>
	 */
	private static function detail_schema_org( string $tier ): array {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return [];
		}
		$limit = self::sample_size_for_tier( $tier );

		$products = wc_get_products( [
			'limit'  => $limit,
			'status' => 'publish',
			'return' => 'ids',
		] );

		if ( empty( $products ) ) return [];

		$rows = [];
		foreach ( $products as $pid ) {
			$pid    = (int) $pid;
			$plink  = get_permalink( $pid );
			$name   = get_the_title( $pid );
			$body   = $plink ? self::fetch( $plink ) : '';

			$has_type   = (bool) preg_match( '/"@type":\s*"Product"/i', $body );
			$has_price  = (bool) preg_match( '/"price"/i', $body );
			$has_offers = (bool) preg_match( '/"offers"/i', $body );

			$rows[] = [
				'id'         => $pid,
				'name'       => $name,
				'permalink'  => (string) $plink,
				'edit_link'  => get_edit_post_link( $pid, 'raw' ),
				'has_type'   => $has_type,
				'has_price'  => $has_price,
				'has_offers' => $has_offers,
				'is_complete' => $has_type && $has_price && $has_offers,
			];
		}
		return $rows;
	}

	/**
	 * llms.txt details: 6 raw checks (re-uses sub_llms_txt_health output).
	 *
	 * @since 1.5.0
	 */
	private static function detail_llms_txt(): array {
		$sub    = self::sub_llms_txt_health( home_url() );
		$checks = $sub['checks'] ?? [];
		return [
			'exists'         => (bool) ( $checks['exists']         ?? false ),
			'hasTitle'       => (bool) ( $checks['hasTitle']       ?? false ),
			'hasSections'    => (bool) ( $checks['hasSections']    ?? false ),
			'hasEnoughPages' => (bool) ( $checks['hasEnoughPages'] ?? false ),
			'pageCount'      => (int)  ( $checks['pageCount']      ?? 0 ),
			'fresh'          => (bool) ( $checks['fresh']          ?? false ),
			'ageDays'        => $checks['ageDays'] ?? null,
			'hasFullVersion' => (bool) ( $checks['hasFullVersion'] ?? false ),
		];
	}

	/**
	 * Crawler details: 6 bots × allow-status + bonus indicator.
	 *
	 * @since 1.5.0
	 */
	private static function detail_crawler(): array {
		$sub = self::sub_crawler_access( home_url() );
		// Re-fetch robots once for the bonus check (sub returned only score+bots).
		$robots         = self::fetch( rtrim( home_url(), '/' ) . '/robots.txt' );
		$has_llms_allow = (bool) preg_match( '/Allow:\s*\/llms\.txt/i', $robots );

		$blocked = array_keys( array_filter( $sub['bots'] ?? [], fn( $v ) => ! $v ) );

		// Build snippet for the blocked bots only.
		$snippet_lines = [];
		foreach ( $blocked as $bot ) {
			$snippet_lines[] = "User-agent: $bot";
			$snippet_lines[] = 'Allow: /';
			$snippet_lines[] = '';
		}
		if ( ! $has_llms_allow ) {
			$snippet_lines[] = 'User-agent: *';
			$snippet_lines[] = 'Allow: /llms.txt';
		}

		return [
			'bots'           => $sub['bots'] ?? [],
			'infoBots'       => $sub['infoBots'] ?? [],
			'allowedCount'   => $sub['allowedCount'] ?? 0,
			'totalBots'      => $sub['totalBots']    ?? 6,
			'hasLlmsAllow'   => $has_llms_allow,
			'blocked'        => $blocked,
			'snippet'        => trim( implode( "\n", $snippet_lines ) ),
		];
	}

	/**
	 * Content Quality details (Pro only). Calls API endpoint
	 * visibility-score-details.php on llmstxtgenerator.de.
	 *
	 * @since 1.5.0
	 * @return array|null  null if API unavailable or non-Pro
	 */
	private static function detail_content_quality( string $key, string $tier ): ?array {
		$response = wp_remote_post( LLMSTXT_API_URL . 'visibility-score-details.php', [
			'timeout' => 45,
			'headers' => [ 'Content-Type' => 'application/json' ],
			'body'    => wp_json_encode( [
				'url'              => home_url(),
				'key'              => $key,
				'mode'             => 'pro',
				'tier'             => $tier,
				'sample_size'      => self::sample_size_for_tier( $tier ),
				'include_details'  => true,
			] ),
		] );
		if ( is_wp_error( $response ) ) return null;
		if ( wp_remote_retrieve_response_code( $response ) !== 200 ) return null;
		$body = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( ! is_array( $body ) ) return null;
		return $body['details']['contentQuality'] ?? null;
	}

	/**
	 * noindex details: list of noindex-flagged pages with SEO-plugin source
	 * and whether they currently appear in llms.txt.
	 *
	 * @since 1.5.0
	 */
	private static function detail_noindex(): array {
		global $wpdb;
		$llms_content = self::fetch( rtrim( home_url(), '/' ) . '/llms.txt' );

		$plugin_meta = [
			'_yoast_wpseo_meta-robots-noindex' => 'Yoast SEO',
			'rank_math_robots'                 => 'Rank Math',
			'_aioseo_noindex'                  => 'All in One SEO',
			'_seopress_robots_noindex'         => 'SEOPress',
		];

		$rows = [];
		foreach ( $plugin_meta as $key => $source ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$ids = $wpdb->get_col( $wpdb->prepare(
				"SELECT DISTINCT pm.post_id FROM {$wpdb->postmeta} pm
				 INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
				 WHERE pm.meta_key = %s
				 AND pm.meta_value != '' AND pm.meta_value != '0'
				 AND p.post_status = 'publish'
				 LIMIT 100",
				$key
			) );
			foreach ( (array) $ids as $id ) {
				$id   = (int) $id;
				$link = get_permalink( $id );
				if ( ! $link ) continue;
				$rows[] = [
					'id'          => $id,
					'name'        => get_the_title( $id ),
					'permalink'   => $link,
					'edit_link'   => get_edit_post_link( $id, 'raw' ),
					'source'      => $source,
					'in_llms_txt' => $llms_content && stripos( $llms_content, untrailingslashit( $link ) ) !== false,
				];
			}
		}

		// WooCommerce system pages (always excluded by plugin, listed for transparency).
		$wc_pages = [];
		if ( class_exists( 'WooCommerce' ) ) {
			$wc_keys = [
				'woocommerce_cart_page_id'      => 'WooCommerce Cart',
				'woocommerce_checkout_page_id'  => 'WooCommerce Checkout',
				'woocommerce_myaccount_page_id' => 'WooCommerce My Account',
			];
			foreach ( $wc_keys as $opt => $label ) {
				$id = (int) get_option( $opt, 0 );
				if ( $id <= 0 ) continue;
				$link = get_permalink( $id );
				if ( ! $link ) continue;
				$wc_pages[] = [
					'id'          => $id,
					'name'        => $label,
					'permalink'   => $link,
					'edit_link'   => get_edit_post_link( $id, 'raw' ),
					'source'      => 'WC system',
					'in_llms_txt' => $llms_content && stripos( $llms_content, untrailingslashit( $link ) ) !== false,
				];
			}
		}

		return array_merge( $wc_pages, $rows );
	}

	/**
	 * Sample size for Content Quality crawl per tier.
	 *
	 * @since 1.5.0
	 */
	private static function sample_size_for_tier( string $tier ): int {
		return match ( $tier ) {
			'agency'   => 50,
			'business',
			'pro'      => 25,
			default    => 10,
		};
	}

	// ─────────────────────────────────────────────────────────────────────────
	// v1.5.0 — Score history (always tracked, only Pro displays it)
	// ─────────────────────────────────────────────────────────────────────────

	/**
	 * Append today's snapshot to score history.
	 * Stores last 30 days. One entry per day (overwritten if same date).
	 *
	 * @since 1.5.0
	 */
	public static function append_snapshot( int $total, string $tier ): void {
		$history = (array) get_option( self::HISTORY_KEY, [] );
		$today   = current_time( 'Y-m-d' );

		// Remove any entry from today (we overwrite)
		$history = array_filter( $history, fn( $e ) => ( $e['date'] ?? '' ) !== $today );

		// Append today's snapshot
		$history[] = [
			'date'  => $today,
			'total' => $total,
			'tier'  => $tier,
		];

		// Drop entries older than HISTORY_MAX_DAYS
		$cutoff = strtotime( "-" . self::HISTORY_MAX_DAYS . " days" );
		$history = array_filter(
			$history,
			fn( $e ) => isset( $e['date'] ) && strtotime( $e['date'] ) >= $cutoff
		);

		// Sort ascending by date
		usort( $history, fn( $a, $b ) => strcmp( $a['date'] ?? '', $b['date'] ?? '' ) );

		// Re-index for clean JSON output
		$history = array_values( $history );

		update_option( self::HISTORY_KEY, $history );
	}

	/**
	 * Get score history (last 30 days).
	 *
	 * @since 1.5.0
	 * @return array<int, array{date:string,total:int,tier:string}>
	 */
	public static function get_history(): array {
		return (array) get_option( self::HISTORY_KEY, [] );
	}

	// ─────────────────────────────────────────────────────────────────────────
	// v1.5.0 — Re-Crawl cooldown helpers (Pro only)
	// ─────────────────────────────────────────────────────────────────────────

	/**
	 * Check whether the user can trigger a fresh re-crawl right now.
	 * Cooldown: 30 minutes between forced re-crawls.
	 *
	 * @since 1.5.0
	 * @return array{can_recrawl:bool, seconds_remaining:int}
	 */
	public static function can_recrawl(): array {
		$last       = (int) get_option( self::RECRAWL_KEY, 0 );
		$elapsed    = time() - $last;
		$remaining  = max( 0, self::RECRAWL_COOLDOWN - $elapsed );
		return [
			'can_recrawl'       => $remaining === 0,
			'seconds_remaining' => $remaining,
		];
	}

	/**
	 * Record a forced re-crawl. Caller is responsible for verifying can_recrawl()
	 * before invoking the actual crawl.
	 *
	 * @since 1.5.0
	 */
	public static function record_recrawl(): void {
		update_option( self::RECRAWL_KEY, time() );
	}
}
