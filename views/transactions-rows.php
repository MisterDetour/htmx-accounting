<?php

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
			<td><span class="type-tag type-<?php echo esc_attr( strtolower( $this->transaction_type( $row->type ) ) ); ?>"><?php echo esc_html( $this->transaction_type( $row->type ) ); ?></span></td>
			<td><?php echo esc_html( '$' . number_format_i18n( ((int) $row->amount) / 100, 2 ) ); ?></td>
			<td><?php echo esc_html( $row->description ); ?></td>
			<td>
				<div class="row-actions">
					<button class="inline-edit-button" type="button" hx-get="/wp-json/htmxa/v1/transaction/form/?id=<?php echo esc_attr( $row->id ); ?>" hx-target="#transaction-form" hx-swap="innerHTML">Edit</button>
					<button class="inline-delete-button" type="button" hx-delete="/wp-json/htmxa/v1/transaction/<?php echo esc_attr( $row->id ); ?>/" hx-confirm="Delete this transaction?" hx-target="closest tr" hx-swap="outerHTML">Delete</button>
				</div>
			</td>
		</tr>
	<?php endforeach;
endif;
