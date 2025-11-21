<?php
/**
 * Shortcode handler for displaying forms and buttons
 *
 * @package Gravity_Forms_Popup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shortcode handler class
 */
class Gravity_Forms_Popup_Shortcodes {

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
	 * Initialize shortcode hooks
	 */
	private function init_hooks() {
		// Register shortcodes
		add_shortcode( 'gfpopup_button', array( $this, 'shortcode_button' ) );
		add_shortcode( 'gfpopup_form', array( $this, 'shortcode_form' ) );

		do_action( 'gfpopup_shortcodes_init' );
	}

	/**
	 * Shortcode: [gfpopup_button id="1" text="Load Form"]
	 *
	 * @param array $atts Shortcode attributes
	 * @return string Button HTML
	 */
	public function shortcode_button( $atts ) {
		// Parse attributes
		$atts = shortcode_atts(
			array(
				'id' => '',
				'text' => __( 'Load Form', 'gravity-forms-popup' ),
				'class' => 'button button-primary',
				'style' => '',
			),
			$atts,
			'gfpopup_button'
		);

		$form_id = intval( $atts['id'] );

		if ( ! $form_id || ! Gravity_Forms_Popup_Helpers::form_exists( $form_id ) ) {
			return '';
		}

		$button_args = array(
			'class' => esc_attr( $atts['class'] ),
		);

		if ( ! empty( $atts['style'] ) ) {
			$button_args['style'] = esc_attr( $atts['style'] );
		}

		return Gravity_Forms_Popup_Helpers::display_form_button( $form_id, $atts['text'], $button_args, false );
	}

	/**
	 * Shortcode: [gfpopup_form id="1" title="false" description="false"]
	 *
	 * @param array $atts Shortcode attributes
	 * @return string Form HTML
	 */
	public function shortcode_form( $atts ) {
		// Parse attributes
		$atts = shortcode_atts(
			array(
				'id' => '',
				'title' => 'false',
				'description' => 'false',
			),
			$atts,
			'gfpopup_form'
		);

		$form_id = intval( $atts['id'] );

		if ( ! $form_id || ! Gravity_Forms_Popup_Helpers::form_exists( $form_id ) ) {
			return '';
		}

		// Get the form
		if ( ! class_exists( 'GFForms' ) ) {
			return '';
		}

		// Build and execute gravity_form shortcode
		$gf_shortcode = '[gravityform';
		$gf_shortcode .= ' id="' . intval( $form_id ) . '"';
		$gf_shortcode .= ' title="' . esc_attr( $atts['title'] ) . '"';
		$gf_shortcode .= ' description="' . esc_attr( $atts['description'] ) . '"';
		$gf_shortcode .= ']';

		return do_shortcode( $gf_shortcode );
	}
}
