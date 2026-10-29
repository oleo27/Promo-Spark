<?php

defined('ABSPATH') || exit;

add_action('wp_footer', 'promo_spark_render_popup');

function promo_spark_popup_style($s){
    $style = sprintf(
        '--ps-bg:%s;--ps-text:%s;--ps-btn:%s;',
        $s['bg_color'],
        $s['text_color'],
        $s['btn_color']
    );

    return $style;
}

function promo_spark_popup_html($s){
    ?>
    <div class="promo-spark" style="<?php echo esc_attr(promo_spark_popup_style($s));?>">
        <div class="promo-spark__box">
            <button type="button" class="promo-spark__close" aria-label="Zamknij">&times;</button>
            <div class="promo-spark__content">
                <h2 id="promo-spark-title"><?php echo esc_html($s['title']);?></h2>
                <p><?php echo nl2br(esc_html($s['text']));?></p>
                <a href="<?php echo esc_url($s['button_url']);?>" class="promo-spark__btn"><?php echo esc_html($s['button_text']);?></a>
            </div>
        </div>
    </div>
    
    <?php
}

function promo_spark_render_popup(){
    $s = promo_spark_get_settings();

    if (!$s['enabled']) {
        return;
    }

    wp_enqueue_style('promo-spark', PROMO_SPARK_URL.'assets/frontend.css', array(), PROMO_SPARK_VERSION);
    promo_spark_popup_html($s);
}