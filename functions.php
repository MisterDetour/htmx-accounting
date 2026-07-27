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
	register_rest_route('htmxa/v1', '/transactions/', [
		'methods'             => 'GET',
		'callback'            => 'my_htmx_posts_callback',
		'permission_callback' => '__return_true', // Adjust for security if needed
	]);
});

add_filter('rest_pre_serve_request', function ($served, $result, $request, $server) {
	$route = untrailingslashit($request->get_route());

	if ('/htmxa/v1/transactions' !== $route) {
		return $served;
	}

	$response = rest_ensure_response($result);
	header('Content-Type: text/html; charset=' . get_option('blog_charset'));
	echo $response->get_data();

	return true;
}, 10, 4);

function my_htmx_posts_callback( WP_REST_Request $request ) {
	global $wpdb;

	$table_name = $wpdb->prefix . 'htmxa_transactions';
	$entities_table = $wpdb->prefix . 'htmxa_entities';
	$categories_table = $wpdb->prefix . 'htmxa_categories';

	$requested_year = absint( $request->get_param( 'year' ) );
	$current_year = (int) current_time( 'Y' );
	$year = ( $requested_year >= 2000 && $requested_year <= ( $current_year + 1 ) ) ? $requested_year : $current_year;
	$year_start = sprintf( '%04d-01-01 00:00:00', $year );
	$next_year_start = sprintf( '%04d-01-01 00:00:00', $year + 1 );

	$results = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT t.*, e.name AS entity_name, c.name AS category_name
			FROM $table_name t
			LEFT JOIN $entities_table e ON t.entity_id = e.id
			LEFT JOIN $categories_table c ON t.category_id = c.id
			WHERE t.`date` >= %s AND t.`date` < %s
			LIMIT %d",
			$year_start,
			$next_year_start,
			1000
		)
	);
	
	ob_start();

	if ( empty( $results ) ) : ?>
		<tr>
			<td colspan="7">No transactions found for <?php echo esc_html( $year ); ?>.</td>
		</tr>
	<?php else :
		foreach ( $results as $row ) : ?>
			<tr>
				<td><?php echo esc_html( date( 'M j, Y', strtotime( $row->date ) ) ); ?></td>
				<td class="entityCell"><?php echo esc_html( ! empty( $row->entity_name ) ? $row->entity_name : $row->entity_id ); ?></td>
				<td class="categoryCell"><?php echo esc_html( ! empty( $row->category_name ) ? $row->category_name : $row->category_id ); ?></td>
				<td><span class="typeTag type<?php echo transaction_type( $row->type ); ?>"><?php echo transaction_type( $row->type ); ?></span></td>
				<td><?php echo esc_html( '$' . number_format_i18n( ((int) $row->amount) / 100, 2 ) ); ?></td>
				<td><?php echo esc_html( $row->description ); ?></td>
				<td>
					<div class="rowActions">
						<button class="inlineEditButton">Edit</button>
						<button class="inlineDeleteButton">Delete</button>
					</div>
				</td>
			</tr>
		<?php endforeach;
	endif;

	$html = ob_get_clean();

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