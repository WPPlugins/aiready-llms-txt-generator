<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class LLMSTXT_API_Client {

    private string $key;
    private string $base_url;

    public function __construct( string $pro_key ) {
        $this->key      = $pro_key;
        $this->base_url = LLMSTXT_API_URL;
    }

    /**
     * Verify a Pro licence key against the API.
     * Returns array with 'valid', 'plan', 'expires' or WP_Error.
     */
    public function verify_key(): array|WP_Error {
        $response = wp_remote_get(
            $this->base_url . 'license.php?action=verify&key=' . urlencode( $this->key ),
            [ 'timeout' => 15, 'sslverify' => true ]
        );

        if ( is_wp_error( $response ) ) return $response;

        $code = wp_remote_retrieve_response_code( $response );
        $body = json_decode( wp_remote_retrieve_body( $response ), true );

        if ( $code !== 200 || empty( $body ) ) {
            return new WP_Error( 'api_error', __( 'API unreachable', 'aiready-llms-txt-generator' ) );
        }
        return $body;
    }

    /**
     * Generate llms.txt via API for a given URL.
     * Returns array ['llms.txt' => '...', 'llms-full.txt' => '...'] or WP_Error.
     */
    /** @var array Meta of the last generate() call (v1.7.0). */
    public array $last_meta = [];

    public function generate( string $url, array $extra = [] ): array|WP_Error {
        $response = wp_remote_post(
            $this->base_url . 'wp-generate.php',
            [
                'timeout'   => 90,   // v1.7.0: server guarantees a reply within ~50 s (partial results if needed)
                'sslverify' => true,
                'headers'   => [
                    'Content-Type'     => 'application/json',
                    'X-LLMSTXT-Key'    => $this->key,
                    'X-LLMSTXT-Source' => 'wp-plugin/' . LLMSTXT_VERSION,
                ],
                'body' => wp_json_encode( [
                    'url'     => $url,
                    'lang'    => get_locale(),
                    'formats' => [ 'llms.txt', 'llms-full.txt' ],
                    'source'  => 'wordpress',
                ] + array_intersect_key( $extra, array_flip( [ 'products', 'product_base', 'max_products', 'max_products_full' ] ) ) ), // v1.8.0
            ]
        );

        if ( is_wp_error( $response ) ) return $response;

        $code = wp_remote_retrieve_response_code( $response );
        $body = json_decode( wp_remote_retrieve_body( $response ), true );

        if ( $code === 401 ) {
            // v1.5.2: surface the actual server error message instead of a generic string
            // so users can see "Missing X-LLMSTXT-Key header" vs "Key not found" vs "Domain not authorized"
            $server_msg = is_array( $body ) && ! empty( $body['error'] ) ? (string) $body['error'] : '';
            $msg = $server_msg
                ? sprintf(
                    /* translators: %s: server-provided error detail */
                    __( 'Invalid or expired Pro key (%s). Please re-verify your key in plugin settings.', 'aiready-llms-txt-generator' ),
                    $server_msg
                )
                : __( 'Invalid or expired Pro key. Please re-verify your key in plugin settings.', 'aiready-llms-txt-generator' );
            return new WP_Error( 'invalid_key', $msg );
        }
        if ( $code === 429 ) {
            return new WP_Error( 'rate_limit', __( 'Rate limit reached. Please try again later.', 'aiready-llms-txt-generator' ) );
        }
        if ( $code !== 200 || empty( $body['files'] ) ) {
            $msg = $body['error'] ?? __( 'Unknown API error.', 'aiready-llms-txt-generator' );
            return new WP_Error( 'api_error', $msg );
        }

        // v1.7.0: keep response meta (Product Drill-Down counters, partial flag) for the admin UI
        $this->last_meta = [
            'pages_crawled'      => (int) ( $body['pages_crawled'] ?? 0 ),
            'products_total'     => (int) ( $body['products_total'] ?? 0 ),
            'products_with_data' => (int) ( $body['products_with_data'] ?? 0 ),
            'partial'            => ! empty( $body['partial'] ),
        ];

        return $body['files']; // ['llms.txt' => '...', 'llms-full.txt' => '...']
    }

    /**
     * Get usage stats for the connected Pro account.
     */
    public function get_usage(): array|WP_Error {
        $response = wp_remote_get(
            $this->base_url . 'license.php?action=usage&key=' . urlencode( $this->key ),
            [ 'timeout' => 10 ]
        );

        if ( is_wp_error( $response ) ) return $response;
        $body = json_decode( wp_remote_retrieve_body( $response ), true );
        return $body ?: new WP_Error( 'api_error', __( 'Could not fetch usage data.', 'aiready-llms-txt-generator' ) );
    }
}
