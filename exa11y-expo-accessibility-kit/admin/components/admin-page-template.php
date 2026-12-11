<?php
/**
 * Shared admin page template.
 *
 * Single source of truth for the chrome that wraps every EXA11Y settings
 * screen: the page header, intro block, section wrappers, and the footer.
 * Page classes render their body between EXA11Y_Admin_Page::header() and
 * EXA11Y_Admin_Page::footer() so all screens share one consistent layout
 * instead of each re-implementing it.
 *
 * @package EXA11Y
 * @subpackage Admin
 */

// Exit if accessed directly.
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class EXA11Y_Admin_Page
 *
 * Static rendering helpers for the standard admin page layout.
 */
class EXA11Y_Admin_Page {

    /**
     * Open a settings page: wrap, title, and intro.
     *
     * @param string $title Page title (already translated).
     * @param string $intro Optional intro paragraph (already translated).
     */
    public static function header($title, $intro = '') {
        echo '<div class="wrap exa11y-admin-wrap">';

        // Branded gradient header with version badge (ExploreXR style).
        echo '<div class="exa11y-admin-header">';
        echo '<h1>' . esc_html($title);
        echo ' <span class="exa11y-version">' . esc_html(EXA11Y_VERSION) . '</span>';
        echo '</h1>';
        echo '</div>';

        // Anchor for WordPress admin notices. Without it core's common.js
        // injects them after the first `.wrap h1`, which is inside the branded
        // header block above.
        echo '<hr class="wp-header-end">';

        // Standard WordPress notice slot — immediately after wp-header-end, in
        // core's own position. This renders the "Settings saved." confirmation
        // and any add_settings_error() messages (e.g. invalid colour values).
        // No argument: core registers the success message under the 'general'
        // slug, so passing 'exa11y_settings' would hide it.
        settings_errors();

        self::quick_actions();

        if ('' !== $intro) {
            echo '<div class="exa11y-page-intro"><p>' . esc_html($intro) . '</p></div>';
        }
    }

    /**
     * Render the quick-actions navigation bar (ExploreXR style).
     * Links to the most-used EXA11Y screens.
     */
    public static function quick_actions() {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only highlight of the current admin page.
        $current = isset($_GET['page']) ? sanitize_key(wp_unslash($_GET['page'])) : '';

        echo '<nav class="exa11y-quick-actions" aria-label="' . esc_attr__('EXA11Y screens', 'exa11y-expo-accessibility-kit') . '">';
        foreach (self::screens() as $slug => $screen) {
            $is_active = ($current === $slug);
            printf(
                '<a href="%1$s" class="exa11y-quick-action%2$s"%3$s><span class="dashicons %4$s" aria-hidden="true"></span> %5$s</a>',
                esc_url(admin_url('admin.php?page=' . $slug)),
                $is_active ? ' is-active' : '',
                $is_active ? ' aria-current="page"' : '',
                esc_attr($screen['icon']),
                esc_html($screen['label'])
            );
        }
        echo '</nav>';
    }

    /**
     * The EXA11Y admin screens, in the order of the registered WP submenu
     * (admin-menu-pages.php::add_admin_menu()) so this in-page nav and the real
     * sidebar menu never drift apart. Shared so the admin-bar menu can reuse it.
     *
     * @return array<string,array{icon:string,label:string}>
     */
    public static function screens() {
        return array(
            'exa11y'                         => array('icon' => 'dashicons-admin-home', 'label' => __('General', 'exa11y-expo-accessibility-kit')),
            'exa11y-accessibility-statement' => array('icon' => 'dashicons-media-text', 'label' => __('Statement', 'exa11y-expo-accessibility-kit')),
            'exa11y-accessibility-general'   => array('icon' => 'dashicons-universal-access-alt', 'label' => __('Features', 'exa11y-expo-accessibility-kit')),
            'exa11y-tools'                   => array('icon' => 'dashicons-admin-tools', 'label' => __('Tools', 'exa11y-expo-accessibility-kit')),
        );
    }

