<script src="<?php echo get_stylesheet_directory_uri(); ?>/assets/js/form.js" defer></script>

<?php
// Transaction form partial.

$is_edit = ! empty( $transaction ) && ! empty( $transaction->id );
$form_title = $is_edit ? 'Edit transaction' : 'Add a transaction';
$form_eyebrow = $is_edit ? 'Edit Entry' : 'New Entry';
$submit_label = $is_edit ? 'Update Transaction' : 'Save Transaction';

$date_value = $is_edit ? gmdate( 'Y-m-d', strtotime( $transaction->date ) ) : '';
$type_value = $is_edit ? (int) $transaction->type : 1;
$entity_id_value = $is_edit ? (int) $transaction->entity_id : 0;
$category_id_value = $is_edit ? (int) $transaction->category_id : 0;
$amount_value = $is_edit ? number_format( ((int) $transaction->amount) / 100, 2, '.', '' ) : '';
$description_value = $is_edit ? (string) $transaction->description : '';
?>
<form class="form form-card transaction-form" hx-post="/wp-json/htmxa/v1/transaction/" hx-target="#transaction-form" hx-swap="innerHTML" hx-include="#year-filter">
	<div class="form-header">
		<div class="form-header-content">
			<p class="eyebrow"><?php echo esc_html( $form_eyebrow ); ?></p>
			<h2><?php echo esc_html( $form_title ); ?></h2>
		</div>
		<div class="form-header-actions">
			<button class="ghost-button" type="button" hx-get="/wp-json/htmxa/v1/transaction/form/?close=1" hx-target="#transaction-form" hx-swap="innerHTML" aria-label="Close transaction form">Close</button>
		</div>
	</div>
	<?php if ( $is_edit ) : ?>
		<input type="hidden" name="transaction_id" value="<?php echo esc_attr( $transaction->id ); ?>">
	<?php endif; ?>
	<p>
		<label>Date<br><input type="date" name="date" value="<?php echo esc_attr( $date_value ); ?>" required></label>
	</p>
	<p>
		<label>Type<br>
			<select name="type" required>
				<option value="1" <?php selected( $type_value, 1 ); ?>>Income</option>
				<option value="2" <?php selected( $type_value, 2 ); ?>>Expense</option>
				<option value="3" <?php selected( $type_value, 3 ); ?>>Tax</option>
			</select>
		</label>
	</p>
	<p>
		<label>Entity<br>
			<select name="entity_id" required>
				<option value="">Select entity</option>
				<?php foreach ( $entities as $entity ) : ?>
					<option value="<?php echo esc_attr( $entity->id ); ?>" <?php selected( $entity_id_value, (int) $entity->id ); ?>><?php echo esc_html( $entity->name ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>
	</p>
	<p>
		<label>Category<br>
			<select name="category_id" required>
				<option value="">Select category</option>
				<?php foreach ( $categories as $category ) : ?>
					<option value="<?php echo esc_attr( $category->id ); ?>" <?php selected( $category_id_value, (int) $category->id ); ?>><?php echo esc_html( $category->name ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>
	</p>
	<p>
		<label>Amount<br>
			<input type="text" inputmode="decimal" name="amount_display" value="<?php echo esc_attr( $amount_value ); ?>" autocomplete="off" required>
			<input type="hidden" name="amount" value="<?php echo esc_attr( $amount_value ); ?>">
		</label>
	</p>
	<p>
		<label>Description<br><input type="text" name="description" value="<?php echo esc_attr( $description_value ); ?>"></label>
	</p>
	<p>
		<button class="primary-button" type="submit"><?php echo esc_html( $submit_label ); ?></button>
	</p>
</form>