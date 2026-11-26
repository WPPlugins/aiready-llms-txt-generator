<?php
/**
 * Plugin Name:       LLMs.txt Generator & AI Visibility
 * Plugin URI:        https://llmstxtgenerator.de/wordpress-plugin/
 * Description:       llms.txt with real product data, prices and stock – plus an AI Visibility Score (0–100), live AI mention check and GEO audit on aiready.tools. Free for every WordPress site, no account. Pro adds WooCommerce drill-down, intent routing and weekly monitoring; 30-day free trial.
 * Version: 1.9.2
 * Requires at least: 6.0
 * Requires PHP:      8.0
 * Author:            André Hülsmann
 * Author URI:        https://llmstxtgenerator.de/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       aiready-llms-txt-generator
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LLMSTXT_VERSION', '1.9.2' );
define( 'LLMSTXT_FILE',    __FILE__ );
define( 'LLMSTXT_DIR',     plugin_dir_path( __FILE__ ) );
define( 'LLMSTXT_URL',     plugin_dir_url( __FILE__ ) );
define( 'LLMSTXT_API_URL', 'https://llmstxtgenerator.de/api/' );

// ── Autoload ──────────────────────────────────────────────────────────────────
require_once LLMSTXT_DIR . 'includes/class-file-writer.php';
require_once LLMSTXT_DIR . 'includes/class-generator.php';
require_once LLMSTXT_DIR . 'includes/class-woocommerce.php';
require_once LLMSTXT_DIR . 'includes/class-product-selector.php'; // v1.8.0
require_once LLMSTXT_DIR . 'includes/class-auto-update.php'; // v1.8.2
require_once LLMSTXT_DIR . 'includes/class-api-client.php';
require_once LLMSTXT_DIR . 'includes/class-visibility-score.php';
require_once LLMSTXT_DIR . 'admin/class-admin.php';

// v1.8.8: suggested text for the WordPress privacy policy guide (Settings > Privacy).
add_action( 'admin_init', 'llmstxt_privacy_policy_content' );

/**
 * Add the plugin's part of the site privacy policy to the WordPress guide.
 */
function llmstxt_privacy_policy_content(): void {
	if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
		return;
	}
	$content  = '<p class="privacy-policy-tutorial">' . esc_html__( 'Suggested text for your privacy policy. It is only relevant if you use Pro mode or open aiready.tools from the plugin.', 'aiready-llms-txt-generator' ) . '</p>';
	$content .= '<p>' . esc_html__( 'In free mode, this plugin does not send any data to external services.', 'aiready-llms-txt-generator' ) . '</p>';
	$content .= '<p>' . esc_html__( 'If Pro mode is enabled, the public URL of this website, the licence key and publicly visible product data (name, price, availability, brand, SKU, short description) are sent to llmstxtgenerator.de (André Hülsmann, Steinstr. 13, 37242 Bad Sooden-Allendorf, Germany) to create the llms.txt file. No personal data of visitors or customers is transmitted.', 'aiready-llms-txt-generator' ) . '</p>';
	/* translators: %s: link to the provider's privacy policy */
	$content .= '<p>' . sprintf( esc_html__( 'Privacy policy of the provider: %s', 'aiready-llms-txt-generator' ), '<a href="https://llmstxtgenerator.de/datenschutz/">https://llmstxtgenerator.de/datenschutz/</a>' ) . '</p>';
	wp_add_privacy_policy_content( 'LLMs.txt Generator & AI Visibility', wp_kses_post( $content ) );
}

// ── Bootstrap ─────────────────────────────────────────────────────────────────
add_action( 'plugins_loaded', 'llmstxt_init' );

/**
 * Initialise the plugin.
 */
