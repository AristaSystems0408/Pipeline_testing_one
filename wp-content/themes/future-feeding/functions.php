<?php
/**
 * Future Feeding Theme Functions and Definitions
 *
 * @package Future_Feeding
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FE_THEME_VERSION', '1.0.0' );
define( 'FE_THEME_DIR', get_template_directory() );
define( 'FE_THEME_URI', get_template_directory_uri() );

require_once FE_THEME_DIR . '/inc/data-helpers.php';
require_once FE_THEME_DIR . '/inc/page-seeder.php';

/**
 * Theme setup: title tag, thumbnails, HTML5, navigation menus.
 */
function fe_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary'        => __( 'Primary Header Menu', 'future-feeding' ),
			'footer_explore' => __( 'Footer Explore Menu', 'future-feeding' ),
			'footer_about'   => __( 'Footer About Menu', 'future-feeding' ),
			'footer_legal'   => __( 'Footer Legal Menu', 'future-feeding' ),
		)
	);
}
add_action( 'after_setup_theme', 'fe_theme_setup' );

/**
 * Enqueue Google/Typekit fonts, theme stylesheets, and interactive scripts.
 */
function fe_enqueue_assets() {
	// Typekit fonts: Gelica (display serif) + Sofia Pro (body sans)
	wp_enqueue_style(
		'fe-typekit-fonts',
		'https://use.typekit.net/btt7edh.css',
		array(),
		null
	);

	// Fallback editorial fonts if Typekit is offline
	wp_enqueue_style(
		'fe-google-fallback-fonts',
		'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	// Main theme stylesheet (exact colors, organic blobs, animations, header, footer, FAQ, cards)
	wp_enqueue_style(
		'fe-main-style',
		FE_THEME_URI . '/assets/css/future-feeding.css',
		array( 'fe-typekit-fonts' ),
		FE_THEME_VERSION
	);

	// Comparison tool stylesheet on comparison & methodology pages
	if ( is_page_template( array(
		'page-templates/template-formula-comparison.php',
		'page-templates/template-baby-food-comparison.php',
		'page-templates/template-how-we-built-formula.php',
		'page-templates/template-how-we-built-baby-food.php',
	) ) ) {
		wp_enqueue_style(
			'fe-comparison-style',
			FE_THEME_URI . '/assets/css/comparison.css',
			array( 'fe-main-style' ),
			FE_THEME_VERSION
		);
	}

	// Main site script: smart sticky header, mobile drawer, search modal, FAQ tabs, hero video, video modal, back-to-top, footer accordions
	wp_enqueue_script(
		'fe-main-script',
		FE_THEME_URI . '/assets/js/future-feeding.js',
		array(),
		FE_THEME_VERSION,
		true
	);

	wp_localize_script(
		'fe-main-script',
		'FE_DATA',
		array(
			'homeUrl'   => home_url( '/' ),
			'themeUri'  => FE_THEME_URI,
			'imagesUri' => FE_THEME_URI . '/assets/images/',
		)
	);

	// Interactive comparison engine on comparison pages
	if ( is_page_template( array(
		'page-templates/template-formula-comparison.php',
		'page-templates/template-baby-food-comparison.php',
	) ) ) {
		wp_enqueue_script(
			'fe-comparison-script',
			FE_THEME_URI . '/assets/js/comparison.js',
			array( 'fe-main-script' ),
			FE_THEME_VERSION,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'fe_enqueue_assets' );

/**
 * Add body classes for styling hooks.
 */
function fe_body_classes( $classes ) {
	$classes[] = 'fe-site';
	if ( is_front_page() ) {
		$classes[] = 'fe-is-home';
	}
	return $classes;
}
add_filter( 'body_class', 'fe_body_classes' );
