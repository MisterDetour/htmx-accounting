<?php

class Htmxa_Transaction_Repository {
	private $wpdb;
	private $transactions_table;
	private $entities_table;
	private $categories_table;

	public function __construct( wpdb $wpdb ) {
		$this->wpdb = $wpdb;
		$this->transactions_table = $this->wpdb->prefix . 'htmxa_transactions';
		$this->entities_table = $this->wpdb->prefix . 'htmxa_entities';
		$this->categories_table = $this->wpdb->prefix . 'htmxa_categories';
	}

	public function get_transactions_by_year( $requested_year = false ) {
		$current_year = (int) current_time( 'Y' );
		$year = ( $requested_year >= 2000 && $requested_year <= ( $current_year + 1 ) ) ? (int) $requested_year : $current_year;
		$year_start = sprintf( '%04d-01-01 00:00:00', $year );
		$next_year_start = sprintf( '%04d-01-01 00:00:00', $year + 1 );

		$results = $this->wpdb->get_results(
			$this->wpdb->prepare(
				"SELECT t.*, e.name AS entity_name, c.name AS category_name
				FROM {$this->transactions_table} t
				LEFT JOIN {$this->entities_table} e ON t.entity_id = e.id
				LEFT JOIN {$this->categories_table} c ON t.category_id = c.id
				WHERE t.`date` >= %s AND t.`date` < %s 
				ORDER BY t.`date` DESC, t.id DESC
				LIMIT %d",
				$year_start,
				$next_year_start,
				1000
			)
		);

		return array(
			'results' => $results,
			'year'    => $year,
		);
	}

	public function get_transaction_years() {
		$rows = $this->wpdb->get_results(
			"SELECT DISTINCT YEAR(`date`) AS transaction_year
			FROM {$this->transactions_table}
			WHERE `date` IS NOT NULL
			ORDER BY transaction_year DESC"
		);

		$years = array();

		foreach ( $rows as $row ) {
			$year = (int) $row->transaction_year;
			$years[] = $year;
		}

		if ( empty( $years ) ) {
			$years[] = (int) current_time( 'Y' );
		}

		return $years;
	}

	public function get_entities() {
		return $this->wpdb->get_results( "SELECT id, name FROM {$this->entities_table} ORDER BY name ASC LIMIT 500" );
	}

	public function get_categories() {
		return $this->wpdb->get_results( "SELECT id, name FROM {$this->categories_table} ORDER BY name ASC LIMIT 500" );
	}

	public function get_totals( $requested_year = false ) {
		$current_year = (int) current_time( 'Y' );
		$year = ( $requested_year >= 2000 && $requested_year <= ( $current_year + 1 ) ) ? (int) $requested_year : $current_year;
		$year_start = sprintf( '%04d-01-01 00:00:00', $year );
		$next_year_start = sprintf( '%04d-01-01 00:00:00', $year + 1 );

		$results = $this->wpdb->get_results(
			$this->wpdb->prepare(
				"SELECT type, SUM(amount) AS total_amount
				FROM {$this->transactions_table}
				WHERE `date` >= %s AND `date` < %s
				GROUP BY type
				ORDER BY type ASC",
				$year_start,
				$next_year_start
			)
		);

		$totals = array(
			'income'  => 0,
			'expense' => 0,
			'tax'     => 0,
		);

		foreach ( $results as $row ) {
			$amount = ( int ) $row->total_amount;

			switch ( ( int ) $row->type ) {
				case 1:
					$totals[ 'income' ] = $amount;
					break;
				case 2:
					$totals[ 'expense' ] = $amount;
					break;
				case 3:
					$totals[ 'tax' ] = $amount;
					break;
			}
		}

		$totals[ 'profit' ] = $totals[ 'income' ] - $totals[ 'expense' ] ;

		return $totals;
	}

	public function get_expense_totals_by_entity( $requested_year = false ) {
		$current_year = (int) current_time( 'Y' );
		$year = ( $requested_year >= 2000 && $requested_year <= ( $current_year + 1 ) ) ? (int) $requested_year : $current_year;
		$year_start = sprintf( '%04d-01-01 00:00:00', $year );
		$next_year_start = sprintf( '%04d-01-01 00:00:00', $year + 1 );

		return $this->wpdb->get_results(
			$this->wpdb->prepare(
				"SELECT e.id, e.name, SUM(t.amount) AS total_amount
				FROM {$this->transactions_table} t
				INNER JOIN {$this->entities_table} e ON t.entity_id = e.id
				WHERE t.type = %d AND t.`date` >= %s AND t.`date` < %s
				GROUP BY e.id, e.name
				HAVING total_amount > 0
				ORDER BY total_amount DESC, e.name ASC",
				2,
				$year_start,
				$next_year_start
			)
		);
	}

