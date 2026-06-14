<?php
if (!defined('ABSPATH')) exit;

$stats = Ninja_QC_Analytics::get_stats();
?>

<div class="nqc-admin-wrap">
    <div class="nqc-header">
        <div class="nqc-header-content">
            <div class="nqc-header-left">
                <h1>
                    <i class="fas fa-chart-line"></i>
                    <?php _e('Analytics', 'ninja-quick-contact'); ?>
                </h1>
                <p class="nqc-subtitle"><?php _e('Track and analyze user interactions', 'ninja-quick-contact'); ?></p>
            </div>
            <div class="nqc-header-right">
                <button type="button" class="nqc-btn nqc-btn-secondary" id="nqc-export-analytics">
                    <i class="fas fa-download"></i>
                    <?php _e('Export Data', 'ninja-quick-contact'); ?>
                </button>
            </div>
        </div>
    </div>

    <div class="nqc-content">
        <!-- Date Filter -->
        <div class="nqc-card">
            <div class="nqc-card-body">
                <div class="nqc-date-filter">
                    <div class="nqc-form-group">
                        <label><?php _e('Date Range', 'ninja-quick-contact'); ?></label>
                        <select id="nqc-date-range" class="nqc-select">
                            <option value="today"><?php _e('Today', 'ninja-quick-contact'); ?></option>
                            <option value="yesterday"><?php _e('Yesterday', 'ninja-quick-contact'); ?></option>
                            <option value="last7days" selected><?php _e('Last 7 Days', 'ninja-quick-contact'); ?></option>
                            <option value="last30days"><?php _e('Last 30 Days', 'ninja-quick-contact'); ?></option>
                            <option value="thismonth"><?php _e('This Month', 'ninja-quick-contact'); ?></option>
                            <option value="lastmonth"><?php _e('Last Month', 'ninja-quick-contact'); ?></option>
                            <option value="custom"><?php _e('Custom Range', 'ninja-quick-contact'); ?></option>
                        </select>
                    </div>
                    <div class="nqc-form-group" id="nqc-custom-dates" style="display:none;">
                        <label><?php _e('From', 'ninja-quick-contact'); ?></label>
                        <input type="date" id="nqc-date-from" class="nqc-input">
                    </div>
                    <div class="nqc-form-group" id="nqc-custom-dates-to" style="display:none;">
                        <label><?php _e('To', 'ninja-quick-contact'); ?></label>
                        <input type="date" id="nqc-date-to" class="nqc-input">
                    </div>
                    <div class="nqc-form-group">
                        <label>&nbsp;</label>
                        <button type="button" class="nqc-btn nqc-btn-primary" id="nqc-apply-filter">
                            <i class="fas fa-filter"></i>
                            <?php _e('Apply Filter', 'ninja-quick-contact'); ?>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="nqc-stats-grid">
            <div class="nqc-stat-card">
                <div class="nqc-stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <i class="fas fa-mouse-pointer"></i>
                </div>
                <div class="nqc-stat-content">
                    <div class="nqc-stat-value" id="stat-total-clicks"><?php echo number_format($stats['total_clicks']); ?></div>
                    <div class="nqc-stat-label"><?php _e('Total Clicks', 'ninja-quick-contact'); ?></div>
                </div>
            </div>

            <div class="nqc-stat-card">
                <div class="nqc-stat-icon" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="nqc-stat-content">
                    <?php
                    $avg_per_day = 0;
                    if (!empty($stats['clicks_by_date'])) {
                        $total_days = count($stats['clicks_by_date']);
                        $avg_per_day = $total_days > 0 ? round($stats['total_clicks'] / $total_days, 1) : 0;
                    }
                    ?>
                    <div class="nqc-stat-value" id="stat-avg-clicks"><?php echo $avg_per_day; ?></div>
                    <div class="nqc-stat-label"><?php _e('Avg. per Day', 'ninja-quick-contact'); ?></div>
                </div>
            </div>

            <div class="nqc-stat-card">
                <div class="nqc-stat-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <i class="fas fa-fire"></i>
                </div>
                <div class="nqc-stat-content">
                    <?php
                    $max_clicks = 0;
                    if (!empty($stats['clicks_by_date'])) {
                        $max_clicks = max(array_map(function($item) { return $item->count; }, $stats['clicks_by_date']));
                    }
                    ?>
                    <div class="nqc-stat-value" id="stat-best-day"><?php echo $max_clicks; ?></div>
                    <div class="nqc-stat-label"><?php _e('Best Day', 'ninja-quick-contact'); ?></div>
                </div>
            </div>

            <div class="nqc-stat-card">
                <div class="nqc-stat-icon" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                    <i class="fas fa-trophy"></i>
                </div>
                <div class="nqc-stat-content">
                    <?php
                    $conversion_rate = 0;
                    if ($stats['total_clicks'] > 0) {
                        // Simple conversion estimation
                        $conversion_rate = round(($stats['total_clicks'] / max($stats['total_clicks'], 100)) * 100, 1);
                    }
                    ?>
                    <div class="nqc-stat-value" id="stat-conversion"><?php echo $conversion_rate; ?>%</div>
                    <div class="nqc-stat-label"><?php _e('Engagement', 'ninja-quick-contact'); ?></div>
                </div>
            </div>
        </div>

        <div class="nqc-row">
            <!-- Clicks Over Time Chart -->
            <div class="nqc-col-12">
                <div class="nqc-card">
                    <div class="nqc-card-header">
                        <h2><i class="fas fa-chart-area"></i> <?php _e('Clicks Over Time', 'ninja-quick-contact'); ?></h2>
                    </div>
                    <div class="nqc-card-body">
                        <canvas id="nqc-timeline-chart" height="60"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="nqc-row">
            <!-- Button Performance -->
            <div class="nqc-col-6">
                <div class="nqc-card">
                    <div class="nqc-card-header">
                        <h2><i class="fas fa-chart-pie"></i> <?php _e('Button Performance', 'ninja-quick-contact'); ?></h2>
                    </div>
                    <div class="nqc-card-body">
                        <canvas id="nqc-performance-chart" height="100"></canvas>
                    </div>
                </div>
            </div>

            <!-- Detailed Stats -->
            <div class="nqc-col-6">
                <div class="nqc-card">
                    <div class="nqc-card-header">
                        <h2><i class="fas fa-list"></i> <?php _e('Detailed Statistics', 'ninja-quick-contact'); ?></h2>
                    </div>
                    <div class="nqc-card-body">
                        <table class="nqc-table">
                            <thead>
                                <tr>
                                    <th><?php _e('Button', 'ninja-quick-contact'); ?></th>
                                    <th><?php _e('Clicks', 'ninja-quick-contact'); ?></th>
                                    <th><?php _e('Share', 'ninja-quick-contact'); ?></th>
                                </tr>
                            </thead>
                            <tbody id="nqc-stats-table">
                                <?php if (!empty($stats['clicks_by_type'])): ?>
                                    <?php foreach ($stats['clicks_by_type'] as $item): ?>
                                        <tr>
                                            <td>
                                                <i class="fas fa-<?php echo esc_attr($item->button_type); ?>"></i>
                                                <?php echo ucfirst(esc_html($item->button_type)); ?>
                                            </td>
                                            <td><strong><?php echo number_format($item->count); ?></strong></td>
                                            <td>
                                                <?php $percentage = ($item->count / $stats['total_clicks']) * 100; ?>
                                                <span class="nqc-percentage"><?php echo round($percentage, 1); ?>%</span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="nqc-no-data"><?php _e('No data available', 'ninja-quick-contact'); ?></td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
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

