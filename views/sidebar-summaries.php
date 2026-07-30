<section class="summary-card">
	<div class="card-header">
		<div>
			<p class="eyebrow">Yearly Snapshot</p>
			<h2><?php echo esc_html( $selected_year ); ?> income summary</h2>
		</div>
	</div>

	<div class="list-block">
		<h3>Entities</h3>
		<ul>
			<?php foreach ( $income_entities as $entity ) : ?>
				<li>
					<span class="text"><?php echo esc_html( $entity->name ); ?></span>
					<span><?php echo esc_html( htmxa_format_currency( $entity->total_amount ) ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>

	<div class="list-block">
		<h3>Categories</h3>
		<ul>
			<?php foreach ( $income_categories as $category ) : ?>
				<li>
					<span class="text"><?php echo esc_html( $category->name ); ?></span>
					<span><?php echo esc_html( htmxa_format_currency( $category->total_amount ) ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="summary-card">
	<div class="card-header">
		<div>
			<p class="eyebrow">Yearly Snapshot</p>
			<h2><?php echo esc_html( $selected_year ); ?> expense summary</h2>
		</div>
	</div>

	<div class="list-block">
		<h3>Entities</h3>
		<ul>
			<?php foreach ( $expense_entities as $entity ) : ?>
				<li>
					<span class="text"><?php echo esc_html( $entity->name ); ?></span>
					<span><?php echo esc_html( htmxa_format_currency( $entity->total_amount ) ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>

	<div class="list-block">
		<h3>Categories</h3>
		<ul>
			<?php foreach ( $expense_categories as $category ) : ?>
				<li>
					<span class="text"><?php echo esc_html( $category->name ); ?></span>
					<span><?php echo esc_html( htmxa_format_currency( $category->total_amount ) ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
