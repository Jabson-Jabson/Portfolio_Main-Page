<?php
/**
 * Template Name: Contact Page
 * Description: A custom template for the Contact page.
 */

get_header();

/**
 * Normalize ACF image (array | id | url) -> ['url','alt']
 */
if (!function_exists('pm_get_acf_image')) {
    function pm_get_acf_image($image, $size = 'full') {
        $out = ['url' => '', 'alt' => ''];
        if (is_array($image)) {
            $out['url'] = isset($image['url']) ? $image['url'] : '';
            $out['alt'] = isset($image['alt']) ? $image['alt'] : '';
        } elseif (is_numeric($image)) {
            $image = (int) $image;
            $out['url'] = wp_get_attachment_image_url($image, $size) ?: '';
            $out['alt'] = get_post_meta($image, '_wp_attachment_image_alt', true) ?: '';
        } elseif (is_string($image)) {
            $out['url'] = $image;
        }
        return $out;
    }
}
?>

<main id="primary" class="site-main">
    <section class="contact-section">
        <div class="contact-container">
            <div class="contact-form-wrapper">
                <?php echo do_shortcode('[contact-form-7 id="85c8f55" title="Contact Form"]'); ?>
            </div>
            <div class="contact-footer-group">
                <div class="contact-social-links">
                    <?php
                    for ($i = 1; $i <= 4; $i++):
                        $icon_raw = get_field('social_icon_' . $i, get_the_ID());
                        $link_url = get_field('social_link_url_' . $i, get_the_ID());
                        $icon = pm_get_acf_image($icon_raw);

                        if ($link_url && $icon['url']): ?>
                            <a href="<?php echo esc_url($link_url); ?>" target="_blank" rel="noopener">
                                <img src="<?php echo esc_url($icon['url']); ?>" alt="<?php echo esc_attr($icon['alt']); ?>" loading="lazy">
                            </a>
                        <?php endif;
                    endfor; ?>
                </div>
                <?php 
                $button_text = get_field('form_button_text', get_the_ID()) ?: 'Send Message';
                ?>
                <button type="submit" class="wpcf7-submit"><?php echo esc_html($button_text); ?></button>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>