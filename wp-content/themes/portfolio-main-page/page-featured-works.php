<?php
/**
 * Template Name: Portfolio Archive
 *
 * @package Portfolio_main_page
 */

get_header(); ?>

<main id="primary" class="site-main">

    <section class="portfolio-archive">
        <div class="container">
            <?php
            // The Query to target the current page
            if (have_posts()) :
                while (have_posts()) : the_post();
                    // Loop through the fields from 1 to 5
                    for ($i = 1; $i <= 5; $i++) {
                        $work_title       = get_the_title(); // We will use the standard page title
                        $work_description = get_field('work_description_' . $i);
                        $work_features    = get_field('work_features_' . $i);
                        $button_text      = get_field('button_text_' . $i);
                        $button_link      = get_field('button_link_' . $i);
                        $work_image       = get_field('work_image_' . $i);

                        // Only display if the fields have content
                        if ($work_description || $work_image) {
                            $section_class = ($i % 2 == 0) ? 'reversed' : '';
                            ?>
                            <div class="portfolio-item <?php echo esc_attr($section_class); ?>">
                                <div class="work-content">
                                    <div class="work-text">
                                        <?php if ($work_title): ?>
                                            <h2 class="featured-work-title"><?php echo esc_html($work_title); ?></h2>
                                        <?php endif; ?>
                                        <?php if ($work_description): ?>
                                            <p class="featured-work-description"><?php echo esc_html($work_description); ?></p>
                                        <?php endif; ?>
                                        <?php if ($work_features): ?>
                                            <ul class="work-features">
                                                <?php
                                                $features_list = explode("\n", $work_features);
                                                foreach ($features_list as $feature):
                                                ?>
                                                    <li><?php echo esc_html(trim($feature)); ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php endif; ?>
                                        <?php if ($button_link && $button_text): ?>
                                            <a href="<?php echo esc_url($button_link); ?>" class="featured-work-button"><?php echo esc_html($button_text); ?></a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="work-image-container">
                                    <?php if ($work_image): ?>
                                        <img src="<?php echo esc_url($work_image['url']); ?>" alt="<?php echo esc_attr($work_image['alt']); ?>" class="featured-work-image">
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php
                        }
                    }
                endwhile;
            else :
                echo '<p>ნამუშევრები ვერ მოიძებნა.</p>';
            endif;
            ?>
        </div>
    </section>

</main>

<?php get_footer(); ?>