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
            // The Query for portfolio items
            $args = array(
                'post_type' => 'portfolio',
                'posts_per_page' => -1, // Display all posts
                'paged' => get_query_var('paged') ? get_query_var('paged') : 1,
            );
            $portfolio_query = new WP_Query($args);

            if ($portfolio_query->have_posts()) :
                $count = 0;
                while ($portfolio_query->have_posts()) : $portfolio_query->the_post();
                    $count++;
                    $work_image       = get_field('work_image');
                    $work_description = get_field('work_description');
                    $work_features    = get_field('work_features');
                    $button_text      = get_field('button_text');
                    $button_link      = get_field('button_link');
                    
                    $section_class = ($count % 2 == 0) ? 'reversed' : '';
                    ?>
                    <div class="portfolio-item <?php echo esc_attr($section_class); ?>">
                        <div class="work-content">
                            <h2 class="work-title"><?php the_title(); ?></h2>
                            <p class="work-description"><?php echo esc_html($work_description); ?></p>
                            <?php if ($work_features): ?>
                                <ul class="work-features">
                                    <?php
                                    $features_list = explode("\n", $work_features);
                                    foreach ($features_list as $feature):
                                        ?>
                                        <li><?php echo esc_html($feature); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                            <?php if ($button_link && $button_text): ?>
                                <a href="<?php echo esc_url($button_link); ?>" class="work-button"><?php echo esc_html($button_text); ?></a>
                            <?php endif; ?>
                        </div>
                        <div class="work-image-container">
                            <?php if ($work_image): ?>
                                <img src="<?php echo esc_url($work_image['url']); ?>" alt="<?php echo esc_attr($work_image['alt']); ?>" class="work-image">
                            <?php endif; ?>
                        </div>
                    </div>
                <?php
                endwhile;
                wp_reset_postdata();
            else :
                echo '<p>ნამუშევრები ვერ მოიძებნა.</p>';
            endif;
            ?>
        </div>
    </section>

</main>

<?php get_footer(); ?>