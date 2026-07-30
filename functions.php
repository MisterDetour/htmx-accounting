<?php

/**
 * Include necessary class files
 */
require_once get_stylesheet_directory() . '/inc/class-htmxa-transaction-repository.php';
require_once get_stylesheet_directory() . '/inc/class-htmxa-transaction-renderer.php';
require_once get_stylesheet_directory() . '/inc/class-htmxa-transaction-routes.php';

/**
 * Load Javascript & CSS files
 */
function basic_load_scripts() {
	wp_enqueue_style( 'style', get_stylesheet_directory_uri() . '/style.css' );
	wp_enqueue_script( 'htmx', get_stylesheet_directory_uri() . '/htmx.min.js', array(), false, true );

	$rest_nonce = wp_create_nonce( 'wp_rest' );
	$htmx_nonce_script = 'document.body.addEventListener("htmx:configRequest", function(event) { event.detail.headers["X-WP-Nonce"] = ' . wp_json_encode( $rest_nonce ) . '; });';
	wp_add_inline_script( 'htmx', $htmx_nonce_script, 'after' );
}

add_action( 'wp_enqueue_scripts', 'basic_load_scripts' );

/**
 * Require authentication before rendering the homepage/index view.
 */
function htmxa_require_login_for_index_page() {
	if ( is_user_logged_in() || is_admin() ) {
		return;
	}

	if ( is_front_page() || is_home() ) {
		auth_redirect();
	}
}

add_action( 'template_redirect', 'htmxa_require_login_for_index_page', 1 );

/**
 * Instantiate classes and return the transaction routes instance
 */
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
 * Get transactions
 */
function htmxa_get_transactions( $requested_year = false ) {
	return htmxa_transaction_routes()->render_transactions_html( $requested_year );
}

/**
 * Get sidebar summaries
 */
function htmxa_get_sidebar_summaries( $requested_year = false ) {
	return htmxa_transaction_routes()->render_summaries_html( $requested_year );
}

/**
 * Get metrics
 */
function htmxa_get_metrics( $requested_year = false ) {
	return htmxa_transaction_routes()->render_metrics_html( $requested_year );
}

/**
 * Get transaction totals
 */
function htmxa_get_totals( $requested_year = false ) {
	static $repository = null;

	if ( null === $repository ) {
		global $wpdb;
		$repository = new Htmxa_Transaction_Repository( $wpdb );
	}

	return $repository->get_totals( $requested_year );
}

/**
 * Get years that contain transactions
 */
function htmxa_get_transaction_years() {
	static $repository = null;

	if ( null === $repository ) {
		global $wpdb;
		$repository = new Htmxa_Transaction_Repository( $wpdb );
	}

	return $repository->get_transaction_years();
}

/**
 * Get expense totals by entity
 */
function htmxa_get_expense_totals_by_entity( $requested_year = false ) {
	static $repository = null;

	if ( null === $repository ) {
		global $wpdb;
		$repository = new Htmxa_Transaction_Repository( $wpdb );
	}

	return $repository->get_expense_totals_by_entity( $requested_year );
}

/**
 * Get expense totals by category
 */
function htmxa_get_expense_totals_by_category( $requested_year = false ) {
	static $repository = null;

	if ( null === $repository ) {
		global $wpdb;
		$repository = new Htmxa_Transaction_Repository( $wpdb );
	}

	return $repository->get_expense_totals_by_category( $requested_year );
}

/**
 * Get income totals by entity
 */
function htmxa_get_income_totals_by_entity( $requested_year = false ) {
	static $repository = null;

	if ( null === $repository ) {
		global $wpdb;
		$repository = new Htmxa_Transaction_Repository( $wpdb );
	}

	return $repository->get_income_totals_by_entity( $requested_year );
}

/**
 * Get income totals by category
 */
function htmxa_get_income_totals_by_category( $requested_year = false ) {
	static $repository = null;

	if ( null === $repository ) {
		global $wpdb;
		$repository = new Htmxa_Transaction_Repository( $wpdb );
	}

	return $repository->get_income_totals_by_category( $requested_year );
}

/**
 * Format currency from cents to dollars
 */
function htmxa_format_currency( $amount_cents ) {
	return '$' . number_format( (float) $amount_cents / 100, 2, '.', ',' );
}