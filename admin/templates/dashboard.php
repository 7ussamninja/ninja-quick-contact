<?php
if (!defined('ABSPATH')) exit;

$stats = Ninja_QC_Analytics::get_stats();
$settings = Ninja_QC_Settings::get_all();
?>

<div class="nqc-admin-wrap">
    <div class="nqc-header">
        <div class="nqc-header-content">
            <div class="nqc-header-left">
                <h1>
                    <i class="fas fa-comments"></i>
                    <?php _e('Ninja Quick Contact', 'ninja-quick-contact'); ?>
                </h1>
                <p class="nqc-subtitle"><?php _e('Professional Floating Contact Widget', 'ninja-quick-contact'); ?></p>
            </div>
            <div class="nqc-header-right">
                <span class="nqc-version">v<?php echo NINJA_QC_VERSION; ?></span>
                <span class="nqc-status <?php echo $settings['enabled'] ? 'active' : 'inactive'; ?>">
                    <i class="fas fa-circle"></i>
                    <?php echo $settings['enabled'] ? __('Active', 'ninja-quick-contact') : __('Inactive', 'ninja-quick-contact'); ?>
                </span>
            </div>
        </div>
    </div>

    <div class="nqc-content">
        <!-- Stats Overview -->
        <div class="nqc-stats-grid">
            <div class="nqc-stat-card">
                <div class="nqc-stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <i class="fas fa-mouse-pointer"></i>
                </div>
                <div class="nqc-stat-content">
                    <div class="nqc-stat-value"><?php echo number_format($stats['total_clicks']); ?></div>
                    <div class="nqc-stat-label"><?php _e('Total Clicks', 'ninja-quick-contact'); ?></div>
                </div>
            </div>

            <div class="nqc-stat-card">
                <div class="nqc-stat-icon" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <div class="nqc-stat-content">
                    <?php
                    $today_clicks = 0;
                    foreach ($stats['clicks_by_date'] as $item) {
                        if ($item->date == date('Y-m-d')) {
                            $today_clicks = $item->count;
                            break;
                        }
                    }
                    ?>
                    <div class="nqc-stat-value"><?php echo number_format($today_clicks); ?></div>
                    <div class="nqc-stat-label"><?php _e('Today', 'ninja-quick-contact'); ?></div>
                </div>
            </div>

            <div class="nqc-stat-card">
                <div class="nqc-stat-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <i class="fas fa-hand-pointer"></i>
                </div>
                <div class="nqc-stat-content">
                    <div class="nqc-stat-value"><?php echo count($stats['clicks_by_type']); ?></div>
                    <div class="nqc-stat-label"><?php _e('Active Buttons', 'ninja-quick-contact'); ?></div>
                </div>
            </div>

            <div class="nqc-stat-card">
                <div class="nqc-stat-icon" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                    <i class="fas fa-star"></i>
                </div>
                <div class="nqc-stat-content">
                    <?php
                    $top_button = !empty($stats['clicks_by_type']) ? $stats['clicks_by_type'][0]->button_type : 'N/A';
                    ?>
                    <div class="nqc-stat-value"><?php echo ucfirst($top_button); ?></div>
                    <div class="nqc-stat-label"><?php _e('Most Popular', 'ninja-quick-contact'); ?></div>
                </div>
            </div>
        </div>

        <div class="nqc-row">
            <!-- Clicks by Type -->
            <div class="nqc-col-8">
                <div class="nqc-card">
                    <div class="nqc-card-header">
                        <h2><i class="fas fa-chart-bar"></i> <?php _e('Clicks by Button Type', 'ninja-quick-contact'); ?></h2>
                    </div>
                    <div class="nqc-card-body">
                        <canvas id="nqc-clicks-chart" height="80"></canvas>
                    </div>
                </div>
            </div>

            <!-- Top Buttons -->
            <div class="nqc-col-4">
                <div class="nqc-card">
                    <div class="nqc-card-header">
                        <h2><i class="fas fa-trophy"></i> <?php _e('Top Buttons', 'ninja-quick-contact'); ?></h2>
                    </div>
                    <div class="nqc-card-body">
                        <div class="nqc-top-buttons">
                            <?php if (!empty($stats['clicks_by_type'])): ?>
                                <?php foreach (array_slice($stats['clicks_by_type'], 0, 5) as $index => $item): ?>
                                    <div class="nqc-top-button-item">
                                        <div class="nqc-top-button-rank"><?php echo $index + 1; ?></div>
                                        <div class="nqc-top-button-info">
                                            <div class="nqc-top-button-name">
                                                <i class="fas fa-<?php echo esc_attr($item->button_type); ?>"></i>
                                                <?php echo ucfirst(esc_html($item->button_type)); ?>
                                            </div>
                                            <div class="nqc-top-button-count"><?php echo number_format($item->count); ?> <?php _e('clicks', 'ninja-quick-contact'); ?></div>
                                        </div>
                                        <div class="nqc-top-button-progress">
                                            <?php $percentage = ($item->count / $stats['total_clicks']) * 100; ?>
                                            <div class="nqc-progress-bar" style="width: <?php echo $percentage; ?>%"></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="nqc-no-data"><?php _e('No data available yet.', 'ninja-quick-contact'); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="nqc-card">
            <div class="nqc-card-header">
                <h2><i class="fas fa-bolt"></i> <?php _e('Quick Actions', 'ninja-quick-contact'); ?></h2>
            </div>
            <div class="nqc-card-body">
                <div class="nqc-quick-actions">
                    <a href="<?php echo admin_url('admin.php?page=ninja-quick-contact-settings'); ?>" class="nqc-action-btn">
                        <i class="fas fa-cog"></i>
                        <span><?php _e('Configure Settings', 'ninja-quick-contact'); ?></span>
                    </a>
                    <a href="<?php echo admin_url('admin.php?page=ninja-quick-contact-analytics'); ?>" class="nqc-action-btn">
                        <i class="fas fa-chart-line"></i>
                        <span><?php _e('View Analytics', 'ninja-quick-contact'); ?></span>
                    </a>
                    <a href="<?php echo admin_url('admin.php?page=ninja-quick-contact-pixels'); ?>" class="nqc-action-btn">
                        <i class="fas fa-code"></i>
                        <span><?php _e('Pixel Events', 'ninja-quick-contact'); ?></span>
                    </a>
                    <a href="https://github.com/7ussamninja" target="_blank" rel="noopener noreferrer" class="nqc-action-btn">
                        <i class="fas fa-life-ring"></i>
                        <span><?php esc_html_e('Get Support', 'ninja-quick-contact'); ?></span>
                    </a>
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

