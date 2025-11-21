<?php
/**
 * Helper functions and utilities
 *
 * @package Gravity_Forms_Popup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Helper class with utility functions
 */
class Gravity_Forms_Popup_Helpers {

	/**
	 * Display a button to load a specific form
	 *
	 * @param int    $form_id The form ID to load
	 * @param string $button_text The button text
	 * @param array  $button_args Additional button arguments (class, id, data attributes)
	 * @param bool   $echo Whether to echo or return
	 * @return string|void The button HTML
	 */
	public static function display_form_button( $form_id, $button_text = '', $button_args = array(), $echo = true ) {
		if ( ! $form_id ) {
			return;
		}

		$button_text = ! empty( $button_text ) ? $button_text : __( 'Insert Form', 'gravity-forms-popup' );

		$defaults = array(
			'class' => 'button button-primary gfpopup-load-form-btn',
			'id' => 'gfpopup-load-form-' . intval( $form_id ),
		);

		$button_args = wp_parse_args( $button_args, $defaults );

		// Build class string
		$class = isset( $button_args['class'] ) ? $button_args['class'] : $defaults['class'];
		$id = isset( $button_args['id'] ) ? $button_args['id'] : $defaults['id'];

		// Remove class and id from button_args to avoid duplication
		unset( $button_args['class'], $button_args['id'] );

		// Build data attributes
		$data_attrs = '';
		$data_attrs .= ' data-form-id="' . intval( $form_id ) . '"';

		foreach ( $button_args as $key => $value ) {
			if ( strpos( $key, 'data-' ) === 0 ) {
				$data_attrs .= ' ' . esc_attr( $key ) . '="' . esc_attr( $value ) . '"';
			}
		}

		$html = sprintf(
			'<button class="%s" id="%s"%s>%s</button>',
			esc_attr( $class ),
			esc_attr( $id ),
			$data_attrs,
			esc_html( $button_text )
		);

		/**
		 * Filter the form button HTML
		 *
		 * @param string $html The button HTML
		 * @param int    $form_id The form ID
		 * @param string $button_text The button text
		 */
		$html = apply_filters( 'gfpopup_button_html', $html, $form_id, $button_text );

		if ( $echo ) {
			echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		} else {
			return $html;
		}
	}

	/**
	 * Render a form directly (without modal)
	 *
	 * @param int $form_id The form ID to render
	 * @param bool $echo Whether to echo or return
	 * @return string|void The form HTML
	 */
	public static function render_form_direct( $form_id, $echo = true ) {
		if ( ! $form_id ) {
			return '';
		}

		$form_html = Gravity_Forms_Popup::render_form( $form_id );

		if ( $echo ) {
			echo $form_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		} else {
			return $form_html;
		}
	}

	/**
	 * Get form shortcode
	 *
	 * @param int $form_id The form ID
	 * @param array $args Additional shortcode arguments
	 * @return string The shortcode
	 */
	public static function get_form_shortcode( $form_id, $args = array() ) {
		if ( ! $form_id ) {
			return '';
		}

		$defaults = array(
			'id' => $form_id,
			'title' => 'false',
			'description' => 'false',
		);

		$args = wp_parse_args( $args, $defaults );

		// Build shortcode
		$shortcode = '[gravityform';

		foreach ( $args as $key => $value ) {
			$shortcode .= ' ' . esc_attr( $key ) . '="' . esc_attr( $value ) . '"';
		}

		$shortcode .= ']';

		/**
		 * Filter the shortcode
		 *
		 * @param string $shortcode The shortcode
		 * @param int    $form_id The form ID
		 * @param array  $args The shortcode arguments
		 */
		return apply_filters( 'gfpopup_helper_shortcode', $shortcode, $form_id, $args );
	}

