<?php
if (!defined('ABSPATH')) exit;

$settings = Ninja_QC_Settings::get_all();
$buttons = is_array($settings['buttons']) ? $settings['buttons'] : json_decode($settings['buttons'], true);
?>

<div class="nqc-admin-wrap">
    <div class="nqc-header">
        <div class="nqc-header-content">
            <div class="nqc-header-left">
                <h1>
                    <i class="fas fa-cog"></i>
                    <?php _e('Settings', 'ninja-quick-contact'); ?>
                </h1>
                <p class="nqc-subtitle"><?php _e('Configure your floating contact widget', 'ninja-quick-contact'); ?></p>
            </div>
            <div class="nqc-header-right">
                <button type="button" class="nqc-btn nqc-btn-primary" id="nqc-save-settings">
                    <i class="fas fa-save"></i>
                    <?php _e('Save Changes', 'ninja-quick-contact'); ?>
                </button>
            </div>
        </div>
    </div>

    <div class="nqc-content">
        <div class="nqc-row">
            <!-- Settings Form -->
            <div class="nqc-col-8">
                <form id="nqc-settings-form">
                    <!-- General Settings -->
                    <div class="nqc-card">
                        <div class="nqc-card-header">
                            <h2><i class="fas fa-sliders-h"></i> <?php _e('General Settings', 'ninja-quick-contact'); ?></h2>
                        </div>
                        <div class="nqc-card-body">
                            <div class="nqc-form-group">
                                <label class="nqc-toggle">
                                    <input type="checkbox" name="enabled" <?php checked($settings['enabled'], 1); ?>>
                                    <span class="nqc-toggle-slider"></span>
                                    <span class="nqc-toggle-label"><?php _e('Enable Widget', 'ninja-quick-contact'); ?></span>
                                </label>
                                <p class="nqc-help-text"><?php _e('Turn the floating contact widget on or off', 'ninja-quick-contact'); ?></p>
                            </div>

                            <div class="nqc-form-group">
                                <label class="nqc-toggle">
                                    <input type="checkbox" name="analytics_enabled" <?php checked($settings['analytics_enabled'], 1); ?>>
                                    <span class="nqc-toggle-slider"></span>
                                    <span class="nqc-toggle-label"><?php _e('Enable Analytics', 'ninja-quick-contact'); ?></span>
                                </label>
                                <p class="nqc-help-text"><?php _e('Track button clicks and user interactions', 'ninja-quick-contact'); ?></p>
                            </div>

                            <div class="nqc-form-group">
                                <label><?php _e('Widget Position', 'ninja-quick-contact'); ?></label>
                                <div class="nqc-position-grid">
                                    <label class="nqc-position-option">
                                        <input type="radio" name="position" value="top-left" <?php checked($settings['position'], 'top-left'); ?>>
                                        <div class="nqc-position-box">
                                            <i class="fas fa-circle"></i>
                                            <span><?php _e('Top Left', 'ninja-quick-contact'); ?></span>
                                        </div>
                                    </label>
                                    <label class="nqc-position-option">
                                        <input type="radio" name="position" value="top-right" <?php checked($settings['position'], 'top-right'); ?>>
                                        <div class="nqc-position-box">
                                            <i class="fas fa-circle"></i>
                                            <span><?php _e('Top Right', 'ninja-quick-contact'); ?></span>
                                        </div>
                                    </label>
                                    <label class="nqc-position-option">
                                        <input type="radio" name="position" value="bottom-left" <?php checked($settings['position'], 'bottom-left'); ?>>
                                        <div class="nqc-position-box">
                                            <i class="fas fa-circle"></i>
                                            <span><?php _e('Bottom Left', 'ninja-quick-contact'); ?></span>
                                        </div>
                                    </label>
                                    <label class="nqc-position-option">
                                        <input type="radio" name="position" value="bottom-right" <?php checked($settings['position'], 'bottom-right'); ?>>
                                        <div class="nqc-position-box">
                                            <i class="fas fa-circle"></i>
                                            <span><?php _e('Bottom Right', 'ninja-quick-contact'); ?></span>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <div class="nqc-form-row">
                                <div class="nqc-form-group">
                                    <label><?php _e('Language', 'ninja-quick-contact'); ?></label>
                                    <select name="language" class="nqc-select">
                                        <option value="en" <?php selected($settings['language'], 'en'); ?>>English</option>
                                        <option value="ar" <?php selected($settings['language'], 'ar'); ?>>العربية</option>
                                    </select>
                                </div>

                                <div class="nqc-form-group">
                                    <label><?php _e('Animation Style', 'ninja-quick-contact'); ?></label>
                                    <select name="animation" class="nqc-select">
                                        <option value="pulse" <?php selected($settings['animation'], 'pulse'); ?>><?php _e('Pulse', 'ninja-quick-contact'); ?></option>
                                        <option value="bounce" <?php selected($settings['animation'], 'bounce'); ?>><?php _e('Bounce', 'ninja-quick-contact'); ?></option>
                                        <option value="shake" <?php selected($settings['animation'], 'shake'); ?>><?php _e('Shake', 'ninja-quick-contact'); ?></option>
                                        <option value="none" <?php selected($settings['animation'], 'none'); ?>><?php _e('None', 'ninja-quick-contact'); ?></option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Main Button Customization -->
                    <div class="nqc-card">
                        <div class="nqc-card-header">
                            <h2><i class="fas fa-palette"></i> <?php _e('Main Button Customization', 'ninja-quick-contact'); ?></h2>
                        </div>
                        <div class="nqc-card-body">
                            <div class="nqc-form-row">
                                <div class="nqc-form-group">
                                    <label><?php _e('Main Icon', 'ninja-quick-contact'); ?></label>
                                    <div class="nqc-icon-picker">
                                        <input type="text" name="main_icon" value="<?php echo esc_attr($settings['main_icon']); ?>" class="nqc-input" placeholder="fas fa-comments">
                                        <div class="nqc-icon-preview">
                                            <i class="<?php echo esc_attr($settings['main_icon']); ?>"></i>
                                        </div>
                                    </div>
                                    <p class="nqc-help-text"><?php _e('Font Awesome icon class (e.g., fas fa-comments, fab fa-whatsapp)', 'ninja-quick-contact'); ?></p>
                                </div>

                                <div class="nqc-form-group">
                                    <label><?php _e('Main Color', 'ninja-quick-contact'); ?></label>
                                    <input type="text" name="main_color" value="<?php echo esc_attr($settings['main_color']); ?>" class="nqc-color-picker">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Buttons -->
                    <div class="nqc-card">
                        <div class="nqc-card-header">
                            <h2><i class="fas fa-th-large"></i> <?php _e('Contact Buttons', 'ninja-quick-contact'); ?></h2>
                            <p><?php _e('Drag to reorder, click to configure', 'ninja-quick-contact'); ?></p>
                        </div>
                        <div class="nqc-card-body">
                            <div id="nqc-buttons-list" class="nqc-buttons-sortable">
                                <?php foreach ($buttons as $index => $button): ?>
                                    <div class="nqc-button-item" data-index="<?php echo $index; ?>">
                                        <div class="nqc-button-handle">
                                            <i class="fas fa-grip-vertical"></i>
                                        </div>
                                        <div class="nqc-button-toggle">
                                            <label class="nqc-toggle-small">
                                                <input type="checkbox" class="nqc-button-enabled" <?php checked($button['enabled'], true); ?>>
                                                <span class="nqc-toggle-slider-small"></span>
                                            </label>
                                        </div>
                                        <div class="nqc-button-icon" style="background: <?php echo esc_attr($button['color']); ?>">
                                            <i class="<?php echo esc_attr($button['icon']); ?>"></i>
                                        </div>
                                        <div class="nqc-button-info">
                                            <div class="nqc-button-type"><?php echo ucfirst(esc_html($button['type'])); ?></div>
                                            <div class="nqc-button-label-small"><?php echo esc_html($button['label']); ?></div>
                                        </div>
                                        <button type="button" class="nqc-btn-icon nqc-button-edit" data-index="<?php echo $index; ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <input type="hidden" class="nqc-button-data" value="<?php echo esc_attr(json_encode($button)); ?>">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Custom CSS -->
                    <div class="nqc-card">
                        <div class="nqc-card-header">
                            <h2><i class="fas fa-code"></i> <?php _e('Custom CSS', 'ninja-quick-contact'); ?></h2>
                        </div>
                        <div class="nqc-card-body">
                            <div class="nqc-form-group">
                                <textarea name="custom_css" rows="10" class="nqc-textarea nqc-code" placeholder="/* Add your custom CSS here */"><?php echo esc_textarea($settings['custom_css']); ?></textarea>
                                <p class="nqc-help-text"><?php _e('Add custom CSS to override default styles', 'ninja-quick-contact'); ?></p>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Preview Panel -->
            <div class="nqc-col-4">
                <div class="nqc-card nqc-sticky">
                    <div class="nqc-card-header">
                        <h2><i class="fas fa-eye"></i> <?php _e('Live Preview', 'ninja-quick-contact'); ?></h2>
                    </div>
                    <div class="nqc-card-body">
                        <div class="nqc-preview-container">
                            <div id="nqc-preview-widget" class="nqc-preview-widget">
                                <!-- Preview will be rendered here -->
                            </div>
                        </div>
                        <p class="nqc-help-text"><?php _e('This is how your widget will look on the website', 'ninja-quick-contact'); ?></p>
                    </div>
                </div>

                <div class="nqc-card nqc-sticky">
                    <div class="nqc-card-header">
                        <h2><i class="fas fa-info-circle"></i> <?php _e('Quick Tips', 'ninja-quick-contact'); ?></h2>
                    </div>
                    <div class="nqc-card-body">
                        <ul class="nqc-tips-list">
                            <li><i class="fas fa-check"></i> <?php _e('Drag buttons to reorder them', 'ninja-quick-contact'); ?></li>
                            <li><i class="fas fa-check"></i> <?php _e('Use official brand colors for consistency', 'ninja-quick-contact'); ?></li>
                            <li><i class="fas fa-check"></i> <?php _e('Enable analytics to track performance', 'ninja-quick-contact'); ?></li>
                            <li><i class="fas fa-check"></i> <?php _e('Test on mobile devices', 'ninja-quick-contact'); ?></li>
                        </ul>
                    </div>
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

