jQuery(document).ready(function ($) {
    $(".ls-btn").on("click", function (e) {
        e.preventDefault();

        var button = $(this);
        var postId = button.closest(".ls-container").data("post-id");

        // Check if user is logged in
        if (ls_ajax.nonce === undefined) {
            showLoginPopup();
            return;
        }

        $.ajax({
            url: ls_ajax.ajax_url,
            type: "POST",
            data: {
                action: "handle_like",
                post_id: postId,
                nonce: ls_ajax.nonce,
            },
            success: function (response) {
                if (response.success) {
                    // Update the like count and toggle class
                    button.find(".ls-count").text(response.data.count);
                    if (response.data.liked) {
                        button.addClass("active");
                        button.find("i").removeClass("fa-regular").addClass("fa-solid");
                    } else {
                        button.removeClass("active");
                        button.find("i").removeClass("fa-solid").addClass("fa-regular");
                    }
                } else if (response.data.message === "Login required") {
                    showLoginPopup();
                }
            },
        });
    });
});

// Function to show login popup
function showLoginPopup() {
    document.getElementById("loginPopup").style.display = "block";
}

// Function to close login popup
function closeLoginPopup() {
    document.getElementById("loginPopup").style.display = "none";
}
