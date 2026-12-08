<?php
/**
 * Template Name: Standardsida
 * Description: En enkel sidmall med introduktion och vitt innehållsblock.
 */

get_header();
?>

<main class="standard-page">

    <?php
    while ( have_posts() ) :
        the_post();
    ?>

        <!-- Sidans introduktion -->
        <section class="page-intro">

            <p class="eyebrow">Om utvecklingsarbetet</p>

            <h1><?php the_title(); ?></h1>

        </section>

        <!-- Sidans innehåll -->
        <article class="standard-content">

            <?php the_content(); ?>

        </article>

    <?php endwhile; ?>

</main>

<?php
get_footer();