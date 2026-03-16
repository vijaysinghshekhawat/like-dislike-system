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

if (!defined('ABSPATH'))
	exit;

class Like_Dislike_System
{

	public function __construct()
	{
		// Activation hook
		register_activation_hook(__FILE__, array($this, 'create_tables'));

		// Initialize plugin
		add_action('init', array($this, 'init'));
	}

	public function create_tables()
	{
		global $wpdb;

		$table_name = $wpdb->prefix . 'post_ratings';
		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            post_id mediumint(9) NOT NULL,
            user_id mediumint(9) NOT NULL,
            liked tinyint(1) DEFAULT 0 COMMENT '1=liked',
            PRIMARY KEY (id),
            UNIQUE KEY user_post (post_id,user_id)
        ) $charset_collate;";

		require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
		dbDelta($sql);
	}

	public function init()
	{
		// Shortcodes
		add_shortcode('like_button', array($this, 'shortcode_handler'));

		// AJAX handlers
		add_action('wp_ajax_handle_like', array($this, 'handle_like'));

		// Assets
		add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
	}

	public function enqueue_assets()
	{
		// CSS
		wp_enqueue_style(
			'like-system-css',
			plugins_url('css/like-dislike.css', __FILE__)
		);

		// JS
		wp_enqueue_script(
			'like-system-js',
			plugins_url('js/like-dislike.js', __FILE__),
			array('jquery'),
			'1.0',
			true
		);

		// Localize script
		wp_localize_script(
			'like-system-js',
			'ls_ajax',
			array(
				'ajax_url' => admin_url('admin-ajax.php'),
				'nonce' => wp_create_nonce('like-system-nonce'),
				'login_url' => home_url('/login'),
				'register_url' => home_url('/register-2')
			)
		);
	}

	public function shortcode_handler($atts)
	{
		$atts = shortcode_atts(array(
			'post_id' => get_the_ID()
		), $atts);

		return $this->render_button($atts['post_id']);
	}

	public function render_button($post_id)
	{
		$post_id = absint($post_id);
		if (!$post_id)
			return '';

		$like_count = $this->get_like_count($post_id);
		$user_liked = is_user_logged_in() ? $this->has_user_liked($post_id) : false;

		ob_start();
?>
		<div class="ls-container" data-post-id="<?php echo $post_id; ?>" onclick="<?php echo is_user_logged_in() ? '' : 'openLoginPopup()'; ?>">
			<button class="ls-btn <?php echo ($user_liked) ? 'active' : ''; ?>">
				<i class="<?php echo ($user_liked) ? 'fa-solid' : 'fa-regular'; ?> fa-heart"></i>
				<span class="ls-count"><?php echo ($like_count == 0) ? 'Like' : $like_count; ?></span>
			</button>

		</div>
<?php
		return ob_get_clean();
	}

	public function has_user_liked($post_id)
	{
		if (!is_user_logged_in())
			return false;

		global $wpdb;
		$table_name = $wpdb->prefix . 'post_ratings';
		$user_id = get_current_user_id();

		return (bool) $wpdb->get_var($wpdb->prepare(
			"SELECT liked FROM $table_name 
            WHERE post_id = %d AND user_id = %d 
            LIMIT 1",
			$post_id,
			$user_id
		));
	}

	public function get_like_count($post_id)
	{
		global $wpdb;
		$table_name = $wpdb->prefix . 'post_ratings';

		return (int) $wpdb->get_var($wpdb->prepare(
			"SELECT COUNT(*) FROM $table_name 
            WHERE post_id = %d AND liked = 1",
			$post_id
		));
	}

	public function handle_like()
	{
		// Verify nonce
		if (!check_ajax_referer('like-system-nonce', 'nonce', false)) {
			wp_send_json_error('Invalid request', 403);
		}

		// Check if user is logged in
		if (!is_user_logged_in()) {
			wp_send_json_error(array(
				'message' => 'Login required'
			), 401);
		}

		global $wpdb;
		$table_name = $wpdb->prefix . 'post_ratings';
		$user_id = get_current_user_id();
		$post_id = absint($_POST['post_id'] ?? 0);

		if (!$post_id) {
			wp_send_json_error('Invalid post ID', 400);
		}

		// Check if the user has already liked the post
		$existing = $wpdb->get_row($wpdb->prepare(
			"SELECT id, liked FROM $table_name WHERE post_id = %d AND user_id = %d LIMIT 1",
			$post_id,
			$user_id
		));

		if ($existing) {
			// Toggle like
			$new_status = $existing->liked ? 0 : 1;
			$wpdb->update(
				$table_name,
				array('liked' => $new_status),
				array('id' => $existing->id),
				array('%d'),
				array('%d')
			);
		} else {
			// Insert new like
			$wpdb->insert(
				$table_name,
				array(
					'post_id' => $post_id,
					'user_id' => $user_id,
					'liked' => 1
				),
				array('%d', '%d', '%d')
			);
			$new_status = 1;
		}

		// Get fresh count
		$like_count = (int) $wpdb->get_var($wpdb->prepare(
			"SELECT COUNT(*) FROM $table_name WHERE post_id = %d AND liked = 1",
			$post_id
		));

		wp_send_json_success(array(
			'count' => $like_count,
			'liked' => (bool) $new_status
		));
	}
}

require_once plugin_dir_path(__FILE__) . 'includes/social-share.php';
// Include AJAX Handler
require_once plugin_dir_path(__FILE__) . 'includes/ajax-handler.php';


require_once plugin_dir_path(__FILE__) . 'includes/like-button.php';




// Initialize plugin
new Like_Dislike_System();