function llmstxt_init(): void {
	LLMSTXT_Admin::init();

	// v1.8.2: bundled, quota-aware automatic regeneration instead of one run per save
	// (every order used to save the product and trigger a run).
	$opts = get_option( 'llmstxt_settings', array() );
	LLMSTXT_Auto_Update::init( $opts );

	// v1.7.3: the regeneration worker is always registered – a domain change needs it
	// even when auto-update is off.
	add_action( 'llmstxt_async_regen', 'llmstxt_do_regen' );
	add_action( 'update_option_home', 'llmstxt_on_domain_change', 10, 0 );
	add_action( 'update_option_siteurl', 'llmstxt_on_domain_change', 10, 0 );
	add_action( 'init', 'llmstxt_check_host_drift', 20 );
}

/**
 * Schedule an async regeneration via WP-Cron (avoids slowing down save_post).
 */
function llmstxt_schedule_regen(): void {
	if ( ! wp_next_scheduled( 'llmstxt_async_regen' ) ) {
		wp_schedule_single_event( time() + 5, 'llmstxt_async_regen' );
	}
}

/**
 * Execute the regeneration (called by WP-Cron).
 */
function llmstxt_do_regen(): void {
	$generator = new LLMSTXT_Generator();
	$generator->generate_and_save();
}

/**
 * v1.7.3: regenerate soon after the site address was changed in Settings → General.
 */
function llmstxt_on_domain_change(): void {
	delete_transient( 'llmstxt_host_regen_lock' );
	llmstxt_schedule_regen();
}

/**
 * v1.7.3: detect a domain move that bypassed update_option() (WP-CLI search-replace,
 * migration plugins, database import) and schedule a regeneration.
 * At most one attempt every 6 hours, so a failing regeneration never burns the API quota.
 */
function llmstxt_check_host_drift(): void {
	$current = LLMSTXT_Generator::norm_host( home_url() );
	$stored  = (string) get_option( 'llmstxt_generated_host', '' );

	if ( '' === $stored ) {
		// Upgrade path (files written before 1.7.3): inspect the existing file once a day.
		if ( get_transient( 'llmstxt_host_probe' ) ) {
			return;
		}
		set_transient( 'llmstxt_host_probe', 1, DAY_IN_SECONDS );
		$content = LLMSTXT_File_Writer::read( 'standard' );
		if ( '' === $content ) {
			return;
		}
		$report = LLMSTXT_Generator::domain_report( $content );
		if ( ! $report['conflict'] ) {
			update_option( 'llmstxt_generated_host', $current );
			return;
		}
		update_option( 'llmstxt_domain_conflict', $report + array( 'time' => current_time( 'mysql' ) ), false );
	} elseif ( $stored === $current ) {
		return;
	}

	if ( get_transient( 'llmstxt_host_regen_lock' ) ) {
		return;
	}
	set_transient( 'llmstxt_host_regen_lock', 1, 6 * HOUR_IN_SECONDS );
	llmstxt_schedule_regen();
}

// ── Rewrite rules: serve /llms.txt and /llms-full.txt via WP ─────────────────
add_action( 'init', 'llmstxt_rewrite_rules' );

/**
 * Register custom rewrite rules.
 */
function llmstxt_rewrite_rules(): void {
	add_rewrite_rule( '^llms\\.txt$',      'index.php?llmstxt=1',    'top' );
	add_rewrite_rule( '^llms-full\\.txt$', 'index.php?llmstxt=full', 'top' );
}

add_filter( 'query_vars', 'llmstxt_query_vars' );

/**
 * Register custom query variables.
 *
 * @param array<string> $vars Existing query vars.
 * @return array<string>
 */
function llmstxt_query_vars( array $vars ): array {
	$vars[] = 'llmstxt';
	return $vars;
}

add_action( 'template_redirect', 'llmstxt_template_redirect' );

/**
 * Serve llms.txt / llms-full.txt when the custom query var is present.
 */
