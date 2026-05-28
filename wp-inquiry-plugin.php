<?php
/**
 * Plugin Name:       WP Inquiry Form
 * Plugin URI:        https://github.com/takuyahoritacromtech/wp-inquiry-plugin
 * Description:       Embed a lead-capture inquiry form anywhere with [inquiry_form]. Submissions are stored in the database and emailed to the admin.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      8.0
 * Author:            Takuya Horita
 * License:           GPL v2 or later
 * Text Domain:       wp-inquiry-plugin
 */

defined('ABSPATH') || exit;

define('WP_INQUIRY_VERSION', '1.0.0');
define('WP_INQUIRY_FILE',    __FILE__);
define('WP_INQUIRY_DIR',     plugin_dir_path(__FILE__));
define('WP_INQUIRY_URL',     plugin_dir_url(__FILE__));

// ---------- Autoload classes ----------
require_once WP_INQUIRY_DIR . 'includes/class-inquiry-db.php';
require_once WP_INQUIRY_DIR . 'includes/class-inquiry-form.php';
require_once WP_INQUIRY_DIR . 'includes/class-inquiry-admin.php';
require_once WP_INQUIRY_DIR . 'includes/class-inquiry-mailer.php';

// ---------- Activation / Deactivation ----------
register_activation_hook(__FILE__,   ['Inquiry_DB',   'create_table']);
register_deactivation_hook(__FILE__, ['Inquiry_Form', 'deactivate']);

// ---------- Bootstrap ----------
add_action('plugins_loaded', function () {
    $form  = new Inquiry_Form();
    $admin = new Inquiry_Admin();

    $form->register();
    $admin->register();
});
