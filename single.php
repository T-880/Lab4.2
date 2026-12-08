<?php
/**
 * Mall för enskilda nyheter och blogginlägg.
 */

get_header();
?>

<main class="single-page">

    <?php
    while ( have_posts() ) :
        the_post();
    ?>

        <!-- Introduktion med rubrik och datum -->
        <section class="single-post-header">

            <p class="eyebrow">Senaste nytt</p>

            <h1><?php the_title(); ?></h1>

            <p class="post-date">
                <?php echo esc_html( get_the_date() ); ?>
            </p>

        </section>

        <!-- Själva nyhetsinlägget -->
        <article class="single-post">

            <?php if ( has_post_thumbnail() ) : ?>

                <div class="post-image">
                    <?php the_post_thumbnail( 'large' ); ?>
                </div>

            <?php endif; ?>

            <div class="post-content">
                <?php the_content(); ?>
            </div>

            <!-- Tillbaka till nyhetsöversikten -->
            <div class="single-post-navigation">
                <a href="<?php echo esc_url( home_url( '/nyheter/' ) ); ?>">
                    &larr; Tillbaka till nyheter
                </a>
            </div>

        </article>

    <?php endwhile; ?>

</main>

<?php
get_footer();