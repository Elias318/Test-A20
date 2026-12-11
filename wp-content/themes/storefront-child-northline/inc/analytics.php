<?php
/**
 * Google Analytics 4.
 * El ID NO esta en el repositorio: se define en el wp-config.php de cada
 * entorno con la constante GA_MEASUREMENT_ID. Si no existe, no se imprime nada.
 * Solo se activa en produccion para no mezclar datos de pruebas con los reales.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_head', function () {
	if ( ! defined( 'GA_MEASUREMENT_ID' ) || is_admin() ) {
		return;
	}
	if ( 'production' !== wp_get_environment_type() ) {
		return;
	}
	$id = esc_attr( GA_MEASUREMENT_ID );
	echo "<script async src='https://www.googletagmanager.com/gtag/js?id={$id}'></script>\n";
	echo "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','{$id}');</script>\n";
}, 1 );