<script>
jQuery(document).ready(function($) {
    // Initialize charts
    <?php if (!empty($stats['clicks_by_date'])): ?>
        // Timeline Chart
        var timelineCtx = document.getElementById('nqc-timeline-chart').getContext('2d');
        new Chart(timelineCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_reverse(array_map(function($item) {
                    return date('M d', strtotime($item->date));
                }, $stats['clicks_by_date']))); ?>,
                datasets: [{
                    label: '<?php _e('Clicks', 'ninja-quick-contact'); ?>',
                    data: <?php echo json_encode(array_reverse(array_map(function($item) {
                        return $item->count;
                    }, $stats['clicks_by_date']))); ?>,
                    borderColor: 'rgba(102, 126, 234, 1)',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: 'rgba(102, 126, 234, 1)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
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

    <?php if (!empty($stats['clicks_by_type'])): ?>
        // Performance Chart
        var performanceCtx = document.getElementById('nqc-performance-chart').getContext('2d');
        new Chart(performanceCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode(array_map(function($item) {
                    return ucfirst($item->button_type);
                }, $stats['clicks_by_type'])); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_map(function($item) {
                        return $item->count;
                    }, $stats['clicks_by_type'])); ?>,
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
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    <?php endif; ?>

    // Date range filter
    $('#nqc-date-range').on('change', function() {
        if ($(this).val() === 'custom') {
            $('#nqc-custom-dates, #nqc-custom-dates-to').show();
        } else {
            $('#nqc-custom-dates, #nqc-custom-dates-to').hide();
        }
    });

    // Export analytics
    $('#nqc-export-analytics').on('click', function() {
        var dateFrom = $('#nqc-date-from').val() || '';
        var dateTo = $('#nqc-date-to').val() || '';
        var url = ninjaQcAdmin.ajaxUrl + '?action=ninja_qc_export_analytics&nonce=' + ninjaQcAdmin.nonce;

        if (dateFrom) url += '&date_from=' + dateFrom;
        if (dateTo) url += '&date_to=' + dateTo;

        window.location.href = url;
    });
});
</script>
