<?php
/**
 * Plugin Name: Promo Spark
 * Description: Promo modal typu pop-up dla sklepu Woocommerce.
 * Version: 1.0
 * Requires PHP: 8.2
 * Requires at least: 7.0
 */

defined( 'ABSPATH' ) || exit;

define( 'PROMO_SPARK_URL', plugin_dir_url(
    __FILE__));

define( 'PROMO_SPARK_VERSION', '1.0');

function promo_spark_defaults() {
    return array(
        'enabled' => 0,
        'title' => 'Promocja!',
        'text' => 'Skorzystaj z oferty.',
        'button_text' => 'Sprawdź',
        'button_url' => '',
        'image_id' => 0,
        'bg_color' => '#1b2230',
        'text_color' => '#ffffff',
        'btn_color' => '#0049a3',
        'delay' => 3,
        'once' => 1,
    );
}

function promo_spark_get_settings() {
    return wp_parse_args(
        get_option('promo_spark_settings', array()
        ), promo_spark_defaults()
    );
}

require_once __DIR__.'/includes/admin.php';
require_once __DIR__.'/includes/frontend.php';
