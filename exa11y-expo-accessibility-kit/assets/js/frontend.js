/**
 * exa11y Frontend JavaScript
 * 
 * This is the main JavaScript file that coordinates all component modules
 * to improve maintainability and organization.
 */

document.addEventListener('DOMContentLoaded', function() {
    // Check if settings are being properly received
    if (typeof exa11y === 'undefined') {
        return;
    }

    // Menu font sizes are emitted server-side as a #exa11y-accessibility-controls
    // CSS-variable block (build_menu_css_variables), so no JS application is
    // needed — the widget root carries them and the component CSS inherits.

    // Initialize core functionality in sequence for proper dependencies
    
    // 1. Debug Logger (already self-initializes)
    // debugLogger is now available as window.exa11yDebug
    
    // 2. Setup content wrapper
    if (window.exa11ySetupContentWrapper) {
        window.exa11ySetupContentWrapper();
    }
    
    // 3. Initialize keyboard support
    if (window.exa11y && window.exa11y.KeyboardNavigation) {
        window.exa11y.KeyboardNavigation.init();
    }
      // 4. Initialize screen reader support
    if (window.exa11y && window.exa11y.ScreenReader) {
        window.exa11y.ScreenReader.init();
    }

    // 5. Initialize themes (Color Theme functionality) - only if enabled
    if (window.exa11yThemes && typeof exa11y !== 'undefined' && exa11y.colorThemeActive) {
        window.exa11yThemes.init();
    }
});
