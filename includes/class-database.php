<?php

if (!defined('ABSPATH')) {
    exit;
}

class LDS_Database
{

    public static function create_tables()
    {

        global $wpdb;

        $table = $wpdb->prefix . 'post_ratings';

        $charset = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        post_id BIGINT UNSIGNED NOT NULL,
        user_id BIGINT UNSIGNED NOT NULL,
        liked TINYINT(1) DEFAULT 0,
        PRIMARY KEY(id),
        UNIQUE KEY user_post (post_id,user_id)
        ) $charset;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        dbDelta($sql);
    }
}
