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

// 1. Get multiple rows (returns an array of objects)
$results = $wpdb->get_results(
    $wpdb->prepare(
        "SELECT * FROM $table_name LIMIT %d",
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
		<section class="appFrame">
			<header class="topBar">
				<button class="primaryButton">+ Add Transaction</button>
				<button class="secondaryButton">Logout</button>
			</header>

			<section class="metrics">
				<article class="metricCard metricIncome">
					<p>Income</p>
					<strong>$23,742.50</strong>
				</article>
				<article class="metricCard metricExpense">
					<p>Expenses</p>
					<strong>$216.18</strong>
				</article>
				<article class="metricCard metricProfit">
					<p>Profit</p>
					<strong>$13,266.32</strong>
				</article>
				<article class="metricCard metricTax">
					<p>Taxes</p>
					<strong>$10,260.00</strong>
				</article>
			</section>

			<section class="contentGrid">
				<div class="tableSection">
					<div class="sectionHeader">
						<div>
							<p class="eyebrow">Transaction Ledger</p>
							<h1 class="pageTitle">Independent accounting dashboard</h1>
						</div>

						<div class="sectionActions">
							<span class="transactionCount">14 transactions</span>
							<label class="yearFilter" for="year-filter">
								<span>Year</span>
								<select id="year-filter">
									<option value="2026" selected>2026</option>
								</select>
							</label>
						</div>
					</div>

					<div class="tableWrap">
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
							<tbody>
								<?php foreach ( $results as $row ) : ?>
									<tr>
										<td>Jul 14, 2026</td>
										<td class="entityCell"><?php echo esc_html( $row->entity_id ); ?></td>
										<td class="categoryCell"><?php echo esc_html( $row->category_id ); ?></td>
										<td><span class="typeTag typeIncome"><?php echo esc_html( $row->type ); ?></span></td>
										<td><?php echo esc_html( $row->amount ); ?></td>
										<td><?php echo esc_html( $row->description ); ?></td>
										<td>
											<div class="rowActions">
												<button class="inlineEditButton">Edit</button>
												<button class="inlineDeleteButton">Delete</button>
											</div>
										</td>
									</tr>
							<?php endforeach; ?>
								<tr>
									<td>Jul 14, 2026</td>
									<td class="entityCell">28 Media</td>
									<td class="categoryCell">Web Development</td>
									<td><span class="typeTag typeIncome">income</span></td>
									<td>$1,040.00</td>
									<td>Invoice #1643</td>
									<td>
										<div class="rowActions">
											<button class="inlineEditButton">Edit</button>
											<button class="inlineDeleteButton">Delete</button>
										</div>
									</td>
								</tr>
								<tr>
									<td>Jul 09, 2026</td>
									<td class="entityCell">UVW: Kaizen Ventures</td>
									<td class="categoryCell">Web Development</td>
									<td><span class="typeTag typeIncome">income</span></td>
									<td>$160.00</td>
									<td>Invoice #1650</td>
									<td>
										<div class="rowActions">
											<button class="inlineEditButton">Edit</button>
											<button class="inlineDeleteButton">Delete</button>
										</div>
									</td>
								</tr>
								<tr>
									<td>Jul 07, 2026</td>
									<td class="entityCell">Root Down</td>
									<td class="categoryCell">Web Development</td>
									<td><span class="typeTag typeIncome">income</span></td>
									<td>$157.50</td>
									<td>Invoice #1674</td>
									<td>
										<div class="rowActions">
											<button class="inlineEditButton">Edit</button>
											<button class="inlineDeleteButton">Delete</button>
										</div>
									</td>
								</tr>
								<tr>
									<td>Jun 30, 2026</td>
									<td class="entityCell">Red Krypton</td>
									<td class="categoryCell">Web Development</td>
									<td><span class="typeTag typeIncome">income</span></td>
									<td>$5,820.00</td>
									<td>Invoice #1640</td>
									<td>
										<div class="rowActions">
											<button class="inlineEditButton">Edit</button>
											<button class="inlineDeleteButton">Delete</button>
										</div>
									</td>
								</tr>
								<tr>
									<td>Jun 26, 2026</td>
									<td class="entityCell">JMG</td>
									<td class="categoryCell">Web Development</td>
									<td><span class="typeTag typeIncome">income</span></td>
									<td>$555.00</td>
									<td>Invoice #1639</td>
									<td>
										<div class="rowActions">
											<button class="inlineEditButton">Edit</button>
											<button class="inlineDeleteButton">Delete</button>
										</div>
									</td>
								</tr>
								<tr>
									<td>May 21, 2026</td>
									<td class="entityCell">Red Krypton</td>
									<td class="categoryCell">Web Development</td>
									<td><span class="typeTag typeIncome">income</span></td>
									<td>$2,480.00</td>
									<td>Invoice #1636</td>
									<td>
										<div class="rowActions">
											<button class="inlineEditButton">Edit</button>
											<button class="inlineDeleteButton">Delete</button>
										</div>
									</td>
								</tr>
								<tr>
									<td>May 11, 2026</td>
									<td class="entityCell">Lancs</td>
									<td class="categoryCell">Web Development</td>
									<td><span class="typeTag typeIncome">income</span></td>
									<td>$120.00</td>
									<td>Invoice #1629, #1635</td>
									<td>
										<div class="rowActions">
											<button class="inlineEditButton">Edit</button>
											<button class="inlineDeleteButton">Delete</button>
										</div>
									</td>
								</tr>
								<tr>
									<td>Apr 17, 2026</td>
									<td class="entityCell">Red Krypton</td>
									<td class="categoryCell">Web Development</td>
									<td><span class="typeTag typeIncome">income</span></td>
									<td>$5,100.00</td>
									<td>Invoice #1630</td>
									<td>
										<div class="rowActions">
											<button class="inlineEditButton">Edit</button>
											<button class="inlineDeleteButton">Delete</button>
										</div>
									</td>
								</tr>
								<tr>
									<td>Mar 23, 2026</td>
									<td class="entityCell">Red Krypton</td>
									<td class="categoryCell">Web Development</td>
									<td><span class="typeTag typeIncome">income</span></td>
									<td>$4,750.00</td>
									<td>Invoice #1623</td>
									<td>
										<div class="rowActions">
											<button class="inlineEditButton">Edit</button>
											<button class="inlineDeleteButton">Delete</button>
										</div>
									</td>
								</tr>
								<tr>
									<td>Feb 12, 2026</td>
									<td class="entityCell">Red Krypton</td>
									<td class="categoryCell">Web Development</td>
									<td><span class="typeTag typeIncome">income</span></td>
									<td>$3,560.00</td>
									<td>Invoice #1617</td>
									<td>
										<div class="rowActions">
											<button class="inlineEditButton">Edit</button>
											<button class="inlineDeleteButton">Delete</button>
										</div>
									</td>
								</tr>
								<tr>
									<td>Jul 10, 2026</td>
									<td class="entityCell">Figma</td>
									<td class="categoryCell">Software</td>
									<td><span class="typeTag typeExpense">expense</span></td>
									<td>$84.00</td>
									<td>Team subscription</td>
									<td>
										<div class="rowActions">
											<button class="inlineEditButton">Edit</button>
											<button class="inlineDeleteButton">Delete</button>
										</div>
									</td>
								</tr>
								<tr>
									<td>Jun 18, 2026</td>
									<td class="entityCell">AWS</td>
									<td class="categoryCell">Infrastructure</td>
									<td><span class="typeTag typeExpense">expense</span></td>
									<td>$132.18</td>
									<td>June hosting</td>
									<td>
										<div class="rowActions">
											<button class="inlineEditButton">Edit</button>
											<button class="inlineDeleteButton">Delete</button>
										</div>
									</td>
								</tr>
								<tr>
									<td>Apr 15, 2026</td>
									<td class="entityCell">IRS</td>
									<td class="categoryCell">Federal Tax</td>
									<td><span class="typeTag typeTax">tax</span></td>
									<td>$6,120.00</td>
									<td>Quarterly estimated tax</td>
									<td>
										<div class="rowActions">
											<button class="inlineEditButton">Edit</button>
											<button class="inlineDeleteButton">Delete</button>
										</div>
									</td>
								</tr>
								<tr>
									<td>Jun 15, 2026</td>
									<td class="entityCell">Colorado DOR</td>
									<td class="categoryCell">State Tax</td>
									<td><span class="typeTag typeTax">tax</span></td>
									<td>$4,140.00</td>
									<td>State payment</td>
									<td>
										<div class="rowActions">
											<button class="inlineEditButton">Edit</button>
											<button class="inlineDeleteButton">Delete</button>
										</div>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>

				<aside class="sidebar">
					<section class="formCard">
						<div class="cardHeader">
							<div>
								<p class="eyebrow">New Entry</p>
								<h2>Add a transaction</h2>
							</div>
							<button class="ghostButton">Show</button>
						</div>
						<p class="collapsedCopy">
							Open the form to add invoices, vendor bills, or tax payments.
						</p>
					</section>

					<section class="summaryCard">
						<div class="cardHeader">
							<div>
								<p class="eyebrow">Yearly Snapshot</p>
								<h2>2026 expense summary</h2>
							</div>
							<button class="ghostButton">Reset Demo</button>
						</div>

						<div class="listBlock">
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

						<div class="listBlock">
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
				</aside>
			</section>
		</section>
	</main>

	<?php wp_footer(); ?>

</body>

</html>