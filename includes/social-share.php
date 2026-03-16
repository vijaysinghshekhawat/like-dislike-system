<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Social Share Shortcode Function
function lds_social_share_buttons($atts)
{
    // Shortcode attributes
    $atts = shortcode_atts(array(
        'post_id' => get_the_ID(),
    ), $atts);

    $post_id = intval($atts['post_id']);
    if (!$post_id)
        return '';

    // Get Post Data
    $post = get_post($post_id);
    if (!$post)
        return '';

    $post_title = urlencode($post->post_title);
    $post_url = urlencode(get_permalink($post_id));

    // Get Featured Image
    $featured_image = get_the_post_thumbnail_url($post_id, 'full');
    if (!$featured_image) {
        $featured_image = 'https://via.placeholder.com/600x400'; // Default Image
    }

    // Social Share Links
    $facebook_url = "https://www.facebook.com/sharer/sharer.php?u=$post_url";
    $twitter_url = "https://twitter.com/intent/tweet?text=$post_title&url=$post_url";
    $linkedin_url = "https://www.linkedin.com/sharing/share-offsite/?url=$post_url";
    $instagram_url = "https://www.instagram.com/"; // Instagram direct share nahi deta
    $youtube_url = "https://www.youtube.com/"; // YouTube ka direct share nahi hota


    // HTML Output
    ob_start();
    ?>
    <div class="lds-social-share">
        <!-- Share Button -->
        <p class="lds-share-btn"><i class="fa-solid fa-share-nodes"></i> Share</p>

        <!-- Tooltip Share Icons -->
        <div class="lds-share-tooltip">
            <a href="<?php echo esc_url($facebook_url); ?>" target="_blank" class="lds-social-icon fb">
                <img src="https://todaysbestdiscount.com/parwat-wp/wp-content/uploads/2025/03/parvat-facebook.png" alt="">
            </a>
            <a href="<?php echo esc_url($twitter_url); ?>" target="_blank" class="lds-social-icon twitter">
            <img src="https://todaysbestdiscount.com/parwat-wp/wp-content/uploads/2025/03/parvat-twitter.png" alt=""> <!-- Updated to X (Twitter) -->
            </a>
            <a href="<?php echo esc_url($linkedin_url); ?>" target="_blank" class="lds-social-icon linkedin">
            <img src="https://todaysbestdiscount.com/parwat-wp/wp-content/uploads/2025/03/parvat-linkedin.png" alt="">
            </a>
            <a href="<?php echo esc_url($instagram_url); ?>" target="_blank" class="lds-social-icon instagram">
            <img src="https://todaysbestdiscount.com/parwat-wp/wp-content/uploads/2025/03/parvat-instagram.png" alt="">
            </a>
            <a href="<?php echo esc_url($youtube_url); ?>" target="_blank" class="lds-social-icon youtube">
            <img src="https://todaysbestdiscount.com/parwat-wp/wp-content/uploads/2025/03/parvat-youtube.png" alt="">
            </a>
        </div>
    </div>

    <!-- CSS Styling -->
    <style>
        .lds-social-share {
            position: relative;
            display: inline-block;
        }

        .lds-share-btn {
            cursor: pointer;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 5px;
            color: #333;
            font-weight: bold;
        }

        .lds-share-tooltip {
            display: none;
            position: absolute;
            top: 30px;
            left: 0;
            background: white;
            padding: 10px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            z-index: 999;
            white-space: nowrap;
        }

        .lds-social-icon {
            font-size: 18px;
            margin: 0 5px;
            color: white;
            padding: 8px;
            border-radius: 50%;
            display: inline-block;
            text-align: center;
            transition: 0.3s;
        }

        .lds-social-icon.fb {
            background: #1877f2;
        }

        .lds-social-icon.twitter {
            background: #1da1f2;
        }

        .lds-social-icon.linkedin {
            background: #0077b5;
        }

        .lds-social-icon.whatsapp {
            background: #25d366;
        }

        .lds-social-icon.pinterest {
            background: #e60023;
        }

        .lds-social-icon:hover {
            opacity: 0.8;
        }
    </style>

    <!-- JavaScript for Tooltip -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            document.querySelectorAll(".lds-social-share").forEach(function (shareContainer) {
                let shareBtn = shareContainer.querySelector(".lds-share-btn");
                let shareTooltip = shareContainer.querySelector(".lds-share-tooltip");

                if (shareBtn && shareTooltip) {
                    shareBtn.addEventListener("click", function (event) {
                        event.stopPropagation(); // Stop bubbling
                        shareTooltip.style.display = (shareTooltip.style.display === "block") ? "none" : "block";
                    });

                    document.addEventListener("click", function (event) {
                        if (!shareBtn.contains(event.target) && !shareTooltip.contains(event.target)) {
                            shareTooltip.style.display = "none";
                        }
                    });
                }
            });
        });

    </script>

    <?php
    return ob_get_clean();
}

// Register Shortcode
add_shortcode('lds_social_share', 'lds_social_share_buttons');
