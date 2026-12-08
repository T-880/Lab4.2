<?php
/**
 * Mall för nyhetsöversikten.
 *
 * Visar publicerade nyheter med utvald bild,
 * publiceringsdatum och utdrag.
 *
 * @package Vinylhornan
 */

get_header();

// Hämtar ID för WordPress registrerade inläggssida.
$news_page_id = get_option( 'page_for_posts' );
?>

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

    <!-- Nyhetsartiklar -->
    <section class="news-list section">

        <?php if ( have_posts() ) : ?>

            <?php while ( have_posts() ) : ?>
                <?php the_post(); ?>

                <article class="news-card">

                    <?php if ( has_post_thumbnail() ) : ?>

                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail( 'large' ); ?>
                        </a>

                    <?php endif; ?>

                    <div class="news-content">

                        <p class="news-date">
                            <?php echo esc_html( get_the_date() ); ?>
                        </p>

                        <h2>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h2>

                        <?php the_excerpt(); ?>

                        <a href="<?php the_permalink(); ?>" class="button">
                            Läs mer
                        </a>

                    </div>

                </article>

            <?php endwhile; ?>

            <?php the_posts_pagination(); ?>

        <?php else : ?>

            <p>Det finns ännu inga publicerade nyheter.</p>

        <?php endif; ?>

    </section>

</main>

<?php get_footer(); ?>