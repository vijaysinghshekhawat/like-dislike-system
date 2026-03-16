<?php

/**
 * Plugin Name: Like Dislike System

 * Description: Adds like/dislike functionality to posts with user tracking
 * Version: 1.0.0
 * Author: Vijay Singh
 * Author URI: https://vijaysingh.com
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: like-dislike-system
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
	exit;
}

define('LDS_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('LDS_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once LDS_PLUGIN_PATH . 'includes/class-database.php';
require_once LDS_PLUGIN_PATH . 'includes/class-assets.php';
require_once LDS_PLUGIN_PATH . 'includes/class-ajax.php';
require_once LDS_PLUGIN_PATH . 'includes/class-shortcode.php';

class LDS_Plugin
{

	public function __construct()
	{

		register_activation_hook(__FILE__, ['LDS_Database', 'create_table']);

		new LDS_Assets();
		new LDS_Ajax();
		new LDS_Shortcode();
	}
}

new LDS_Plugin();
