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

			<?php
			$totals = htmxa_get_totals();
			$income = isset( $totals['income'] ) ? (int) $totals['income'] : 0;
			$expense = isset( $totals['expense'] ) ? (int) $totals['expense'] : 0;
			$tax = isset( $totals['tax'] ) ? (int) $totals['tax'] : 0;
			$profit = $income - $expense;
			?>

			<section class="metrics">
				<article class="metric-card metric-income">
					<p>Income</p>
					<strong><?php echo esc_html( htmxa_format_currency( $income ) ); ?></strong>
				</article>
				<article class="metric-card metric-expense">
					<p>Expenses</p>
					<strong><?php echo esc_html( htmxa_format_currency( $expense ) ); ?></strong>
				</article>
				<article class="metric-card metric-profit">
					<p>Profit</p>
					<strong><?php echo esc_html( htmxa_format_currency( $profit ) ); ?></strong>
				</article>
				<article class="metric-card metric-tax">
					<p>Taxes</p>
					<strong><?php echo esc_html( htmxa_format_currency( $tax ) ); ?></strong>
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
									<option value="2026" selected>2026</option>
									<option value="2025">2025</option>
								</select>
							</label>
						</div>
					</div>

					<div id="transaction-form"></div>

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
								<?php echo htmxa_get_transactions(); ?>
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