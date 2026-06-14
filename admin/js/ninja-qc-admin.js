/**
 * Ninja Quick Contact - Admin Script
 * Author: Ninja (7ussam)
 * Author URI: https://github.com/7ussamninja
 */

(function($) {
    'use strict';

    $(document).ready(function() {
        // Initialize color pickers
        if ($.fn.wpColorPicker) {
            $('.nqc-color-picker').wpColorPicker({
                change: function() {
                    updatePreview();
                }
            });
        }

        // Initialize sortable
        if ($.fn.sortable) {
            $('.nqc-buttons-sortable').sortable({
                handle: '.nqc-button-handle',
                placeholder: 'nqc-button-placeholder',
                axis: 'y',
                update: function() {
                    updateButtonsOrder();
                }
            });
        }

        // Save settings
        $('#nqc-save-settings').on('click', function(e) {
            e.preventDefault();
            saveSettings();
        });

        // Button edit
        $(document).on('click', '.nqc-button-edit', function() {
            var index = $(this).data('index');
            openButtonModal(index);
        });

        // Button save
        $('#nqc-button-save').on('click', function() {
            saveButton();
        });

        // Button enabled toggle
        $(document).on('change', '.nqc-button-enabled', function() {
            updatePreview();
        });

        // Close modal
        $('.nqc-modal-close, .nqc-modal-backdrop').on('click', function() {
            closeModal();
        });

        // Form changes
        $('#nqc-settings-form input, #nqc-settings-form select, #nqc-settings-form textarea').on('change', function() {
            updatePreview();
        });

        // Icon preview update
        $('input[name="main_icon"]').on('input', function() {
            var icon = $(this).val();
            $('.nqc-icon-preview i').attr('class', 'fas ' + icon);
        });

        // Initialize preview
        updatePreview();
    });

    function saveSettings() {
        var $btn = $('#nqc-save-settings');
        var originalText = $btn.html();

        $btn.html('<span class="nqc-loading"></span> Saving...').prop('disabled', true);

        var settings = {
            enabled: $('input[name="enabled"]').is(':checked') ? 1 : 0,
            analytics_enabled: $('input[name="analytics_enabled"]').is(':checked') ? 1 : 0,
            position: $('input[name="position"]:checked').val(),
            language: $('select[name="language"]').val(),
            animation: $('select[name="animation"]').val(),
            main_icon: $('input[name="main_icon"]').val(),
            main_color: $('input[name="main_color"]').val(),
            custom_css: $('textarea[name="custom_css"]').val(),
            buttons: getButtonsData()
        };

        $.ajax({
            url: ninjaQcAdmin.ajaxUrl,
            type: 'POST',
            data: {
                action: 'ninja_qc_save_settings',
                nonce: ninjaQcAdmin.nonce,
                settings: settings
            },
            success: function(response) {
                if (response.success) {
                    showSuccessMessage(ninjaQcAdmin.strings.saved);
                } else {
                    alert(ninjaQcAdmin.strings.error);
                }
            },
            error: function() {
                alert(ninjaQcAdmin.strings.error);
            },
            complete: function() {
                $btn.html(originalText).prop('disabled', false);
            }
        });
    }

    function getButtonsData() {
        var buttons = [];

        $('.nqc-button-item').each(function(index) {
            var data = JSON.parse($(this).find('.nqc-button-data').val());
            data.enabled = $(this).find('.nqc-button-enabled').is(':checked');
            data.order = index + 1;
            buttons.push(data);
        });

        return buttons;
    }

    function updateButtonsOrder() {
        $('.nqc-button-item').each(function(index) {
            $(this).data('index', index);
        });
        updatePreview();
    }

    function openButtonModal(index) {
        var buttonItem = $('.nqc-button-item[data-index="' + index + '"]');
        var data = JSON.parse(buttonItem.find('.nqc-button-data').val());

        $('#nqc-button-index').val(index);
        $('#nqc-button-type').val(data.type);
        $('#nqc-button-label').val(data.label);
        $('#nqc-button-icon').val(data.icon);
        $('#nqc-button-color').val(data.color).trigger('change');
        $('#nqc-button-value').val(data.value || '');

        // Show/hide message field for WhatsApp
        if (data.type === 'whatsapp') {
            $('#nqc-button-message-group').show();
            $('#nqc-button-message').val(data.message || '');
        } else {
            $('#nqc-button-message-group').hide();
        }

        // Update help text
        updateValueHelpText(data.type);

        // Initialize color picker
        if ($.fn.wpColorPicker) {
            $('#nqc-button-color').wpColorPicker();
        }

        // Show modal
        $('#nqc-button-modal').addClass('active');
        $('.nqc-modal-backdrop').addClass('active');
    }

    function saveButton() {
        var index = $('#nqc-button-index').val();
        var buttonItem = $('.nqc-button-item[data-index="' + index + '"]');
        var data = JSON.parse(buttonItem.find('.nqc-button-data').val());

        // Update data
        data.label = $('#nqc-button-label').val();
        data.icon = $('#nqc-button-icon').val();
        data.color = $('#nqc-button-color').val();
        data.value = $('#nqc-button-value').val();
        data.message = $('#nqc-button-message').val();

        // Save back
        buttonItem.find('.nqc-button-data').val(JSON.stringify(data));

        // Update UI
        buttonItem.find('.nqc-button-icon').css('background', data.color);
        buttonItem.find('.nqc-button-icon i').attr('class', 'fas ' + data.icon);
        buttonItem.find('.nqc-button-label-small').text(data.label);

        closeModal();
        updatePreview();
    }

    function closeModal() {
        $('.nqc-modal').removeClass('active');
        $('.nqc-modal-backdrop').removeClass('active');

        // Destroy color picker
        if ($.fn.wpColorPicker) {
            $('#nqc-button-color').wpColorPicker('destroy');
        }
    }

    function updateValueHelpText(type) {
        var helpTexts = {
            phone: 'Enter phone number (e.g., +201234567890)',
            whatsapp: 'Enter WhatsApp number without + (e.g., 201234567890)',
            email: 'Enter email address (e.g., info@example.com)',
            telegram: 'Enter Telegram username (e.g., username)',
            facebook: 'Enter Facebook page URL or username',
            instagram: 'Enter Instagram username or URL',
            twitter: 'Enter Twitter username or URL',
            location: 'Enter Google Maps URL or address'
        };

        $('#nqc-button-value-help').text(helpTexts[type] || 'Enter value');
    }

    function updatePreview() {
        var enabled = $('input[name="enabled"]').is(':checked');
        var position = $('input[name="position"]:checked').val();
        var animation = $('select[name="animation"]').val();
        var mainIcon = $('input[name="main_icon"]').val();
        var mainColor = $('input[name="main_color"]').val();
        var buttons = getButtonsData().filter(function(btn) { return btn.enabled; });

        var html = '<div class="nqc-preview-main-btn" style="background: ' + mainColor + '; animation: nqc-' + animation + ' 3s infinite;">';
        html += '<i class="fas ' + mainIcon + '"></i>';
        html += '</div>';

        if (buttons.length > 0) {
            html += '<div class="nqc-preview-buttons">';
            buttons.forEach(function(btn) {
                html += '<div class="nqc-preview-btn" style="background: ' + btn.color + ';">';
                html += '<i class="fas ' + btn.icon + '"></i>';
                html += '</div>';
            });
            html += '</div>';
        }

        $('#nqc-preview-widget').html(html);

        // Add preview styles
        var style = `
            <style>
                .nqc-preview-main-btn {
                    width: 60px;
                    height: 60px;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: #fff;
                    font-size: 24px;
                    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
                    cursor: pointer;
                    transition: transform 0.3s ease;
                }
                .nqc-preview-main-btn:hover {
                    transform: scale(1.1);
                }
                .nqc-preview-buttons {
                    display: flex;
                    flex-direction: column;
                    gap: 12px;
                    margin-top: 15px;
                }
                .nqc-preview-btn {
                    width: 50px;
                    height: 50px;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: #fff;
                    font-size: 20px;
                    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
                    cursor: pointer;
                    transition: transform 0.3s ease;
                    opacity: 0;
                    animation: nqc-fade-in 0.3s ease forwards;
                }
                .nqc-preview-btn:nth-child(1) { animation-delay: 0.1s; }
                .nqc-preview-btn:nth-child(2) { animation-delay: 0.2s; }
                .nqc-preview-btn:nth-child(3) { animation-delay: 0.3s; }
                .nqc-preview-btn:nth-child(4) { animation-delay: 0.4s; }
                .nqc-preview-btn:nth-child(5) { animation-delay: 0.5s; }
                .nqc-preview-btn:hover {
                    transform: scale(1.1);
                }
                @keyframes nqc-fade-in {
                    to {
                        opacity: 1;
                        transform: translateX(0);
                    }
                }
                @keyframes nqc-pulse {
                    0% {
                        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15), 0 0 0 0 rgba(255, 255, 255, 0.7);
                    }
                    70% {
                        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15), 0 0 0 15px rgba(255, 255, 255, 0);
                    }
                    100% {
                        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15), 0 0 0 0 rgba(255, 255, 255, 0);
                    }
                }
                @keyframes nqc-bounce {
                    0%, 100% {
                        transform: translateY(0);
                    }
                    50% {
                        transform: translateY(-10px);
                    }
                }
                @keyframes nqc-shake {
                    0%, 100% {
                        transform: translateX(0);
                    }
                    25% {
                        transform: translateX(-5px);
                    }
                    75% {
                        transform: translateX(5px);
                    }
                }
            </style>
        `;

        $('#nqc-preview-widget').prepend(style);
    }

    function showSuccessMessage(message) {
        var $msg = $('<div class="nqc-success-message">' + message + '</div>');
        $('body').append($msg);

        setTimeout(function() {
            $msg.fadeOut(function() {
                $msg.remove();
            });
        }, 3000);
    }

})(jQuery);
