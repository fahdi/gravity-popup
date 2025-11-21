<?php
/**
 * Diagnostic tool for Gravity Forms Popup plugin
 *
 * Add this to your theme's functions.php temporarily to test:
 * require_once( '/path/to/this/file.php' );
 */

// Add admin notice with diagnostic info
add_action( 'admin_notices', function() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    echo '<div class="notice notice-info is-dismissible"><p>';
    echo '<strong>GFPopup Diagnostics:</strong><br>';

    // Check if plugin is loaded
    if ( class_exists( 'Gravity_Forms_Popup' ) ) {
        echo '✓ Plugin loaded<br>';
    } else {
        echo '✗ Plugin NOT loaded<br>';
    }

    // Check Gravity Forms
    if ( class_exists( 'GFForms' ) ) {
        echo '✓ Gravity Forms installed<br>';
    } else {
        echo '✗ Gravity Forms NOT installed or not activated<br>';
    }

    // Check helper functions
    if ( function_exists( 'gfpopup_button' ) ) {
        echo '✓ Helper functions available<br>';
    } else {
        echo '✗ Helper functions NOT available<br>';
    }

    // Check forms exist
    if ( class_exists( 'Gravity_Forms_Popup' ) ) {
        $forms = Gravity_Forms_Popup::get_forms();
        if ( ! empty( $forms ) ) {
            echo '✓ Forms found: ' . count( $forms ) . '<br>';
            echo 'Forms: ' . implode( ', ', array_values( $forms ) ) . '<br>';
        } else {
            echo '✗ NO FORMS FOUND - Create a form in Gravity Forms first<br>';
        }
    }

    // Check user capability
    if ( current_user_can( 'manage_options' ) ) {
        echo '✓ User has manage_options capability<br>';
    } else {
        echo '✗ User lacks permissions<br>';
    }

    // Check if assets are enqueued
    echo '<br><strong>JavaScript Test:</strong><br>';
    echo 'Open browser console (F12) and run:<br>';
    echo '<code>typeof GFPopup</code><br>';
    echo 'Should return: "object"<br>';

    echo '</p></div>';
});

// Test: Add button to dashboard
add_action( 'wp_dashboard_setup', function() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    wp_add_dashboard_widget(
        'gfpopup-test',
        'GFPopup Test Widget',
        function() {
            echo '<p>If helper functions work, you should see a button below:</p>';

            if ( function_exists( 'gfpopup_get_forms' ) ) {
                $forms = gfpopup_get_forms_with_metadata();
                if ( ! empty( $forms ) ) {
                    foreach ( array_slice( $forms, 0, 1 ) as $form ) {
                        gfpopup_button( $form['id'], 'TEST: Click Me' );
                    }
                } else {
                    echo '<p style="color: red;">No forms found. Create a form in Gravity Forms.</p>';
                }
            } else {
                echo '<p style="color: red;">Helper functions not loaded.</p>';
            }
        }
    );
});
