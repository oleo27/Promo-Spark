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
    <div class="promo-spark" hidden
         data-delay="<?php echo esc_attr($s['delay']); ?>"
         data-once="<?php echo esc_attr($s['once']); ?>"
         style="<?php echo esc_attr(promo_spark_popup_style($s));?>">
        <div class="promo-spark__box">
            <button type="button" class="promo-spark__close" aria-label="Zamknij">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
            <?php if ($s['image_id']) : ?>
                <div class="promo-spark__media">
                    <?php echo wp_get_attachment_image($s['image_id'], 'large', false, array('class' => 'promo-spark__img')); ?>
                </div>
            <?php else : ?>
                <div class="promo-spark__media promo-spark__media--placeholder">
                    <div class="promo-spark__placeholder">
                        <sv viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="#1b2230" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="3" fill="#fff"/><circle cx="9" cy="10" r="1.6"/><path d="M4 18l5-5 4 4 3-3 4 4"/></svg>
                        <span class="promo-spark__placeholder-label">Tu pojawi się zdjęcie promocji</span>
                    </div>
                </div>
            <?php endif; ?>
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

    wp_enqueue_style('promo-spark', PROMO_SPARK_URL.'assets/css/frontend.css', array(), PROMO_SPARK_VERSION);
    wp_enqueue_script('promo-spark', PROMO_SPARK_URL.'assets/js/frontend.js', array(), PROMO_SPARK_VERSION, true);
    promo_spark_popup_html($s);
}