<?php 
class Subsmgr_Payments {
    public static function init() {
        add_action('init', [__CLASS__, 'process']);
    }

    public static function process() {
        if (isset($_GET['buy_plan']) && is_user_logged_in()) {
            global $wpdb;
            $table = $wpdb->prefix . "subscriptions";
            $user_id = get_current_user_id();
            $plan_id = intval($_GET['buy_plan']);
            $start = current_time('mysql');
            $end = date('Y-m-d H:i:s', strtotime('+30 days'));

            $wpdb->insert($table, [
                'user_id' => $user_id,
                'plan_id' => $plan_id,
                'status' => 'active',
                'start_date' => $start,
                'end_date' => $end
            ]);
            wp_redirect(site_url('/account'));
            exit;
        }
    }
}
Subsmgr_Payments::init();
?>