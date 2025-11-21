<?php
/**
 * Plugin Name: Gravity Forms Popup
 * Plugin URI: https://example.com/gravity-forms-popup
 * Description: Insert Gravity Forms with a click in a popup on the admin side
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://example.com
 * License: GPL2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Domain Path: /languages
 * Text Domain: gravity-forms-popup
 * Requires at least: 5.0
 * Requires PHP: 7.4
 * Requires Plugins: gravityforms
 *
 * @package Gravity_Forms_Popup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

// Define plugin constants
define( 'GFPOPUP_VERSION', '1.0.0' );
define( 'GFPOPUP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'GFPOPUP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'GFPOPUP_PLUGIN_FILE', __FILE__ );

// Auto-load classes
require_once GFPOPUP_PLUGIN_DIR . 'includes/class-gravity-forms-popup.php';
require_once GFPOPUP_PLUGIN_DIR . 'includes/class-admin.php';
require_once GFPOPUP_PLUGIN_DIR . 'includes/class-ajax-handler.php';
require_once GFPOPUP_PLUGIN_DIR . 'includes/class-helpers.php';
require_once GFPOPUP_PLUGIN_DIR . 'includes/class-shortcodes.php';

/**
 * Initialize the plugin
 */
function gravity_forms_popup_init() {
	// Check if Gravity Forms is installed
	if ( ! class_exists( 'GFForms' ) ) {
		add_action( 'admin_notices', 'gravity_forms_popup_missing_notice' );
		return;
	}

	// Initialize the main plugin class
	Gravity_Forms_Popup::get_instance();

	// Initialize the admin class
	Gravity_Forms_Popup_Admin::get_instance();

	// Initialize the AJAX handler
	Gravity_Forms_Popup_AJAX_Handler::get_instance();

	// Initialize shortcodes
	Gravity_Forms_Popup_Shortcodes::get_instance();
}
add_action( 'plugins_loaded', 'gravity_forms_popup_init' );

/**
 * Display notice if Gravity Forms is not installed
 */
function gravity_forms_popup_missing_notice() {
	?>
	<div class="notice notice-error is-dismissible">
		<p><?php esc_html_e( 'Gravity Forms Popup requires Gravity Forms to be installed and activated.', 'gravity-forms-popup' ); ?></p>
	</div>
	<?php
}

/**
 * Plugin activation hook
 */
function gravity_forms_popup_activate() {
	// Run any activation code here
	do_action( 'gfpopup_activate' );
}
register_activation_hook( GFPOPUP_PLUGIN_FILE, 'gravity_forms_popup_activate' );

/**
 * Plugin deactivation hook
 */
function gravity_forms_popup_deactivate() {
	// Run any deactivation code here
	do_action( 'gfpopup_deactivate' );
}
register_deactivation_hook( GFPOPUP_PLUGIN_FILE, 'gravity_forms_popup_deactivate' );
