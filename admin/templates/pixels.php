<?php
if (!defined('ABSPATH')) exit;

$settings = Ninja_QC_Settings::get_all();
$pixel_events = is_array($settings['pixel_events']) ? $settings['pixel_events'] : (json_decode($settings['pixel_events'], true) ?: []);
?>

<div class="nqc-admin-wrap">
    <div class="nqc-header">
        <div class="nqc-header-content">
            <div class="nqc-header-left">
                <h1>
                    <i class="fas fa-code"></i>
                    <?php _e('Pixel Events', 'ninja-quick-contact'); ?>
                </h1>
                <p class="nqc-subtitle"><?php _e('Track conversions with Facebook Pixel, Google Analytics, and more', 'ninja-quick-contact'); ?></p>
            </div>
            <div class="nqc-header-right">
                <button type="button" class="nqc-btn nqc-btn-primary" id="nqc-add-pixel">
                    <i class="fas fa-plus"></i>
                    <?php _e('Add Pixel Event', 'ninja-quick-contact'); ?>
                </button>
            </div>
        </div>
    </div>

    <div class="nqc-content">
        <!-- Pixel Settings -->
        <div class="nqc-card">
            <div class="nqc-card-header">
                <h2><i class="fas fa-sliders-h"></i> <?php _e('Pixel Settings', 'ninja-quick-contact'); ?></h2>
            </div>
            <div class="nqc-card-body">
                <div class="nqc-form-group">
                    <label class="nqc-toggle">
                        <input type="checkbox" id="nqc-pixel-enabled" <?php checked($settings['pixel_events_enabled'], 1); ?>>
                        <span class="nqc-toggle-slider"></span>
                        <span class="nqc-toggle-label"><?php _e('Enable Pixel Events', 'ninja-quick-contact'); ?></span>
                    </label>
                    <p class="nqc-help-text"><?php _e('Enable tracking events for Facebook Pixel, Google Analytics, etc.', 'ninja-quick-contact'); ?></p>
                </div>
            </div>
        </div>

        <!-- Pixel Events List -->
        <div class="nqc-card">
            <div class="nqc-card-header">
                <h2><i class="fas fa-list"></i> <?php _e('Configured Events', 'ninja-quick-contact'); ?></h2>
            </div>
            <div class="nqc-card-body">
                <div id="nqc-pixels-list">
                    <?php if (!empty($pixel_events)): ?>
                        <?php foreach ($pixel_events as $index => $event): ?>
                            <div class="nqc-pixel-item" data-index="<?php echo $index; ?>">
                                <div class="nqc-pixel-info">
                                    <div class="nqc-pixel-platform">
                                        <?php
                                        $platform_icons = [
                                            'facebook' => 'fa-facebook',
                                            'google' => 'fa-google',
                                            'tiktok' => 'fa-tiktok',
                                            'snapchat' => 'fa-snapchat',
                                            'custom' => 'fa-code'
                                        ];
                                        $icon = $platform_icons[$event['platform']] ?? 'fa-code';
                                        ?>
                                        <i class="fab <?php echo $icon; ?>"></i>
                                        <?php echo ucfirst(esc_html($event['platform'])); ?>
                                    </div>
                                    <div class="nqc-pixel-details">
                                        <div class="nqc-pixel-name"><?php echo esc_html($event['event_name']); ?></div>
                                        <div class="nqc-pixel-button"><?php echo ucfirst(esc_html($event['button_type'])); ?></div>
                                    </div>
                                </div>
                                <div class="nqc-pixel-actions">
                                    <button type="button" class="nqc-btn-icon nqc-pixel-edit" data-index="<?php echo $index; ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button type="button" class="nqc-btn-icon nqc-pixel-delete" data-index="<?php echo $index; ?>">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="nqc-empty-state">
                            <i class="fas fa-inbox"></i>
                            <h3><?php _e('No pixel events configured', 'ninja-quick-contact'); ?></h3>
                            <p><?php _e('Add your first pixel event to start tracking conversions', 'ninja-quick-contact'); ?></p>
                            <button type="button" class="nqc-btn nqc-btn-primary" id="nqc-add-pixel-empty">
                                <i class="fas fa-plus"></i>
                                <?php _e('Add Pixel Event', 'ninja-quick-contact'); ?>
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Documentation -->
        <div class="nqc-card">
            <div class="nqc-card-header">
                <h2><i class="fas fa-book"></i> <?php _e('Documentation', 'ninja-quick-contact'); ?></h2>
            </div>
            <div class="nqc-card-body">
                <div class="nqc-docs">
                    <h3><i class="fab fa-facebook"></i> <?php _e('Facebook Pixel', 'ninja-quick-contact'); ?></h3>
                    <p><?php _e('Use event names like: Lead, Contact, InitiateCheckout, etc.', 'ninja-quick-contact'); ?></p>
                    <pre><code>fbq('track', 'Lead', {content_name: 'WhatsApp Click'});</code></pre>

                    <h3><i class="fab fa-google"></i> <?php _e('Google Analytics', 'ninja-quick-contact'); ?></h3>
                    <p><?php _e('Track events with Google Analytics 4 (GA4)', 'ninja-quick-contact'); ?></p>
                    <pre><code>gtag('event', 'contact_click', {button_type: 'whatsapp'});</code></pre>

                    <h3><i class="fas fa-code"></i> <?php _e('Custom JavaScript', 'ninja-quick-contact'); ?></h3>
                    <p><?php _e('Execute any custom JavaScript code when a button is clicked', 'ninja-quick-contact'); ?></p>
                    <pre><code>console.log('Button clicked!');</code></pre>
                </div>
            </div>
        </div>

        <!-- Plugin Info -->
        <div class="nqc-footer-info">
            <p style="font-size: 16px; margin-bottom: 5px;">
                <strong>Ninja Quick Contact</strong>
            </p>
            <p style="margin: 0;">
                <?php
                printf(
                    /* translators: %s: author name. */
                    esc_html__( 'Developed by %s', 'ninja-quick-contact' ),
                    '<strong>Ninja (7ussam)</strong>'
                );
                ?> |
                <a href="https://github.com/7ussamninja" target="_blank" rel="noopener noreferrer" style="font-weight: 600;">github.com/7ussamninja</a>
            </p>
        </div>
    </div>
