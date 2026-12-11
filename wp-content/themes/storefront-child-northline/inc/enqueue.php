<?php
/**
 * Carga los estilos del tema padre y del tema hijo.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', function () {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'storefront-parent', get_template_directory_uri() . '/style.css' );
	wp_enqueue_style( 'storefront-child', get_stylesheet_uri(), array( 'storefront-parent' ), $version );
} );
