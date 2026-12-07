<?php
/**
 * Mall för Vinylhörnans startsida.
 */

get_header();
?>

<main>

    <!-- Startsida -->
    <section class="hero">

        <div class="hero-content">

            <p class="eyebrow">Välkommen till Vinylhörnan</p>

            <h1>Musik på riktigt.</h1>

            <p>
                Upptäck magin med vinyl. Hos oss hittar du klassiska
                album, nya favoriter och skivor som förtjänar en plats
                i din samling.
            </p>

            <a href="<?php echo esc_url(home_url('/kontakt/')); ?>" class="button">
                Kontakta oss
            </a>

        </div>

    </section>

    <!-- Presentation av företaget -->
    <section class="about section">

        <div class="section-content">

            <p class="eyebrow">Om oss</p>

            <h2>Mer än bara en skivbutik</h2>

            <p>
                Vinylhörnan är en fristående skivbutik för alla som
                älskar musik. Vi brinner för vinylskivor och vill
                göra det enkelt att upptäcka både gamla klassiker
                och nya musikaliska favoriter.
            </p>

            <p>
                Oavsett om du är en erfaren vinylsamlare eller
                precis har köpt din första skivspelare hjälper
                vi dig att hitta rätt musik.
            </p>

        </div>

    </section>

    <!-- Produkter -->
    <section class="products section">

        <div class="section-heading">

            <p class="eyebrow">Vårt sortiment</p>

            <h2>Hitta din nästa favorit</h2>

            <p>Vi erbjuder vinyl inom flera olika musikgenrer.</p>

        </div>

        <div class="product-grid">

            <article class="product-card">

                <img src="<?php echo esc_url(get_template_directory_uri() . '/images/rock.jpg'); ?>"
                    alt="Samling av rockalbum på vinyl">

                <h3>Rock &amp; Metal</h3>

                <p>Ikoniska album och tidlösa riff för rockälskaren.</p>

            </article>

            <article class="product-card">

                <img src="<?php echo esc_url(get_template_directory_uri() . '/images/pop.jpg'); ?>"
                    alt="Vinylskivor inom popmusik">

                <h3>Pop</h3>

                <p>Från stora klassiker till dagens populäraste artister.</p>

            </article>

            <article class="product-card">

                <img src="<?php echo esc_url(get_template_directory_uri() . '/images/jazz.jpg'); ?>"
                    alt="Jazzskivor i en vinylsamling">

                <h3>Jazz &amp; Soul</h3>

                <p>Varmt ljud och tidlösa inspelningar.</p>

            </article>

        </div>

    </section>

    <!-- Personal -->
    <section class="staff section">

        <div class="staff-content">

            <p class="eyebrow">Människorna bakom musiken</p>

            <h2>Vi som älskar vinyl</h2>

            <p>
                Bakom Vinylhörnan finns ett litet team med ett
                stort musikintresse.
            </p>

            <div class="staff-grid">

                <article class="staff-card">

                    <h3>Erik Andersson</h3>

                    <p>Butiksägare och vinylentusiast.</p>

                </article>

                <article class="staff-card">

                    <h3>Emma Lindström</h3>

                    <p>Skivexpert med passion för soul och jazz.</p>

                </article>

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
                    'post_type' => 'post',
                    'posts_per_page' => 3,
                )
            );
            ?>

            <?php if ($latest_news->have_posts()): ?>

                <?php while ($latest_news->have_posts()): ?>
                    <?php $latest_news->the_post(); ?>

                    <article class="news-item">

                        <h3>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h3>

                        <?php the_excerpt(); ?>

                        <a href="<?php the_permalink(); ?>">
                            Läs mer →
                        </a>

                    </article>

                <?php endwhile; ?>

                <?php wp_reset_postdata(); ?>

            <?php else: ?>

                <p>Det finns ännu inga publicerade nyheter.</p>

            <?php endif; ?>

        </div>

    </section>

</main>

<?php
get_footer();