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
