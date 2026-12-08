<?php
/**
 * Mall för enskilda nyheter och blogginlägg.
 *
 * @package Vinylhornan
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

            <p class="eyebrow">
                <?php
                $news_page_id = get_option( 'page_for_posts' );
                echo esc_html( get_field( 'news_eyebrow', $news_page_id ) );
                ?>
            </p>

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

                <a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>">
                    &larr; Tillbaka till nyheter
                </a>

            </div>

        </article>

    <?php endwhile; ?>

</main>

<?php get_footer(); ?>