function llmstxt_template_redirect(): void {
	$val = get_query_var( 'llmstxt' );
	if ( ! $val ) {
		return;
	}

	$type    = ( 'full' === $val ) ? 'full' : 'standard';
	$content = LLMSTXT_File_Writer::read( $type );

	if ( ! $content ) {
		// Generate on the fly if no cached file exists yet.
		$generator = new LLMSTXT_Generator();
		$content   = $generator->build_content( $type );
	}

	// Strip site-name suffixes and typographic separator chars from all lines before output.
	$site_name = get_bloginfo( 'name' );
	$content   = llmstxt_sanitize_output( $content, $site_name );

	header( 'Content-Type: text/plain; charset=UTF-8' );
	header( 'Cache-Control: public, max-age=3600' );
	header( 'X-Robots-Tag: noindex' );
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- plain text file, escaping would corrupt it.
	echo $content;
	exit;
}

/**
 * Sanitize llms.txt output: strip site-name suffixes and typographic separators
 * that SEO plugins may have injected into WordPress titles or the tagline.
 *
 * Applied as a final pass before serving the file, regardless of which
 * generator produced the content.
 *
 * @param string $content   Raw llms.txt content.
 * @param string $site_name WordPress site name (get_bloginfo('name')).
 * @return string Cleaned content.
 */
function llmstxt_sanitize_output( string $content, string $site_name ): string {
	if ( ! $site_name ) {
		return $content;
	}

	$lines   = explode( "\n", $content );
	$escaped = preg_quote( $site_name, '/' );

	foreach ( $lines as &$line ) {
		// Strip " – Site Name", " — Site Name", " | Site Name", " - Site Name"
		// from inside Markdown link labels: [Title – Site Name](url)
		$line = preg_replace(
			'/(\[)([^\]]+?)\s*[\x{2013}\x{2014}\x{007C}\-]\s*' . $escaped . '\s*(\]\()/u',
			'$1$2$3',
			$line
		) ?? $line;

		// Also strip from plain text lines (e.g. tagline, section values).
		$line = preg_replace(
			'/\s*[\x{2013}\x{2014}\x{007C}]\s*' . $escaped . '\s*$/u',
			'',
			$line
		) ?? $line;

		// Strip middle dots used as separators (· bullet) — replace with space, trim.
		$line = preg_replace( '/\s*\x{00B7}\s*/u', ' ', $line ) ?? $line;
		$line = trim( $line );
	}
	unset( $line );

	return implode( "\n", $lines );
}

// ── Activation / Deactivation ─────────────────────────────────────────────────
register_activation_hook( __FILE__, 'llmstxt_activate' );

/**
 * Plugin activation: set defaults, generate initial file, flush rewrite rules.
 */
function llmstxt_activate(): void {
	if ( ! get_option( 'llmstxt_settings' ) ) {
		update_option(
			'llmstxt_settings',
			array(
				'mode'             => 'free',
				'pro_key'          => '',
				'auto_update'      => true,
				'include_products' => true,
				'max_products'     => 50,
				'include_posts'    => true,
				'max_posts'        => 20,
				'include_pages'    => true,

				'custom_sections'  => '',
				'webhook_secret'   => '',
			)
		);
	}
	LLMSTXT_Htaccess::insert();
	llmstxt_do_regen();
	llmstxt_rewrite_rules();
	flush_rewrite_rules();
}

register_deactivation_hook( __FILE__, 'llmstxt_deactivate' );

/**
 * Plugin deactivation: unschedule cron and flush rewrite rules.
 */
function llmstxt_deactivate(): void {
	LLMSTXT_Htaccess::remove();
	wp_unschedule_hook( 'llmstxt_async_regen' );
	LLMSTXT_Auto_Update::unschedule_all(); // v1.8.2
	flush_rewrite_rules();
}

// ── Review notice: one-time, dismissible, engaged admins only ──────────
add_action( 'admin_init', 'llmstxt_review_handle_dismiss' );

/**
 * Persist the "No thanks" / dismiss action for the review notice.
 */
function llmstxt_review_handle_dismiss(): void {
	if ( isset( $_GET['llmstxt_dismiss_review'] ) && check_admin_referer( 'llmstxt_dismiss_review' ) ) {
		update_option( 'llmstxt_review_dismissed', 1, false );
		wp_safe_redirect( remove_query_arg( array( 'llmstxt_dismiss_review', '_wpnonce' ) ) );
		exit;
	}
}

