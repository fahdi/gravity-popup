<?php
/**
 * Main plugin class
 *
 * @package Gravity_Forms_Popup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main plugin class for Gravity Forms Popup
 */
class Gravity_Forms_Popup {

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
	 * Initialize all hooks
	 */
	private function init_hooks() {
		// Custom hooks for extensibility
		do_action( 'gfpopup_init' );

		// Load text domain
		add_action( 'init', array( $this, 'load_textdomain' ) );
	}

	/**
	 * Load plugin text domain
	 */
	public function load_textdomain() {
		load_plugin_textdomain(
			'gravity-forms-popup',
			false,
			dirname( GFPOPUP_PLUGIN_FILE ) . '/languages'
		);

		do_action( 'gfpopup_textdomain_loaded' );
	}

	/**
	 * Get all available Gravity Forms
	 *
	 * @return array Array of forms
	 */
	public static function get_forms() {
		if ( ! class_exists( 'GFForms' ) ) {
			return array();
		}

		$forms = GFFormsModel::get_forms();
		$result = array();

		if ( ! empty( $forms ) ) {
			foreach ( $forms as $form ) {
				$result[ $form->id ] = $form->title;
			}
		}

		/**
		 * Filter the list of available forms
		 *
		 * @param array $result Array of form IDs and titles
		 */
		return apply_filters( 'gfpopup_forms', $result );
	}

	/**
	 * Get a specific form by ID
	 *
	 * @param int $form_id The form ID
	 * @return object The form object
	 */
	public static function get_form( $form_id ) {
		if ( ! class_exists( 'GFForms' ) ) {
			return null;
		}

		$form = GFFormsModel::get_form_meta( $form_id );

		/**
		 * Filter a specific form
		 *
		 * @param object $form The form object
		 * @param int    $form_id The form ID
		 */
		return apply_filters( 'gfpopup_form', $form, $form_id );
	}

	/**
	 * Render a form shortcode
	 *
	 * @param int $form_id The form ID
	 * @return string The form HTML
	 */
	public static function render_form( $form_id ) {
		if ( ! class_exists( 'GFForms' ) ) {
			return '';
		}

		ob_start();
		gravity_form( $form_id, false, false, false, null, true );
		$output = ob_get_clean();

		/**
		 * Filter the rendered form output
		 *
		 * @param string $output The form HTML
		 * @param int    $form_id The form ID
		 */
		return apply_filters( 'gfpopup_render_form', $output, $form_id );
	}
}
