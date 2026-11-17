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
	add_editor_style( 'assets/css/editor-style.css' );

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

	// Custom styles
	if ( file_exists( get_template_directory() . '/assets/css/custom.css' ) ) {
		wp_enqueue_style(
			'besta-custom',
			get_template_directory_uri() . '/assets/css/custom.css',
			array( 'besta-style' ),
			filemtime( get_template_directory() . '/assets/css/custom.css' )
		);
	}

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