(function($) {
    'use strict';

    $(document).ready(function() {
        // "Clear Plugin Cache" button on the Tools page. Data comes from the
        // exa11y_cache object localized in admin/class-admin.php.
        $('#exa11y-clear-cache').on('click', function(e) {
            e.preventDefault();

            if (!window.confirm(exa11y_cache.strings.confirm_clear)) {
                return;
            }

            $.post(exa11y_cache.ajax_url, {
                action: 'exa11y_clear_cache',
                security: exa11y_cache.nonce
            }).done(function(response) {
                window.alert(response && response.success ? exa11y_cache.strings.success : exa11y_cache.strings.failed);
            }).fail(function() {
                window.alert(exa11y_cache.strings.failed);
            });
        });

        // Panel position selector. The .bottom-options / .center-options
        // wrappers are shown/hidden with the `is-hidden` class — the same
        // mechanism the PHP uses for their initial state — and the hidden
        // #exa11y_combined_position field holds the saved `vertical-horizontal`
        // value that POSTs as exa11y_settings[panel_position].
        var $combined = $('#exa11y_combined_position');

        $('.exa11y-vertical-radio').on('change', function() {
            var verticalPosition = $(this).val();

            $('.exa11y-vertical-option').removeClass('selected');
            $(this).closest('.exa11y-vertical-option').addClass('selected');

            if (verticalPosition === 'bottom') {
                $('.bottom-options').removeClass('is-hidden');
                $('.center-options').addClass('is-hidden');
                var bottomHorizontal = $('input[name="exa11y_horizontal_bottom"]:checked').val() || 'right';
                $combined.val(verticalPosition + '-' + bottomHorizontal);
            } else if (verticalPosition === 'center') {
                $('.bottom-options').addClass('is-hidden');
                $('.center-options').removeClass('is-hidden');
                var centerHorizontal = $('input[name="exa11y_horizontal_center"]:checked').val() || 'right';
                $combined.val(verticalPosition + '-' + centerHorizontal);
            }
        });

        $('.exa11y-horizontal-radio[name="exa11y_horizontal_bottom"]').on('change', function() {
            $('.bottom-options .exa11y-horizontal-option').removeClass('selected');
            $(this).closest('.exa11y-horizontal-option').addClass('selected');
            $combined.val('bottom-' + $(this).val());
        });

        $('.exa11y-horizontal-radio[name="exa11y_horizontal_center"]').on('change', function() {
            $('.center-options .exa11y-horizontal-option').removeClass('selected');
            $(this).closest('.exa11y-horizontal-option').addClass('selected');
            $combined.val('center-' + $(this).val());
        });

        // Regenerate accessibility statement (AJAX).
        $('#regenerate-accessibility-statement').on('click', function() {
            var $button = $(this);
            var originalText = $button.text();

            $button.prop('disabled', true).text(exa11yAdmin.regenerating_text);

            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'exa11y_regenerate_statement',
                    security: exa11yAdmin.nonce
                },
                success: function(response) {
                    if (response.success) {
                        var $message = $('<div class="notice notice-success is-dismissible"><p>' + response.data.message + '</p></div>');
                        $button.closest('form').before($message);
                        setTimeout(function() {
                            $message.fadeOut(function() {
                                $(this).remove();
                            });
                        }, 5000);
                    } else {
                        var $error = $('<div class="notice notice-error is-dismissible"><p>' + response.data.message + '</p></div>');
                        $button.closest('form').before($error);
                    }
                },
                error: function() {
                    var $generic = $('<div class="notice notice-error is-dismissible"><p>' + exa11yAdmin.error_text + '</p></div>');
                    $button.closest('form').before($generic);
                },
                complete: function() {
                    $button.prop('disabled', false).text(originalText);
                }
            });
        });
    });

})(jQuery);