</div>

<!-- Pixel Modal -->
<div id="nqc-pixel-modal" class="nqc-modal">
    <div class="nqc-modal-content">
        <div class="nqc-modal-header">
            <h2><i class="fas fa-code"></i> <?php _e('Pixel Event', 'ninja-quick-contact'); ?></h2>
            <button type="button" class="nqc-modal-close"><i class="fas fa-times"></i></button>
        </div>
        <div class="nqc-modal-body">
            <form id="nqc-pixel-form">
                <input type="hidden" id="nqc-pixel-index">

                <div class="nqc-form-group">
                    <label><?php _e('Platform', 'ninja-quick-contact'); ?></label>
                    <select id="nqc-pixel-platform" class="nqc-select">
                        <option value="facebook"><?php _e('Facebook Pixel', 'ninja-quick-contact'); ?></option>
                        <option value="google"><?php _e('Google Analytics', 'ninja-quick-contact'); ?></option>
                        <option value="tiktok"><?php _e('TikTok Pixel', 'ninja-quick-contact'); ?></option>
                        <option value="snapchat"><?php _e('Snapchat Pixel', 'ninja-quick-contact'); ?></option>
                        <option value="custom"><?php _e('Custom JavaScript', 'ninja-quick-contact'); ?></option>
                    </select>
                </div>

                <div class="nqc-form-group">
                    <label><?php _e('Button Type', 'ninja-quick-contact'); ?></label>
                    <select id="nqc-pixel-button" class="nqc-select">
                        <option value="all"><?php _e('All Buttons', 'ninja-quick-contact'); ?></option>
                        <option value="phone"><?php _e('Phone', 'ninja-quick-contact'); ?></option>
                        <option value="whatsapp"><?php _e('WhatsApp', 'ninja-quick-contact'); ?></option>
                        <option value="email"><?php _e('Email', 'ninja-quick-contact'); ?></option>
                        <option value="telegram"><?php _e('Telegram', 'ninja-quick-contact'); ?></option>
                        <option value="facebook"><?php _e('Facebook', 'ninja-quick-contact'); ?></option>
                        <option value="instagram"><?php _e('Instagram', 'ninja-quick-contact'); ?></option>
                        <option value="location"><?php _e('Location', 'ninja-quick-contact'); ?></option>
                        <option value="twitter"><?php _e('Twitter', 'ninja-quick-contact'); ?></option>
                    </select>
                </div>

                <div class="nqc-form-group">
                    <label><?php _e('Event Name', 'ninja-quick-contact'); ?></label>
                    <input type="text" id="nqc-pixel-event" class="nqc-input" placeholder="Lead">
                </div>

                <div class="nqc-form-group">
                    <label><?php _e('Custom Code (Optional)', 'ninja-quick-contact'); ?></label>
                    <textarea id="nqc-pixel-code" class="nqc-textarea nqc-code" rows="6" placeholder="// Your custom JavaScript code here"></textarea>
                    <p class="nqc-help-text"><?php _e('Advanced: Add custom JavaScript to execute on button click', 'ninja-quick-contact'); ?></p>
                </div>
            </form>
        </div>
        <div class="nqc-modal-footer">
            <button type="button" class="nqc-btn nqc-btn-secondary nqc-modal-close"><?php _e('Cancel', 'ninja-quick-contact'); ?></button>
            <button type="button" class="nqc-btn nqc-btn-primary" id="nqc-pixel-save"><?php _e('Save Event', 'ninja-quick-contact'); ?></button>
        </div>
    </div>
