<?php

class Htmxa_Transaction_Renderer {
	private $views_path;

	public function __construct( $views_path = null ) {
		$this->views_path = $views_path ? rtrim( $views_path, '/' ) : get_stylesheet_directory() . '/views';
	}

	public function render_transactions_rows( $results, $year ) {
		return $this->render_view(
			'transactions-rows.php',
			array(
				'results' => $results,
				'year'    => $year,
			)
		);
	}

	public function render_transaction_form( $entities, $categories, $transaction = null ) {
		return $this->render_view(
			'transaction-form.php',
			array(
				'entities'   => $entities,
				'categories' => $categories,
				'transaction'=> $transaction,
			)
		);
	}

	private function render_view( $template_name, $variables ) {
		$template_path = $this->views_path . '/' . $template_name;

		if ( ! file_exists( $template_path ) ) {
			return '<p>Template not found.</p>';
		}

		extract( $variables, EXTR_SKIP );

		ob_start();
		require $template_path;

		return ob_get_clean();
	}

	public function transaction_type( $type ) {
		if ( 1 === (int) $type ) {
			return 'Income';
		}

		if ( 2 === (int) $type ) {
			return 'Expense';
		}

		if ( 3 === (int) $type ) {
			return 'Tax';
		}

		return 'Unknown';
	}
}
