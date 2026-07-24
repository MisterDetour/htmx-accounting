<?php

/**
 * Load Javascript & CSS files
 */
function basic_load_scripts() {
	wp_enqueue_style( 'style', get_stylesheet_directory_uri() . '/style.css' );
	wp_enqueue_script( 'htmx', get_stylesheet_directory_uri() . '/htmx.min.js', array(), false, true );
}

add_action( 'wp_enqueue_scripts', 'basic_load_scripts' );

add_action('rest_api_init', function () {
	register_rest_route('myplugin/v1', '/transactions/', [
		'methods'             => 'GET',
		'callback'            => 'my_htmx_posts_callback',
		'permission_callback' => '__return_true', // Adjust for security if needed
	]);
});

add_filter('rest_pre_serve_request', function ($served, $result, $request, $server) {
	$route = untrailingslashit($request->get_route());

	if ('/myplugin/v1/transactions' !== $route) {
		return $served;
	}

	$response = rest_ensure_response($result);
	header('Content-Type: text/html; charset=' . get_option('blog_charset'));
	echo $response->get_data();

	return true;
}, 10, 4);

function my_htmx_posts_callback($request) {
	$html = '<h1>Transactions</h1>';

	return new WP_REST_Response($html, 200);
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