    /**
     * Close a settings page: branded ExpoXR family footer and the wrap element.
     */
    public static function footer() {
        echo '<div class="exa11y-admin-footer">';
        echo '<div class="exa11y-footer-content">';

        echo '<div class="exa11y-footer-branding">';
        // phpcs:ignore PluginCheck.CodeAnalysis.ImageFunctions.NonEnqueuedImage -- Plugin logo for admin footer.
        printf(
            '<img src="%s" alt="%s" class="exa11y-footer-logo" loading="lazy">',
            esc_url(EXA11Y_URL . 'assets/img/logos/ExpoXR-Logo.png'),
            esc_attr__('ExpoXR Logo', 'exa11y-expo-accessibility-kit')
        );
        echo '<p class="exa11y-footer-text">';
        echo esc_html__('EXA11Y is part of the', 'exa11y-expo-accessibility-kit') . ' <strong>' . esc_html__('ExpoXR Family', 'exa11y-expo-accessibility-kit') . '</strong> &mdash; ';
        echo esc_html__('accessibility solutions for the modern web', 'exa11y-expo-accessibility-kit');
        echo '</p>';
        echo '</div>';

        echo '<div class="exa11y-footer-links">';
        echo '<a href="https://expoxr.com" target="_blank" rel="noopener">' . esc_html__('Visit ExpoXR.com', 'exa11y-expo-accessibility-kit') . '</a>';
        echo '<a href="https://expoxr.com/a11ysuite/documentation/" target="_blank" rel="noopener">' . esc_html__('Documentation', 'exa11y-expo-accessibility-kit') . '</a>';
        echo '<a href="https://expoxr.com/support/" target="_blank" rel="noopener">' . esc_html__('Support', 'exa11y-expo-accessibility-kit') . '</a>';
        echo '</div>';

        echo '</div>'; // .exa11y-footer-content

        echo '<p class="exa11y-footer-credit">';
        printf(
            /* translators: %1$s: Plugin version, %2$s: Opening link tag, %3$s: Closing link tag */
            esc_html__('EXA11Y v%1$s | Developed by %2$sAyal Othman%3$s', 'exa11y-expo-accessibility-kit'),
            esc_html(EXA11Y_VERSION),
            '<a href="https://www.expoxr.com" target="_blank" rel="noopener">',
            '</a>'
        );
        echo '</p>';

        echo '</div>'; // .exa11y-admin-footer
        echo '</div>'; // .wrap.exa11y-admin-wrap
    }

    /**
     * Open a labeled category group wrapping one or more section cards.
     * Pair with category_group_close(). Purely presentational grouping used
     * to organize related sections under one heading.
     *
     * @param string $title Category heading (already translated).
     * @param string $icon  Optional dashicon class, e.g. 'dashicons-chart-bar'.
     */
    public static function category_group_open($title, $icon = '') {
        echo '<div class="exa11y-category-group">';
        echo '<h2 class="exa11y-category-heading">';
        if ('' !== $icon) {
            echo '<span class="dashicons ' . esc_attr($icon) . '" aria-hidden="true"></span> ';
        }
        echo esc_html($title) . '</h2>';
        echo '<div class="exa11y-category-body">';
    }

    /**
     * Close a category group opened with category_group_open().
     */
    public static function category_group_close() {
        echo '</div></div>'; // .exa11y-category-body, .exa11y-category-group
    }

    /**
     * Open a section card. Pair with section_close().
     *
     * The column count replaces the old one-off density modifier classes
     * (exa11y-single-column-section / -two-column-section / -spacious-controls):
     * the settings grid inside honours .exa11y-section--cols-{N}.
     *
     * @param string $title   Optional section heading (already translated).
     * @param string $icon    Optional dashicon class for the heading.
     * @param int    $columns Column count for the settings grid (1, 2 or 3).
     */
    public static function section_open($title = '', $icon = '', $columns = 3) {
        $columns = in_array((int) $columns, array(1, 2, 3), true) ? (int) $columns : 3;
        echo '<div class="exa11y-section exa11y-section--cols-' . (int) $columns . '">';
        if ('' !== $title) {
            echo '<h2>';
            if ('' !== $icon) {
                echo '<span class="dashicons ' . esc_attr($icon) . '" aria-hidden="true"></span> ';
            }
            echo esc_html($title) . '</h2>';
        }
    }

    /**
     * Close a section card opened with section_open().
     */
    public static function section_close() {
        echo '</div>'; // .exa11y-section
    }
}
