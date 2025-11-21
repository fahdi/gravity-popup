# Gravity Forms Popup Plugin

A powerful WordPress plugin that allows you to insert Gravity Forms into your content with a single click using an intuitive popup interface in the admin area.

## Features

- **Easy Form Insertion**: Insert Gravity Forms with a single click from an intuitive popup modal
- **Form Preview**: Preview forms before inserting them into your content
- **Multiple Editor Support**: Works with the Block Editor (Gutenberg), Classic Editor, and standard textareas
- **Admin Settings Page**: Dedicated settings page to manage and preview all available forms
- **Post Type Support**: Add form insertion functionality to any post type (posts, pages, custom post types)
- **Admin Bar Integration**: Quick access button in the WordPress admin bar to insert forms from anywhere
- **Helper Functions**: Global PHP functions to display buttons and forms anywhere in WordPress
- **Shortcodes**: Use `[gfpopup_button]` and `[gfpopup_form]` shortcodes
- **Extensible Hooks**: Comprehensive WordPress hooks (20+) for customization and extension
- **Security**: Built-in nonce verification and capability checks
- **Responsive Design**: Mobile-friendly popup interface
- **Performance**: Lightweight implementation with minimal dependencies

## Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher
- Gravity Forms plugin (installed and activated)

## Installation

1. Upload the `gravity-forms-popup` folder to your `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Navigate to **GF Popup** in the admin menu to access the settings page

## Usage

### From the Settings Page

1. Go to **GF Popup** in the admin menu
2. Click the **"Insert Form Popup"** button
3. Select a form from the list
4. Preview the form (optional)
5. Click **"Insert Form"** to generate the shortcode

### From Post/Page Editor

1. When editing a post or page, find the **"Insert Gravity Form"** metabox
2. Click **"Insert Form"** button
3. Select and insert your desired form
4. The form shortcode will be automatically inserted into the editor

### Block Editor (Gutenberg)

The plugin automatically creates a shortcode block in the Block Editor and inserts your form.

### Classic Editor

The plugin uses the TinyMCE editor API to insert the form shortcode directly into the content.

## Quick Start: Helper Functions

Display a button that opens a form popup anywhere:

```php
<?php gfpopup_button(1, 'Click to Apply'); ?>
```

Render a form directly without the popup:

```php
<?php gfpopup_render_form(1); ?>
```

Use shortcodes in your content:

```
[gfpopup_button id="1" text="Contact Us"]
[gfpopup_form id="2" title="true"]
```

See [USAGE_GUIDE.md](USAGE_GUIDE.md) for comprehensive examples and use cases.

## Available Hooks

The plugin provides comprehensive hooks for developers to extend functionality. See [HOOKS.md](HOOKS.md) for a complete reference of all available hooks (20+).

### Common Hook Examples

**Filter available forms:**
```php
add_filter( 'gfpopup_forms', function( $forms ) {
    // Only show certain forms
    return array_filter( $forms, function( $title ) {
        return strpos( $title, 'Active' ) !== false;
    });
});
```

**Modify the form shortcode:**
```php
add_filter( 'gfpopup_form_shortcode', function( $shortcode, $form_id ) {
    // Add custom attributes
    return str_replace(
        'description="false"',
        'description="true" title="true"',
        $shortcode
    );
}, 10, 2);
```

**Add custom post types:**
```php
add_filter( 'gfpopup_metabox_post_types', function( $post_types ) {
    $post_types[] = 'my_custom_type';
    return $post_types;
});
```

**Listen to form insertion:**
```javascript
$(document).on('gfpopup_form_inserted', function(event, data) {
    console.log('Form inserted:', data.shortcode);
});
```

## Plugin Structure

```
gravity-forms-popup/
├── gravity-forms-popup.php          # Main plugin file
├── README.md                         # This file
├── USAGE_GUIDE.md                    # Comprehensive usage examples
├── HOOKS.md                          # Complete hooks documentation
├── .gitignore                        # Git ignore file
├── includes/
│   ├── class-gravity-forms-popup.php # Main plugin class
│   ├── class-admin.php              # Admin functionality & admin bar
│   ├── class-ajax-handler.php       # AJAX handler class
│   ├── class-helpers.php            # Helper functions
│   └── class-shortcodes.php         # Shortcode handlers
└── assets/
    ├── css/
    │   └── admin.css                # Admin styles (popup, buttons)
    └── js/
        └── admin.js                 # Admin JavaScript (modal, events)
