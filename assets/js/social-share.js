document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll(".lds-social-share").forEach(function (shareContainer) {

        let shareBtn = shareContainer.querySelector(".lds-share-btn");
        let tooltip = shareContainer.querySelector(".lds-share-tooltip");

        if (!shareBtn || !tooltip) return;

        shareBtn.addEventListener("click", function (e) {

            e.stopPropagation();

            tooltip.style.display =
                tooltip.style.display === "block" ? "none" : "block";

        });

        document.addEventListener("click", function (event) {

            if (!shareContainer.contains(event.target)) {
                tooltip.style.display = "none";
            }

        });

    });

});