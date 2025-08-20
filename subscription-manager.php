<?php
/**
 * Plugin Name: Subscription Manager
 * Description: MVP плагина подписок (Free/Pro).
 * Version: 0.5
 * Author: Aleksei Kurbatov
 */

if (!defined('ABSPATH')) exit;

define('SUBSMGR_PATH', plugin_dir_path(__FILE__));

require_once SUBSMGR_PATH . 'includes/class-subsmgr-activator.php';
require_once SUBSMGR_PATH . 'includes/class-subsmgr-plan.php';
require_once SUBSMGR_PATH . 'includes/class-subsmgr-access.php';
require_once SUBSMGR_PATH . 'includes/class-subsmgr-shortcodes.php';
require_once SUBSMGR_PATH . 'includes/class-subsmgr-payments.php';

register_activation_hook(__FILE__, ['Subsmgr_Activator', 'activate']);

// CPT
add_action('init', ['Subsmgr_Plan', 'register']);

// Shortcodes
add_shortcode('subscription_account', ['Subsmgr_Shortcodes', 'account']);
add_shortcode('subscription_button', ['Subsmgr_Shortcodes', 'button']);
?>