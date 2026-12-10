<?php

/**
 * Single post template.
 * Uses full-bleed canvas when post already defines a bs-container block;
 * falls back to a standard Bootstrap container layout for legacy posts.
 */

get_header();
?>

<main id="primary" class="site-single">
    <?php
    while (have_posts()) :
        the_post();
        if (has_block('bootstrap-theme/bs-container') || has_block('bootstrap-theme/bs-hero')) :
            ?>
            <div class="container-fluid g-0">
                <?php the_content(); ?>
            </div>
        <?php else : ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('container py-5'); ?>>
                <?php if (has_post_thumbnail()) : ?>
                    <figure class="mb-4 rounded overflow-hidden">
                        <?php the_post_thumbnail('large', ['class' => 'img-fluid w-100']); ?>
                    </figure>
                <?php endif; ?>

                <header class="mb-4">
                    <h1 class="mb-2"><?php the_title(); ?></h1>
                    <time class="text-muted small" datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>">
                        <?php echo esc_html(get_the_date()); ?>
                    </time>
                </header>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php
        endif;
    endwhile;
    ?>
</main>

<?php get_footer(); ?>