<script>
jQuery(document).ready(function($) {
    // Initialize chart
    <?php if (!empty($stats['clicks_by_type'])): ?>
        var ctx = document.getElementById('nqc-clicks-chart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_map(function($item) { return ucfirst($item->button_type); }, $stats['clicks_by_type'])); ?>,
                datasets: [{
                    label: '<?php _e('Clicks', 'ninja-quick-contact'); ?>',
                    data: <?php echo json_encode(array_map(function($item) { return $item->count; }, $stats['clicks_by_type'])); ?>,
                    backgroundColor: [
                        'rgba(102, 126, 234, 0.8)',
                        'rgba(17, 153, 142, 0.8)',
                        'rgba(37, 211, 102, 0.8)',
                        'rgba(255, 123, 123, 0.8)',
                        'rgba(0, 136, 204, 0.8)',
                        'rgba(24, 119, 242, 0.8)',
                        'rgba(228, 64, 95, 0.8)',
                        'rgba(29, 161, 242, 0.8)'
                    ],
                    borderColor: [
                        'rgba(102, 126, 234, 1)',
                        'rgba(17, 153, 142, 1)',
                        'rgba(37, 211, 102, 1)',
                        'rgba(255, 123, 123, 1)',
                        'rgba(0, 136, 204, 1)',
                        'rgba(24, 119, 242, 1)',
                        'rgba(228, 64, 95, 1)',
                        'rgba(29, 161, 242, 1)'
                    ],
                    borderWidth: 2,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    <?php endif; ?>
});
</script>
