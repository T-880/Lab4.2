<?php
/**
 * Template Name: Sida med sidopanel
 * Description: En sidmall med innehåll och en widget-yta.
 *
 * @package Vinylhornan
 */

get_header();
?>

<!-- Sidans huvudinnehåll -->
<main class="content-section section">

    <div class="page-with-sidebar">

        <!-- Sidans huvudsakliga innehåll -->
        <article class="page-content">

            <!-- WordPress Loop -->
            <?php
            while ( have_posts() ) :
                the_post();
            ?>

                <!-- Sidans rubrik -->
                <h1><?php the_title(); ?></h1>

                <!-- Sidans innehåll från WordPress-redigeraren -->
                <?php the_content(); ?>

            <?php endwhile; ?>

        </article>

        <!-- Visar sidopanelen om widgetområdet innehåller aktiva widgets -->
        <?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>

            <aside class="sidebar">

                <?php dynamic_sidebar( 'sidebar-1' ); ?>

            </aside>

        <?php endif; ?>

    </div>

</main>

<?php
get_footer();
?>