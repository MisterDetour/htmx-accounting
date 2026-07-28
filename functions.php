<?php

/**
 * Load Javascript & CSS files
 */
function basic_load_scripts() {
	wp_enqueue_style( 'style', get_stylesheet_directory_uri() . '/style.css' );
	wp_enqueue_script( 'htmx', get_stylesheet_directory_uri() . '/htmx.min.js', array(), false, true );
}

add_action( 'wp_enqueue_scripts', 'basic_load_scripts' );

/**
 * Create custom endpoints
 */
add_action( 'rest_api_init', function () {
	// Transaction table rows
	register_rest_route( 'htmxa/v1', '/transactions/', [
		'methods'             => 'GET',
		'callback'            => 'htmxa_transactions_callback',
		'permission_callback' => '__return_true',
	]);

	// Create a new transaction
	register_rest_route( 'htmxa/v1', '/transaction/', [
		'methods'             => 'POST',
		'callback'            => 'htmxa_create_transaction_callback',
		'permission_callback' => '__return_true',
	]);

	// New transaction form
	register_rest_route( 'htmxa/v1', '/transaction/form/', [
		'methods'             => 'GET',
		'callback'            => 'htmxa_transaction_form_callback',
		'permission_callback' => '__return_true',
	]);

	// Delete transaction
	register_rest_route( 'htmxa/v1', '/transaction/(?P<id>\d+)/', [
		'methods'             => 'DELETE',
		'callback'            => 'htmxa_delete_transaction_callback',
		'permission_callback' => '__return_true',
	]);
});

/**
 * Serve HTML for endpoints, instead of json
 */
add_filter( 'rest_pre_serve_request', function ( $served, $result, $request, $server ) {
	$route = untrailingslashit( $request->get_route() );

	if ( 0 !== strpos( $route, '/htmxa/v1/transaction' ) && 0 !== strpos( $route, '/htmxa/v1/transactions' ) ) {
		return $served;
	}

	$response = rest_ensure_response( $result );
	header( 'Content-Type: text/html; charset=' . get_option( 'blog_charset' ) );
	echo $response->get_data();

	return true;
}, 10, 4);

/**
 * Transactions callback
 */
function htmxa_transactions_callback( WP_REST_Request $request ) {
	$html = htmxa_get_transactions( absint( $request->get_param( 'year' ) ) );
	return new WP_REST_Response( $html, 200 );
}

/**
 * New transaction form callback
 */
function htmxa_transaction_form_callback() {
	global $wpdb;

	$entities_table = $wpdb->prefix . 'htmxa_entities';
	$categories_table = $wpdb->prefix . 'htmxa_categories';

	$entities = $wpdb->get_results( "SELECT id, name FROM {$entities_table} ORDER BY name ASC LIMIT 500" );
	$categories = $wpdb->get_results( "SELECT id, name FROM {$categories_table} ORDER BY name ASC LIMIT 500" );

	ob_start();
	?>
	<form class="form form-card" hx-post="/wp-json/htmxa/v1/transaction/" hx-target="#result-display" hx-swap="innerHTML" hx-include="#year-filter">
		<div class="card-header">
			<div>
				<p class="eyebrow">New Entry</p>
				<h2>Add a transaction</h2>
			</div>
		</div>
		<p>
			<label>Date<br><input type="date" name="date" required></label>
		</p>
		<p>
			<label>Type<br>
				<select name="type" required>
					<option value="1">Income</option>
					<option value="2">Expense</option>
					<option value="3">Tax</option>
				</select>
			</label>
		</p>
		<p>
			<label>Entity<br>
				<select name="entity_id" required>
					<option value="">Select entity</option>
					<?php foreach ( $entities as $entity ) : ?>
						<option value="<?php echo esc_attr( $entity->id ); ?>"><?php echo esc_html( $entity->name ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
		</p>
		<p>
			<label>Category<br>
				<select name="category_id" required>
					<option value="">Select category</option>
					<?php foreach ( $categories as $category ) : ?>
						<option value="<?php echo esc_attr( $category->id ); ?>"><?php echo esc_html( $category->name ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
		</p>
		<p>
			<label>Amount (USD)<br><input type="number" name="amount" step="0.01" min="0" required></label>
		</p>
		<p>
			<label>Description<br><input type="text" name="description"></label>
		</p>
		<p>
			<button class="primary-button" type="submit">Save Transaction</button>
		</p>
	</form>
	<?php

	return new WP_REST_Response( ob_get_clean(), 200 );
}

/**
 * Create transaction callback
 */
function htmxa_create_transaction_callback( WP_REST_Request $request ) {
	global $wpdb;

	$table_name = $wpdb->prefix . 'htmxa_transactions';

	$type = absint( $request->get_param( 'type' ) );
	$entity_id = absint( $request->get_param( 'entity_id' ) );
	$category_id = absint( $request->get_param( 'category_id' ) );
	$raw_amount = (string) $request->get_param( 'amount' );
	$amount_cents = (int) round( (float) $raw_amount * 100 );
	$date = sanitize_text_field( (string) $request->get_param( 'date' ) );
	$description = sanitize_text_field( (string) $request->get_param( 'description' ) );

	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) || ! in_array( $type, array( 1, 2, 3 ), true ) || $entity_id < 1 || $category_id < 1 || $amount_cents < 0 ) {
		return new WP_REST_Response( '<p>Could not save transaction. Please check all fields.</p>', 400 );
	}

	$inserted = $wpdb->insert(
		$table_name,
		array(
			'type' => $type,
			'date' => $date . ' 00:00:00',
			'entity_id' => $entity_id,
			'category_id' => $category_id,
			'amount' => $amount_cents,
			'description' => $description,
		),
		array( '%d', '%s', '%d', '%d', '%d', '%s' )
	);

	if ( false === $inserted ) {
		return new WP_REST_Response( '<p>Database error while saving transaction.</p>', 500 );
	}

	$response = new WP_REST_Response( '<p>Transaction saved.</p>', 201 );
	$response->header( 'HX-Trigger', 'refresh-transactions' );

	return $response;
}

