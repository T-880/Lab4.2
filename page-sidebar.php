<?php
/**
 * Template Name: Sida med sidopanel
 * Description: En sidmall med innehåll och en widget-yta.
 */

get_header();
?>

<main class="content-section section">

    <div class="page-with-sidebar">

        <article class="page-content">

            <?php
            while ( have_posts() ) :
                the_post();
            ?>

                <h1><?php the_title(); ?></h1>

                <?php the_content(); ?>

            <?php endwhile; ?>

        </article>

        <aside class="sidebar">

            <?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>

                <?php dynamic_sidebar( 'sidebar-1' ); ?>

            <?php else : ?>

                <p>Här visas sidopanelens innehåll.</p>

            <?php endif; ?>

        </aside>

    </div>

</main>

<?php
get_footer();