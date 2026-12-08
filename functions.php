<?php
/**
 * Vinylhörnan – Temafunktioner
 *
 * @package Vinylhornan
 */

/**
 * Laddar temats CSS.
 */
function vinylhornan_enqueue_styles() {
    wp_enqueue_style(
        'vinylhornan-style',
        get_stylesheet_uri(),
        array(),
        '1.0'
    );
}
add_action( 'wp_enqueue_scripts', 'vinylhornan_enqueue_styles' );

/**
 * Aktiverar stöd för funktioner i temat.
 */
function vinylhornan_setup() {

    // Aktiverar automatiska sidtitlar.
    add_theme_support( 'title-tag' );

    // Aktiverar utvalda bilder för inlägg och sidor.
    add_theme_support( 'post-thumbnails' );

    // Aktiverar HTML5-stöd.
    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );

    // Registrerar huvudmenyn.
    register_nav_menus(
        array(
            'main-menu' => 'Huvudmeny',
        )
    );
}
add_action( 'after_setup_theme', 'vinylhornan_setup' );

/**
 * Registrerar widgetområde för temat.
 */
function vinylhornan_widgets_init() {

    // Widgetområde för sidokolumnen.
    register_sidebar(
        array(
            'name'          => 'Sidokolumn',
            'id'            => 'sidebar-1',
            'description'   => 'Widgetområde för sidokolumnen.',
            'before_widget' => '<section class="widget">',
            'after_widget'  => '</section>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        )
    );

    // Widgetområde för sidfoten.
    register_sidebar(
        array(
            'name'          => 'Sidfot',
            'id'            => 'footer-1',
            'description'   => 'Widgetområde för sidfoten.',
            'before_widget' => '<div class="footer-widget">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="footer-widget-title">',
            'after_title'   => '</h3>',
        )
    );
}
add_action( 'widgets_init', 'vinylhornan_widgets_init' );