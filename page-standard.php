<?php
/**
 * Template Name: Standardsida
 * Description: En enkel sidmall med introduktion och innehållsblock.
 *
 * @package Vinylhornan
 */

get_header();
?>

<!-- Sidans huvudinnehåll -->
<main class="standard-page">

    <!-- WordPress Loop -->
    <?php
    while ( have_posts() ) :
        the_post();
    ?>

        <!-- Sidans introduktion -->
        <section class="page-intro">

            <!-- Sidans rubrik hämtas från WordPress -->
            <h1><?php the_title(); ?></h1>

        </section>

        <!-- Sidans innehåll från WordPress-redigeraren -->
        <article class="standard-content">

            <?php the_content(); ?>

        </article>

    <?php endwhile; ?>

</main>

<?php
get_footer();
?>