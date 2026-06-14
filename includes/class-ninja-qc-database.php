<?php
/**
 * Database Operations
 */

if (!defined('ABSPATH')) {
    exit;
}

class Ninja_QC_Database {

    /**
     * Get table name
     */
    public static function get_table_name() {
        global $wpdb;
        return $wpdb->prefix . 'ninja_qc_analytics';
    }

    /**
     * Insert analytics record
     */
    public static function insert_analytics($data) {
        global $wpdb;

        $table_name = self::get_table_name();

        $user_agent = sanitize_text_field($_SERVER['HTTP_USER_AGENT'] ?? '');
        $device_info = self::detect_device($user_agent);

        $wpdb->insert(
            $table_name,
            [
                'button_type' => sanitize_text_field($data['button_type']),
                'button_label' => sanitize_text_field($data['button_label'] ?? ''),
                'user_ip' => self::get_user_ip(),
                'user_agent' => $user_agent,
                'device_type' => $device_info['device'],
                'browser' => $device_info['browser'],
                'page_url' => esc_url_raw($data['page_url'] ?? ''),
                'referrer' => esc_url_raw($data['referrer'] ?? ''),
                'timestamp' => current_time('mysql')
            ],
            ['%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s']
        );

        return $wpdb->insert_id;
    }

    /**
     * Get analytics data
     */
    public static function get_analytics($args = []) {
        global $wpdb;

        $table_name = self::get_table_name();

        $defaults = [
            'date_from' => '',
            'date_to' => '',
            'button_type' => '',
            'limit' => 100,
            'offset' => 0
        ];

        $args = wp_parse_args($args, $defaults);

        $where = ['1=1'];

        if (!empty($args['date_from'])) {
            $where[] = $wpdb->prepare('timestamp >= %s', $args['date_from']);
        }

        if (!empty($args['date_to'])) {
            $where[] = $wpdb->prepare('timestamp <= %s', $args['date_to']);
        }

        if (!empty($args['button_type'])) {
            $where[] = $wpdb->prepare('button_type = %s', $args['button_type']);
        }

        $where_clause = implode(' AND ', $where);

        $query = "SELECT * FROM $table_name
                  WHERE $where_clause
                  ORDER BY timestamp DESC
                  LIMIT {$args['limit']}
                  OFFSET {$args['offset']}";

        return $wpdb->get_results($query);
    }

    /**
     * Get analytics stats
     */
    public static function get_stats($date_from = '', $date_to = '') {
        global $wpdb;

        $table_name = self::get_table_name();

        $where = ['1=1'];

        if (!empty($date_from)) {
            $where[] = $wpdb->prepare('timestamp >= %s', $date_from);
        }

        if (!empty($date_to)) {
            $where[] = $wpdb->prepare('timestamp <= %s', $date_to);
        }

        $where_clause = implode(' AND ', $where);

        // Total clicks
        $total_clicks = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE $where_clause");

        // Clicks by type (مفصل لكل أيقونة)
        $clicks_by_type = $wpdb->get_results(
            "SELECT button_type, button_label, COUNT(*) as count
             FROM $table_name
             WHERE $where_clause
             GROUP BY button_type, button_label
             ORDER BY count DESC"
        );

        // Clicks by date
        $clicks_by_date = $wpdb->get_results(
            "SELECT DATE(timestamp) as date, COUNT(*) as count
             FROM $table_name
             WHERE $where_clause
             GROUP BY DATE(timestamp)
             ORDER BY date DESC
             LIMIT 30"
        );

        // Clicks by device
        $clicks_by_device = $wpdb->get_results(
            "SELECT device_type, COUNT(*) as count
             FROM $table_name
             WHERE $where_clause
             GROUP BY device_type
             ORDER BY count DESC"
        );

        // Clicks by browser
        $clicks_by_browser = $wpdb->get_results(
            "SELECT browser, COUNT(*) as count
             FROM $table_name
             WHERE $where_clause
             GROUP BY browser
             ORDER BY count DESC"
        );

        // Top pages
        $top_pages = $wpdb->get_results(
            "SELECT page_url, COUNT(*) as count
             FROM $table_name
             WHERE $where_clause AND page_url != ''
             GROUP BY page_url
             ORDER BY count DESC
             LIMIT 10"
        );

        return [
            'total_clicks' => $total_clicks,
            'clicks_by_type' => $clicks_by_type,
            'clicks_by_date' => $clicks_by_date,
            'clicks_by_device' => $clicks_by_device,
            'clicks_by_browser' => $clicks_by_browser,
            'top_pages' => $top_pages
        ];
    }

    /**
     * Get user IP
     */
    private static function get_user_ip() {
        $ip = '';

        if (isset($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } elseif (isset($_SERVER['REMOTE_ADDR'])) {
            $ip = $_SERVER['REMOTE_ADDR'];
        }

        return sanitize_text_field($ip);
    }

    /**
     * Detect device and browser from user agent
     */
    private static function detect_device($user_agent) {
        $device = 'desktop';
        $browser = 'other';

        // Detect device type
        if (preg_match('/mobile|android|iphone|ipad|ipod|blackberry|iemobile|opera mini/i', $user_agent)) {
            if (preg_match('/ipad|android(?!.*mobile)/i', $user_agent)) {
                $device = 'tablet';
            } else {
                $device = 'mobile';
            }
        }

        // Detect browser
        if (strpos($user_agent, 'Firefox') !== false) {
            $browser = 'Firefox';
        } elseif (strpos($user_agent, 'Edg') !== false) {
            $browser = 'Edge';
        } elseif (strpos($user_agent, 'Chrome') !== false) {
            $browser = 'Chrome';
        } elseif (strpos($user_agent, 'Safari') !== false) {
            $browser = 'Safari';
        } elseif (strpos($user_agent, 'Opera') !== false || strpos($user_agent, 'OPR') !== false) {
            $browser = 'Opera';
        } elseif (strpos($user_agent, 'MSIE') !== false || strpos($user_agent, 'Trident') !== false) {
            $browser = 'IE';
        }

        return [
            'device' => $device,
            'browser' => $browser
        ];
    }

    /**
     * Delete old records
     */
    public static function delete_old_records($days = 90) {
        global $wpdb;

        $table_name = self::get_table_name();
        $date = date('Y-m-d H:i:s', strtotime("-$days days"));

        $wpdb->query(
            $wpdb->prepare(
                "DELETE FROM $table_name WHERE timestamp < %s",
                $date
            )
        );
    }
}
