# Gravity Forms Popup - Troubleshooting Guide

## Quick Checklist

Before troubleshooting, verify these basics:

- [ ] Is the **Gravity Forms Popup** plugin activated?
- [ ] Is the **Gravity Forms** plugin installed and activated?
- [ ] Do you have at least one **form created in Gravity Forms**?
- [ ] Are you logged in as an **Admin** or user with `manage_options` capability?
- [ ] Have you **cleared your browser cache**?

---

## Common Issues & Solutions

### Issue 1: No Button Appears Anywhere

**Possible Causes:**
1. Plugin not activated
2. Gravity Forms not installed
3. No forms created in Gravity Forms
4. Assets not loading (JavaScript/CSS)

**Solutions:**

**Step 1: Verify Plugin Activation**
```
Go to: Plugins > Installed Plugins
Look for: "Gravity Forms Popup"
Status should say: "Active"
```

**Step 2: Verify Gravity Forms**
```
Go to: Plugins > Installed Plugins
Look for: "Gravity Forms"
Must be activated (paid plugin, requires license)
```

**Step 3: Check if Forms Exist**
```
Go to: Forms (Gravity Forms menu)
Must have at least ONE form created
If no forms: Create one first
```

**Step 4: Check Browser Console for Errors**
1. Open: **Browser Developer Tools** (F12 or Right-Click > Inspect)
2. Go to **Console** tab
3. Look for red error messages
4. Screenshot and note any errors

**Step 5: Check Asset Loading**
1. In browser console, type: `typeof GFPopup`
2. Should return: `"object"`
3. If returns `"undefined"` - JavaScript not loading

### Issue 2: Settings Page Missing

**Problem:** "GF Popup" doesn't appear in admin left menu

**Solutions:**

1. **Check capability:**
   ```php
   // Add to functions.php to test:
   if ( current_user_can( 'manage_options' ) ) {
       echo 'User has permissions';
   } else {
       echo 'User LACKS manage_options capability';
   }
   ```

2. **Clear WordPress cache:**
   ```php
   // Add to functions.php temporarily:
   delete_transients(); // Clear all caches
   ```

3. **Verify plugin file:**
   - Check: `/wp-content/plugins/gravity-forms-popup/gravity-forms-popup.php` exists
   - Check: `/wp-content/plugins/gravity-forms-popup/includes/` folder has files

### Issue 3: Metabox Not Showing on Posts/Pages

**Problem:** "Insert Gravity Form" metabox doesn't appear when editing posts/pages

**Solutions:**

1. **Check if metabox is hidden:**
   - Go to: Edit any Post
   - Top right: Click **"Screen Options"**
   - Check if **"Insert Gravity Form"** is checked
   - If unchecked, check it

2. **Check user role:**
   - User must have `edit_posts` capability
   - By default: Authors, Editors, Admins have this

3. **Try different post type:**
   - The metabox is added to: Posts and Pages by default
   - To add to custom post types:
   ```php
   add_filter('gfpopup_metabox_post_types', function($post_types) {
       $post_types[] = 'your_custom_type';
       return $post_types;
   });
   ```

### Issue 4: Admin Bar Not Showing

**Problem:** "Insert Form" doesn't appear in WordPress admin bar (top)

**Solutions:**

1. **Check if admin bar is enabled:**
   ```php
   // In WordPress:
   show_admin_bar( true );
   ```

2. **Check filter:**
   ```php
   // Add to functions.php to test:
   add_filter('gfpopup_show_in_admin_bar', function() {
       return true;
   });
   ```

3. **Check capability:**
   - User must have `manage_options` capability
   - By default: Only Admins

### Issue 5: Popup Opens But No Forms Display

**Problem:** Modal opens but form list is empty

**Solutions:**

1. **Create a form in Gravity Forms:**
   - Go to: Forms > New Form
   - Create at least one form

2. **Check form status:**
   - Forms must be saved (not drafts)
   - Forms must be active in Gravity Forms

3. **Check filters:**
   ```php
   // A filter might be hiding forms
   add_filter('gfpopup_forms', function($forms) {
       error_log('Forms: ' . print_r($forms, true));
       return $forms;
   });
   ```

### Issue 6: Form Won't Insert into Editor

**Problem:** Modal opens, form is selected, but clicking Insert does nothing

**Solutions:**

1. **Check browser console (F12 > Console):**
   - Look for JavaScript errors
   - Should see: `Form inserted:...` messages

2. **Verify AJAX is working:**
   - Open: Browser Console (F12)
   - Go to: Network tab
   - Click "Insert Form"
   - Look for request to: `admin-ajax.php`
   - Should see response: `{"success":true...}`

