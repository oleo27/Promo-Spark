<?php

defined( 'ABSPATH' ) || exit;

add_action('admin_menu', 'promo_spark_add_menu');
add_action('admin_init', 'promo_spark_register_settings');
add_action('admin_enqueue_scripts', 'promo_spark_admin_assets');

function promo_spark_add_menu() {
    add_menu_page(
        'Promo Spark',
        'Promo Spark',
        'manage_options',
        'promo-spark',
        'promo_spark_render_page'
    );
}

function promo_spark_register_settings() {
    register_setting(
        'promo_spark',
        'promo_spark_settings',
    );
}

function promo_spark_admin_assets($hook) {
    if('toplevel_page_promo-spark' !== $hook){
        return;
    }
    wp_enqueue_style( 'promo-spark-admin', PROMO_SPARK_URL . 'assets/admin.css', array(), PROMO_SPARK_VERSION );
}

function promo_spark_render_page() {
    ?>
    <div>
        <h1>Promo Spark</h1>
    </div>
    <?php
}
