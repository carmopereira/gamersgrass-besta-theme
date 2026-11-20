<?php
/**
 * Besta Theme Functions
 *
 * @package Besta
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Setup theme
 */
function besta_setup() {
	// Add support for block styles
	add_theme_support( 'wp-block-styles' );

	// Add support for wide and full width blocks
	add_theme_support( 'align-wide' );

	// Add support for editor styles
	add_theme_support( 'editor-styles' );

	// Enqueue editor styles
	add_editor_style(
		array(
			'assets/css/editor-style.css',
			'assets/css/base.css',
			'assets/css/components/sections.css',
		)
	);

	// Add support for responsive embeds
	add_theme_support( 'responsive-embeds' );

	// Add support for post thumbnails
	add_theme_support( 'post-thumbnails' );

	// Add support for title tag
	add_theme_support( 'title-tag' );
}
add_action( 'after_setup_theme', 'besta_setup' );

/**
 * Enqueue theme styles and scripts
 */
function besta_enqueue_assets() {
	// Theme stylesheet
	wp_enqueue_style(
		'besta-style',
		get_stylesheet_uri(),
		array(),
		filemtime( get_stylesheet_directory() . '/style.css' )
	);

	// Global styles: every page.
	besta_enqueue_theme_style( 'besta-base', 'assets/css/base.css', array( 'besta-style' ) );
	besta_enqueue_theme_style( 'besta-sections', 'assets/css/components/sections.css', array( 'besta-base' ) );

	// Custom scripts
	if ( file_exists( get_template_directory() . '/assets/js/custom.js' ) ) {
		wp_enqueue_script(
			'besta-custom',
			get_template_directory_uri() . '/assets/js/custom.js',
			array(),
			filemtime( get_template_directory() . '/assets/js/custom.js' ),
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'besta_enqueue_assets' );

/**
 * Enqueue a theme stylesheet, versioned by its modification time.
 */
function besta_enqueue_theme_style( $handle, $file, $deps = array() ) {
	wp_enqueue_style(
		$handle,
		get_template_directory_uri() . '/' . $file,
		$deps,
		filemtime( get_template_directory() . '/' . $file )
	);
}

/**
 * Component styles that load only on pages where their block renders
 * (and in the editor when that block is used).
 */
function besta_enqueue_block_styles() {
	$styles = array(
		'woocommerce/product-collection'      => 'assets/css/components/product-cards.css',
		'core/cover'                          => 'assets/css/components/product-cover.css',
		'contact-form-7/contact-form-selector' => 'assets/css/plugins/contact-form-7.css',
		'cb/carousel-v2'                       => 'assets/css/components/hero-slider.css',
	);

	foreach ( $styles as $block => $file ) {
		wp_enqueue_block_style(
			$block,
			array(
				'handle' => 'besta-' . basename( $file, '.css' ),
				'src'    => get_template_directory_uri() . '/' . $file,
				'path'   => get_template_directory() . '/' . $file,
				'ver'    => filemtime( get_template_directory() . '/' . $file ),
			)
		);
	}
}
add_action( 'init', 'besta_enqueue_block_styles' );

/**
 * Register block patterns category
 */
function besta_register_block_patterns_category() {
	register_block_pattern_category(
		'besta',
		array( 'label' => __( 'Besta', 'besta' ) )
	);
}
add_action( 'init', 'besta_register_block_patterns_category' );

add_action( 'wp_enqueue_scripts', function () {
  wp_enqueue_script_module(
    'gg-dark-mode',
    get_template_directory_uri() . '/assets/js/dark-mode.js',
    array( '@wordpress/interactivity' ),
    filemtime( get_template_directory() . '/assets/js/dark-mode.js' )
  );
} );

add_action( 'wp_head', function () {
  echo '<script>(function(){var s=localStorage.getItem("colorScheme"),d=window.matchMedia("(prefers-color-scheme: dark)").matches;if(s==="dark"||(s!=="light"&&d))document.documentElement.setAttribute("data-theme","dark");})()</script>';
}, 1 );