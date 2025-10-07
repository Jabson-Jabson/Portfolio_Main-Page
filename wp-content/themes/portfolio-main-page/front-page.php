<?php
/**
 * Template Name: Front Page
 * Description: Dynamic front page fully powered by ACF.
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

    <section class="hero-section">
        <div class="hero-content">
            <?php if ($v = get_field('hero_greeting', get_the_ID())): ?>
                <p class="hero-greeting"><?php echo esc_html($v); ?></p>
            <?php endif; ?>

            <?php if ($v = get_field('hero_name', get_the_ID())): ?>
                <h1 class="hero-name"><?php echo esc_html($v); ?></h1>
            <?php endif; ?>

            <?php if ($v = get_field('hero_description', get_the_ID())): ?>
                <p class="hero-description"><?php echo esc_html($v); ?></p>
            <?php endif; ?>

            <div class="social-links">
                <?php for ($i = 1; $i <= 4; $i++):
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
    </section>

    <section class="featured-works-section">
        <div class="container">
            <?php if ($v = get_field('featured_works_section_title', get_the_ID())): ?>
                <h2 class="section-title"><?php echo esc_html($v); ?></h2>
            <?php endif; ?>

            <?php
            for ($i = 1; $i <= 5; $i++):
                $img_raw       = get_field('work_image_' . $i, get_the_ID());
                $heading       = get_field('work_heading_' . $i, get_the_ID());
                $desc          = get_field('work_description_' . $i, get_the_ID());
                $features      = get_field('featured_work_' . $i . '_features', get_the_ID());
                $btn_text      = get_field('button_text_' . $i, get_the_ID());
                $btn_link      = get_field('button_link_' . $i, get_the_ID());
                $image_pos     = get_field('image_position_' . $i, get_the_ID());
                $img           = pm_get_acf_image($img_raw);

                // Skip block if no content exists
                if (!($img['url'] || $heading || $desc || $features || ($btn_text && $btn_link))) {
                    continue;
                }

                $wrap_class = 'work-content' . (($image_pos === 'left') ? ' reversed' : '');
                ?>
                <div class="<?php echo esc_attr($wrap_class); ?>">
                    <div class="work-text">
                        <?php if ($heading): ?>
                            <h3 class="work-heading"><?php echo esc_html($heading); ?></h3>
                        <?php endif; ?>

                        <?php if ($desc): ?>
                            <p class="work-description"><?php echo esc_html($desc); ?></p>
                        <?php endif; ?>

                        <?php if ($features):
                            $features_list = explode("\n", $features);
                            if (!empty($features_list)): ?>
                                <ul class="work-features">
                                    <?php foreach ($features_list as $feature):
                                        if (trim($feature) !== ''): ?>
                                            <li><?php echo esc_html(trim($feature)); ?></li>
                                        <?php endif;
                                    endforeach; ?>
                                </ul>
                            <?php endif;
                        endif; ?>

                        <?php if ($btn_text && $btn_link): ?>
                            <a class="read-more-button" href="<?php echo esc_url($btn_link); ?>">
                                <?php echo esc_html($btn_text); ?>
                            </a>
                        <?php endif; ?>
                    </div>

                    <div class="work-image-container">
                        <?php if ($img['url']): ?>
                            <img class="work-image"
                                 src="<?php echo esc_url($img['url']); ?>"
                                 alt="<?php echo esc_attr($img['alt']); ?>"
                                 loading="lazy">
                        <?php endif; ?>
                    </div>
                </div>
            <?php endfor; ?>
        </div>
    </section>

    <section class="gallery-section">
        <div class="container">
            <?php if ($v = get_field('gallery_section_title', get_the_ID())): ?>
                <h2 class="section-title"><?php echo esc_html($v); ?></h2>
            <?php endif; ?>

            <div class="gallery-grid">
                <?php
                $shown = 0;
                $gallery = get_field('playground_gallery', get_the_ID());

                if ($gallery && is_array($gallery)) {
                    foreach ($gallery as $gimg) {
                        if ($shown >= 10) break;
                        $img = pm_get_acf_image($gimg);
                        if (!$img['url']) continue; ?>
                        <div class="gallery-item">
                            <img src="<?php echo esc_url($img['url']); ?>"
                                 alt="<?php echo esc_attr($img['alt']); ?>"
                                 loading="lazy">
                        </div>
                        <?php $shown++;
                    }
                }

                for ($i = 1; $shown < 10 && $i <= 10; $i++) {
                    $raw = get_field('gallery_image_' . $i, get_the_ID());
                    if (!$raw) continue;
                    $img = pm_get_acf_image($raw);
                    if (!$img['url']) continue; ?>
                    <div class="gallery-item">
                        <img src="<?php echo esc_url($img['url']); ?>"
                             alt="<?php echo esc_attr($img['alt']); ?>"
                             loading="lazy">
                    </div>
                    <?php $shown++;
                }
                ?>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>