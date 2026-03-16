<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

function lds_social_share_buttons($atts)
{

    $atts = shortcode_atts(
        array(
            'post_id' => get_the_ID(),
        ),
        $atts
    );

    $post_id = absint($atts['post_id']);

    if (!$post_id) {
        return '';
    }

    $post = get_post($post_id);

    if (!$post) {
        return '';
    }

    $post_title = rawurlencode($post->post_title);
    $post_url   = rawurlencode(get_permalink($post_id));

    // Featured Image
    $featured_image = get_the_post_thumbnail_url($post_id, 'full');

    if (!$featured_image) {
        $featured_image = 'https://via.placeholder.com/600x400';
    }

    // Social Share URLs
    $facebook_url  = "https://www.facebook.com/sharer/sharer.php?u={$post_url}";
    $twitter_url   = "https://twitter.com/intent/tweet?text={$post_title}&url={$post_url}";
    $linkedin_url  = "https://www.linkedin.com/sharing/share-offsite/?url={$post_url}";
    $instagram_url = "https://www.instagram.com/";
    $youtube_url   = "https://www.youtube.com/";

    ob_start();
?>

    <div class="lds-social-share">

        <p class="lds-share-btn">
            <i class="fa-solid fa-share-nodes"></i>
            <?php echo esc_html__('Share', 'like-dislike-system'); ?>
        </p>

        <div class="lds-share-tooltip">

            <a href="<?php echo esc_url($facebook_url); ?>" target="_blank" rel="noopener noreferrer" class="lds-social-icon fb">
                <img src="<?php echo esc_url('https://todaysbestdiscount.com/parwat-wp/wp-content/uploads/2025/03/parvat-facebook.png'); ?>" alt="Facebook">
            </a>

            <a href="<?php echo esc_url($twitter_url); ?>" target="_blank" rel="noopener noreferrer" class="lds-social-icon twitter">
                <img src="<?php echo esc_url('https://todaysbestdiscount.com/parwat-wp/wp-content/uploads/2025/03/parvat-twitter.png'); ?>" alt="Twitter">
            </a>

            <a href="<?php echo esc_url($linkedin_url); ?>" target="_blank" rel="noopener noreferrer" class="lds-social-icon linkedin">
                <img src="<?php echo esc_url('https://todaysbestdiscount.com/parwat-wp/wp-content/uploads/2025/03/parvat-linkedin.png'); ?>" alt="LinkedIn">
            </a>

            <a href="<?php echo esc_url($instagram_url); ?>" target="_blank" rel="noopener noreferrer" class="lds-social-icon instagram">
                <img src="<?php echo esc_url('https://todaysbestdiscount.com/parwat-wp/wp-content/uploads/2025/03/parvat-instagram.png'); ?>" alt="Instagram">
            </a>

            <a href="<?php echo esc_url($youtube_url); ?>" target="_blank" rel="noopener noreferrer" class="lds-social-icon youtube">
                <img src="<?php echo esc_url('https://todaysbestdiscount.com/parwat-wp/wp-content/uploads/2025/03/parvat-youtube.png'); ?>" alt="YouTube">
            </a>

        </div>

    </div>

<?php

    return ob_get_clean();
}

add_shortcode('lds_social_share', 'lds_social_share_buttons');
