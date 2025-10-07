<?php
/**
 * Portfolio main page functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Portfolio_main_page
 */

if ( ! defined( '_S_VERSION' ) ) {
    // Replace the version number of the theme on each release.
    define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function portfolio_main_page_setup() {
    /*
     * Make theme available for translation.
     * Translations can be filed in the /languages/ directory.
     * If you're building a theme based on Portfolio main page, use a find and replace
     * to change 'portfolio-main-page' to the name of your theme in all the template files.
     */
    load_theme_textdomain( 'portfolio-main-page', get_template_directory() . '/languages' );

    // Add default posts and comments RSS feed links to head.
    add_theme_support( 'automatic-feed-links' );

    /*
     * Let WordPress manage the document title.
     * By adding theme support, we declare that this theme does not use a
     * hard-coded <title> tag in the document head, and expect WordPress to
     * provide it for us.
     */
    add_theme_support( 'title-tag' );

    /*
     * Enable support for Post Thumbnails on posts and pages.
     *
     * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
     */
    add_theme_support( 'post-thumbnails' );

    // This theme uses wp_nav_menu() in one location.
    register_nav_menus(
        array(
            'primary-menu' => esc_html__( 'Primary', 'portfolio-main-page' ),
            'secondary-menu' => esc_html__('Secondary', 'portfolio-main-page')
        )
    );

    /*
     * Switch default core markup for search form, comment form, and comments
     * to output valid HTML5.
     */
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

    // Set up the WordPress core custom background feature.
    add_theme_support(
        'custom-background',
        apply_filters(
            'portfolio_main_page_custom_background_args',
            array(
                'default-color' => 'ffffff',
                'default-image' => '',
            )
        )
    );

    // Add theme support for selective refresh for widgets.
    add_theme_support( 'customize-selective-refresh-widgets' );

    /**
     * Add support for core custom logo.
     *
     * @link https://codex.wordpress.org/Theme_Logo
     */
    add_theme_support(
        'custom-logo',
        array(
            'height'      => 250,
            'width'       => 250,
            'flex-width'  => true,
            'flex-height' => true,
        )
    );
}
add_action( 'after_setup_theme', 'portfolio_main_page_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function portfolio_main_page_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'portfolio_main_page_content_width', 640 );
}
add_action( 'after_setup_theme', 'portfolio_main_page_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function portfolio_main_page_widgets_init() {
    register_sidebar(
        array(
            'name'          => esc_html__( 'Sidebar', 'portfolio-main-page' ),
            'id'            => 'sidebar-1',
            'description'   => esc_html__( 'Add widgets here.', 'portfolio-main-page' ),
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget'  => '</section>',
            'before_title'  => '<h2 class="widget-title">',
            'after_title'   => '</h2>',
        )
    );
}
add_action( 'widgets_init', 'portfolio_main_page_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function portfolio_main_page_scripts() {
    wp_enqueue_style( 'portfolio-main-page-style', get_stylesheet_uri(), array(), _S_VERSION );
    wp_style_add_data( 'portfolio-main-page-style', 'rtl', 'replace' );

    wp_enqueue_script( 'portfolio-main-page-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'portfolio_main_page_scripts' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
    require get_template_directory() . '/inc/jetpack.php';
}

// Add ACF Options Page
if (function_exists('acf_add_options_page')) {
    acf_add_options_page(array(
        'page_title' => 'Theme Options',
        'menu_title' => 'Theme Options',
        'menu_slug'  => 'theme-general-settings',
        'capability' => 'edit_posts',
        'redirect'   => false,
    ));
}

// Add Google Fonts
function add_google_fonts() {
    wp_enqueue_style( 'google-fonts', 'https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;700&family=Montserrat:ital,wght@0,400;0,500;0,700;1,400;1,700&display=swap', false );
}
add_action( 'wp_enqueue_scripts', 'add_google_fonts' );

// Filter Contact Form 7 submit button text
function custom_wpcf7_submit_button_text($text) {
    if (is_page_template('contact.php')) {
        $button_text = get_field('form_button_text', get_the_ID());
        if ($button_text) {
            return $button_text;
        }
    }
    return $text;
}
add_filter('wpcf7_submit_button', 'custom_wpcf7_submit_button_text');

wp_enqueue_style('main-style', get_template_directory_uri() . '/assets/main-style.css');



function create_portfolio_post_type() {
    register_post_type('portfolio',
        array(
            'labels' => array(
                'name' => __('პორტფოლიო'),
                'singular_name' => __('პორტფოლიო'),
                'add_new_item' => __('ახალი ნამუშევრის დამატება'),
                'edit_item' => __('ნამუშევრის რედაქტირება'),
                'new_item' => __('ახალი ნამუშევარი'),
                'view_item' => __('ნამუშევრის ნახვა'),
                'search_items' => __('ნამუშევრის ძებნა'),
                'not_found' => __('ვერ მოიძებნა'),
                'not_found_in_trash' => __('ნაგავში ვერ მოიძებნა'),
                'all_items' => __('ყველა ნამუშევარი')
            ),
            'public' => true,
            'has_archive' => true,
            'rewrite' => array('slug' => 'portfolio'),
            'show_in_rest' => true,
            'supports' => array('title', 'editor', 'thumbnail'),
        )
    );
}
add_action('init', 'create_portfolio_post_type');

function create_portfolio_taxonomies() {
    register_taxonomy(
        'work_category',
        'portfolio',
        array(
            'label' => __('კატეგორია'),
            'rewrite' => array('slug' => 'work_category'),
            'hierarchical' => true,
            'show_in_rest' => true,
        )
    );
}
add_action('init', 'create_portfolio_taxonomies');