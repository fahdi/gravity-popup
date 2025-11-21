# Gravity Forms Popup - Hooks Documentation

This document outlines all available hooks in the Gravity Forms Popup plugin, allowing you to extend and customize its functionality.

## Action Hooks

### Initialization & Setup

#### `gfpopup_activate`
Fired when the plugin is activated.

**Usage:**
```php
add_action( 'gfpopup_activate', function() {
    // Your activation code here
});
```

#### `gfpopup_deactivate`
Fired when the plugin is deactivated.

**Usage:**
```php
add_action( 'gfpopup_deactivate', function() {
    // Your deactivation code here
});
```

#### `gfpopup_init`
Fired when the main plugin class is initialized.

**Usage:**
```php
add_action( 'gfpopup_init', function() {
    // Your initialization code here
});
```

#### `gfpopup_textdomain_loaded`
Fired after the plugin's text domain is loaded for translations.

**Usage:**
```php
add_action( 'gfpopup_textdomain_loaded', function() {
    // Your translation setup code here
});
```

### Admin Hooks

#### `gfpopup_admin_init`
Fired when the admin class is initialized.

**Usage:**
```php
add_action( 'gfpopup_admin_init', function() {
    // Your admin initialization code here
});
```

#### `gfpopup_admin_menu`
Fired after the admin menu is added.

**Usage:**
```php
add_action( 'gfpopup_admin_menu', function() {
    // Add additional admin menu items
});
```

#### `gfpopup_admin_enqueue_scripts`
Fired when admin scripts and styles are enqueued.

**Parameters:**
- `$hook_suffix` (string) - The current admin page hook

**Usage:**
```php
add_action( 'gfpopup_admin_enqueue_scripts', function( $hook_suffix ) {
    // Enqueue additional scripts/styles
});
```

#### `gfpopup_settings_page_after`
Fired after the settings page content is rendered.

**Usage:**
```php
add_action( 'gfpopup_settings_page_after', function() {
    // Add additional content after settings page
});
```

#### `gfpopup_forms_list_after`
Fired after the forms list table is rendered.

**Usage:**
```php
add_action( 'gfpopup_forms_list_after', function() {
    // Add content after forms list
});
```

#### `gfpopup_metaboxes_added`
Fired after metaboxes are added to post types.

**Usage:**
```php
add_action( 'gfpopup_metaboxes_added', function() {
    // Add custom metaboxes
});
```

#### `gfpopup_metabox_after`
Fired after the plugin's metabox content is rendered.

**Usage:**
```php
add_action( 'gfpopup_metabox_after', function() {
    // Add content after metabox
});
```

### AJAX Hooks

#### `gfpopup_ajax_init`
Fired when the AJAX handler class is initialized.

**Usage:**
```php
add_action( 'gfpopup_ajax_init', function() {
    // Register custom AJAX handlers
});
```

### JavaScript Hooks

JavaScript hooks are triggered using jQuery events. Listen to them with:

```javascript
$(document).on('gfpopup_<hook_name>', function(event, data) {
    // Your code here
});
```

#### `gfpopup_ready`
Fired when the JavaScript plugin is ready.

**Data passed:**
- `plugin` - The GFPopup object

**Usage:**
```javascript
$(document).on('gfpopup_ready', function(event, data) {
    console.log('GFPopup is ready');
});
```

#### `gfpopup_events_attached`
Fired after all event listeners are attached.

**Data passed:**
- `plugin` - The GFPopup object

#### `gfpopup_modal_opened`
Fired when the form selection modal is opened.

**Data passed:**
- `plugin` - The GFPopup object

**Usage:**
```javascript
$(document).on('gfpopup_modal_opened', function(event, data) {
    console.log('Modal opened');
});
```

#### `gfpopup_modal_closed`
Fired when the form selection modal is closed.

**Data passed:**
- `plugin` - The GFPopup object

#### `gfpopup_forms_list_populated`
Fired after the forms list is populated in the modal.

**Data passed:**
- `plugin` - The GFPopup object

#### `gfpopup_form_selected`
Fired when a form is selected from the list.

**Data passed:**
- `plugin` - The GFPopup object
- `formId` - The selected form ID

**Usage:**
```javascript
$(document).on('gfpopup_form_selected', function(event, data) {
    console.log('Form selected:', data.formId);
});
```

#### `gfpopup_form_previewed`
Fired after a form preview is loaded.

