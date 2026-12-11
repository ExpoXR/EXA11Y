<?php
/**
 * General Settings Page
 * 
 * Handles the general settings page functionality.
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class EXA11Y_Page_General
 * 
 * Manages the general settings page.
 */
class EXA11Y_Page_General {
    /**
     * Display the page content
     */
    public static function display_page() {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('Sorry, you are not allowed to access this page.', 'exa11y-expo-accessibility-kit'));
        }

        EXA11Y_Admin_Page::header(
            __('General Settings', 'exa11y-expo-accessibility-kit'),
            __('Configure the basic settings for the EXA11Y plugin, including appearance and positioning.', 'exa11y-expo-accessibility-kit')
        );
        ?>
            <form action="options.php" method="post" id="exa11y-settings-form">              
                <?php
                // CRITICAL: Correct settings field call to match registered options group
                settings_fields('exa11y_options');
                // Declare which checkboxes this page owns so validate_settings()
                // only zeros these, leaving other pages' settings intact.
                ?>
                <input type="hidden" name="exa11y_settings[submitted_checkboxes][]" value="hide_on_mobile">
                <input type="hidden" name="exa11y_settings[submitted_checkboxes][]" value="keyboard_shortcuts">
                <input type="hidden" name="exa11y_settings[submitted_checkboxes][]" value="skip_links">
                <?php
                EXA11Y_Admin_Page::category_group_open(__('General Behavior', 'exa11y-expo-accessibility-kit'), 'dashicons-admin-generic');
                EXA11Y_Admin_Page::section_open();
                do_settings_sections('exa11y_general_behavior');
                EXA11Y_Admin_Page::section_close();
                EXA11Y_Admin_Page::category_group_close();

                EXA11Y_Admin_Page::category_group_open(__('Appearance', 'exa11y-expo-accessibility-kit'), 'dashicons-admin-appearance');
                EXA11Y_Admin_Page::section_open();
                do_settings_sections('exa11y_appearance_basic');
                EXA11Y_Admin_Page::section_close();
                EXA11Y_Admin_Page::category_group_close();

                // Add save changes button
                submit_button();
                ?>
            </form>
            
            <?php EXA11Y_Admin_Page::footer(); ?>
        <?php
    }
    
}

