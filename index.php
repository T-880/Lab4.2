<?php
/**
 * Grundmall för Vinylhörnan.
 *
 * Används när ingen mer specifik mall finns.
 *
 * @package Vinylhornan
 */

get_header();
?>

<!-- Huvudinnehåll -->
<main class="section">

    <!-- Sidans rubrik -->
    <div class="section-heading">
        <h1><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
    </div>

    <!-- Visar publicerade inlägg -->
    <?php if ( have_posts() ) : ?>

        <?php while ( have_posts() ) : ?>
            <?php the_post(); ?>

            <article class="news-preview">

                <h2>
                    <a href="<?php the_permalink(); ?>">
                        <?php the_title(); ?>
                    </a>
                </h2>

                <!-- Utvald bild -->
                <?php if ( has_post_thumbnail() ) : ?>
                    <?php the_post_thumbnail( 'large' ); ?>
                <?php endif; ?>

                <!-- Utdrag ur inlägget -->
                <?php the_excerpt(); ?>

                <!-- Länk till hela inlägget -->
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