```

## Architecture Overview

### Main Plugin Class (`Gravity_Forms_Popup`)
- Handles plugin initialization
- Provides utility methods for form management
- Fires core hooks for extensibility

### Admin Class (`Gravity_Forms_Popup_Admin`)
- Creates admin menu and settings page
- Adds metaboxes to post types
- Enqueues styles and scripts
- Registers admin hooks

### AJAX Handler Class (`Gravity_Forms_Popup_AJAX_Handler`)
- Handles AJAX requests for form operations
- Manages form preview and insertion logic
- Provides security with nonce verification

### JavaScript (`admin.js`)
- Creates and manages the popup modal
- Handles form selection and preview
- Inserts forms into various editors
- Triggers custom JavaScript hooks

## Security

- **Nonce Verification**: All AJAX requests require a valid nonce token
- **Capability Checks**: Operations are restricted to users with appropriate capabilities (default: manage_options)
- **Sanitization**: All user inputs are properly sanitized
- **Escaping**: All output is properly escaped

## Customization

### Changing Required Capability

```php
add_filter( 'gfpopup_capability', function() {
    return 'edit_posts'; // Allow any user who can edit posts
});
```

### Adding Custom Post Types

```php
add_filter( 'gfpopup_metabox_post_types', function( $post_types ) {
    return array_merge( $post_types, ['portfolio', 'testimonial', 'service'] );
});
```

### Custom Form Rendering

```php
add_filter( 'gfpopup_render_form', function( $output, $form_id ) {
    // Wrap form in custom HTML
    return '<div class="custom-form-wrapper">' . $output . '</div>';
}, 10, 2);
```

## JavaScript API

Access the plugin programmatically via the global `GFPopup` object:

```javascript
// Open the form selection modal
GFPopup.openModal();

// Close the modal
GFPopup.closeModal();

// Select a specific form
GFPopup.selectForm(1); // Form ID 1

// Preview a form
GFPopup.previewForm(1); // Form ID 1

// Insert a form
GFPopup.insertForm();
```

## Hooks Reference

### Action Hooks
- `gfpopup_activate` - Plugin activation
- `gfpopup_deactivate` - Plugin deactivation
- `gfpopup_init` - Plugin initialization
- `gfpopup_admin_init` - Admin initialization
- `gfpopup_admin_menu` - After admin menu is added
- `gfpopup_admin_enqueue_scripts` - Enqueue admin assets
- `gfpopup_metaboxes_added` - After metaboxes are added

### Filter Hooks
- `gfpopup_forms` - Filter available forms
- `gfpopup_form` - Filter a specific form
- `gfpopup_render_form` - Filter rendered form HTML
- `gfpopup_form_shortcode` - Filter form shortcode
- `gfpopup_capability` - Required capability for operations
- `gfpopup_metabox_post_types` - Post types for metabox

### JavaScript Hooks
- `gfpopup_ready` - Plugin ready
- `gfpopup_modal_opened` - Modal opened
- `gfpopup_modal_closed` - Modal closed
- `gfpopup_form_selected` - Form selected
- `gfpopup_form_inserted` - Form inserted
- And more... See [HOOKS.md](HOOKS.md) for complete list

## Troubleshooting

**First**, verify these basics:
- Is the **Gravity Forms Popup** plugin activated?
- Is the **Gravity Forms** plugin installed and activated?
- Do you have at least one **form created** in Gravity Forms?
- Are you logged in as an **Admin** user?

**Looking for the buttons/popup?**
- **Admin bar** (top of page) - Should show "Insert Form" button
- **GF Popup settings** - Left sidebar menu
- **Post/Page editor** - Right side metabox
- **Dashboard widget** - When using helper functions

**Common issues:**
- No menu in sidebar → Check plugin activation
- No metabox → Click "Screen Options" top-right, enable "Insert Gravity Form"
- No forms showing → Create a form in Gravity Forms first
- JavaScript errors → Check browser console (F12)

For comprehensive troubleshooting, see [TROUBLESHOOTING.md](TROUBLESHOOTING.md).

### Quick Diagnostic

Add this to your theme's `functions.php` temporarily:
```php
// Verify plugin is loaded
if (class_exists('Gravity_Forms_Popup')) {
    echo 'GFPopup Plugin: OK';
} else {
    echo 'GFPopup Plugin: NOT LOADED';
}

// Check Gravity Forms
if (class_exists('GFForms')) {
    echo ' | Gravity Forms: OK';
} else {
    echo ' | Gravity Forms: NOT INSTALLED';
}

// Check forms
if (function_exists('gfpopup_get_forms_with_metadata')) {
    $forms = gfpopup_get_forms_with_metadata();
    echo ' | Forms: ' . count($forms);
} else {
    echo ' | Helper functions: NOT LOADED';
}
```

Or use the built-in diagnostic file:
1. Add to `functions.php`: `require_once( WP_CONTENT_DIR . '/plugins/gravity-forms-popup/diagnostic.php' );`
2. Go to admin dashboard
3. Look for "GFPopup Diagnostics" notice

## Support & Documentation

- **Comprehensive Troubleshooting Guide:** [TROUBLESHOOTING.md](TROUBLESHOOTING.md)
- **Detailed Hooks Reference:** [HOOKS.md](HOOKS.md)
- **Usage Examples:** [USAGE_GUIDE.md](USAGE_GUIDE.md)
- **Gravity Forms Docs:** https://docs.gravityforms.com/

## License

This plugin is licensed under the GPL2 license. See the License header in the main plugin file for details.

## Credits

Created for easy Gravity Form integration into WordPress admin workflows.

## Changelog

### Version 1.0.0
- Initial release
- Form insertion popup functionality
- Admin settings page
- Form preview capability
- Multiple editor support
- Comprehensive hooks system