add_action( 'admin_notices', 'llmstxt_review_notice' );

/**
 * Friendly, non-intrusive review request.
 *
 * Shown only to administrators, only on the plugin's own screens, and only
 * after 14 days of use. Fully dismissible and never shown again once
 * dismissed — compliant with the WordPress.org plugin guidelines.
 */
function llmstxt_review_notice(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( get_option( 'llmstxt_review_dismissed' ) ) {
		return;
	}

	// Start the 14-day clock the first time an admin sees this (covers upgrades too).
	$since = (int) get_option( 'llmstxt_review_since', 0 );
	if ( ! $since ) {
		$since = time();
		update_option( 'llmstxt_review_since', $since, false );
	}
	if ( ( time() - $since ) < 14 * DAY_IN_SECONDS ) {
		return;
	}

	// Only on the plugin's own admin pages — never clutter the rest of wp-admin.
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || false === strpos( (string) $screen->id, 'llms' ) ) {
		return;
	}

	$review_url  = 'https://wordpress.org/support/plugin/aiready-llms-txt-generator/reviews/#new-post';
	$dismiss_url = wp_nonce_url( add_query_arg( 'llmstxt_dismiss_review', '1' ), 'llmstxt_dismiss_review' );

	echo '<div class="notice notice-info" style="border-left-color:#34d399">';
	echo '<p>';
	printf(
		/* translators: %s: plugin name */
		esc_html__( 'Enjoying %s? A short review on WordPress.org helps other site owners discover it — it only takes a minute.', 'aiready-llms-txt-generator' ),
		'<strong>LLMs.txt Generator</strong>'
	);
	echo '</p><p>';
	printf(
		'<a href="%1$s" target="_blank" rel="noopener noreferrer" class="button button-primary">%2$s</a> <a href="%3$s" class="button-link" style="margin-left:10px">%4$s</a>',
		esc_url( $review_url ),
		esc_html__( '★ Leave a review', 'aiready-llms-txt-generator' ),
		esc_url( $dismiss_url ),
		esc_html__( 'No thanks', 'aiready-llms-txt-generator' )
	);
	echo '</p></div>';
}

// ── v1.7.3: domain conflict notice ───────────────────────────────────────────
add_action( 'admin_notices', 'llmstxt_domain_conflict_notice' );

/**
 * Show an error notice while the llms.txt points to another domain.
 * Only for administrators, only on the dashboard and the plugin's own screens;
 * disappears automatically after the next successful generation.
 */
function llmstxt_domain_conflict_notice(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$conflict = get_option( 'llmstxt_domain_conflict' );
	if ( empty( $conflict ) || ! is_array( $conflict ) ) {
		return;
	}
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || ( 'dashboard' !== $screen->id && false === strpos( (string) $screen->id, 'llms' ) ) ) {
		return;
	}
	$hosts = ! empty( $conflict['hosts'] ) ? implode( ', ', (array) $conflict['hosts'] ) : (string) ( $conflict['source_host'] ?? '' );

	echo '<div class="notice notice-error"><p><strong>' . esc_html__( 'LLMs.txt Generator: domain conflict', 'aiready-llms-txt-generator' ) . '</strong> ';
	echo esc_html(
		sprintf(
			/* translators: 1: foreign host name(s), 2: host name of this site */
			__( 'Your llms.txt links to %1$s, but this site runs on %2$s. AI systems could be sent to the wrong domain. Open the plugin page and click "Generate now".', 'aiready-llms-txt-generator' ),
			$hosts,
			(string) ( $conflict['home'] ?? '' )
		)
	);
	echo '</p></div>';
}

// ── v1.8.1: shipped translations ─────────────────────────────────────────────
add_action( 'init', 'llmstxt_load_bundled_translations', 1 );

/**
 * Load the translation files shipped in /languages.
 *
 * Without this, WordPress only uses the language pack from translate.wordpress.org, and
 * every string added in a new release stays English until it has been translated there.
 * If no bundled file exists for the site language, WordPress falls back to the language
 * pack as before.
 */
