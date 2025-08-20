<?php
class Subsmgr_Activator {
    public static function activate() {
        global $wpdb;
        $table = $wpdb->prefix . "subscriptions";
        $charset = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            user_id BIGINT(20) UNSIGNED NOT NULL,
            plan_id BIGINT(20) UNSIGNED NOT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'active',
            start_date DATETIME NOT NULL,
            end_date DATETIME NOT NULL,
            PRIMARY KEY  (id)
        ) $charset;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
}
