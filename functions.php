<?php
/**
 * Vinylhörnan – Temafunktioner.
 *
 * @package Vinylhornan
 */

/**
 * Laddar temats CSS.
 *
 * @since 1.0.0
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
 *
 * @since 1.0.0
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
            'main-menu' => esc_html__( 'Huvudmeny', 'vinylhornan' ),
        )
    );
}
add_action( 'after_setup_theme', 'vinylhornan_setup' );

/**
 * Registrerar widgetområden för temat.
 *
 * @since 1.0.0
 */
function vinylhornan_widgets_init() {

    // Widgetområde för sidokolumnen.
    register_sidebar(
        array(
            'name'          => esc_html__( 'Sidokolumn', 'vinylhornan' ),
            'id'            => 'sidebar-1',
            'description'   => esc_html__( 'Widgetområde för sidokolumnen.', 'vinylhornan' ),
            'before_widget' => '<section class="widget">',
            'after_widget'  => '</section>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        )
    );

    // Widgetområde för sidfoten.
    register_sidebar(
        array(
            'name'          => esc_html__( 'Sidfot', 'vinylhornan' ),
            'id'            => 'footer-1',
            'description'   => esc_html__( 'Widgetområde för sidfoten.', 'vinylhornan' ),
            'before_widget' => '<div class="footer-widget">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="footer-widget-title">',
            'after_title'   => '</h3>',
        )
    );
}
add_action( 'widgets_init', 'vinylhornan_widgets_init' );