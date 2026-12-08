<?php
/**
 * Temats sidhuvud.
 *
 * @package Vinylhornan
 */
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<header class="site-header">

    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">

        <img
            src="<?php echo esc_url( get_template_directory_uri() . '/images/logo.png' ); ?>"
            alt="<?php bloginfo( 'name' ); ?>"
        >

    </a>

    <nav class="main-nav" aria-label="Huvudmeny">

        <?php
        wp_nav_menu(
            array(
                'theme_location' => 'main-menu',
                'container'      => false,
                'fallback_cb'    => false,
            )
        );
        ?>

    </nav>

</header>