<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class LLMSTXT_WooCommerce {

    /**
     * Build the ## Products section from WooCommerce product catalog.
     */
    public static function build_section( int $max = 50 ): string {
        if ( ! class_exists( 'WooCommerce' ) ) return '';

        // v1.8.0: ranked by net revenue with stock / price / category filters (was: units sold).
        $selection = LLMSTXT_Product_Selector::select( get_option( 'llmstxt_settings', [] ), $max );
        LLMSTXT_Product_Selector::remember( $selection, 'free' );
        $products  = array_filter( array_map( 'wc_get_product', $selection['ids'] ) );

        if ( empty( $products ) ) return '';

        $lines = [ '## Products' ];

        foreach ( $products as $product ) {
            /** @var WC_Product $product */
            $line = self::format_product( $product );
            if ( $line ) $lines[] = $line;
        }

        // Add shop URL for browsing
        $shop_url = wc_get_page_permalink( 'shop' );
        if ( $shop_url ) {
            $lines[] = '';
            $lines[] = "Browse all products: {$shop_url}";
        }

        return implode( "\n", $lines );
    }

    private static function format_product( WC_Product $product ): string {
        $name = html_entity_decode( wp_strip_all_tags( $product->get_name() ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
        $url  = get_permalink( $product->get_id() );

        $parts = [ "- [{$name}]({$url})" ];

        // Price
        $price = self::get_price_string( $product );
        if ( $price ) $parts[] = $price;

        // Short description or excerpt
        $desc = $product->get_short_description();
        if ( ! $desc ) $desc = wp_trim_words( $product->get_description(), 15 );
        $desc = html_entity_decode( wp_strip_all_tags( $desc ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
        if ( $desc ) $parts[] = $desc;

        // SKU
        $sku = $product->get_sku();
        if ( $sku ) $parts[] = "SKU: {$sku}";

        // Category
        $cats = wc_get_product_category_list( $product->get_id(), ', ' );
        if ( $cats ) {
            $cats_clean = wp_strip_all_tags( $cats );
            $parts[] = "Category: {$cats_clean}";
        }

        // Stock status
        if ( $product->is_in_stock() ) {
            $parts[] = 'In stock';
        } else {
            $parts[] = 'Out of stock';
        }

        // First part is the link, rest are details with separators
        $link   = array_shift( $parts );
        $detail = implode( ' | ', $parts );
        return $link . ( $detail ? ": {$detail}" : '' );
    }

    private static function get_price_string( WC_Product $product ): string {
        $currency = get_woocommerce_currency_symbol();
        $currency = html_entity_decode( $currency );

        if ( $product->is_type( 'variable' ) ) {
            /** @var WC_Product_Variable $product */
            $min = html_entity_decode( wp_strip_all_tags( wc_price( $product->get_variation_price( 'min' ) ) ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
            $max = html_entity_decode( wp_strip_all_tags( wc_price( $product->get_variation_price( 'max' ) ) ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
            if ( $min === $max ) return $min;
            return "from {$min}";
        }

        $price = $product->get_price();
        if ( $price === '' ) return '';

        $formatted = number_format( (float) $price, 2, '.', '' );
        return "{$currency}{$formatted}";
    }

    /**
     * Build a product-specific llms.txt for a single product (Pro feature preview).
     */
    public static function build_product_detail( int $product_id ): string {
        $product = wc_get_product( $product_id );
        if ( ! $product ) return '';

        $lines = [];
        $lines[] = '## Product Details';
        $lines[] = '';
        $lines[] = '### ' . $product->get_name();
        $lines[] = '';

        $desc = wp_strip_all_tags( $product->get_description() );
        if ( $desc ) $lines[] = $desc;

        $lines[] = '';
        $lines[] = '**Specifications:**';
        $lines[] = '- Price: ' . self::get_price_string( $product );
        $lines[] = '- SKU: ' . ( $product->get_sku() ?: 'N/A' );
        $lines[] = '- Stock: ' . ( $product->is_in_stock() ? 'Available' : 'Out of stock' );
        $lines[] = '- URL: ' . get_permalink( $product_id );

        // Attributes
        $attrs = $product->get_attributes();
        if ( $attrs ) {
            $lines[] = '';
            $lines[] = '**Product Attributes:**';
            foreach ( $attrs as $attr ) {
                $name   = wc_attribute_label( $attr->get_name() );
                $values = implode( ', ', $attr->get_terms() ? array_map( fn($t) => $t->name, $attr->get_terms() ) : $attr->get_options() );
                $lines[] = "- {$name}: {$values}";
            }
        }

        return implode( "\n", $lines );
    }

    /**
     * Get product categories for the ## Categories section.
     */
    public static function build_categories_section(): string {
        $cats = get_terms( [
            'taxonomy'   => 'product_cat',
            'hide_empty' => true,
            'number'     => 30,
            'orderby'    => 'count',
            'order'      => 'DESC',
        ] );

        if ( is_wp_error( $cats ) || empty( $cats ) ) return '';

        $lines = [ '## Product Categories' ];
        foreach ( $cats as $cat ) {
            $url     = get_term_link( $cat );
            $lines[] = "- [{$cat->name}]({$url}): {$cat->count} products";
        }
        return implode( "\n", $lines );
    }
}
