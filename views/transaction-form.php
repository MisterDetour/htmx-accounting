<?php
// Transaction form partial.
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
