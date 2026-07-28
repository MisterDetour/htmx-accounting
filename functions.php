<?php

/**
 * Load Javascript & CSS files
 */
function basic_load_scripts() {
	wp_enqueue_style( 'style', get_stylesheet_directory_uri() . '/style.css' );
	wp_enqueue_script( 'htmx', get_stylesheet_directory_uri() . '/htmx.min.js', array(), false, true );
}

add_action( 'wp_enqueue_scripts', 'basic_load_scripts' );

require_once get_stylesheet_directory() . '/inc/class-htmxa-transaction-repository.php';
require_once get_stylesheet_directory() . '/inc/class-htmxa-transaction-renderer.php';
require_once get_stylesheet_directory() . '/inc/class-htmxa-transaction-routes.php';

function htmxa_transaction_routes() {
	static $routes = null;

	if ( null === $routes ) {
		global $wpdb;
		$repository = new Htmxa_Transaction_Repository( $wpdb );
		$renderer = new Htmxa_Transaction_Renderer();
		$routes = new Htmxa_Transaction_Routes( $repository, $renderer );
	}

	return $routes;
}

/**
 * Create custom endpoints
 */
add_action( 'rest_api_init', function () {
	htmxa_transaction_routes()->register_routes();
} );

/**
 * Serve HTML for endpoints, instead of json
 */
add_filter( 'rest_pre_serve_request', function ( $served, $result, $request, $server ) {
	return htmxa_transaction_routes()->serve_html_response( $served, $result, $request, $server );
}, 10, 4 );

/**
 * Backward-compatible helper for index.php rendering.
 */
function htmxa_get_transactions( $requested_year = false ) {
	return htmxa_transaction_routes()->render_transactions_html( $requested_year );
}

/**
 * Return transaction type as a human-readable string
 */
function transaction_type( $type) {
	if ( $type == 1 ) {
		return 'Income';
	} elseif ( $type == 2 ) {
		return 'Expense';
	} elseif ( $type == 3 ) {
		return 'Tax';
	} else {
		return 'Unknown';
	}
}

// global $wpdb;
// $charset_collate = $wpdb->get_charset_collate();

// $sql = "CREATE TABLE `{$wpdb->base_prefix}htmxa_entities` (
//     id bigint unsigned NOT NULL AUTO_INCREMENT,
//     name text NOT NULL,
//     type TINYINT NOT NULL,
//     PRIMARY KEY (id)
// ) $charset_collate;";


// $sql = "CREATE TABLE `{$wpdb->base_prefix}htmxa_transactions` (
// 	id bigint unsigned NOT NULL AUTO_INCREMENT,
// 	type TINYINT NOT NULL,
// 	date datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
// 	entity_id INT NOT NULL,
// 	category_id INT NOT NULL,
// 	amount INT NOT NULL,
// 	description TEXT,
// 	PRIMARY KEY (id)
// ) $charset_collate;";


// $sql = "CREATE TABLE `{$wpdb->base_prefix}htmxa_categories` (
// 	id bigint unsigned NOT NULL AUTO_INCREMENT,
// 	type TINYINT NOT NULL,
// 	name TEXT NOT NULL,
// 	PRIMARY KEY (id)
// ) $charset_collate;";

// require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
// dbDelta($sql);