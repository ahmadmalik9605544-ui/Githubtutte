<?php
/**
 * Hostel Portal theme bootstrap.
 *
 * Functions:
 *  - Starts a PHP session (needed by the portal auth system)
 *  - Loads helper library (inc/helpers.php) with hp_* functions
 *  - Enqueues Bootstrap / SB Admin 2 / FontAwesome / custom assets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HP_THEME_DIR', get_template_directory() );
define( 'HP_THEME_URI', get_template_directory_uri() );

require_once HP_THEME_DIR . '/inc/config.php';
require_once HP_THEME_DIR . '/inc/helpers.php';

/** Start session early so $_SESSION is available in templates. */
add_action( 'init', function () {
	if ( ! session_id() && ! headers_sent() ) {
		@session_start();
	}
}, 1 );

/**
 * Enqueue shared front-end assets.
 * Portal templates output their own full HTML documents, so these handles
 * mainly serve header.php/footer.php and any standard WP views.
 */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'hp-bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css', array(), '5.0.2' );
	wp_enqueue_style( 'hp-sb-admin', HP_THEME_URI . '/css/sb-admin-2.min.css', array(), '1.0' );
	wp_enqueue_style( 'hp-fontawesome', HP_THEME_URI . '/vendor/fontawesome-free/css/all.min.css', array(), '6.0' );
	wp_enqueue_style( 'hostel-portal-style', get_stylesheet_uri(), array(), '1.0.0' );

	wp_enqueue_script( 'hp-jquery', HP_THEME_URI . '/vendor/jquery/jquery.min.js', array(), '3.6.0', true );
	wp_enqueue_script( 'hp-bootstrap-bundle', HP_THEME_URI . '/vendor/bootstrap/js/bootstrap.bundle.min.js', array( 'hp-jquery' ), '5.0.2', true );
	wp_enqueue_script( 'hp-sb-admin', HP_THEME_URI . '/js/sb-admin-2.min.js', array( 'hp-jquery' ), '1.0', true );
} );

/** Allow extra query vars (id, del, reg, ...) used by portal pages. */
add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'id';
	$vars[] = 'del';
	$vars[] = 'reg';
	return $vars;
} );
