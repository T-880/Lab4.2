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

<main class="content-section section">

    <?php
    while ( have_posts() ) :
        the_post();
    ?>

        <article class="page-content">

            <h1><?php the_title(); ?></h1>

            <?php the_content(); ?>

        </article>

    <?php endwhile; ?>

</main>

<?php
get_footer();