<?php
/**
 * Grundmall för Vinylhörnan.
 *
 * Används när ingen mer specifik mall finns.
 */

get_header();
?>

<main class="section">

    <div class="section-heading">
        <h1><?php bloginfo( 'name' ); ?></h1>
    </div>

    <?php if ( have_posts() ) : ?>

        <?php while ( have_posts() ) : ?>
            <?php the_post(); ?>

            <article class="news-preview">

                <h2>
                    <a href="<?php the_permalink(); ?>">
                        <?php the_title(); ?>
                    </a>
                </h2>

                <?php if ( has_post_thumbnail() ) : ?>
                    <?php the_post_thumbnail( 'large' ); ?>
                <?php endif; ?>

                <?php the_excerpt(); ?>

                <a href="<?php the_permalink(); ?>">
                    Läs mer →
                </a>

            </article>

        <?php endwhile; ?>

    <?php else : ?>

        <p>Det finns inget innehåll att visa just nu.</p>

    <?php endif; ?>

</main>

<?php
get_footer();