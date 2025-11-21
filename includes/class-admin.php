<?php
/**
 * Admin class for handling admin functionality
 *
 * @package Gravity_Forms_Popup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin class for Gravity Forms Popup
 */
class Gravity_Forms_Popup_Admin {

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
	 * Initialize admin hooks
	 */
	private function init_hooks() {
		// Add admin menu
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );

		// Enqueue admin styles and scripts
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );

		// Add metabox for post types
		add_action( 'add_meta_boxes', array( $this, 'add_metabox' ) );

		// Add admin bar menu
		add_action( 'admin_bar_menu', array( $this, 'add_admin_bar_menu' ), 999 );

		// Custom admin hooks
		do_action( 'gfpopup_admin_init' );
	}

	/**
	 * Add admin menu
	 */
	public function add_admin_menu() {
		$capability = apply_filters( 'gfpopup_menu_capability', 'manage_options' );

		add_menu_page(
			__( 'Gravity Forms Popup', 'gravity-forms-popup' ),
			__( 'GF Popup', 'gravity-forms-popup' ),
			$capability,
			'gfpopup-settings',
			array( $this, 'render_settings_page' ),
			'dashicons-popup',
			26
		);

		do_action( 'gfpopup_admin_menu' );
	}

	/**
	 * Render settings page
	 */
	public function render_settings_page() {
		if ( ! current_user_can( apply_filters( 'gfpopup_menu_capability', 'manage_options' ) ) ) {
			return;
		}

		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Gravity Forms Popup', 'gravity-forms-popup' ); ?></h1>

			<div class="gfpopup-settings-container">
				<p><?php esc_html_e( 'Use the button below to insert a Gravity Form in a popup.', 'gravity-forms-popup' ); ?></p>

				<button class="button button-primary" id="gfpopup-insert-form-btn">
					<?php esc_html_e( 'Insert Form Popup', 'gravity-forms-popup' ); ?>
				</button>

				<div id="gfpopup-forms-list" class="gfpopup-forms-list" style="margin-top: 20px;">
					<h2><?php esc_html_e( 'Available Forms', 'gravity-forms-popup' ); ?></h2>
					<?php $this->render_forms_list(); ?>
				</div>
			</div>
		</div>

		<?php
		do_action( 'gfpopup_settings_page_after' );
	}

	/**
	 * Render available forms list
	 */
	private function render_forms_list() {
		$forms = Gravity_Forms_Popup::get_forms();

		if ( empty( $forms ) ) {
			echo '<p>' . esc_html__( 'No forms found. Please create a form in Gravity Forms first.', 'gravity-forms-popup' ) . '</p>';
			return;
		}

		echo '<table class="wp-list-table widefat striped">';
		echo '<thead>';
		echo '<tr>';
		echo '<th>' . esc_html__( 'Form ID', 'gravity-forms-popup' ) . '</th>';
		echo '<th>' . esc_html__( 'Form Name', 'gravity-forms-popup' ) . '</th>';
		echo '<th>' . esc_html__( 'Action', 'gravity-forms-popup' ) . '</th>';
		echo '</tr>';
		echo '</thead>';
		echo '<tbody>';

		foreach ( $forms as $form_id => $form_title ) {
			echo '<tr>';
			echo '<td>' . esc_html( $form_id ) . '</td>';
			echo '<td>' . esc_html( $form_title ) . '</td>';
			echo '<td>';
			echo '<button class="button gfpopup-preview-form" data-form-id="' . esc_attr( $form_id ) . '">';
			echo esc_html__( 'Preview', 'gravity-forms-popup' );
			echo '</button>';
			echo '</td>';
			echo '</tr>';
		}

		echo '</tbody>';
		echo '</table>';

		do_action( 'gfpopup_forms_list_after' );
	}

	/**
	 * Enqueue admin assets
	 *
	 * @param string $hook_suffix The current admin page hook
	 */
	public function enqueue_admin_assets( $hook_suffix ) {
		// Check if the user can access the plugin
		$capability = apply_filters( 'gfpopup_capability', 'manage_options' );
		if ( ! current_user_can( $capability ) ) {
			return;
		}

		// Load on plugin pages, post/page editors, and pages with buttons by default
		$is_plugin_page = strpos( $hook_suffix, 'gfpopup' ) !== false;
		$is_post_editor = strpos( $hook_suffix, 'post' ) !== false;

		// Check if we should load on this page (allows filtering for custom pages)
		$should_load = apply_filters( 'gfpopup_enqueue_on_page', $is_plugin_page || $is_post_editor, $hook_suffix );

		if ( ! $should_load ) {
			return;
		}

		// Enqueue styles
		wp_enqueue_style(
			'gfpopup-admin-style',
			GFPOPUP_PLUGIN_URL . 'assets/css/admin.css',
			array(),
			GFPOPUP_VERSION
		);

		// Enqueue scripts
		wp_enqueue_script(
			'gfpopup-admin-script',
			GFPOPUP_PLUGIN_URL . 'assets/js/admin.js',
			array( 'jquery' ),
			GFPOPUP_VERSION,
			true
		);

		// Localize script with AJAX data
		wp_localize_script(
			'gfpopup-admin-script',
			'gfpopupData',
			array(
				'ajaxurl' => admin_url( 'admin-ajax.php' ),
				'nonce' => wp_create_nonce( 'gfpopup_nonce' ),
				'forms' => Gravity_Forms_Popup::get_forms(),
				'strings' => array(
					'insertForm' => __( 'Insert Form', 'gravity-forms-popup' ),
					'cancel' => __( 'Cancel', 'gravity-forms-popup' ),
					'previewForm' => __( 'Form Preview', 'gravity-forms-popup' ),
					'loading' => __( 'Loading...', 'gravity-forms-popup' ),
					'error' => __( 'Error loading form', 'gravity-forms-popup' ),
				),
			)
		);

		do_action( 'gfpopup_admin_enqueue_scripts', $hook_suffix );
	}

	/**
	 * Add metabox to post types
	 */
	public function add_metabox() {
		$post_types = apply_filters( 'gfpopup_metabox_post_types', array( 'post', 'page' ) );

		foreach ( $post_types as $post_type ) {
			add_meta_box(
				'gfpopup-form-metabox',
				__( 'Insert Gravity Form', 'gravity-forms-popup' ),
				array( $this, 'render_metabox' ),
				$post_type,
				'normal',
				'high'
			);
		}

		do_action( 'gfpopup_metaboxes_added' );
	}

	/**
	 * Render metabox
	 */
	public function render_metabox() {
		?>
		<p><?php esc_html_e( 'Click the button below to insert a form in your content.', 'gravity-forms-popup' ); ?></p>
		<button class="button button-primary gfpopup-insert-form-btn">
			<?php esc_html_e( 'Insert Form', 'gravity-forms-popup' ); ?>
		</button>
		<div id="gfpopup-shortcode-output"></div>
		<?php

		do_action( 'gfpopup_metabox_after' );
	}

	/**
	 * Add admin bar menu
	 *
	 * @param WP_Admin_Bar $admin_bar The WP_Admin_Bar instance
	 */
	public function add_admin_bar_menu( $admin_bar ) {
		$capability = apply_filters( 'gfpopup_admin_bar_capability', 'manage_options' );

		if ( ! current_user_can( $capability ) ) {
			return;
		}

		$show_in_admin_bar = apply_filters( 'gfpopup_show_in_admin_bar', true );

		if ( ! $show_in_admin_bar ) {
			return;
		}

		// Add main node
		$admin_bar->add_node(
			array(
				'id' => 'gfpopup-admin-bar',
				'title' => __( 'Insert Form', 'gravity-forms-popup' ),
				'href' => '#',
				'meta' => array(
					'class' => 'gfpopup-admin-bar-item',
					'onclick' => "GFPopup.openModal(); return false;",
				),
			)
		);

		// Get forms and add as submenu items
		$forms = Gravity_Forms_Popup::get_forms();

		if ( ! empty( $forms ) ) {
			$admin_bar->add_node(
				array(
					'id' => 'gfpopup-admin-bar-divider',
					'parent' => 'gfpopup-admin-bar',
					'title' => __( 'Forms', 'gravity-forms-popup' ),
					'meta' => array( 'class' => 'gfpopup-admin-bar-divider' ),
				)
			);

			foreach ( $forms as $form_id => $form_title ) {
				$admin_bar->add_node(
					array(
						'id' => 'gfpopup-admin-bar-form-' . intval( $form_id ),
						'parent' => 'gfpopup-admin-bar',
						'title' => esc_html( $form_title ),
						'href' => '#',
						'meta' => array(
							'onclick' => 'GFPopup.selectForm(' . intval( $form_id ) . '); GFPopup.openModal(); return false;',
						),
					)
				);
			}
		}

		$admin_bar->add_node(
			array(
				'id' => 'gfpopup-admin-bar-settings',
				'parent' => 'gfpopup-admin-bar',
				'title' => __( 'Settings', 'gravity-forms-popup' ),
				'href' => admin_url( 'admin.php?page=gfpopup-settings' ),
			)
		);

		do_action( 'gfpopup_admin_bar_menu', $admin_bar );
	}
}
