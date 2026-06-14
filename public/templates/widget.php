<?php
/**
 * Widget Template
 */

if (!defined('ABSPATH')) exit;

// Get position class
$position_class = 'nqc-position-' . esc_attr($settings['position']);

// Get animation class
$animation_class = 'nqc-animation-' . esc_attr($settings['animation']);

// Get main icon - check if custom SVG or preset
$main_icon_html = '';
if (!empty($settings['main_icon_type']) && $settings['main_icon_type'] === 'custom' && !empty($settings['main_icon_custom_svg'])) {
    // Use custom SVG
    $main_icon_html = $settings['main_icon_custom_svg'];
} else {
    // Use preset icon - extract icon name from Font Awesome class
    // Support both old format "fa-phone" and new format "fas fa-phone"
    $main_icon_name = $settings['main_icon'];

    // Remove fas/fab/far prefix and fa- prefix
    $main_icon_name = preg_replace('/^(fas|fab|far)\s+/', '', $main_icon_name);
    $main_icon_name = preg_replace('/^fa-/', '', $main_icon_name);

    $main_icon_html = Ninja_QC_Icons::get($main_icon_name, 'nqc-main-icon');
}
?>

<!-- Ninja Quick Contact Widget -->
<div id="nqc-floating-widget" class="<?php echo $position_class; ?>">
    <!-- Main Button -->
    <button
        type="button"
        class="nqc-button nqc-main-button <?php echo $animation_class; ?>"
        style="background: <?php echo esc_attr($settings['main_color']); ?>;"
        aria-label="<?php echo esc_attr__('Open contact menu', 'ninja-quick-contact'); ?>"
        aria-expanded="false"
        role="button"
        tabindex="0"
    >
        <?php echo $main_icon_html; ?>
    </button>

    <!-- Contact Options -->
    <div class="nqc-contact-options" role="menu">
        <?php foreach ($buttons as $button):
            // Extract icon name from Font Awesome class
            // Support both old format "fa-phone" and new format "fas fa-phone"
            $icon_name = $button['icon'];

            // Remove fas/fab/far prefix and fa- prefix
            $icon_name = preg_replace('/^(fas|fab|far)\s+/', '', $icon_name);
            $icon_name = preg_replace('/^fa-/', '', $icon_name);
        ?>
            <button
                type="button"
                class="nqc-button nqc-option-button"
                style="background: <?php echo esc_attr($button['color']); ?>;"
                data-type="<?php echo esc_attr($button['type']); ?>"
                data-value="<?php echo esc_attr($button['value'] ?? ''); ?>"
                data-label="<?php echo esc_attr($button['label']); ?>"
                data-message="<?php echo esc_attr($button['message'] ?? ''); ?>"
                aria-label="<?php echo esc_attr($button['label']); ?>"
                role="menuitem"
                tabindex="-1"
            >
                <?php echo Ninja_QC_Icons::get($icon_name, 'nqc-option-icon'); ?>
                <span class="nqc-tooltip"><?php echo esc_html($button['label']); ?></span>
            </button>
        <?php endforeach; ?>
    </div>

    <!-- Overlay -->
    <div class="nqc-overlay" role="presentation"></div>
</div>
<!-- Ninja Quick Contact - https://github.com/7ussamninja -->
