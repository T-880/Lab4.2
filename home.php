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
?>

<main>

    <section class="page-intro">

        <p class="eyebrow">Senaste nytt</p>

        <h1>Nyheter</h1>

        <p>
            Här hittar du de senaste nyheterna från Vinylhörnan.
            Läs om nya skivsläpp, sortiment och vad som händer i butiken.
        </p>

    </section>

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

<?php
get_footer();