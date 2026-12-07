<?php
/**
 * Mall för enskilda nyheter och blogginlägg.
 */

get_header();
?>

<main class="content-section section">

    <article class="single-post">

        <?php
        while ( have_posts() ) :
            the_post();
        ?>

            <h1><?php the_title(); ?></h1>

            <p class="post-date">
                <?php echo esc_html( get_the_date() ); ?>
            </p>

            <?php if ( has_post_thumbnail() ) : ?>

                <div class="post-image">
                    <?php the_post_thumbnail( 'large' ); ?>
                </div>

            <?php endif; ?>

            <div class="post-content">
                <?php the_content(); ?>
            </div>

        <?php endwhile; ?>

        <a href="<?php echo esc_url( home_url( '/nyheter/' ) ); ?>">
            ← Tillbaka till nyheter
        </a>

    </article>

</main>

<?php
get_footer();