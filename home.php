<?php
/**
 * Mall för nyhetsöversikten.
 *
 * Visar nyheter med utvald bild, publiceringsdatum,
 * utdrag och länk till respektive nyhetsinlägg.
 *
 * @package Vinylhornan
 */

get_header();

// Hämtar ID för WordPress registrerade inläggssida.
$news_page_id = get_option( 'page_for_posts' );
?>

<!-- Huvudinnehåll -->
<main>

    <!-- Nyhetsöversiktens introduktion -->
    <section class="page-intro">

        <p class="eyebrow">
            <?php echo esc_html( get_field( 'news_eyebrow', $news_page_id ) ); ?>
        </p>

        <h1>
            <?php echo esc_html( get_field( 'news_title', $news_page_id ) ); ?>
        </h1>

        <p>
            <?php echo esc_html( get_field( 'news_intro', $news_page_id ) ); ?>
        </p>

    </section>

    <!-- Lista med publicerade nyhetsartiklar -->
    <section class="news-list section">

        <?php if ( have_posts() ) : ?>

            <!-- WordPress Loop -->
            <?php while ( have_posts() ) : ?>
                <?php the_post(); ?>

                <article class="news-card">

                    <!-- Visar utvald bild om sådan finns -->
                    <?php if ( has_post_thumbnail() ) : ?>

                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail( 'large' ); ?>
                        </a>

                    <?php endif; ?>

                    <div class="news-content">

                        <!-- Nyhetens publiceringsdatum -->
                        <p class="news-date">
                            <?php echo esc_html( get_the_date() ); ?>
                        </p>

                        <!-- Nyhetens rubrik -->
                        <h2>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h2>

                        <!-- Kort utdrag ur nyheten -->
                        <?php the_excerpt(); ?>

                        <!-- Länk till hela nyhetsartikeln -->
                        <a href="<?php the_permalink(); ?>" class="button">
                            Läs mer
                        </a>

                    </div>

                </article>

            <?php endwhile; ?>

            <!-- Sidnavigering för fler nyheter -->
            <?php the_posts_pagination(); ?>

        <?php else : ?>

            <p>Det finns ännu inga publicerade nyheter.</p>

        <?php endif; ?>

    </section>

</main>

<?php
get_footer();
?>