<!-- Button Edit Modal -->
<div id="nqc-button-modal" class="nqc-modal">
    <div class="nqc-modal-content">
        <div class="nqc-modal-header">
            <h2><i class="fas fa-edit"></i> <?php _e('Edit Button', 'ninja-quick-contact'); ?></h2>
            <button type="button" class="nqc-modal-close"><i class="fas fa-times"></i></button>
        </div>
        <div class="nqc-modal-body">
            <form id="nqc-button-edit-form">
                <input type="hidden" id="nqc-button-index">

                <div class="nqc-form-group">
                    <label><?php _e('Button Type', 'ninja-quick-contact'); ?></label>
                    <input type="text" id="nqc-button-type" class="nqc-input" readonly>
                </div>

                <div class="nqc-form-group">
                    <label><?php _e('Label', 'ninja-quick-contact'); ?></label>
                    <input type="text" id="nqc-button-label" class="nqc-input" placeholder="Button Label">
                </div>

                <div class="nqc-form-row">
                    <div class="nqc-form-group">
                        <label><?php _e('Icon', 'ninja-quick-contact'); ?></label>
                        <input type="text" id="nqc-button-icon" class="nqc-input" placeholder="fa-phone">
                    </div>

                    <div class="nqc-form-group">
                        <label><?php _e('Color', 'ninja-quick-contact'); ?></label>
                        <input type="text" id="nqc-button-color" class="nqc-color-picker">
                    </div>
                </div>

                <div class="nqc-form-group">
                    <label><?php _e('Value/Link', 'ninja-quick-contact'); ?></label>
                    <input type="text" id="nqc-button-value" class="nqc-input" placeholder="">
                    <p class="nqc-help-text" id="nqc-button-value-help"></p>
                </div>

                <div class="nqc-form-group" id="nqc-button-message-group" style="display:none;">
                    <label><?php _e('Default Message (WhatsApp)', 'ninja-quick-contact'); ?></label>
                    <textarea id="nqc-button-message" class="nqc-textarea" rows="3" placeholder="Hello! I need help"></textarea>
                </div>
            </form>
        </div>
        <div class="nqc-modal-footer">
            <button type="button" class="nqc-btn nqc-btn-secondary nqc-modal-close"><?php _e('Cancel', 'ninja-quick-contact'); ?></button>
            <button type="button" class="nqc-btn nqc-btn-primary" id="nqc-button-save"><?php _e('Save Button', 'ninja-quick-contact'); ?></button>
        </div>
    </div>
</div>

<div class="nqc-modal-backdrop"></div>
