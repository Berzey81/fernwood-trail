<?php get_header(); ?>

<main>
    <?php
    while ( have_posts() ) :
        the_post();
        ?>

        <article>

            <?php if ( ! is_front_page() && ! is_page( 'about' ) && ! is_page( 'services' ) && ! is_page( 'contact' ) ) : ?>
                <h1><?php the_title(); ?></h1>
            <?php endif; ?>

            <?php the_content(); ?>

        </article>

    <?php endwhile; ?>
</main>

<?php get_footer(); ?>