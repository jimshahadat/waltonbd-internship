

$(document).ready(function(){

    $('#productTabSection .tab-btn').on('click', function () {

        let btn = $(this);
        let target = btn.data('tab');

        let parent = $('#productTabSection');

        // hide only inside this parent
        parent.find('.tab-content')
            .addClass('hidden')
            .removeClass('block');

        parent.find('#' + target)
            .removeClass('hidden')
            .addClass('block');

        // reset only inside this parent
        parent.find('.tab-btn')
            .removeClass('text-[#6c7fd8] active-tab')
            .addClass('text-[#686e7d]');

        // active style
        btn.removeClass('text-[#686e7d]')
           .addClass('text-[#6c7fd8] active-tab');

    });

    $('#productCategorySection .tab-btn').click(function () {

        let parent = $('#productCategorySection');

        // remove active only inside this parent
        parent.find('.tab-btn')
            .removeClass('ring-2 ring-[#6c7fd8] scale-105');

        // add active to clicked
        $(this).addClass('ring-2 ring-[#6c7fd8] scale-105');

        // hide only this section's content
        parent.find('.tab-content').hide();

        // show selected tab content
        parent.find('#' + $(this).data('tab')).fadeIn(200);

    });


    // Mobile Filter Show
    $(document).on('click', '.bb-toggle-filter', function (e) {
        e.preventDefault();

        $('.bb-mobile-filter-overlay').removeClass('hidden');
        $('#bb-mobile-filter').addClass('bb-filter-open');
    });

    $(document).on('click', '.bb-mobile-filter-overlay, .bb-close-filter', function () {
        $('.bb-mobile-filter-overlay').addClass('hidden');
        $('#bb-mobile-filter').removeClass('bb-filter-open');
    });

    // Data push for Mobile Filter
    function bbSyncMobileFilterContent() {
        var $source = $('#column_left_content');

        if (!$source.length) {
            return;
        }

        var checkedValues = $('input[name^="filter"]:checked').map(function () {
            return String(this.value);
        }).get();

        var html = $source.html().replace(/<script[\s\S]*?<\/script>/gi, '');

        $('#column_left_content_show').html(html);

        $('#column_left_content_show #column-left').removeClass('hidden').addClass('block');

        if (checkedValues.length) {
            $('#column_left_content_show input[name^="filter"]').each(function () {
                if (checkedValues.indexOf(String(this.value)) > -1) {
                    this.checked = true;
                }
            });
        }
    }

    bbSyncMobileFilterContent();

    $(document).on('category:updated', bbSyncMobileFilterContent);

    // Mobile Search Tottle Function
    $('#mobile-search-toggle').on('click', function (e) {
        e.preventDefault();
        if ($(window).width() > 767) return;
        $('#mobile-search-wrapper').stop(true, true).slideToggle(250);
        $(this).find('i').toggleClass('ri-search-line ri-close-line text-[#6c7fd8] text-red-600');
    });

    // Mobile support menu
    $(document).on("click", ".bb-toggle-support-menu", function (e) {
        e.preventDefault();
        var $menu = $("#bb-support-menu");
        if ($menu.hasClass("translate-x-0")) {
            $menu.removeClass("translate-x-0").addClass("translate-x-full");
            $(".bb-mobile-menu-overlay").fadeOut();
        } else {
            $menu.removeClass("translate-x-full").addClass("translate-x-0");
            $(".bb-mobile-menu-overlay").fadeIn();
        }
    });
    $(document).on("click", ".bb-mobile-menu-overlay", function () {
        $("#bb-support-menu").removeClass("translate-x-0").addClass("translate-x-full");
        $(this).fadeOut();
    });
    $(document).on("click", ".bb-close-support", function (e) {
        e.preventDefault();
        $("#bb-support-menu").removeClass("translate-x-0").addClass("translate-x-full");
        $(".bb-mobile-menu-overlay").fadeOut();
    });


});

// Header Menu Sticky
const header = document.getElementById("bottom-header");
window.addEventListener("scroll", () => {
    if (window.scrollY > 100) {
        header.classList.add("fixed", "top-0", "left-0", "w-full", "z-150", "shadow-md", "ease-in-out");
    } else {
        header.classList.remove("fixed", "top-0", "left-0", "w-full", "z-150", "shadow-md");
    }
});

