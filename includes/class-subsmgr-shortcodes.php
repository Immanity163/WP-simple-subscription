<?php 
class Subsmgr_Shortcodes {
    public static function account() {
        $user_id = get_current_user_id();
        if (!$user_id) return "<p>Войдите, чтобы увидеть подписку.</p>";

        global $wpdb;
        $table = $wpdb->prefix . "subscriptions";
        $sub = $wpdb->get_row(
            $wpdb->prepare("SELECT * FROM $table WHERE user_id=%d ORDER BY id DESC LIMIT 1", $user_id)
        );

        if ($sub) {
            return "<p>Ваш план: {$sub->plan_id}, до {$sub->end_date}</p>";
        } else {
            return "<p>У вас нет подписки.</p>";
        }
    }

    public static function button($atts) {
        $atts = shortcode_atts(['plan' => 0], $atts);
        $plan_id = (int)$atts['plan'];
        return "<a href='".site_url("?buy_plan=$plan_id")."' class='button'>Купить план</a>";
    }
}
?>