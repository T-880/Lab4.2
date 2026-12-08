<?php
/**
 * Mall för Vinylhörnans startsida.
 *
 * Hämtar sidans innehåll från ACF-fält.
 *
 * @package Vinylhornan
 */

get_header();

// Hämta innehåll från ACF.
$hero_eyebrow = get_field( 'hero_eyebrow' );
$hero_title   = get_field( 'hero_title' );
$hero_text    = get_field( 'hero_text' );
$hero_button  = get_field( 'hero_button' );
?>

<main>

    <!-- Startsida -->
    <section class="hero">
        <div class="hero-content">

            <p class="eyebrow">
                <?php echo esc_html( $hero_eyebrow ); ?>
            </p>

            <h1><?php echo esc_html( $hero_title ); ?></h1>

            <p><?php echo esc_html( $hero_text ); ?></p>

            <a href="<?php echo esc_url( home_url( '/kontakt/' ) ); ?>" class="button">
                <?php echo esc_html( $hero_button ); ?>
            </a>

        </div>
    </section>

    <!-- Presentation av företaget -->
    <section class="about section">
        <div class="section-content">

            <p class="eyebrow">
                <?php echo esc_html( get_field( 'about_eyebrow' ) ); ?>
            </p>

            <h2><?php echo esc_html( get_field( 'about_title' ) ); ?></h2>

            <p><?php echo esc_html( get_field( 'about_text_1' ) ); ?></p>

            <p><?php echo esc_html( get_field( 'about_text_2' ) ); ?></p>

        </div>
    </section>

    <!-- Produkter -->
    <section class="products section">

        <div class="section-heading">

            <p class="eyebrow">
                <?php echo esc_html( get_field( 'products_eyebrow' ) ); ?>
            </p>

            <h2><?php echo esc_html( get_field( 'products_title' ) ); ?></h2>

            <p><?php echo esc_html( get_field( 'products_intro' ) ); ?></p>

        </div>

        <div class="product-grid">

            <?php for ( $i = 1; $i <= 3; $i++ ) : ?>

                <?php
                $product_title = get_field( 'product_' . $i . '_title' );
                $product_text  = get_field( 'product_' . $i . '_text' );
                $product_image = get_field( 'product_' . $i . '_image' );
                ?>

                <article class="product-card">

                    <?php if ( ! empty( $product_image['url'] ) ) : ?>
                        <img
                            src="<?php echo esc_url( $product_image['url'] ); ?>"
                            alt="<?php echo esc_attr( $product_image['alt'] ); ?>"
                        >
                    <?php endif; ?>

                    <h3><?php echo esc_html( $product_title ); ?></h3>

                    <p><?php echo esc_html( $product_text ); ?></p>

                </article>

            <?php endfor; ?>

        </div>

    </section>

    <!-- Personal -->
    <section class="staff section">

        <div class="staff-content">

            <p class="eyebrow">
                <?php echo esc_html( get_field( 'staff_eyebrow' ) ); ?>
            </p>

            <h2><?php echo esc_html( get_field( 'staff_title' ) ); ?></h2>

            <p><?php echo esc_html( get_field( 'staff_intro' ) ); ?></p>

            <div class="staff-grid">

                <?php for ( $i = 1; $i <= 2; $i++ ) : ?>

                    <article class="staff-card">

                        <h3>
                            <?php echo esc_html( get_field( 'staff_' . $i . '_name' ) ); ?>
                        </h3>

                        <p>
                            <?php echo esc_html( get_field( 'staff_' . $i . '_text' ) ); ?>
                        </p>

                    </article>

                <?php endfor; ?>

            </div>

        </div>

    </section>

    <!-- Senaste nyheter -->
    <section class="latest-news section">

        <div class="section-heading">

            <p class="eyebrow">Senaste nytt</p>

            <h2>Från skivbutiken</h2>

        </div>

        <div class="news-preview">

            <?php
            $latest_news = new WP_Query(
                array(
                    'post_type'      => 'post',
                    'posts_per_page' => 3,
                )
            );
            ?>

            <?php if ( $latest_news->have_posts() ) : ?>

                <?php while ( $latest_news->have_posts() ) : ?>
                    <?php $latest_news->the_post(); ?>

                    <article class="news-item">

                        <h3>
                            <a href="<?php echo esc_url( get_permalink() ); ?>">
                                <?php echo esc_html( get_the_title() ); ?>
                            </a>
                        </h3>

                        <?php the_excerpt(); ?>

                        <a href="<?php echo esc_url( get_permalink() ); ?>">
                            Läs mer →
                        </a>

                    </article>

                <?php endwhile; ?>

                <?php wp_reset_postdata(); ?>

            <?php else : ?>

                <p>Det finns ännu inga publicerade nyheter.</p>

            <?php endif; ?>

        </div>

    </section>

</main>

<?php
get_footer();
