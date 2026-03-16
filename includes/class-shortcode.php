<?php

class LDS_Shortcode
{

    public function __construct()
    {

        add_shortcode('like_button', [$this, 'render']);
    }

    public function render()
    {

        ob_start();

        include LDS_PLUGIN_PATH . 'templates/like-button.php';

        return ob_get_clean();
    }
}
