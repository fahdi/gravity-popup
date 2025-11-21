<?php
/**
 * AJAX handler class for form operations
 *
 * @package Gravity_Forms_Popup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * AJAX Handler class for Gravity Forms Popup
 */
class Gravity_Forms_Popup_AJAX_Handler {

	/**
	 * Instance of this class
	 *
	 * @var object
	 */
	protected static $instance = null;

	/**
	 * Initialize the singleton instance
	 *
	 * @return object Instance of this class
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor
	 */
	public function __construct() {
		$this->init_hooks();
	}

	/**
	 * Initialize AJAX hooks
	 */
	private function init_hooks() {
		// Get forms list via AJAX
		add_action( 'wp_ajax_gfpopup_get_forms', array( $this, 'get_forms' ) );

		// Get a specific form via AJAX
		add_action( 'wp_ajax_gfpopup_get_form', array( $this, 'get_form' ) );

		// Insert form shortcode
		add_action( 'wp_ajax_gfpopup_insert_form', array( $this, 'insert_form' ) );

		// Preview form
		add_action( 'wp_ajax_gfpopup_preview_form', array( $this, 'preview_form' ) );

		do_action( 'gfpopup_ajax_init' );
	}

	/**
	 * Get all forms via AJAX
	 */
	public function get_forms() {
		check_ajax_referer( 'gfpopup_nonce', 'nonce' );

		if ( ! current_user_can( apply_filters( 'gfpopup_capability', 'manage_options' ) ) ) {
			wp_send_json_error( __( 'Insufficient permissions', 'gravity-forms-popup' ) );
		}

		$forms = Gravity_Forms_Popup::get_forms();

		/**
		 * Filter forms before sending via AJAX
		 *
		 * @param array $forms The forms array
		 */
		$forms = apply_filters( 'gfpopup_ajax_get_forms', $forms );

		wp_send_json_success( $forms );
	}

	/**
	 * Get a specific form via AJAX
	 */
	public function get_form() {
		check_ajax_referer( 'gfpopup_nonce', 'nonce' );

		if ( ! current_user_can( apply_filters( 'gfpopup_capability', 'manage_options' ) ) ) {
			wp_send_json_error( __( 'Insufficient permissions', 'gravity-forms-popup' ) );
		}

		// Sanitize the form ID
		$form_id = isset( $_POST['form_id'] ) ? intval( $_POST['form_id'] ) : 0;

		if ( ! $form_id ) {
			wp_send_json_error( __( 'Invalid form ID', 'gravity-forms-popup' ) );
		}

		$form = Gravity_Forms_Popup::get_form( $form_id );

		if ( ! $form ) {
			wp_send_json_error( __( 'Form not found', 'gravity-forms-popup' ) );
		}

		/**
		 * Filter the form data before sending
		 *
		 * @param object $form The form object
		 * @param int    $form_id The form ID
		 */
		$form = apply_filters( 'gfpopup_ajax_get_form', $form, $form_id );

		wp_send_json_success( $form );
	}

	/**
	 * Insert form shortcode
	 */
	public function insert_form() {
		check_ajax_referer( 'gfpopup_nonce', 'nonce' );

		if ( ! current_user_can( apply_filters( 'gfpopup_capability', 'manage_options' ) ) ) {
			wp_send_json_error( __( 'Insufficient permissions', 'gravity-forms-popup' ) );
		}

		// Sanitize the form ID
		$form_id = isset( $_POST['form_id'] ) ? intval( $_POST['form_id'] ) : 0;

		if ( ! $form_id ) {
			wp_send_json_error( __( 'Invalid form ID', 'gravity-forms-popup' ) );
		}

		// Create the shortcode
		$shortcode = '[gravityform id="' . intval( $form_id ) . '" title="false" description="false"]';

		/**
		 * Filter the shortcode before returning
		 *
		 * @param string $shortcode The form shortcode
		 * @param int    $form_id The form ID
		 */
		$shortcode = apply_filters( 'gfpopup_form_shortcode', $shortcode, $form_id );

		wp_send_json_success(
			array(
				'shortcode' => $shortcode,
				'form_id' => $form_id,
			)
		);
	}

	/**
	 * Preview form
	 */
	public function preview_form() {
		check_ajax_referer( 'gfpopup_nonce', 'nonce' );

		if ( ! current_user_can( apply_filters( 'gfpopup_capability', 'manage_options' ) ) ) {
			wp_send_json_error( __( 'Insufficient permissions', 'gravity-forms-popup' ) );
		}

		// Sanitize the form ID
		$form_id = isset( $_POST['form_id'] ) ? intval( $_POST['form_id'] ) : 0;

		if ( ! $form_id ) {
			wp_send_json_error( __( 'Invalid form ID', 'gravity-forms-popup' ) );
		}

		// Get the form HTML
		$form_html = Gravity_Forms_Popup::render_form( $form_id );

		if ( ! $form_html ) {
			wp_send_json_error( __( 'Could not render form', 'gravity-forms-popup' ) );
		}

		/**
		 * Filter the form HTML before returning
		 *
		 * @param string $form_html The form HTML
		 * @param int    $form_id The form ID
		 */
		$form_html = apply_filters( 'gfpopup_preview_form_html', $form_html, $form_id );

		wp_send_json_success(
			array(
				'html' => $form_html,
				'form_id' => $form_id,
			)
		);
	}
}
