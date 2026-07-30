<!DOCTYPE html>

<html <?php language_attributes(); ?>>

<head>

	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<title><?php wp_title(); ?></title>
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css?family=Montserrat:400,400i,700,700i&amp;display=swap" rel="stylesheet">
	
	<?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>

	<main class="shell">
		<section class="app-frame">
			<header class="top-bar">
				<button class="primary-button" type="button" hx-get="/wp-json/htmxa/v1/transaction/form/" hx-target="#transaction-form" hx-swap="innerHTML">+ Add Transaction</button>
				<!-- <button class="secondary-button">Logout</button> -->
			</header>

			<div id="transaction-form" class="form-full"></div>

			<?php
			$transaction_years = htmxa_get_transaction_years();
			$current_year = (int) current_time( 'Y' );
			$selected_year = in_array( $current_year, $transaction_years, true ) ? $current_year : (int) $transaction_years[0];
			$totals = htmxa_get_totals( $selected_year );
			?>

			<section class="metrics">
				<article class="metric-card metric-income">
					<p>Income</p>
					<strong><?php echo esc_html( htmxa_format_currency( $totals[ 'income' ] ) ); ?></strong>
				</article>
				<article class="metric-card metric-expense">
					<p>Expenses</p>
					<strong><?php echo esc_html( htmxa_format_currency( $totals[ 'expense' ] ) ); ?></strong>
				</article>
				<article class="metric-card metric-profit">
					<p>Profit</p>
					<strong><?php echo esc_html( htmxa_format_currency( $totals[ 'profit' ] ) ); ?></strong>
				</article>
				<article class="metric-card metric-tax">
					<p>Taxes</p>
					<strong><?php echo esc_html( htmxa_format_currency( $totals[ 'tax' ] ) ); ?></strong>
				</article>
			</section>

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
									<?php foreach ( $transaction_years as $year_option ) : ?>
										<option value="<?php echo esc_attr( $year_option ); ?>" <?php selected( $selected_year, (int) $year_option ); ?>><?php echo esc_html( $year_option ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
						</div>
					</div>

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
								<?php echo htmxa_get_transactions( $selected_year ); ?>
							</tbody>
						</table>
					</div>
				</div>

				<aside class="sidebar">
					<section class="form-card">
						<div class="card-header">
							<div class="card-header-content">
								<p class="eyebrow">New Entry</p>
								<h2>Add a transaction</h2>
							</div>
							<div class="card-header-actions">
								<button class="ghost-button button-show" hx-get="/wp-json/htmxa/v1/transaction/form/" hx-target="#transaction-form-sidebar" hx-swap="innerHTML" hx-on:click="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');">Show</button>
								<button class="ghost-button button-hide hidden" type="button" hx-get="/wp-json/htmxa/v1/transaction/form/?close=1" hx-target="#transaction-form-sidebar" hx-swap="innerHTML" hx-on:click="this.classList.add('hidden'); this.previousElementSibling.classList.remove('hidden');">Hide</button>
							</div>
						</div>
						<p class="collapsed-copy">
							Open the form to add invoices, vendor bills, or tax payments.
						</p>
						<div id="transaction-form-sidebar"></div>
					</section>

					<div id="sidebar-summaries" hx-get="/wp-json/htmxa/v1/summaries/" hx-trigger="change from:#year-filter, refresh-transactions from:body" hx-include="#year-filter" hx-target="this" hx-swap="innerHTML">
						<?php echo htmxa_get_sidebar_summaries( $selected_year ); ?>
					</div>
				</aside>
			</section>
		</section>
	</main>

	<?php wp_footer(); ?>

</body>

</html>