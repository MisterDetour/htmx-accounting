<!DOCTYPE html>

<html <?php language_attributes(); ?>>

<head>

	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<title><?php wp_title(); ?></title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>

<?php 
global $wpdb;

// Define your custom table name with the dynamic prefix
$table_name = $wpdb->prefix . 'htmxa_transactions';
$entities_table = $wpdb->prefix . 'htmxa_entities';
$categories_table = $wpdb->prefix . 'htmxa_categories';

$current_year = (int) current_time( 'Y' );
$year_start = sprintf( '%04d-01-01 00:00:00', $current_year );
$next_year_start = sprintf( '%04d-01-01 00:00:00', $current_year + 1 );

// 1. Get multiple rows (returns an array of objects)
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
		100
    )
);

// if ( ! empty( $results ) ) {
//     echo '<ul>';
//     foreach ( $results as $row ) {
//         // Use esc_html() to sanitize your database output safely for the browser
//         echo '<li>' . esc_html( $row->amount ) . ' (' . esc_html( $row->type ) . ')</li>';
//     }
//     echo '</ul>';
// } else {
//     echo 'No data found.';
// }
?>
	<main class="shell">
		<section class="app-frame">
			<header class="top-bar">
				<button class="primary-button" type="button" hx-get="/wp-json/htmxa/v1/transactions/form/" hx-target="#result-display" hx-swap="innerHTML">+ Add Transaction</button>
				<!-- <button class="secondary-button">Logout</button> -->
			</header>

			<!-- <section class="metrics">
				<article class="metric-card metric-income">
					<p>Income</p>
					<strong>$23,742.50</strong>
				</article>
				<article class="metric-card metric-expense">
					<p>Expenses</p>
					<strong>$216.18</strong>
				</article>
				<article class="metric-card metric-profit">
					<p>Profit</p>
					<strong>$13,266.32</strong>
				</article>
				<article class="metric-card metric-tax">
					<p>Taxes</p>
					<strong>$10,260.00</strong>
				</article>
			</section> -->

			<section class="content-grid">
				<div class="table-section">
					<div class="section-header">
						<div>
							<p class="eyebrow">Transaction Ledger</p>
							<h1 class="page-title">Accounting dashboard</h1>
						</div>

						<div class="section-actions">
							<!-- <span class="transaction-count"><?php echo $wpdb->num_rows; ?> transactions</span> -->
							<label class="year-filter" for="year-filter">
								<span>Year</span>
								<select id="year-filter" name="year" hx-get="/wp-json/htmxa/v1/transactions/" hx-trigger="change, refresh-transactions from:body" hx-target="#transactions" hx-swap="innerHTML">
									<option value="2026" selected>2026</option>
									<option value="2025">2025</option>
								</select>
							</label>
						</div>
					</div>

					<div id="result-display"></div>

					<div class="table-wrap">
						<table class="table">
							<thead>
								<tr>
									<th>Date</th>
									<th>Entity</th>
									<th>Category</th>
									<th>Type</th>
									<th>Amount</th>
									<th>Description</th>
									<th>Actions</th>
								</tr>
							</thead>
							<tbody id="transactions">
								<?php foreach ( $results as $row ) : ?>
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
												<button class="inline-delete-button" type="button" hx-delete="/wp-json/htmxa/v1/transactions/<?php echo esc_attr( $row->id ); ?>/" hx-confirm="Delete this transaction?" hx-target="closest tr" hx-swap="outerHTML">Delete</button>
											</div>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>

					<!-- <aside class="sidebar">
						<section class="form-card">
						<div class="card-header">
							<div>
								<p class="eyebrow">New Entry</p>
								<h2>Add a transaction</h2>
							</div>
							<button class="ghost-button">Show</button>
						</div>
						<p class="collapsed-copy">
							Open the form to add invoices, vendor bills, or tax payments.
						</p>
					</section>

					<section class="summary-card">
						<div class="card-header">
							<div>
								<p class="eyebrow">Yearly Snapshot</p>
								<h2>2026 expense summary</h2>
							</div>
							<button class="ghost-button">Reset Demo</button>
						</div>

						<div class="list-block">
							<h3>Entities</h3>
							<ul>
								<li><span>Red Krypton</span><strong>$21,710.00</strong></li>
								<li><span>28 Media</span><strong>$1,040.00</strong></li>
								<li><span>JMG</span><strong>$555.00</strong></li>
								<li><span>UVW: Kaizen Ventures</span><strong>$160.00</strong></li>
								<li><span>Root Down</span><strong>$157.50</strong></li>
								<li><span>Lancs</span><strong>$120.00</strong></li>
							</ul>
						</div>

						<div class="list-block">
							<h3>Categories</h3>
							<ul>
								<li><span>Web Development</span><strong>$23,742.50</strong></li>
								<li><span>Federal Tax</span><strong>$6,120.00</strong></li>
								<li><span>State Tax</span><strong>$4,140.00</strong></li>
								<li><span>Infrastructure</span><strong>$132.18</strong></li>
								<li><span>Software</span><strong>$84.00</strong></li>
							</ul>
						</div>
					</section>
				</aside> -->
			</section>
		</section>
	</main>

	<?php wp_footer(); ?>

</body>

</html>