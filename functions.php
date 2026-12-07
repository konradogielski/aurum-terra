<?php
/**
 * Motyw Winnica – ładowanie modułów z inc/.
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

foreach ( array( 'setup', 'acf', 'helpers', 'cpt', 'sections', 'contact', 'seo', 'age-gate', 'enqueue', 'cleanup', 'demo' ) as $wn_module ) {
	require_once get_template_directory() . '/inc/' . $wn_module . '.php';
}
unset( $wn_module );