3. **Check post editor type:**
   - **Block Editor (Gutenberg)**: Automatically creates shortcode block
   - **Classic Editor**: Inserts into text editor
   - **Plain textarea**: Appends shortcode

4. **Verify nonce:**
   ```php
   // Add to functions.php:
   add_action('wp_head', function() {
       if (isset($_POST['action'])) {
           error_log('Nonce check: ' . wp_verify_nonce($_POST['nonce'], 'gfpopup_nonce'));
       }
   });
   ```

### Issue 7: Shortcodes Not Working

**Problem:** `[gfpopup_button]` or `[gfpopup_form]` not rendering

**Solutions:**

1. **Check shortcode syntax:**
   ```
   ✓ Correct: [gfpopup_button id="1" text="Click"]
   ✗ Wrong: [gfpopup_button 1]
   ```

2. **Verify form exists:**
   ```php
   // Test in functions.php:
   echo gfpopup_get_form_title(1); // Should output form name
   ```

3. **Check if shortcode is registered:**
   ```php
   // In browser console or functions.php:
   if (shortcode_exists('gfpopup_button')) {
       echo 'Shortcode registered';
   }
   ```

---

## Diagnostic Steps

### Step 1: Enable Debugging

Add to `wp-config.php`:
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

Then check: `/wp-content/debug.log`

### Step 2: Test with Diagnostic File

1. Download the `diagnostic.php` file from the plugin
2. Add this line to your theme's `functions.php`:
   ```php
   require_once( WP_CONTENT_DIR . '/plugins/gravity-forms-popup/diagnostic.php' );
   ```
3. Refresh admin dashboard
4. Look for **"GFPopup Diagnostics"** notice
5. Check all the status indicators

### Step 3: Test Helper Functions

Add to `functions.php` temporarily:
```php
add_action('wp_footer', function() {
    if (!is_admin() && current_user_can('manage_options')) {
        echo '<div style="background: #f0f0f0; padding: 10px;">';
        if (function_exists('gfpopup_button')) {
            echo 'Helper functions: ✓ Working<br>';
            echo 'Forms: ';
            $forms = gfpopup_get_forms_with_metadata();
            echo count($forms) . ' found';
        } else {
            echo 'Helper functions: ✗ NOT loaded';
        }
        echo '</div>';
    }
});
```

### Step 4: Check JavaScript in Console

Open **Browser Developer Tools** (F12) and run in Console:

```javascript
// Check if GFPopup is loaded
console.log(typeof GFPopup); // Should be: object

// Try to open modal manually
GFPopup.openModal();

// Check if jQuery is loaded
console.log(typeof jQuery); // Should be: function

// List all enqueued scripts
console.log(gfpopupData); // Should show forms list
```

---

## Server Logs

Check these files for errors:

```
/wp-content/debug.log
/var/log/apache2/error.log
/var/log/nginx/error.log
```

Look for errors containing:
- `gfpopup`
- `Gravity_Forms_Popup`
- `undefined function`
- `class not found`

---

## Plugin File Check

Verify all files exist:

```bash
/wp-content/plugins/gravity-forms-popup/
├── gravity-forms-popup.php ✓
├── includes/
│   ├── class-gravity-forms-popup.php ✓
│   ├── class-admin.php ✓
│   ├── class-ajax-handler.php ✓
│   ├── class-helpers.php ✓
│   └── class-shortcodes.php ✓
└── assets/
    ├── css/admin.css ✓
    └── js/admin.js ✓
```

If any files are missing, plugin won't work.

---

## Still Not Working?

If you've tried all solutions, gather this information:

1. **WordPress version:** `wp_version()`
2. **PHP version:** `phpversion()`
3. **Gravity Forms version:** (Plugins page)
4. **Active plugins:** (Plugins page screenshot)
5. **Browser console errors:** (F12 > Console tab screenshot)
6. **Debug log:** (contents of `/wp-content/debug.log`)
7. **User role:** (Are you Admin?)

Then open an issue with this information.

---

## Quick Test Code

Add this to your theme's `functions.php` temporarily:

```php
// Test 1: Plugin loaded
add_action('admin_init', function() {
    if (!class_exists('Gravity_Forms_Popup')) {
        error_log('ERROR: Gravity_Forms_Popup class not loaded');
    }
});

// Test 2: Helper functions
add_action('admin_init', function() {
    if (!function_exists('gfpopup_button')) {
        error_log('ERROR: gfpopup_button function not found');
    }
});

// Test 3: Forms exist
add_action('admin_init', function() {
    $forms = Gravity_Forms_Popup::get_forms();
    error_log('Forms found: ' . count($forms));
    error_log('Forms: ' . print_r($forms, true));
});
```

Then check `/wp-content/debug.log` for results.
