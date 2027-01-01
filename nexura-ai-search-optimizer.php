<?php

/**
 * Plugin Name:       Nexura AI Search Optimizer – LLMs.txt, GEO Audit & AI Crawler Control
 * Plugin URI:        https://wordpress.org/plugins/nexura-ai-search-optimizer/
 * Description:       Get your content found and cited by AI search: /llms.txt and /llms-full.txt generator, clean Markdown for AI agents, AI crawler controls in robots.txt, and on-page GEO audits.
 * Version:           1.2.1
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Nexura Security
 * Author URI:        https://profiles.wordpress.org/prokashsarker2026/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       nexura-ai-search-optimizer
 * Domain Path:       /languages
 *
 * @package           NexuraAISearch
 */
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
/*
 * Freemius free/premium co-existence.
 *
 * When the free and the premium build are both installed, the second copy that loads
 * finds naso_fs() already declared. It must hand control to Freemius (set_basename)
 * and then stop: everything else lives inside the else branch below, otherwise PHP
 * would try to declare the same constants, functions and classes twice and fatal.
 */
if ( function_exists( 'naso_fs' ) ) {
    naso_fs()->set_basename( false, __FILE__ );
} else {
    // DO NOT REMOVE THIS IF: it is essential for the function_exists() call above.
    if ( !function_exists( 'naso_fs' ) ) {
        /**
         * Helper function for Freemius SDK access.
         *
         * @return \Freemius|false
         */
        function naso_fs() {
            global $naso_fs;
            if ( !isset( $naso_fs ) ) {
                $fs_path = __DIR__ . '/vendor/freemius/start.php';
                if ( !file_exists( $fs_path ) ) {
                    $naso_fs = false;
                    return $naso_fs;
                }
                require_once $fs_path;
                $naso_fs = fs_dynamic_init( array(
                    'id'               => '42525',
                    'slug'             => 'nexura-ai-search-optimizer',
                    'type'             => 'plugin',
                    'public_key'       => 'pk_ac28920751949ac3a2471b2ab02ba',
                    'is_premium'       => false,
                    'premium_suffix'   => 'premium',
                    'has_addons'       => false,
                    'has_paid_plans'   => true,
                    'is_org_compliant' => true,
                    'menu'             => array(
                        'slug'    => 'nexura-ai-search',
                        'support' => false,
                    ),
                    'is_live'          => true,
                ) );
            }
            return $naso_fs;
        }

        // Initialize Freemius SDK.
        naso_fs();
        if ( is_object( naso_fs() ) ) {
            // Send users to the Setup Wizard right after the Freemius opt-in or skip screen.
            $naso_after_optin = static function () {
                delete_transient( 'naso_activation_redirect' );
                return admin_url( 'admin.php?page=nexura-ai-onboarding' );
            };
            naso_fs()->add_filter( 'after_connect_url', $naso_after_optin );
            naso_fs()->add_filter( 'after_skip_url', $naso_after_optin );
            naso_fs()->add_action( 'after_uninstall', 'naso_fs_custom_uninstall' );
        }
        do_action( 'naso_fs_loaded' );
    }
    // Plugin constants.
    define( 'NEXURA_AI_SEARCH_VERSION', '1.2.1' );
    define( 'NEXURA_AI_SEARCH_FILE', __FILE__ );
    define( 'NEXURA_AI_SEARCH_DIR', plugin_dir_path( __FILE__ ) );
    define( 'NEXURA_AI_SEARCH_URL', plugin_dir_url( __FILE__ ) );
    /**
     * Cleanup routine run by Freemius after the plugin is deleted.
     *
     * Only this plugin's own keys are removed. Other Nexura plugins (e.g. Nexura Security)
     * share the "nexura_" prefix, so a broad LIKE 'nexura_%' wipe is never used.
     *
     * @return void
     */
    function naso_fs_custom_uninstall() {
        wp_clear_scheduled_hook( 'naso_cron_background_scan' );
        wp_clear_scheduled_hook( 'naso_pro_scheduled_scan' );
        $transients = array(
            'naso_llms_txt',
            'naso_llms_full_txt',
            'naso_activation_redirect',
            'nexura_activation_redirect',
            'nexura_llms_txt_cache',
            'nexura_llms_full_txt_cache',
            'nexura_flush_rewrite_rules'
        );
        foreach ( $transients as $transient ) {
            delete_transient( $transient );
        }
        $settings = get_option( 'naso_settings', array() );
        if ( !is_array( $settings ) || empty( $settings['delete_data_on_uninstall'] ) ) {
            return;
        }
        // Legacy option keys from earlier builds (explicit list, never a wildcard on "nexura_").
        delete_option( 'nexura_ai_search_options' );
        delete_option( 'nexura_onboarding_completed' );
        global $wpdb;
        $like_option = $wpdb->esc_like( 'naso_' ) . '%';
        $like_trans = $wpdb->esc_like( '_transient_naso_' ) . '%';
        $like_ttl = $wpdb->esc_like( '_transient_timeout_naso_' ) . '%';
        $like_meta = $wpdb->esc_like( '_naso_' ) . '%';
        $like_umeta = $wpdb->esc_like( 'naso_' ) . '%';
        // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        $wpdb->query( $wpdb->prepare(
            "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s OR option_name LIKE %s",
            $like_option,
            $like_trans,
            $like_ttl
        ) );
        $wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->postmeta} WHERE meta_key LIKE %s", $like_meta ) );
        $wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->usermeta} WHERE meta_key LIKE %s", $like_umeta ) );
        // phpcs:enable
        wp_cache_flush();
    }

    // Load core plugin.
    require_once NEXURA_AI_SEARCH_DIR . 'includes/class-activator.php';
    require_once NEXURA_AI_SEARCH_DIR . 'includes/class-deactivator.php';
    require_once NEXURA_AI_SEARCH_DIR . 'includes/class-plugin.php';
    register_activation_hook( __FILE__, array('\\NexuraAISearch\\Activator', 'activate') );
    register_deactivation_hook( __FILE__, array('\\NexuraAISearch\\Deactivator', 'deactivate') );
    \NexuraAISearch\Plugin::instance()->run();
    // Pro features: only shipped in the premium build and only run with a valid license.
    if ( is_object( naso_fs() ) && naso_fs()->can_use_premium_code() && file_exists( NEXURA_AI_SEARCH_DIR . 'pro/class-pro.php' ) ) {
        require_once NEXURA_AI_SEARCH_DIR . 'pro/class-pro.php';
        \NexuraAISearchPro\Pro::instance()->run();
    }
}