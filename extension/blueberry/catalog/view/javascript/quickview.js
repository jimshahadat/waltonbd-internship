// OPEN QUICKVIEW MODAL
$(document).on("click", ".bb-modal-toggle", function (e) {
    e.preventDefault();
    const el = $(this);
    const product_id = el.data("product-id");
    // Already loading
    if (el.data("bb-loading") === true) {
        return;
    }
    // Set loading
    el.data("bb-loading", true);
    // Disable button manually
    el.prop("disabled", true);
    $.ajax({
        url: "index.php?route=extension/blueberry/product/quickview",
        type: "GET",
        data: {
            product_id: product_id
        },
        success: function (html) {
            // Remove old Quickview
            $(".bb-modal").remove();
            $(".bb-modal-overlay").remove();
            // Create ONE overlay
            $("body").append(
                '<div class="bb-modal-overlay w-full h-screen fixed top-0 left-0 z-[26] bg-[#000000b3] opacity-0 pointer-events-none transition-opacity duration-300"></div>'
            );
            // Add Quickview
            $("body").append(html);
            // Show overlay
            $(".bb-modal-overlay")
                .removeClass("opacity-0 pointer-events-none")
                .addClass("opacity-100 pointer-events-auto");
            // Show modal
            $(".bb-modal")
                .removeClass("hidden")
                .addClass("opacity-100 pointer-events-auto");

            // Lock body
            $("body").addClass("bb-overflow-hidden");
        },
        error: function (xhr, status, error) {
            console.error("Quickview Error:", error);
        },
        complete: function () {
            // Re-enable button
            el.prop("disabled", false);
            // Clear loading state
            el.removeData("bb-loading");
        }
    });
});

// CLOSE QUICKVIEW MODAL
$(document).on(
    "click",
    ".bb-quickview-close, .bb-modal-overlay",
    function (e) {
        e.preventDefault();
        e.stopPropagation();
        $(".bb-modal").remove();
        $(".bb-modal-overlay").remove();
        $("body").removeClass("bb-overflow-hidden");
    }
);