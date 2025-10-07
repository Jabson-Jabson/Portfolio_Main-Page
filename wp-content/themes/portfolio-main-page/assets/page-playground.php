<?php
/**
 * Template Name: Playground
 * Description: Gallery page with ACF fields.
 */
get_header();

// დამხმარე ფუნქცია ACF სურათის ნორმალიზებისთვის
if (!function_exists('pm_get_acf_image')) {
    function pm_get_acf_image($image, $size = 'full') {
        $out = ['url' => '', 'alt' => ''];
        if (is_array($image)) {
            $out['url'] = $image['url'] ?? '';
            $out['alt'] = $image['alt'] ?? '';
        } elseif (is_numeric($image)) {
            $out['url'] = wp_get_attachment_image_url((int)$image, $size) ?: '';
            $out['alt'] = get_post_meta((int)$image, '_wp_attachment_image_alt', true) ?: '';
        } elseif (is_string($image)) {
            $out['url'] = $image;
        }
        return $out;
    }
}
?>

<main id="primary" class="site-main">
    <section class="gallery-page">
        <div class="container">
            <?php if ($title = get_field('playground_page_title')): ?>
                <h2 class="section-title"><?php echo esc_html($title); ?></h2>
            <?php endif; ?>

            <div class="gallery-grid">
                <?php
                // გამოვიყენოთ ACF Gallery field
                $gallery = get_field('playground_gallery');
                if ($gallery && is_array($gallery)) {
                    foreach ($gallery as $gimg) {
                        $img = pm_get_acf_image($gimg);
                        if (!$img['url']) continue; ?>
                        <div class="gallery-item">
                            <img src="<?php echo esc_url($img['url']); ?>"
                                 alt="<?php echo esc_attr($img['alt']); ?>"
                                 loading="lazy">
                        </div>
                    <?php }
                } else {
                    echo '<p>No images added yet.</p>';
                }
                ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