/**
 * Delete transaction callback
 */
function htmxa_delete_transaction_callback( WP_REST_Request $request ) {
	global $wpdb;

	$table_name = $wpdb->prefix . 'htmxa_transactions';
	$transaction_id = absint( $request->get_param( 'id' ) );

	if ( $transaction_id < 1 ) {
		return new WP_REST_Response( '<p>Invalid transaction ID.</p>', 400 );
	}

	$deleted = $wpdb->delete(
		$table_name,
		array( 'id' => $transaction_id ),
		array( '%d' )
	);

	if ( false === $deleted ) {
		return new WP_REST_Response( '<p>Database error while deleting transaction.</p>', 500 );
	}

	if ( 0 === $deleted ) {
		return new WP_REST_Response( '<p>Transaction not found.</p>', 404 );
	}

	$response = new WP_REST_Response( '', 200 );
	$response->header( 'HX-Trigger', 'refresh-transactions' );

	return $response;
}

/**
 * Transactions output
 */
function htmxa_render_transactions( $results, $year ) {
	ob_start();

	if ( empty( $results ) ) : ?>
		<tr>
			<td colspan="7">No transactions found for <?php echo esc_html( $year ); ?>.</td>
		</tr>
	<?php else :
		foreach ( $results as $row ) : ?>
			<tr>
				<td><?php echo esc_html( date( 'M j, Y', strtotime( $row->date ) ) ); ?></td>
				<td class="entity-cell"><?php echo esc_html( ! empty( $row->entity_name ) ? $row->entity_name : $row->entity_id ); ?></td>
				<td class="category-cell"><?php echo esc_html( ! empty( $row->category_name ) ? $row->category_name : $row->category_id ); ?></td>
				<td><span class="type-tag type-<?php echo esc_attr( strtolower( transaction_type( $row->type ) ) ); ?>"><?php echo transaction_type( $row->type ); ?></span></td>
				<td><?php echo esc_html( '$' . number_format_i18n( ((int) $row->amount) / 100, 2 ) ); ?></td>
				<td><?php echo esc_html( $row->description ); ?></td>
				<td>
					<div class="row-actions">
						<button class="inline-edit-button">Edit</button>
						<button class="inline-delete-button" type="button" hx-delete="/wp-json/htmxa/v1/transaction/<?php echo esc_attr( $row->id ); ?>/" hx-confirm="Delete this transaction?" hx-target="closest tr" hx-swap="outerHTML">Delete</button>
					</div>
				</td>
			</tr>
		<?php endforeach;
	endif;

	return ob_get_clean();
}

/**
 * Retrieve transactions from database
 */
function htmxa_get_transactions( $requested_year = false ) {
	global $wpdb;

	$table_name = $wpdb->prefix . 'htmxa_transactions';
	$entities_table = $wpdb->prefix . 'htmxa_entities';
	$categories_table = $wpdb->prefix . 'htmxa_categories';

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

	$html = htmxa_render_transactions( $results, $year );

	return $html;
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