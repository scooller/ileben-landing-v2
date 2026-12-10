<?php

/**
 * Page template.
 * Renders full-bleed canvas so page blocks (and starter patterns) control layout directly.
 */

get_header();
?>

<main id="primary" class="site-page">
    <div class="container-fluid g-0">
        <?php
        while (have_posts()) {
            the_post();
            the_content();
        }
        ?>
    </div>
</main>

<?php get_footer(); ?>
