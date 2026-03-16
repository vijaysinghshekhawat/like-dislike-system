<?php

class LDS_Assets
{

    public function __construct()
    {

        add_action('wp_enqueue_scripts', [$this, 'load_assets']);
    }

    public function load_assets()
    {

        wp_enqueue_style(
            'lds-style',
            LDS_PLUGIN_URL . 'assets/css/like-dislike.css'
        );

        wp_enqueue_script(
            'lds-script',
            LDS_PLUGIN_URL . 'assets/js/like-dislike.js',
            ['jquery'],
            '1.0',
            true
        );

        wp_localize_script(
            'lds-script',
            'lds_ajax',
            [
                'url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('lds_nonce')
            ]
        );
    }
}
