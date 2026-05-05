<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class LLMSTXT_Admin {

    public static function init(): void {
        add_action( 'admin_menu',            [ __CLASS__, 'add_menu' ] );
        add_action( 'admin_init',            [ __CLASS__, 'register_settings' ] );
        add_action( 'admin_enqueue_scripts', [ __CLASS__, 'enqueue' ] );
        add_action( 'wp_ajax_llmstxt_generate',       [ __CLASS__, 'ajax_generate' ] );
        add_action( 'wp_ajax_llmstxt_verify_key',     [ __CLASS__, 'ajax_verify_key' ] );
        add_action( 'wp_ajax_llmstxt_preview',        [ __CLASS__, 'ajax_preview' ] );
        add_action( 'wp_ajax_llmstxt_dismiss_notice', [ __CLASS__, 'ajax_dismiss_notice' ] );
        add_action( 'wp_ajax_llmstxt_save_key',       [ __CLASS__, 'ajax_save_key' ] );
        add_action( 'wp_ajax_llmstxt_refresh_score',  [ __CLASS__, 'ajax_refresh_score' ] );
        add_filter( 'plugin_action_links_' . plugin_basename( LLMSTXT_FILE ), [ __CLASS__, 'plugin_links' ] );
        add_action( 'admin_notices', [ __CLASS__, 'maybe_show_notice' ] );
    }

    public static function add_menu(): void {
        add_menu_page(
            __( 'LLMs.txt Generator', 'aiready-llms-txt-generator' ),
            'LLMs.txt',
            'manage_options',
            'aiready-llms-txt-generator',
            [ __CLASS__, 'render_page' ],
            'dashicons-media-text',
            80
        );
    }

    public static function register_settings(): void {
        register_setting( 'llmstxt_settings_group', 'llmstxt_settings', [
            'sanitize_callback' => [ __CLASS__, 'sanitize_settings' ],
        ] );
    }

    public static function sanitize_settings( array $input ): array {
        $clean = [];
        $clean['mode']             = in_array( $input['mode'] ?? '', [ 'free', 'pro' ] ) ? $input['mode'] : 'free';
        $clean['pro_key']          = sanitize_text_field( $input['pro_key'] ?? '' );
        $clean['auto_update']      = ! empty( $input['auto_update'] );
        $clean['include_products'] = ! empty( $input['include_products'] );
        $clean['include_posts']    = ! empty( $input['include_posts'] );
        $clean['include_pages']    = ! empty( $input['include_pages'] );
        $clean['max_products']     = min( 500, max( 5, (int) ( $input['max_products'] ?? 50 ) ) );
        $clean['max_posts']        = min( 100, max( 5, (int) ( $input['max_posts'] ?? 20 ) ) );

        $clean['custom_sections']  = sanitize_textarea_field( $input['custom_sections'] ?? '' );
        $clean['webhook_secret']   = sanitize_text_field( $input['webhook_secret'] ?? '' );
        $clean['exclude_urls']     = sanitize_textarea_field( $input['exclude_urls'] ?? '' );
        $clean['respect_robots_txt'] = ! empty( $input['respect_robots_txt'] );

        // Preserve verified-tier metadata (set by ajax_save_key, not editable by user)
        $existing = get_option( 'llmstxt_settings', [] );
        $clean['pro_plan']        = $existing['pro_plan']        ?? '';
        $clean['pro_tier']        = $existing['pro_tier']        ?? '';
        $clean['pro_max_urls']    = (int) ( $existing['pro_max_urls']    ?? 0 );
        $clean['pro_verified_at'] = $existing['pro_verified_at'] ?? '';
        $clean['pro_email_mask']  = $existing['pro_email_mask']  ?? '';

        return $clean;
    }

    public static function enqueue( string $hook ): void {
        if ( ! str_contains( $hook, 'aiready-llms-txt-generator' ) ) return;
        wp_enqueue_style( 'llmstxt-admin', LLMSTXT_URL . 'admin/admin.css', [], LLMSTXT_VERSION );
        wp_enqueue_style( 'llmstxt-vscore', LLMSTXT_URL . 'admin/visibility-score.css', [ 'llmstxt-admin' ], LLMSTXT_VERSION );
        wp_enqueue_script( 'llmstxt-admin', LLMSTXT_URL . 'admin/admin.js', [ 'jquery' ], LLMSTXT_VERSION, true );
        wp_enqueue_script( 'llmstxt-vscore', LLMSTXT_URL . 'admin/visibility-score.js', [ 'jquery', 'llmstxt-admin' ], LLMSTXT_VERSION, true );
        wp_localize_script( 'llmstxt-admin', 'llmstxtAdmin', [
            'nonce'   => wp_create_nonce( 'llmstxt_nonce' ),
            'ajaxUrl' => admin_url( 'admin-ajax.php' ),
            'strings' => [
                'generateBtn'    => __( '⚡ Generate Now',   'aiready-llms-txt-generator' ),
                'generating'     => __( 'Generating…',        'aiready-llms-txt-generator' ),
                'previewBtn'     => __( '👁 Preview',          'aiready-llms-txt-generator' ),
                'previewLoading' => __( 'Loading…',            'aiready-llms-txt-generator' ),
                'verifyBtn'      => __( 'Verify',              'aiready-llms-txt-generator' ),
                'verifying'      => __( 'Verifying…',          'aiready-llms-txt-generator' ),
                'success'        => __( 'Done!',               'aiready-llms-txt-generator' ),
                'error'          => __( 'Error',               'aiready-llms-txt-generator' ),
                'networkError'   => __( 'Network error',       'aiready-llms-txt-generator' ),
                'isLive'         => __( 'llms.txt is live',    'aiready-llms-txt-generator' ),
                'lastUpdated'    => __( 'Last updated:',       'aiready-llms-txt-generator' ),
                'lines'          => __( 'lines',               'aiready-llms-txt-generator' ),
                'keyValid'       => __( '✅ Pro key valid',    'aiready-llms-txt-generator' ),
                'keyInvalid'     => __( '❌ Invalid key',      'aiready-llms-txt-generator' ),
                'enterKey'       => __( 'Please enter a key first.', 'aiready-llms-txt-generator' ),
                'tierSolo'       => __( 'Pro Solo',            'aiready-llms-txt-generator' ),
                'tierBusiness'   => __( 'Pro Business',        'aiready-llms-txt-generator' ),
                'tierAgency'     => __( 'Agency',              'aiready-llms-txt-generator' ),
                'urlLimit'       => __( 'URL limit',           'aiready-llms-txt-generator' ),
                'saving'         => __( 'Saving…',             'aiready-llms-txt-generator' ),
            ],
        ] );
    }

    public static function render_page(): void {
        $opts      = get_option( 'llmstxt_settings', [] );
        $file_info = get_option( 'llmstxt_file_info', [] );
        $last_err  = get_option( 'llmstxt_last_error', '' );
        $mode      = $opts['mode'] ?? 'free';
        $site_url  = home_url( '/llms.txt' );
        include LLMSTXT_DIR . 'admin/templates/page-main.php';
    }

    public static function ajax_generate(): void {
        check_ajax_referer( 'llmstxt_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error( 'Forbidden', 403 );
        $generator = new LLMSTXT_Generator();
        $ok        = $generator->generate_and_save();
        $err       = get_option( 'llmstxt_last_error', '' );
        if ( $ok ) {
            $info = get_option( 'llmstxt_file_info', [] );
            wp_send_json_success( [
                'message' => __( 'llms.txt generated successfully.', 'aiready-llms-txt-generator' ),
                'updated' => $info['updated'] ?? '',
                'lines'   => $info['lines']   ?? 0,
                'size'    => $info['size']     ?? 0,
            ] );
        } else {
            wp_send_json_error( $err ?: __( 'Generation failed.', 'aiready-llms-txt-generator' ) );
        }
    }

    public static function ajax_verify_key(): void {
        check_ajax_referer( 'llmstxt_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error( 'Forbidden', 403 );
        $key = sanitize_text_field( wp_unslash( $_POST['key'] ?? '' ) );
        if ( ! $key ) wp_send_json_error( __( 'No key provided.', 'aiready-llms-txt-generator' ) );
        $client = new LLMSTXT_API_Client( $key );
        $result = $client->verify_key();
        if ( is_wp_error( $result ) ) {
            wp_send_json_error( $result->get_error_message() );
        }
        if ( empty( $result['valid'] ) ) {
            wp_send_json_error( $result['error'] ?? __( 'Invalid key.', 'aiready-llms-txt-generator' ) );
        }
        wp_send_json_success( $result );
    }

    public static function ajax_preview(): void {
        check_ajax_referer( 'llmstxt_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error( 'Forbidden', 403 );
        $content = ( new LLMSTXT_Generator() )->build_content( 'standard' );
        wp_send_json_success( [ 'content' => $content ] );
    }

    public static function ajax_dismiss_notice(): void {
        check_ajax_referer( 'llmstxt_nonce', 'nonce' );
        update_option( 'llmstxt_notice_dismissed', true );
        wp_send_json_success();
    }

    public static function plugin_links( array $links ): array {
        array_unshift( $links, '<a href="' . admin_url( 'admin.php?page=aiready-llms-txt-generator' ) . '">' . __( 'Settings', 'aiready-llms-txt-generator' ) . '</a>' );
        return $links;
    }

    public static function maybe_show_notice(): void {
        $screen = get_current_screen();
        if ( $screen && str_contains( $screen->id, 'llmstxt' ) ) return;
        if ( LLMSTXT_File_Writer::exists() ) return;
        if ( get_option( 'llmstxt_notice_dismissed' ) ) return;
        echo '<div class="notice notice-info is-dismissible" data-llmstxt-notice><p>';
        printf(
            // translators: %s: link to generate page
            esc_html__( '🤖 LLMs.txt Generator: Your llms.txt hasn\'t been generated yet. %s', 'aiready-llms-txt-generator' ),
            '<a href="' . esc_url( admin_url( 'admin.php?page=aiready-llms-txt-generator' ) ) . '">' . esc_html__( 'Generate now →', 'aiready-llms-txt-generator' ) . '</a>'
        );
        echo '</p></div>';
    }
    public static function ajax_save_key(): void {
        check_ajax_referer( 'llmstxt_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error( 'Forbidden', 403 );
        $key       = sanitize_text_field( wp_unslash( $_POST['key']        ?? '' ) );
        $plan      = sanitize_text_field( wp_unslash( $_POST['plan']       ?? '' ) );
        $tier      = sanitize_text_field( wp_unslash( $_POST['tier']       ?? '' ) );
        $max_urls  = (int)               ( $_POST['max_urls']               ?? 0 );
        $email     = sanitize_text_field( wp_unslash( $_POST['email']      ?? '' ) );

        if ( ! $key ) wp_send_json_error( 'No key.' );

        // Whitelist tier values (defends against injection — the API is source of truth, but never trust raw POST)
        $tier = in_array( $tier, [ 'solo', 'pro', 'agency' ], true ) ? $tier : 'pro';

        $opts                    = get_option( 'llmstxt_settings', [] );
        $opts['mode']            = 'pro';
        $opts['pro_key']         = $key;
        $opts['pro_plan']        = $plan;
        $opts['pro_tier']        = $tier;
        $opts['pro_max_urls']    = $max_urls;
        $opts['pro_email_mask']  = $email;
        $opts['pro_verified_at'] = current_time( 'mysql' );
        update_option( 'llmstxt_settings', $opts );

        wp_send_json_success( [
            'plan'     => $plan,
            'tier'     => $tier,
            'max_urls' => $max_urls,
        ] );
    }

/**
     * AJAX: Refresh visibility score (force recompute).
     *
     * @since 1.4.0
     */
    public static function ajax_refresh_score(): void {
        check_ajax_referer( 'llmstxt_nonce', '_nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( [ 'message' => __( 'Permission denied.', 'aiready-llms-txt-generator' ) ], 403 );
        }
        $score = LLMSTXT_Visibility_Score::get( true );
        ob_start();
        include LLMSTXT_DIR . 'admin/templates/visibility-score-card.php';
        $html = ob_get_clean();
        wp_send_json_success( [ 'html' => $html, 'score' => $score ] );
    }
}
