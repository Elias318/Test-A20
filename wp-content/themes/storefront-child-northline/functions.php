<?php
/**
 * Tema hijo base. Cada funcionalidad vive en su propio archivo dentro de /inc
 * para poder reutilizarla o quitarla sin tocar el resto.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_stylesheet_directory() . '/inc/enqueue.php';
require_once get_stylesheet_directory() . '/inc/analytics.php';
