<?php

/**
 * @see              https://mtranslate.myridia.com
 * @since             1.0.0
 *
 * @wordpress-plugin
 * Plugin Name: MTranslate
 * Plugin URI: https://wordpress.org/plugins/mtranslate
 * Description: Automatically translate your Site based on your Domain, a source and target Language.
 * Version: 1.1.1
 * Author: veto, Myridia Company
 * Author URI: http://mtranslate.myridia.com
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: mtranslate
 * Domain Path: /languages
 * Update URL: https://github.com/myridia/mtranslate
 * Constant Prefix: MTR_
 * Prefix: wpmtr_
 * Option_key: mtranslate
 **/

/*
 * Default Wordpress Constant
 *
 * @since 1.0.0 (if available)
 */
defined('ABSPATH') or exit('Something went wrong');

/*
 * Set the Plugin Namespace
 *
 * @since 1.0.0 (if available)
 */
use MTR\Class\MTR_Admin;
use MTR\Class\MTR_Cli;
use MTR\Class\MTR_Frontend;

/*
 * Constants Calls
 * @since 1.0.0 (if available)
 */
define('MTR_PLUGIN_FILE', __FILE__);
define('MTR_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('MTR_PLUGIN_URL', plugin_dir_url(__FILE__));

/*
 * Default Plugin activate hooks. Started as a static class functions
 *
 * @since 1.0.0 (if available)
 */
register_activation_hook(__FILE__, ['MTR\Class\MTR_Admin', 'activate']);

/*
 * Default Plugin deactivate hooks. Started as a static class functions
 *
 * @since 1.0.0 (if available)
 */
register_deactivation_hook(__FILE__, ['MTR\Class\MTR_Admin', 'deactivate']);

/*
 * Default Plugin uninstall hooks. Started as a static class functions
 *
 * @since 1.0.0 (if available)
 */
register_uninstall_hook(__FILE__, ['MTR\Class\MTR_Admin', 'uninstall']);

// Register to start the Plugin

add_action('init', 'wpmtr_init', 80);
add_action('admin_init', 'wpmtr_admin_init', 99);

/**
 * Init the Admin Plugin .
 *
 * Init class Admin and register the settings
 *
 * @since 1.0.0
 */
function wpmtr_admin_init()
{
    // $plugin = new MTR_Admin();
    // $plugin->register_settings();
    // $plugin3 = new MTR_Cli();
}

/**
 * Init the User Front Plugin.
 *
 * Init class Admin, class Frontend
 *
 * @since 1.0.0
 */
function wpmtr_init()
{
    // error_log('init');
    if (defined('DOING_AJAX') && DOING_AJAX) {
    } else {
        if (current_user_can('administrator')) {
            $plugin = new MTR_Admin();
            $plugin->register_settings();
            $plugin->add_menu_setting();
        }
        $plugin2 = new MTR_Frontend();
        $plugin3 = new MTR_Cli();
    }
}

/*
 * Register Classes
 *
 *  Register a PHP Class with Namespace
 *  Check for all Classes, then filter out only our name space one and get their full file path.
 *  Use this file path to use it for the php require_once
 *
 * @since 1.0.0
 * @param String $className
 */
spl_autoload_register(function (string $className) {
    if (false === strpos($className, 'MTR\\')) {
        return;
    }

    $className = str_replace('MTR\\', __DIR__.'/src/', $className);
    $classFile = str_replace('\\', '/', $className).'.php';
    require_once $classFile;
});
