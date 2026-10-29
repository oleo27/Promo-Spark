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
    $s = promo_spark_get_settings();
    ?>
    <div>
        <h1>Promo Spark</h1>
        <div>
            <form method="post" action="options.php">
                <?php settings_fields('promo_spark'); ?>
                <h2>Treść</h2>
                <table>
                    <tr>
                        <th>Pop-up włączony</th>
                        <td>
                            <label><input type="checkbox" name="promo_spark_settings[enabled]" value="1" <?php checked( $s['enabled'], 1 ); ?>> Tak</label>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="title">Nagłówek</label>
                        </th>
                        <td>
                            <input type="text" name="promo_spark_settings[title]" value="<?php echo esc_attr($s['title'])?>">
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="text">Tekst</label>
                        </th>
                        <td>
                            <textarea name="promo_spark_settings[text]" rows="4"><?php echo esc_textarea($s['text'])?></textarea>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="button_text">Tekst przycisku</label>
                        </th>
                        <td>
                            <input type="text" name="promo_spark_settings[button_text]" value="<?php echo esc_attr($s['button_text'])?>">
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="button_url">Adres przycisku</label>
                        </th>
                        <td>
                            <input type="url" name="promo_spark_settings[button_url]" value="<?php echo esc_attr($s['button_url'])?>">
                        </td>
                    </tr>
                </table>
                <h2>Wygląd</h2>
                <table>
                    <tr>
                        <th>
                            <label for="bg_color">Kolor tła</label>
                        </th>
                        <td>
                            <input type="text" name="promo_spark_settings[bg_color]" value="<?php echo esc_attr($s['bg_color'])?>">
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="text_color">Kolor tekstu</label>
                        </th>
                        <td>
                            <input type="text" name="promo_spark_settings[text_color]" value="<?php echo esc_attr($s['text_color'])?>">
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="btn_color">Kolor przycisku</label>
                        </th>
                        <td>
                            <input type="text" name="promo_spark_settings[btn_color]" value="<?php echo esc_attr($s['btn_color'])?>">
                        </td>
                    </tr>
                </table>
                <h2>Zachowanie</h2>
                <table>
                    <tr>
                        <th>
                            <label for="delay">Opóźnienie (s)</label>
                        </th>
                        <td>
                            <input type="number" name="promo_spark_settings[delay]" value="<?php echo esc_attr($s['delay'])?>">
                        </td>
                    </tr>
                    <tr>
                        <th>Pokaż tylko raz na sesję</th>
                        <td>
                            <label><input type="checkbox" name="promo_spark_settings[once]" value="1" <?php checked( $s['once'], 1 ); ?>> Tak</label>
                        </td>
                    </tr>
                </table>
                
                <?php submit_button(); ?>

            </form>
        </div>
    </div>
    <?php
}
