<?php
/**
 * Plugin Name: AshishLink Elementor Widget
 * Description: Simple Elementor widget that redirects to a custom URL.
 * Version: 1.1
 * Author: Raju Shah
 *
 * @package AshishLink
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Register AshishLink widget.
 */
function ashishlink_register_widgets() {
	require_once __DIR__ . '/widgets/ashishlink-widget.php';
	\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \AshishLink_Widget() );
}
add_action( 'elementor/widgets/widgets_registered', 'ashishlink_register_widgets' );

/**
 * Enqueue widget styles.
 */
function ashishlink_enqueue_assets() {

	// Widget custom CSS
	wp_enqueue_style(
		'ashishlink-widget-css',
		plugins_url( 'assets/css/ashishlink-widget.css', __FILE__ ),
		array(),
		'1.1'
	);
}
add_action( 'wp_enqueue_scripts', 'ashishlink_enqueue_assets' );