	/**
	 * Get all forms with additional metadata
	 *
	 * @return array Array of forms with metadata
	 */
	public static function get_forms_with_metadata() {
		if ( ! class_exists( 'GFForms' ) ) {
			return array();
		}

		$forms = GFFormsModel::get_forms();
		$result = array();

		if ( ! empty( $forms ) ) {
			foreach ( $forms as $form ) {
				$result[ $form->id ] = array(
					'title' => $form->title,
					'id' => $form->id,
					'description' => isset( $form->description ) ? $form->description : '',
					'date_created' => $form->date_created,
				);
			}
		}

		/**
		 * Filter forms with metadata
		 *
		 * @param array $result Array of forms
		 */
		return apply_filters( 'gfpopup_forms_with_metadata', $result );
	}

	/**
	 * Check if a form exists
	 *
	 * @param int $form_id The form ID to check
	 * @return bool True if form exists
	 */
	public static function form_exists( $form_id ) {
		if ( ! class_exists( 'GFForms' ) ) {
			return false;
		}

		$form = GFFormsModel::get_form_meta( $form_id );
		return ! empty( $form );
	}

	/**
	 * Get form title by ID
	 *
	 * @param int $form_id The form ID
	 * @return string|null The form title
	 */
	public static function get_form_title( $form_id ) {
		if ( ! class_exists( 'GFForms' ) ) {
			return null;
		}

		$form = GFFormsModel::get_form_meta( $form_id );
		return isset( $form['title'] ) ? $form['title'] : null;
	}

	/**
	 * Get form field count
	 *
	 * @param int $form_id The form ID
	 * @return int Number of fields
	 */
	public static function get_form_field_count( $form_id ) {
		if ( ! class_exists( 'GFForms' ) ) {
			return 0;
		}

		$form = GFFormsModel::get_form_meta( $form_id );
		return isset( $form['fields'] ) ? count( $form['fields'] ) : 0;
	}
}

/**
 * Global helper function: Display a form button
 *
 * @param int    $form_id The form ID
 * @param string $button_text The button text
 * @param array  $button_args Additional button arguments
 * @param bool   $echo Whether to echo or return
 * @return string|void The button HTML
 */
function gfpopup_button( $form_id, $button_text = '', $button_args = array(), $echo = true ) {
	return Gravity_Forms_Popup_Helpers::display_form_button( $form_id, $button_text, $button_args, $echo );
}

/**
 * Global helper function: Render a form directly
 *
 * @param int  $form_id The form ID
 * @param bool $echo Whether to echo or return
 * @return string|void The form HTML
 */
function gfpopup_render_form( $form_id, $echo = true ) {
	return Gravity_Forms_Popup_Helpers::render_form_direct( $form_id, $echo );
}

/**
 * Global helper function: Get form shortcode
 *
 * @param int   $form_id The form ID
 * @param array $args Additional shortcode arguments
 * @return string The shortcode
 */
function gfpopup_get_shortcode( $form_id, $args = array() ) {
	return Gravity_Forms_Popup_Helpers::get_form_shortcode( $form_id, $args );
}

/**
 * Global helper function: Check if form exists
 *
 * @param int $form_id The form ID
 * @return bool True if form exists
 */
function gfpopup_form_exists( $form_id ) {
	return Gravity_Forms_Popup_Helpers::form_exists( $form_id );
}

/**
 * Global helper function: Get form title
 *
 * @param int $form_id The form ID
 * @return string|null The form title
 */
function gfpopup_get_form_title( $form_id ) {
	return Gravity_Forms_Popup_Helpers::get_form_title( $form_id );
}

/**
 * Global helper function: Get form field count
 *
 * @param int $form_id The form ID
 * @return int Number of fields
 */
function gfpopup_get_field_count( $form_id ) {
	return Gravity_Forms_Popup_Helpers::get_form_field_count( $form_id );
}

/**
 * Global helper function: Get forms with metadata
 *
 * @return array Array of forms with metadata
 */
function gfpopup_get_forms_with_metadata() {
	return Gravity_Forms_Popup_Helpers::get_forms_with_metadata();
}
