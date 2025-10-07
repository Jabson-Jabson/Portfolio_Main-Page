<?php
/**
 * Template Name: About Page
 * Description: Dynamic About page.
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

    <section class="about-page-hero-section">
        <div class="container about-page-hero-container">
            <div class="about-page-hero-image-container">
                <?php
                $hero_image = get_field('hero_image', get_the_ID());
                if ($hero_image): ?>
                    <img src="<?php echo esc_url($hero_image['url']); ?>" alt="<?php echo esc_attr($hero_image['alt']); ?>" class="about-page-hero-image">
                <?php endif; ?>
            </div>
            <div class="about-page-hero-content">
                <?php if ($v = get_field('hero_greeting', get_the_ID())): ?>
                    <p class="about-page-hero-greeting"><?php echo esc_html($v); ?></p>
                <?php endif; ?>

                <?php if ($v = get_field('hero_name', get_the_ID())): ?>
                    <h1 class="about-page-hero-name"><?php echo esc_html($v); ?></h1>
                <?php endif; ?>

                <?php if ($v = get_field('hero_description', get_the_ID())): ?>
                    <p class="about-page-hero-description"><?php echo esc_html($v); ?></p>
                <?php endif; ?>

                <div class="about-page-social-links">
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
            </div>
        </div>
    </section>

    <section class="about-page-section">
        <div class="container about-page-section-container">
            <?php if ($v = get_field('about_me_section_title', get_the_ID())): ?>
                <h2 class="about-page-section-title"><?php echo esc_html($v); ?></h2>
            <?php endif; ?>

            <?php if ($v = get_field('about_me_description', get_the_ID())): ?>
                <p class="about-page-section-description"><?php echo esc_html($v); ?></p>
            <?php endif; ?>
        </div>
    </section>

    <section class="about-page-section">
        <div class="container about-page-section-container">
            <?php if ($v = get_field('experience_section_title', get_the_ID())): ?>
                <h2 class="about-page-section-title"><?php echo esc_html($v); ?></h2>
            <?php endif; ?>

            <?php if ($v = get_field('experience_description', get_the_ID())): ?>
                <p class="about-page-section-description"><?php echo esc_html($v); ?></p>
            <?php endif; ?>

            <div class="about-page-button-group">
                <?php
                for ($i = 1; $i <= 4; $i++):
                    $button_text = get_field('experience_button_' . $i . '_text', get_the_ID());
                    $button_link = get_field('experience_button_' . $i . '_link', get_the_ID());
                    if ($button_text && $button_link): ?>
                        <a href="<?php echo esc_url($button_link); ?>" class="about-page-button"><?php echo esc_html($button_text); ?></a>
                    <?php endif;
                endfor; ?>
            </div>
        </div>
    </section>

    <section class="about-page-section">
        <div class="container about-page-section-container">
            <?php if ($v = get_field('tools_section_title', get_the_ID())): ?>
                <h2 class="about-page-section-title"><?php echo esc_html($v); ?></h2>
            <?php endif; ?>

            <?php if ($v = get_field('tools_description', get_the_ID())): ?>
                <p class="about-page-section-description"><?php echo esc_html($v); ?></p>
            <?php endif; ?>

            <div class="about-page-button-group">
                <?php
                for ($i = 1; $i <= 6; $i++):
                    $button_text = get_field('tools_button_' . $i . '_text', get_the_ID());
                    $button_link = get_field('tools_button_' . $i . '_link', get_the_ID());
                    if ($button_text && $button_link): ?>
                        <a href="<?php echo esc_url($button_link); ?>" class="about-page-button"><?php echo esc_html($button_text); ?></a>
                    <?php endif;
                endfor; ?>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>