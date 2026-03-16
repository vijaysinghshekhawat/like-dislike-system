<?php

if (!defined('ABSPATH')) {
    exit;
}

class LDS_Ajax
{

    public function __construct()
    {

        add_action('wp_ajax_handle_like', [$this, 'handle_like']);
    }

    public function handle_like()
    {

        if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'like-system-nonce')) {
            wp_send_json_error('Invalid request');
        }

        if (!is_user_logged_in()) {
            wp_send_json_error([
                'message' => 'Login required'
            ]);
        }

        global $wpdb;

        $post_id = absint($_POST['post_id']);
        $user_id = get_current_user_id();

        $table = $wpdb->prefix . 'post_ratings';

        $existing = $wpdb->get_row(
            $wpdb->prepare(
                "SELECT id,liked FROM $table WHERE post_id=%d AND user_id=%d",
                $post_id,
                $user_id
            )
        );

        if ($existing) {

            $new_status = $existing->liked ? 0 : 1;

            $wpdb->update(
                $table,
                ['liked' => $new_status],
                ['id' => $existing->id],
                ['%d'],
                ['%d']
            );
        } else {

            $wpdb->insert(
                $table,
                [
                    'post_id' => $post_id,
                    'user_id' => $user_id,
                    'liked' => 1
                ],
                ['%d', '%d', '%d']
            );

            $new_status = 1;
        }

        $count = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT COUNT(*) FROM $table WHERE post_id=%d AND liked=1",
                $post_id
            )
        );

        wp_send_json_success([
            'count' => $count,
            'liked' => $new_status
        ]);
    }
}
