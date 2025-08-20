<?php 
class Subsmgr_Access {
    public static function restrict_content($content) {
        if (is_singular('post')) {
            $user_id = get_current_user_id();
            if (!self::has_active_subscription($user_id)) {
                return '<p>Контент доступен только для Pro-подписчиков.</p>';
            }
        }
        return $content;
    }

    public static function has_active_subscription($user_id) {
        global $wpdb;
        $table = $wpdb->prefix . "subscriptions";
        $now = current_time('mysql');
        return $wpdb->get_var(
            $wpdb->prepare("SELECT COUNT(*) FROM $table 
                WHERE user_id=%d AND status='active' AND end_date > %s",
                $user_id, $now)
        ) > 0;
    }
}
add_filter('the_content', ['Subsmgr_Access', 'restrict_content']);
?>