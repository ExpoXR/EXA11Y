/**
 * Shared tab behavior for EXA11Y admin pages.
 *
 * Follows the WAI-ARIA Tabs pattern (automatic activation): Arrow keys move and
 * activate, Home/End jump to the first/last tab, and a roving tabindex keeps a
 * single tab stop. Panels are shown/hidden with the `hidden` attribute alone
 * (the UA stylesheet handles `[hidden] { display: none }`), so no CSS rule or
 * inline display is needed. The active tab is remembered in sessionStorage and
 * a matching URL hash is honoured on load; the hash is never written, to avoid
 * history entries and scroll jumps.
 */
(function($) {
    'use strict';

    function activateTab($tab, setFocus) {
        var $tabs = $tab.closest('.exa11y-tabs');
        var panelId = $tab.attr('aria-controls');
        var $panel = $tabs.find('#' + panelId);

        if (!$panel.length) {
            return;
        }

        $tabs.find('.exa11y-tab-button')
            .removeClass('active')
            .attr('aria-selected', 'false')
            .attr('tabindex', '-1');

        $tabs.find('.exa11y-tab-panel').attr('hidden', 'hidden');

        $tab.addClass('active')
            .attr('aria-selected', 'true')
            .attr('tabindex', '0');
        $panel.removeAttr('hidden');

        if (setFocus) {
            $tab.trigger('focus');
        }

        try {
            sessionStorage.setItem('exa11y_accessibility_active_tab', $tab.attr('id'));
        } catch (error) {
            // Storage can be unavailable in hardened browsers; tabs still work.
        }
    }

    function initialTab($tabs) {
        var hash = window.location.hash ? window.location.hash.substring(1) : '';

        if (hash) {
            // getElementById avoids a selector-injection crash when a hash
            // contains characters like ':' or '.'.
            var el = document.getElementById(hash);
            if (el && $.contains($tabs[0], el)) {
                var $el = $(el);
                // A panel id maps back to the tab that controls it; a tab id is
                // used directly.
                if ($el.hasClass('exa11y-tab-panel')) {
                    var $owner = $tabs.find('[aria-controls="' + el.id + '"]');
                    if ($owner.length) {
                        return $owner.first();
                    }
                } else if ($el.hasClass('exa11y-tab-button')) {
                    return $el;
                }
            }
        }

        var stored = '';
        try {
            stored = sessionStorage.getItem('exa11y_accessibility_active_tab') || '';
        } catch (error) {
            stored = '';
        }
        if (stored) {
            var $storedTab = $tabs.find('.exa11y-tab-button').filter(function() {
                return this.id === stored;
            });
            if ($storedTab.length) {
                return $storedTab.first();
            }
        }

        var $active = $tabs.find('.exa11y-tab-button.active').first();
        return $active.length ? $active : $tabs.find('.exa11y-tab-button').first();
    }

    function initTabs() {
        $('.exa11y-tabs').each(function() {
            var $tabs = $(this);

            $tabs.off('click.exa11yTabs').on('click.exa11yTabs', '.exa11y-tab-button', function(event) {
                event.preventDefault();
                activateTab($(this), false);
            });

            $tabs.off('keydown.exa11yTabs').on('keydown.exa11yTabs', '.exa11y-tab-button', function(event) {
                var $buttons = $tabs.find('.exa11y-tab-button');
                var index = $buttons.index(this);
                var last = $buttons.length - 1;
                var target = null;

                switch (event.key) {
                    case 'ArrowRight':
                        target = index >= last ? 0 : index + 1;
                        break;
                    case 'ArrowLeft':
                        target = index <= 0 ? last : index - 1;
                        break;
                    case 'Home':
                        target = 0;
                        break;
                    case 'End':
                        target = last;
                        break;
                    default:
                        return;
                }

                event.preventDefault();
                activateTab($buttons.eq(target), true);
            });

            activateTab(initialTab($tabs), false);
        });
    }

    $(initTabs);
})(jQuery);
