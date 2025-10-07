<?php
/**
 * Template Name: Gallery
 * Description: Full-bleed gallery grid via all ACF image fields dynamically.
 */
get_header();

if (!function_exists('pm_get_acf_image')) {
    function pm_get_acf_image($image, $size = 'full') {
        $out = ['url' => '', 'alt' => ''];
        if (is_array($image)) {
            $out['url'] = $image['url'] ?? '';
            $out['alt'] = $image['alt'] ?? '';
        } elseif (is_numeric($image)) {
            $id = (int) $image;
            $out['url'] = wp_get_attachment_image_url($id, $size) ?: '';
            $out['alt'] = get_post_meta($id, '_wp_attachment_image_alt', true) ?: '';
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
            <div class="gallery-grid">
                <?php
                // ვიღებთ ამ გვერდზე არსებულ ყველა ACF field-ს
                $fields = get_fields(); // ყველა ACF ველი ამ გვერდზე
                $has_images = false;

                if ($fields && is_array($fields)) {
                    foreach ($fields as $key => $value) {
                        // მხოლოდ იმ ველებს ვიღებთ, რომელთა key იწყება 'gallery_image_'
                        if (str_starts_with($key, 'gallery_image_')) {
                            $img = pm_get_acf_image($value);
                            if (!$img['url']) continue;
                            $has_images = true; ?>
                            <div class="gallery-item">
                                <img src="<?php echo esc_url($img['url']); ?>"
                                     alt="<?php echo esc_attr($img['alt']); ?>"
                                     loading="lazy">
                            </div>
                        <?php }
                    }
                }

                if (!$has_images) {
                    echo '<p>ფოტოები ჯერ არ არის დამატებული.</p>';
                }
                ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
