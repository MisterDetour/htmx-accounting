<?php

class Htmxa_Transaction_Routes {
	private $repository;
	private $renderer;

	public function __construct( Htmxa_Transaction_Repository $repository, Htmxa_Transaction_Renderer $renderer ) {
		$this->repository = $repository;
		$this->renderer = $renderer;
	}

	public function register_routes() {
		register_rest_route( 'htmxa/v1', '/transactions/', array(
			'methods'             => 'GET',
			'callback'            => array( $this, 'transactions_callback' ),
			'permission_callback' => array( $this, 'authentication_callback' ),
		) );

		register_rest_route( 'htmxa/v1', '/summaries/', array(
			'methods'             => 'GET',
			'callback'            => array( $this, 'summaries_callback' ),
			'permission_callback' => array( $this, 'authentication_callback' ),
		) );

		register_rest_route( 'htmxa/v1', '/metrics/', array(
			'methods'             => 'GET',
			'callback'            => array( $this, 'metrics_callback' ),
			'permission_callback' => array( $this, 'authentication_callback' ),
		) );

		register_rest_route( 'htmxa/v1', '/transaction/', array(
			'methods'             => 'POST',
			'callback'            => array( $this, 'create_transaction_callback' ),
			'permission_callback' => array( $this, 'authentication_callback' ),
		) );

		register_rest_route( 'htmxa/v1', '/transaction/form/', array(
			'methods'             => 'GET',
			'callback'            => array( $this, 'transaction_form_callback' ),
			'permission_callback' => array( $this, 'authentication_callback' ),
		) );

		register_rest_route( 'htmxa/v1', '/transaction/(?P<id>\d+)/', array(
			'methods'             => 'DELETE',
			'callback'            => array( $this, 'delete_transaction_callback' ),
			'permission_callback' => array( $this, 'authentication_callback' ),
		) );
	}

	public function authentication_callback() {
		if ( is_user_logged_in() ) {
			return true;
		}

		// In some setups, REST cookie auth can clear current user when nonce checks fail.
		// Fall back to validating the front-end logged-in cookie directly.
		$user_id = wp_validate_auth_cookie( '', 'logged_in' );
		if ( $user_id ) {
			wp_set_current_user( (int) $user_id );
			return true;
		}

		return new WP_Error(
			'rest_forbidden',
			__( 'You must be logged in to access this resource.' ),
			array( 'status' => rest_authorization_required_code() )
		);
	}

	public function serve_html_response( $served, $result, $request, $server ) {
		$route = untrailingslashit( $request->get_route() );

		if ( 0 !== strpos( $route, '/htmxa/v1/transaction' ) && 0 !== strpos( $route, '/htmxa/v1/transactions' ) && 0 !== strpos( $route, '/htmxa/v1/summaries' ) && 0 !== strpos( $route, '/htmxa/v1/metrics' ) ) {
			return $served;
		}

		$response = rest_ensure_response( $result );
		$data = $response->get_data();

		if ( ! is_string( $data ) ) {
			return $served;
		}

		header( 'Content-Type: text/html; charset=' . get_option( 'blog_charset' ) );
		echo $data;

		return true;
	}

	public function transactions_callback( WP_REST_Request $request ) {
		$requested_year = absint( $request->get_param( 'year' ) );

		return new WP_REST_Response( $this->render_transactions_html( $requested_year ), 200 );
	}

	public function summaries_callback( WP_REST_Request $request ) {
		$requested_year = absint( $request->get_param( 'year' ) );

		return new WP_REST_Response( $this->render_summaries_html( $requested_year ), 200 );
	}

	public function metrics_callback( WP_REST_Request $request ) {
		$requested_year = absint( $request->get_param( 'year' ) );

		return new WP_REST_Response( $this->render_metrics_html( $requested_year ), 200 );
	}

	public function transaction_form_callback() {
		if ( ! empty( $_GET['close'] ) ) {
			return new WP_REST_Response( '', 200 );
		}

		$entities = $this->repository->get_entities();
		$categories = $this->repository->get_categories();
		$transaction_id = absint( isset( $_GET['id'] ) ? wp_unslash( $_GET['id'] ) : 0 );
		$transaction = null;

		if ( $transaction_id > 0 ) {
			$transaction = $this->repository->get_transaction_by_id( $transaction_id );

			if ( ! $transaction ) {
				return new WP_REST_Response( '<p>Transaction not found.</p>', 404 );
			}
		}

		return new WP_REST_Response( $this->renderer->render_transaction_form( $entities, $categories, $transaction ), 200 );
	}

