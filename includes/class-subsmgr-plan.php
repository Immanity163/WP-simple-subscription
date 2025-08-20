<?php
if (!defined('ABSPATH')) exit;

class Subsmgr_Plan {

    public static function register() {
        register_post_type('subscription_plan', [
            'label' => 'Subscription Plans',
            'public' => true,
            'supports' => ['title', 'editor', 'thumbnail'],
            'show_in_menu' => true,
        ]);

        // Колонки в админке
        add_filter('manage_subscription_plan_posts_columns', [__CLASS__, 'set_custom_columns']);
        add_action('manage_subscription_plan_posts_custom_column', [__CLASS__, 'custom_column'], 10, 2);

        // Мета-боксы
        add_action('add_meta_boxes', [__CLASS__, 'add_meta_boxes']);
        add_action('save_post_subscription_plan', [__CLASS__, 'save_meta_boxes']);
    }

    // --- Колонки в админке ---
    public static function set_custom_columns($columns) {
        $columns['price'] = 'Price ($)';
        $columns['duration'] = 'Duration (days)';
        $columns['access_level'] = 'Access Level';
        return $columns;
    }

    public static function custom_column($column, $post_id) {
        if($column == 'price') echo esc_html(get_post_meta($post_id, '_subsmgr_price', true));
        if($column == 'duration') echo esc_html(get_post_meta($post_id, '_subsmgr_duration', true));
        if($column == 'access_level') echo esc_html(get_post_meta($post_id, '_subsmgr_access_level', true));
    }

    // --- Мета-боксы ---
    public static function add_meta_boxes() {
        add_meta_box(
            'subsmgr_plan_details',
            'Plan Details',
            [__CLASS__, 'render_meta_box'],
            'subscription_plan',
            'normal',
            'high'
        );
    }

    public static function render_meta_box($post) {
        $price = get_post_meta($post->ID, '_subsmgr_price', true);
        $duration = get_post_meta($post->ID, '_subsmgr_duration', true);
        $access = get_post_meta($post->ID, '_subsmgr_access_level', true);
        ?>
        <p>
            <label>Price ($): <input type="number" name="subsmgr_price" value="<?php echo esc_attr($price); ?>"></label>
        </p>
        <p>
            <label>Duration (days): <input type="number" name="subsmgr_duration" value="<?php echo esc_attr($duration); ?>"></label>
        </p>
        <p>
            <label>Access Level: 
                <select name="subsmgr_access_level">
                    <option value="free" <?php selected($access, 'free'); ?>>Free</option>
                    <option value="pro" <?php selected($access, 'pro'); ?>>Pro</option>
                    <option value="premium" <?php selected($access, 'premium'); ?>>Premium</option>
                </select>
            </label>
        </p>
        <?php
    }

    public static function save_meta_boxes($post_id) {
        if(isset($_POST['subsmgr_price'])) {
            update_post_meta($post_id, '_subsmgr_price', floatval($_POST['subsmgr_price']));
        }
        if(isset($_POST['subsmgr_duration'])) {
            update_post_meta($post_id, '_subsmgr_duration', intval($_POST['subsmgr_duration']));
        }
        if(isset($_POST['subsmgr_access_level'])) {
            update_post_meta($post_id, '_subsmgr_access_level', sanitize_text_field($_POST['subsmgr_access_level']));
        }
    }

}
?>