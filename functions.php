<?php
/**
 * Bang Chu Cai theme functions
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'bangchucai_setup' ) ) :
    function bangchucai_setup() {
        load_theme_textdomain( 'bangchucai', get_template_directory() . '/languages' );

        add_theme_support( 'automatic-feed-links' );
        add_theme_support( 'title-tag' );
        add_theme_support( 'post-thumbnails' );
        add_theme_support( 'html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        ) );
        add_theme_support( 'custom-logo' );
        add_theme_support( 'responsive-embeds' );

        register_nav_menus( array(
            'primary' => __( 'Menu chính', 'bangchucai' ),
            'footer'  => __( 'Menu chân trang', 'bangchucai' ),
        ) );
    }
endif;
add_action( 'after_setup_theme', 'bangchucai_setup' );

function bangchucai_enqueue_assets() {
    wp_enqueue_style(
        'bangchucai-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get( 'Version' )
    );
}
add_action( 'wp_enqueue_scripts', 'bangchucai_enqueue_assets' );

function bangchucai_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Sidebar', 'bangchucai' ),
        'id'            => 'sidebar-1',
        'description'   => __( 'Widget hiển thị ở thanh bên', 'bangchucai' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
}
add_action( 'widgets_init', 'bangchucai_widgets_init' );
