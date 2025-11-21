# Gravity Forms Popup - Usage Guide

This guide covers how to use the Gravity Forms Popup plugin in various ways throughout WordPress.

## Table of Contents

1. [Helper Functions](#helper-functions)
2. [Displaying Buttons Anywhere](#displaying-buttons-anywhere)
3. [Displaying Forms Directly](#displaying-forms-directly)
4. [Shortcodes](#shortcodes)
5. [Admin Bar Integration](#admin-bar-integration)
6. [Custom Pages & Metaboxes](#custom-pages--metaboxes)

---

## Helper Functions

The plugin provides global helper functions that make it easy to work with forms and buttons throughout your WordPress site.

### `gfpopup_button()`

Display a button that opens a form in the popup modal.

**Syntax:**
```php
gfpopup_button( $form_id, $button_text = '', $button_args = array(), $echo = true );
```

**Parameters:**
- `$form_id` (int, required) - The ID of the form to load
- `$button_text` (string, optional) - The text to display on the button. Default: "Insert Form"
- `$button_args` (array, optional) - Additional HTML attributes for the button
- `$echo` (bool, optional) - Whether to echo or return the HTML. Default: true

**Examples:**

Basic usage:
```php
gfpopup_button(1);
```

With custom text:
```php
gfpopup_button(1, 'Click Here to Contact Us');
```

With custom styling:
```php
gfpopup_button(
    1,
    'Submit Your Application',
    array(
        'class' => 'button button-large button-primary',
        'id' => 'my-custom-button',
        'style' => 'margin: 10px;'
    )
);
```

Return instead of echo:
```php
$button_html = gfpopup_button(1, 'Sign Up', array(), false);
echo $button_html;
```

---

### `gfpopup_render_form()`

Render a form directly without the modal popup.

**Syntax:**
```php
gfpopup_render_form( $form_id, $echo = true );
```

**Parameters:**
- `$form_id` (int, required) - The ID of the form to render
- `$echo` (bool, optional) - Whether to echo or return the HTML. Default: true

**Examples:**

Display form directly:
```php
gfpopup_render_form(1);
```

Get form HTML without displaying:
```php
$form_html = gfpopup_render_form(1, false);
?>
<div class="my-wrapper">
    <?php echo $form_html; ?>
</div>
```

---

### `gfpopup_get_shortcode()`

Get the shortcode for a form without displaying it.

**Syntax:**
```php
gfpopup_get_shortcode( $form_id, $args = array() );
```

**Parameters:**
- `$form_id` (int, required) - The ID of the form
- `$args` (array, optional) - Additional shortcode arguments (title, description, etc.)

**Examples:**

Get default shortcode:
```php
$shortcode = gfpopup_get_shortcode(1);
// Returns: [gravityform id="1" title="false" description="false"]
```

With custom options:
```php
$shortcode = gfpopup_get_shortcode(1, array(
    'title' => 'true',
    'description' => 'true'
));
// Returns: [gravityform id="1" title="true" description="true"]
```

---

### `gfpopup_form_exists()`

Check if a form exists before displaying it.

**Syntax:**
```php
gfpopup_form_exists( $form_id );
```

**Example:**
```php
if ( gfpopup_form_exists(1) ) {
    gfpopup_button(1, 'Click to Apply');
} else {
    echo 'Form not found';
}
```

---

### `gfpopup_get_form_title()`

Get the title of a form.

**Syntax:**
```php
gfpopup_get_form_title( $form_id );
```

**Example:**
```php
$form_title = gfpopup_get_form_title(1);
echo 'Form: ' . $form_title;
```

---

### `gfpopup_get_field_count()`

Get the number of fields in a form.

**Syntax:**
```php
gfpopup_get_field_count( $form_id );
```

**Example:**
```php
$field_count = gfpopup_get_field_count(1);
echo 'This form has ' . $field_count . ' fields';
```

---

### `gfpopup_get_forms_with_metadata()`

Get all forms with additional metadata.

**Syntax:**
```php
gfpopup_get_forms_with_metadata();
```

**Returns:** Array of forms with id, title, description, and date_created

**Example:**
```php
$forms = gfpopup_get_forms_with_metadata();
foreach ( $forms as $form ) {
    echo $form['title'] . ' (ID: ' . $form['id'] . ')';
}
```

---

## Displaying Buttons Anywhere

You can display buttons in various locations throughout WordPress:

### In Templates

```php
<?php
// In your theme template file
gfpopup_button(1, 'Contact Us');
?>
```

### In Admin Pages

```php
<?php
// Create a custom admin page with a button
add_action('admin_menu', function() {
    add_menu_page(
        'My Custom Page',
        'My Custom Page',
        'manage_options',
        'my-custom-page',
        'render_my_page'
    );
});

function render_my_page() {
    ?>
    <div class="wrap">
        <h1>My Custom Page</h1>
        <p>Click below to insert a form:</p>
        <?php gfpopup_button(1, 'Insert Contact Form'); ?>
    </div>
    <?php
}
?>
```

### In Dashboard Widgets

```php
<?php
add_action('wp_dashboard_setup', function() {
    wp_add_dashboard_widget(
        'my-forms-widget',
        'Forms',
        function() {
            echo '<p>Quick form insertion:</p>';
            gfpopup_button(1, 'Contact Form');
            echo '<br>';
            gfpopup_button(2, 'Feedback Form');
        }
    );
});
?>
```

### In Metaboxes

```php
<?php
add_action('add_meta_boxes', function() {
    add_meta_box(
        'my-form-box',
        'Insert Form',
        function() {
            echo '<p>Insert a form into this post:</p>';
            gfpopup_button(1, 'Insert');
        },
        'post'
    );
});
?>
```

---

## Displaying Forms Directly

You can embed forms directly without the popup modal:

### In Theme Templates

```php
<?php
// Display form directly in your template
gfpopup_render_form(1);
?>
```

### In Custom Page Templates

```php
<?php
// template-contact.php
get_header();
?>
<div class="contact-wrapper">
    <h1><?php the_title(); ?></h1>
    <?php the_content(); ?>

    <h2>Get in Touch</h2>
    <?php gfpopup_render_form(1); ?>
</div>
<?php
get_footer();
?>
```

### In Shortcodes

```php
<?php
add_shortcode('my_contact_form', function() {
    ob_start();
    gfpopup_render_form(1);
    return ob_get_clean();
});
?>
```

---

## Shortcodes

The plugin provides two shortcodes for use anywhere shortcodes are supported.

### `[gfpopup_button]`

Display a button that opens a form in the popup modal.

**Syntax:**
```
[gfpopup_button id="1" text="Click Here" class="button button-primary"]
```

**Attributes:**
- `id` (required) - Form ID
- `text` (optional) - Button text. Default: "Load Form"
- `class` (optional) - CSS classes. Default: "button button-primary"
- `style` (optional) - Inline CSS

**Examples:**

```
[gfpopup_button id="1"]

[gfpopup_button id="2" text="Apply Now" class="button button-large"]

[gfpopup_button id="3" text="Contact Us" style="margin: 20px; background-color: #0073aa;"]
```

### `[gfpopup_form]`

Display a form directly without the modal.

**Syntax:**
```
[gfpopup_form id="1" title="false" description="false"]
```

**Attributes:**
- `id` (required) - Form ID
- `title` (optional) - Show form title. Default: "false"
- `description` (optional) - Show form description. Default: "false"

**Examples:**

```
[gfpopup_form id="1"]

[gfpopup_form id="2" title="true" description="true"]

[gfpopup_form id="3" title="false" description="true"]
```

---

## Admin Bar Integration

The plugin automatically adds a convenient menu to the WordPress admin bar (top of page).

### Features

- **Quick access button** - "Insert Form" in the admin bar opens the form selection modal
- **Form shortcuts** - Direct links to select and insert specific forms
- **Settings link** - Quick link to the plugin settings page

### Usage

Simply look for "Insert Form" in the WordPress admin bar at the top of the admin interface. Click it to:
- Open the form selection modal
- Browse available forms
- Preview and insert forms

You can also click a specific form name to quickly select and preview that form.

### Disabling Admin Bar

If you want to disable the admin bar menu:

```php
add_filter('gfpopup_show_in_admin_bar', '__return_false');
```

### Restricting Admin Bar Access

To restrict who can see the admin bar menu:

```php
add_filter('gfpopup_admin_bar_capability', function() {
    return 'publish_posts'; // Only users who can publish posts
});
```

---

## Custom Pages & Metaboxes

### Add to Custom Post Types

```php
<?php
// Add form insertion to custom post types
add_filter('gfpopup_metabox_post_types', function($post_types) {
    $post_types[] = 'testimonial';
    $post_types[] = 'case_study';
    return $post_types;
});
?>
```

### Create Custom Admin Pages

```php
<?php
add_action('gfpopup_admin_menu', function() {
    add_submenu_page(
        'gfpopup-settings',
        'Form Library',
        'Form Library',
        'manage_options',
        'gfpopup-library',
        'render_form_library'
    );
});

function render_form_library() {
    $forms = gfpopup_get_forms_with_metadata();
    ?>
    <div class="wrap">
        <h1>Form Library</h1>
        <table class="wp-list-table widefat striped">
            <thead>
                <tr>
                    <th>Form Name</th>
                    <th>Fields</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($forms as $form): ?>
                    <tr>
                        <td><?php echo esc_html($form['title']); ?></td>
                        <td><?php echo intval(gfpopup_get_field_count($form['id'])); ?></td>
                        <td>
                            <?php gfpopup_button($form['id'], 'Insert', array(), true); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}
?>
```

---

## Best Practices

1. **Always check if form exists** before displaying it:
   ```php
   if (gfpopup_form_exists(1)) {
       gfpopup_button(1);
   }
   ```

2. **Use filters for customization**:
   ```php
   add_filter('gfpopup_form_shortcode', function($shortcode, $form_id) {
       // Modify shortcode as needed
       return $shortcode;
   }, 10, 2);
   ```

3. **Localize your strings**:
   ```php
   gfpopup_button(
       1,
       __('Contact Us', 'my-theme'),
       array('class' => 'button button-primary')
   );
   ```

4. **Use data attributes for styling**:
   ```php
   gfpopup_button(
       1,
       'Apply',
       array('data-form-type' => 'application')
   );
   ```

5. **Enqueue styles on your custom pages**:
   ```php
   add_action('admin_enqueue_scripts', function($hook) {
       if ($hook === 'admin_page_my-custom-page') {
           do_action('gfpopup_admin_enqueue_scripts', $hook);
       }
   });
   ```

---

## Troubleshooting

**Button not working:**
- Ensure the form ID is correct
- Check that Gravity Forms is installed and the form exists
- Verify jQuery is loaded

**Form not displaying:**
- Confirm the form ID exists in Gravity Forms
- Check your user capabilities (requires manage_options by default)
- Look for JavaScript errors in the browser console

**Admin bar not showing:**
- Check the `gfpopup_show_in_admin_bar` filter
- Verify your user has the required capability
- Ensure the admin bar is not hidden

---

## Additional Resources

- See [HOOKS.md](HOOKS.md) for all available hooks and filters
- Check [README.md](README.md) for general plugin information
- Visit Gravity Forms documentation: https://docs.gravityforms.com/
