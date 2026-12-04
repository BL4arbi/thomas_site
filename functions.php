<?php
/**
 * TD Motors One Page - fonctions du thème
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TDM_VERSION', '0.1.0' );
define( 'TDM_DIR', get_template_directory() );
define( 'TDM_URI', get_template_directory_uri() );

require_once TDM_DIR . '/inc/post-types.php';
require_once TDM_DIR . '/inc/contact-form.php';
require_once TDM_DIR . '/inc/admin-dashboard.php';
require_once TDM_DIR . '/inc/customizer.php';

/* ---------- Setup ---------- */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'html5', array( 'script', 'style', 'search-form' ) );
	add_image_size( 'tdm-vehicule', 800, 560, true );
} );

/* ---------- Assets ---------- */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'tdm-main', TDM_URI . '/assets/css/main.css', array(), TDM_VERSION );
	wp_enqueue_script( 'tdm-main', TDM_URI . '/assets/js/main.js', array(), TDM_VERSION, true );
} );

/* Petit helper pour lire un réglage du Customizer avec une valeur par défaut */
function tdm_opt( $key, $default = '' ) {
	$val = get_theme_mod( $key, $default );
	return ( '' === $val || null === $val ) ? $default : $val;
}
