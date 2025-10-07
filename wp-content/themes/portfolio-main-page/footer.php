<?php
/**
 * The template for displaying the footer
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Portfolio_main_page
 */
?>

</main><footer id="colophon" class="site-footer">
    <div class="container">
        <?php if ( get_field('copyright_text', 18) ): ?>
            <p class="copyright-text"><?php the_field('copyright_text', 18); ?> <span class="heart-icon">&#x2764;</span></p>
        <?php endif; ?>
    </div>
</footer></div><?php wp_footer(); ?>



<script>
document.addEventListener("DOMContentLoaded", function () {
    const burger = document.getElementById("menu-toggle");
    const menu = document.querySelector(".header-menu");

    burger.addEventListener("click", () => {
        burger.classList.toggle("active");
        menu.classList.toggle("active");
    });
});
</script>




</body>
</html>
