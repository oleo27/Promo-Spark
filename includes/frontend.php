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

function promo_spark_popup_html($s, $preview = false){
    $image = $s['image_id'] ? wp_get_attachment_image($s['image_id'], 'large', false, array('class' => 'promo-spark__img')) : '';
    ?>
    <div class="promo-spark<?php echo $preview ? ' promo-spark--preview' : ''; ?>"
         <?php if (!$preview) : ?>
         hidden
         data-delay="<?php echo esc_attr($s['delay']); ?>"
         data-once="<?php echo esc_attr($s['once']); ?>"
         <?php endif; ?>
         style="<?php echo esc_attr(promo_spark_popup_style($s));?>">
        <div class="promo-spark__box">
            <button type="button" class="promo-spark__close" aria-label="Zamknij">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
            <?php if ($image || $preview) : ?>
                <div class="promo-spark__media"><?php echo $image; ?></div>
            <?php endif; ?>
            <div class="promo-spark__content">
                <h2 id="promo-spark-title"><?php echo esc_html($s['title']);?></h2>
                <p><?php echo nl2br(esc_html($s['text']));?></p>
                <a href="<?php echo $preview ? '#' : esc_url($s['button_url']); ?>" class="promo-spark__btn"><?php echo esc_html($s['button_text']);?></a>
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

    wp_enqueue_style('promo-spark', PROMO_SPARK_URL.'assets/css/frontend.css', array(), PROMO_SPARK_VERSION);
    wp_enqueue_script('promo-spark', PROMO_SPARK_URL.'assets/js/frontend.js', array(), PROMO_SPARK_VERSION, true);
    promo_spark_popup_html($s);
}