function llmstxt_load_bundled_translations(): void {
	// v1.8.3: "Deutsch (Sie)" and Austrian German use the bundled German file – its texts are
	// formal throughout and use the same spelling. Before, de_DE_formal sites got the incomplete
	// language pack from translate.wordpress.org and saw every newer text in English. Swiss German
	// (ss instead of ß, informal variant) is left to its own language pack.
	$locale     = determine_locale();
	$candidates = array( $locale );
	if ( in_array( $locale, array( 'de_DE_formal', 'de_AT' ), true ) ) {
		$candidates[] = 'de_DE';
	}
	foreach ( $candidates as $loc ) {
		$mofile = LLMSTXT_DIR . 'languages/aiready-llms-txt-generator-' . $loc . '.mo';
		if ( is_readable( $mofile ) ) {
			unload_textdomain( 'aiready-llms-txt-generator' ); // the complete bundled file replaces a partial pack
			load_textdomain( 'aiready-llms-txt-generator', $mofile, $locale );
			return;
		}
	}
}

// ── v1.7.4: native emoji rendering on the plugin screens ────────────────────
add_action( 'current_screen', 'llmstxt_native_emoji' );

/**
 * Keep WordPress from swapping the plugin's emoji icons for images from s.w.org.
 *
 * On Windows WordPress replaces every emoji with an external image (the OS lacks
 * flag emoji). Where that request is blocked (privacy/consent plugins, CSP, offline
 * admin) the icons show up as broken images. On the plugin's own screens the
 * browser now draws them natively — no external request, all other screens unchanged.
 *
 * @param WP_Screen $screen Current admin screen.
 */
function llmstxt_native_emoji( $screen ): void {
	if ( ! $screen || false === strpos( (string) $screen->id, 'llms' ) ) {
		return;
	}
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_enqueue_scripts', 'wp_enqueue_emoji_styles' );
}

// ── Links to llmstxtgenerator.de in the language of the current user (v1.9.2) ─

/**
 * Returns the address of a page on llmstxtgenerator.de in the language of the current user.
 * German locales get the German page, every other locale the English one.
 *
 * @param string $page 'pro' or 'schema-guide'.
 */
function llmstxt_site_url( string $page ): string {
	$pages = array(
		'pro'          => array( 'pro/', 'en/pro/' ),
		'schema-guide' => array( 'wissen/schema-org-online-shops/', 'en/knowledge/schema-org-online-stores/' ),
	);
	$paths = $pages[ $page ] ?? array( '', 'en/' );
	return 'https://llmstxtgenerator.de/' . $paths[ str_starts_with( get_user_locale(), 'de' ) ? 0 : 1 ];
}

// ── REST API: external regeneration trigger ───────────────────────────────────
add_action( 'rest_api_init', 'llmstxt_rest_routes' );

/**
 * Register the REST API route.
 */
function llmstxt_rest_routes(): void {
	register_rest_route(
		'llmstxt/v1',
		'/regenerate',
		array(
			'methods'             => 'POST',
			'callback'            => 'llmstxt_rest_regen',
			'permission_callback' => 'llmstxt_rest_permission',
		)
	);
}

/**
 * Permission callback for the REST regeneration endpoint.
 *
 * @param WP_REST_Request $request The request object.
 */
function llmstxt_rest_permission( WP_REST_Request $request ): bool {
	$key  = $request->get_header( 'X-LLMSTXT-Key' );
	$opts = get_option( 'llmstxt_settings', array() );
	return ! empty( $opts['webhook_secret'] )
		&& ! empty( $key )
		&& hash_equals( $opts['webhook_secret'], $key );
}

/**
 * REST callback: regenerate and return result.
 *
 * @param WP_REST_Request $request The request object.
 */
function llmstxt_rest_regen( WP_REST_Request $request ): WP_REST_Response {
	$generator = new LLMSTXT_Generator();
	$result    = $generator->generate_and_save();
	return new WP_REST_Response(
		array(
			'success' => $result,
			'time'    => current_time( 'mysql' ),
		),
		200
	);
}
