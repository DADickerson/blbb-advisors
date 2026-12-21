<?php
/**
 * Theme supports, menus, assets.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_image_size( 'blbb-person', 600, 750, true );

	register_nav_menus( array(
		'primary' => __( 'Main menu (header and mobile)', 'blbb' ),
		'footer'  => __( 'Footer columns (top level = column heading)', 'blbb' ),
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'blbb-fonts', 'https://use.typekit.net/mkx4qib.css', array(), null );
	wp_enqueue_style( 'blbb-fa', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css', array(), null );
	wp_enqueue_style( 'blbb-uikit', blbb_asset( 'css/uikit.min.css' ), array(), BLBB_VERSION );
	wp_enqueue_style( 'blbb-layout', blbb_asset( 'css/layout.css' ), array( 'blbb-uikit' ), BLBB_VERSION );
	wp_enqueue_style( 'blbb-site', blbb_asset( 'css/site.css' ), array( 'blbb-layout' ), BLBB_VERSION );
	// The per-page <style> blocks of the static build, gathered in one file.
	wp_enqueue_style( 'blbb-sections', blbb_asset( 'css/sections.css' ), array( 'blbb-site' ), BLBB_VERSION );

	// UIkit runs in the head (as in the static build) so components set up before paint.
	wp_enqueue_script( 'blbb-uikit', blbb_asset( 'js/uikit.min.js' ), array(), BLBB_VERSION, false );
	wp_enqueue_script( 'blbb-uikit-icons', blbb_asset( 'js/uikit-icons.min.js' ), array( 'blbb-uikit' ), BLBB_VERSION, false );
	wp_enqueue_script( 'blbb-site', blbb_asset( 'js/site.js' ), array( 'blbb-uikit' ), BLBB_VERSION, array( 'strategy' => 'defer', 'in_footer' => false ) );
} );

add_filter( 'wp_resource_hints', function ( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = 'https://use.typekit.net';
		$urls[] = array( 'href' => 'https://cdnjs.cloudflare.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );

// Favicons from the theme until a Site Icon is set.
add_action( 'wp_head', function () {
	if ( has_site_icon() ) {
		return;
	}
	printf( '<link rel="icon" type="image/png" href="%s">' . "\n", esc_url( blbb_asset( 'images/favicon.png' ) ) );
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( blbb_asset( 'images/apple-touch-icon.png' ) ) );
}, 5 );

// Meta description from the page's SEO field (or a post's excerpt), unless an SEO plugin handles it.
add_action( 'wp_head', function () {
	if ( defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'AIOSEO_VERSION' ) || ! is_singular() ) {
		return;
	}
	$desc = blbb_acf_active() ? get_field( 'meta_description' ) : '';
	if ( ! $desc && has_excerpt() ) {
		$desc = get_the_excerpt();
	}
	if ( $desc ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( wp_strip_all_tags( $desc ) ) );
	}
}, 2 );

// Pages are built from ACF sections, so they use the classic screen.
add_filter( 'use_block_editor_for_post_type', function ( $use, $post_type ) {
	return in_array( $post_type, array( 'page', 'team' ), true ) ? false : $use;
}, 10, 2 );

// Search covers pages and articles (team members have no pages of their own).
add_action( 'pre_get_posts', function ( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
		$query->set( 'post_type', array( 'page', 'post' ) );
		$query->set( 'posts_per_page', 12 );
	}
} );

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