</div>

<div class="nqc-modal-backdrop"></div>

<script>
jQuery(document).ready(function($) {
    var pixelEvents = <?php echo json_encode($pixel_events); ?>;

    // Add pixel
    $('#nqc-add-pixel, #nqc-add-pixel-empty').on('click', function() {
        $('#nqc-pixel-index').val('');
        $('#nqc-pixel-platform').val('facebook');
        $('#nqc-pixel-button').val('all');
        $('#nqc-pixel-event').val('');
        $('#nqc-pixel-code').val('');
        $('#nqc-pixel-modal').addClass('active');
        $('.nqc-modal-backdrop').addClass('active');
    });

    // Edit pixel
    $(document).on('click', '.nqc-pixel-edit', function() {
        var index = $(this).data('index');
        var event = pixelEvents[index];

        $('#nqc-pixel-index').val(index);
        $('#nqc-pixel-platform').val(event.platform);
        $('#nqc-pixel-button').val(event.button_type);
        $('#nqc-pixel-event').val(event.event_name);
        $('#nqc-pixel-code').val(event.custom_code || '');

        $('#nqc-pixel-modal').addClass('active');
        $('.nqc-modal-backdrop').addClass('active');
    });

    // Delete pixel
    $(document).on('click', '.nqc-pixel-delete', function() {
        if (!confirm(ninjaQcAdmin.strings.confirm_delete)) return;

        var index = $(this).data('index');
        pixelEvents.splice(index, 1);
        savePixelEvents();
    });

    // Save pixel
    $('#nqc-pixel-save').on('click', function() {
        var index = $('#nqc-pixel-index').val();
        var event = {
            platform: $('#nqc-pixel-platform').val(),
            button_type: $('#nqc-pixel-button').val(),
            event_name: $('#nqc-pixel-event').val(),
            custom_code: $('#nqc-pixel-code').val()
        };

        if (index === '') {
            pixelEvents.push(event);
        } else {
            pixelEvents[index] = event;
        }

        savePixelEvents();
        $('.nqc-modal-close').trigger('click');
    });

    // Close modal
    $('.nqc-modal-close, .nqc-modal-backdrop').on('click', function() {
        $('.nqc-modal').removeClass('active');
        $('.nqc-modal-backdrop').removeClass('active');
    });

    // Save pixel enabled
    $('#nqc-pixel-enabled').on('change', function() {
        $.ajax({
            url: ninjaQcAdmin.ajaxUrl,
            type: 'POST',
            data: {
                action: 'ninja_qc_save_settings',
                nonce: ninjaQcAdmin.nonce,
                settings: {
                    pixel_events_enabled: $(this).is(':checked') ? 1 : 0
                }
            }
        });
    });

    function savePixelEvents() {
        $.ajax({
            url: ninjaQcAdmin.ajaxUrl,
            type: 'POST',
            data: {
                action: 'ninja_qc_save_settings',
                nonce: ninjaQcAdmin.nonce,
                settings: {
                    pixel_events: pixelEvents
                }
            },
            success: function() {
                location.reload();
            }
        });
    }
});
</script>