	public function create_transaction_callback( WP_REST_Request $request ) {
		$transaction_id = absint( $request->get_param( 'transaction_id' ) );
		$data = $this->build_transaction_payload( $request );

		if ( ! $this->is_valid_transaction_payload( $data ) ) {
			return new WP_REST_Response( '<p>Could not save transaction. Please check all fields.</p>', 400 );
		}

		if ( $transaction_id > 0 ) {
			$updated = $this->repository->update_transaction( $transaction_id, $data );

			if ( false === $updated ) {
				return new WP_REST_Response( '<p>Database error while updating transaction.</p>', 500 );
			}

			if ( 0 === $updated ) {
				return new WP_REST_Response( '<p>Transaction not found.</p>', 404 );
			}

			$response = new WP_REST_Response( '<p>Transaction updated.</p>', 200 );
			$response->header( 'HX-Trigger', '{"refresh-transactions":{"target":"body"}}' );

			return $response;
		}

		$inserted = $this->repository->create_transaction( $data );

		if ( false === $inserted ) {
			return new WP_REST_Response( '<p>Database error while saving transaction.</p>', 500 );
		}

		$response = new WP_REST_Response( '<p>Transaction saved.</p>', 201 );
		$response->header( 'HX-Trigger', '{"refresh-transactions":{"target":"body"}}' );

		return $response;
	}

	public function delete_transaction_callback( WP_REST_Request $request ) {
		$transaction_id = absint( $request->get_param( 'id' ) );

		if ( $transaction_id < 1 ) {
			return new WP_REST_Response( '<p>Invalid transaction ID.</p>', 400 );
		}

		$deleted = $this->repository->delete_transaction( $transaction_id );

		if ( false === $deleted ) {
			return new WP_REST_Response( '<p>Database error while deleting transaction.</p>', 500 );
		}

		if ( 0 === $deleted ) {
			return new WP_REST_Response( '<p>Transaction not found.</p>', 404 );
		}

		$response = new WP_REST_Response( '', 200 );
		$response->header( 'HX-Trigger', '{"refresh-transactions":{"target":"body"}}' );

		return $response;
	}

	public function render_transactions_html( $requested_year = false ) {
		$transaction_data = $this->repository->get_transactions_by_year( $requested_year );

		return $this->renderer->render_transactions_rows( $transaction_data['results'], $transaction_data['year'] );
	}

	public function render_summaries_html( $requested_year = false ) {
		$transaction_data = $this->repository->get_transactions_by_year( $requested_year );
		$year = $transaction_data['year'];

		return $this->renderer->render_sidebar_summaries(
			$year,
			$this->repository->get_income_totals_by_entity( $year ),
			$this->repository->get_income_totals_by_category( $year ),
			$this->repository->get_expense_totals_by_entity( $year ),
			$this->repository->get_expense_totals_by_category( $year )
		);
	}

	public function render_metrics_html( $requested_year = false ) {
		$transaction_data = $this->repository->get_transactions_by_year( $requested_year );
		$year = $transaction_data['year'];

		return $this->renderer->render_metrics( $this->repository->get_totals( $year ) );
	}

	private function build_transaction_payload( WP_REST_Request $request ) {
		$raw_amount = (string) $request->get_param( 'amount' );

		return array(
			'type'         => absint( $request->get_param( 'type' ) ),
			'entity_id'    => absint( $request->get_param( 'entity_id' ) ),
			'category_id'  => absint( $request->get_param( 'category_id' ) ),
			'amount_cents' => (int) round( (float) $raw_amount * 100 ),
			'date'         => sanitize_text_field( (string) $request->get_param( 'date' ) ),
			'description'  => sanitize_text_field( (string) $request->get_param( 'description' ) ),
		);
	}

	private function is_valid_transaction_payload( $data ) {
		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $data['date'] ) ) {
			return false;
		}

		if ( ! in_array( $data['type'], array( 1, 2, 3 ), true ) ) {
			return false;
		}

		if ( $data['entity_id'] < 1 || $data['category_id'] < 1 ) {
			return false;
		}

		if ( $data['amount_cents'] < 0 ) {
			return false;
		}

		return true;
	}
}