	public function get_expense_totals_by_category( $requested_year = false ) {
		$current_year = (int) current_time( 'Y' );
		$year = ( $requested_year >= 2000 && $requested_year <= ( $current_year + 1 ) ) ? (int) $requested_year : $current_year;
		$year_start = sprintf( '%04d-01-01 00:00:00', $year );
		$next_year_start = sprintf( '%04d-01-01 00:00:00', $year + 1 );

		return $this->wpdb->get_results(
			$this->wpdb->prepare(
				"SELECT c.id, c.name, SUM(t.amount) AS total_amount
				FROM {$this->transactions_table} t
				INNER JOIN {$this->categories_table} c ON t.category_id = c.id
				WHERE t.type = %d AND t.`date` >= %s AND t.`date` < %s
				GROUP BY c.id, c.name
				HAVING total_amount > 0
				ORDER BY total_amount DESC, c.name ASC",
				2,
				$year_start,
				$next_year_start
			)
		);
	}

	public function get_income_totals_by_entity( $requested_year = false ) {
		$current_year = (int) current_time( 'Y' );
		$year = ( $requested_year >= 2000 && $requested_year <= ( $current_year + 1 ) ) ? (int) $requested_year : $current_year;
		$year_start = sprintf( '%04d-01-01 00:00:00', $year );
		$next_year_start = sprintf( '%04d-01-01 00:00:00', $year + 1 );

		return $this->wpdb->get_results(
			$this->wpdb->prepare(
				"SELECT e.id, e.name, SUM(t.amount) AS total_amount
				FROM {$this->transactions_table} t
				INNER JOIN {$this->entities_table} e ON t.entity_id = e.id
				WHERE t.type = %d AND t.`date` >= %s AND t.`date` < %s
				GROUP BY e.id, e.name
				HAVING total_amount > 0
				ORDER BY total_amount DESC, e.name ASC",
				1,
				$year_start,
				$next_year_start
			)
		);
	}

	public function get_income_totals_by_category( $requested_year = false ) {
		$current_year = (int) current_time( 'Y' );
		$year = ( $requested_year >= 2000 && $requested_year <= ( $current_year + 1 ) ) ? (int) $requested_year : $current_year;
		$year_start = sprintf( '%04d-01-01 00:00:00', $year );
		$next_year_start = sprintf( '%04d-01-01 00:00:00', $year + 1 );

		return $this->wpdb->get_results(
			$this->wpdb->prepare(
				"SELECT c.id, c.name, SUM(t.amount) AS total_amount
				FROM {$this->transactions_table} t
				INNER JOIN {$this->categories_table} c ON t.category_id = c.id
				WHERE t.type = %d AND t.`date` >= %s AND t.`date` < %s
				GROUP BY c.id, c.name
				HAVING total_amount > 0
				ORDER BY total_amount DESC, c.name ASC",
				1,
				$year_start,
				$next_year_start
			)
		);
	}

	public function get_transaction_by_id( $transaction_id ) {
		if ( $transaction_id < 1 ) {
			return null;
		}

		return $this->wpdb->get_row(
			$this->wpdb->prepare(
				"SELECT id, type, entity_id, category_id, amount, `date`, description
				FROM {$this->transactions_table}
				WHERE id = %d
				LIMIT 1",
				$transaction_id
			)
		);
	}

	public function create_transaction( $data ) {
		return $this->wpdb->insert(
			$this->transactions_table,
			array(
				'type'        => $data[ 'type' ],
				'date'        => $data[ 'date' ] . ' 00:00:00',
				'entity_id'   => $data[ 'entity_id' ],
				'category_id' => $data[ 'category_id' ],
				'amount'      => $data[ 'amount_cents'] ,
				'description' => $data[ 'description' ],
			),
			array( '%d', '%s', '%d', '%d', '%d', '%s' )
		);
	}

	public function update_transaction( $transaction_id, $data ) {
		if ( $transaction_id < 1 ) {
			return false;
		}

		return $this->wpdb->update(
			$this->transactions_table,
			array(
				'type'        => $data['type'],
				'date'        => $data['date'] . ' 00:00:00',
				'entity_id'   => $data['entity_id'],
				'category_id' => $data['category_id'],
				'amount'      => $data['amount_cents'],
				'description' => $data['description'],
			),
			array( 'id' => $transaction_id ),
			array( '%d', '%s', '%d', '%d', '%d', '%s' ),
			array( '%d' )
		);
	}

	public function delete_transaction( $transaction_id ) {
		return $this->wpdb->delete(
			$this->transactions_table,
			array( 'id' => $transaction_id ),
			array( '%d' )
		);
	}
}
