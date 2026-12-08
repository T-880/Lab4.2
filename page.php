<?php
/**
 * Grundmall för vanliga WordPress-sidor.
 *
 * Används när ingen särskild sidmall har valts.
 *
 * @package Vinylhornan
 */

get_header();
?>

<!-- Sidans huvudinnehåll -->
<main class="content-section section">

    <!-- WordPress Loop -->
    <?php
    while ( have_posts() ) :
        the_post();
    ?>

        <article class="page-content">

            <!-- Sidans rubrik -->
            <h1><?php the_title(); ?></h1>

            <!-- Sidans innehåll från WordPress-redigeraren -->
            <?php the_content(); ?>

        </article>

    <?php endwhile; ?>

</main>

<?php
get_footer();