**Data passed:**
- `plugin` - The GFPopup object
- `formId` - The form ID
- `html` - The form HTML

#### `gfpopup_form_inserted`
Fired after a form shortcode is inserted into the editor.

**Data passed:**
- `plugin` - The GFPopup object
- `data` - Response data containing form_id and shortcode
- `shortcode` - The inserted shortcode

**Usage:**
```javascript
$(document).on('gfpopup_form_inserted', function(event, data) {
    console.log('Form inserted:', data.shortcode);
});
```

#### `gfpopup_inserted_in_block_editor`
Fired after a form is inserted in the Block Editor (Gutenberg).

**Data passed:**
- `plugin` - The GFPopup object
- `shortcode` - The inserted shortcode

## Filter Hooks

### Form Filters

#### `gfpopup_forms`
Filter the list of available forms.

**Parameters:**
- `$result` (array) - Array of form IDs and titles

**Usage:**
```php
add_filter( 'gfpopup_forms', function( $forms ) {
    // Modify the forms list
    unset( $forms[1] ); // Remove form with ID 1
    return $forms;
});
```

#### `gfpopup_form`
Filter a specific form object.

**Parameters:**
- `$form` (object) - The form object
- `$form_id` (int) - The form ID

**Usage:**
```php
add_filter( 'gfpopup_form', function( $form, $form_id ) {
    // Modify the form object
    return $form;
}, 10, 2);
```

#### `gfpopup_render_form`
Filter the rendered form HTML.

**Parameters:**
- `$output` (string) - The form HTML
- `$form_id` (int) - The form ID

**Usage:**
```php
add_filter( 'gfpopup_render_form', function( $output, $form_id ) {
    // Modify the form HTML
    return $output;
}, 10, 2);
```

#### `gfpopup_form_shortcode`
Filter the form shortcode before insertion.

**Parameters:**
- `$shortcode` (string) - The shortcode string
- `$form_id` (int) - The form ID

**Usage:**
```php
add_filter( 'gfpopup_form_shortcode', function( $shortcode, $form_id ) {
    // Modify the shortcode
    return $shortcode;
}, 10, 2);
```

### AJAX Filters

#### `gfpopup_ajax_get_forms`
Filter forms before sending via AJAX.

**Parameters:**
- `$forms` (array) - Array of forms

**Usage:**
```php
add_filter( 'gfpopup_ajax_get_forms', function( $forms ) {
    // Modify forms before AJAX response
    return $forms;
});
```

#### `gfpopup_ajax_get_form`
Filter a form before sending via AJAX.

**Parameters:**
- `$form` (object) - The form object
- `$form_id` (int) - The form ID

**Usage:**
```php
add_filter( 'gfpopup_ajax_get_form', function( $form, $form_id ) {
    // Modify form before AJAX response
    return $form;
}, 10, 2);
```

#### `gfpopup_preview_form_html`
Filter the form HTML before returning in preview.

**Parameters:**
- `$form_html` (string) - The form HTML
- `$form_id` (int) - The form ID

**Usage:**
```php
add_filter( 'gfpopup_preview_form_html', function( $form_html, $form_id ) {
    // Modify the preview HTML
    return $form_html;
}, 10, 2);
```

### Capability Filters

#### `gfpopup_capability`
Filter the capability required for popup operations.

**Parameters:**
- (default: 'manage_options')

**Usage:**
```php
add_filter( 'gfpopup_capability', function() {
    return 'edit_posts';
});
```

#### `gfpopup_menu_capability`
Filter the capability required to access the admin menu.

**Parameters:**
- (default: 'manage_options')

**Usage:**
```php
add_filter( 'gfpopup_menu_capability', function() {
    return 'manage_options';
});
```

### Metabox Filters

#### `gfpopup_metabox_post_types`
Filter which post types get the popup metabox.

**Parameters:**
- `$post_types` (array) - Array of post type slugs (default: ['post', 'page'])

**Usage:**
```php
add_filter( 'gfpopup_metabox_post_types', function( $post_types ) {
    $post_types[] = 'custom_post_type';
    return $post_types;
});
```

## Example: Custom Form Filtering

Here's a complete example of extending the plugin with custom functionality:

