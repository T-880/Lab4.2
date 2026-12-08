<?php
/**
 * Mall för enskilda nyheter och blogginlägg.
 *
 * Visar nyhetens rubrik, datum, utvalda bild och innehåll.
 *
 * @package Vinylhornan
 */

get_header();
?>

<!-- Huvudinnehåll för enskilt nyhetsinlägg -->
<main class="single-page">

    <!-- WordPress Loop -->
    <?php
    while ( have_posts() ) :
        the_post();
    ?>

        <!-- Introduktion med rubrik och datum -->
        <section class="single-post-header">

            <p class="eyebrow">
                <?php
                // Hämtar den lilla rubriken från ACF på nyhetssidan.
                $news_page_id = get_option( 'page_for_posts' );

                echo esc_html( get_field( 'news_eyebrow', $news_page_id ) );
                ?>
            </p>

            <!-- Nyhetens rubrik -->
            <h1><?php the_title(); ?></h1>

            <!-- Publiceringsdatum -->
            <p class="post-date">
                <?php echo esc_html( get_the_date() ); ?>
            </p>

        </section>

        <!-- Själva nyhetsinlägget -->
        <article class="single-post">

            <!-- Visar utvald bild om sådan finns -->
            <?php if ( has_post_thumbnail() ) : ?>

                <div class="post-image">
                    <?php the_post_thumbnail( 'large' ); ?>
                </div>

            <?php endif; ?>

            <!-- Nyhetens fullständiga innehåll -->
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

<?php
get_footer();
?>