```php
<?php
// Add custom filtering to forms list
add_filter( 'gfpopup_forms', function( $forms ) {
    // Only show published forms with "Active" in the title
    return array_filter( $forms, function( $title ) {
        return strpos( $title, 'Active' ) !== false;
    });
});

// Add custom metabox to custom post type
add_filter( 'gfpopup_metabox_post_types', function( $post_types ) {
    $post_types[] = 'testimonial';
    return $post_types;
});

// Modify form shortcode
add_filter( 'gfpopup_form_shortcode', function( $shortcode, $form_id ) {
    // Add title and description
    return str_replace(
        'description="false"',
        'description="true" title="true"',
        $shortcode
    );
}, 10, 2);

// Add JavaScript hook to log form insertions
add_action( 'gfpopup_admin_enqueue_scripts', function() {
    wp_add_inline_script( 'gfpopup-admin-script', "
        (function($) {
            $(document).on('gfpopup_form_inserted', function(event, data) {
                console.log('Form inserted with ID:', data.data.form_id);
            });
        })(jQuery);
    " );
});
```

## Extending with Custom AJAX Actions

Add custom AJAX handlers by listening to `gfpopup_ajax_init`:

```php
add_action( 'gfpopup_ajax_init', function() {
    add_action( 'wp_ajax_my_custom_action', function() {
        check_ajax_referer( 'gfpopup_nonce', 'nonce' );
        // Your AJAX code here
        wp_send_json_success( array( 'result' => 'success' ) );
    });
});
```

## Admin Bar Hooks

#### `gfpopup_show_in_admin_bar`
Control whether the plugin appears in the WordPress admin bar.

**Parameters:**
- (default: true) - Whether to show in admin bar

**Usage:**
```php
add_filter( 'gfpopup_show_in_admin_bar', '__return_false' );
```

#### `gfpopup_admin_bar_capability`
Filter the capability required to see the admin bar menu.

**Parameters:**
- (default: 'manage_options')

**Usage:**
```php
add_filter( 'gfpopup_admin_bar_capability', function() {
    return 'publish_posts';
});
```

#### `gfpopup_admin_bar_menu`
Fired after the admin bar menu is added, allowing you to add more items.

**Parameters:**
- `$admin_bar` (WP_Admin_Bar) - The admin bar object

**Usage:**
```php
add_action( 'gfpopup_admin_bar_menu', function( $admin_bar ) {
    // Add custom items to admin bar
});
```

## Shortcode Hooks

#### `gfpopup_shortcodes_init`
Fired when shortcodes are registered.

**Usage:**
```php
add_action( 'gfpopup_shortcodes_init', function() {
    // Register additional shortcodes
});
```

#### `gfpopup_button_html`
Filter the HTML output of the `gfpopup_button()` helper function.

**Parameters:**
- `$html` (string) - The button HTML
- `$form_id` (int) - The form ID
- `$button_text` (string) - The button text

**Usage:**
```php
add_filter( 'gfpopup_button_html', function( $html, $form_id, $button_text ) {
    // Wrap button in custom HTML
    return '<div class="my-wrapper">' . $html . '</div>';
}, 10, 3);
```

## Helper Function Filters

#### `gfpopup_helper_shortcode`
Filter the shortcode generated by `gfpopup_get_shortcode()`.

**Parameters:**
- `$shortcode` (string) - The shortcode
- `$form_id` (int) - The form ID
- `$args` (array) - The shortcode arguments

**Usage:**
```php
add_filter( 'gfpopup_helper_shortcode', function( $shortcode, $form_id, $args ) {
    // Modify the shortcode
    return $shortcode;
}, 10, 3);
```

#### `gfpopup_forms_with_metadata`
Filter the forms array with metadata from `gfpopup_get_forms_with_metadata()`.

**Parameters:**
- `$result` (array) - Array of forms with metadata

**Usage:**
```php
add_filter( 'gfpopup_forms_with_metadata', function( $forms ) {
    // Filter or modify forms
    return $forms;
});
```

## Enqueue Filters

#### `gfpopup_enqueue_on_page`
Control on which admin pages the plugin assets are loaded.

**Parameters:**
- `$should_load` (bool) - Whether to load assets
- `$hook_suffix` (string) - The current admin page hook

**Usage:**
```php
// Load plugin on all admin pages
add_filter( 'gfpopup_enqueue_on_page', function( $should_load, $hook ) {
    return true;
}, 10, 2);

// Load only on specific custom pages
add_filter( 'gfpopup_enqueue_on_page', function( $should_load, $hook ) {
    return $should_load || strpos( $hook, 'my-custom-page' ) !== false;
}, 10, 2);
```
