(function ($) {
    "use strict";
    $(window).on('elementor/frontend/init', () => {
        const addHandler = ($element) => {
            let $wrapper = $element.find('.elementor-project-expand-wrapper');
            if ($wrapper.length) {
                let $itemChild = $wrapper.find('.project-inner');
                $itemChild.first().addClass('active');
                $itemChild.on('mouseenter', function () {
                    $itemChild.removeClass('active');
                    $(this).addClass('active');
                });
            }
        };
        elementorFrontend.hooks.addAction('frontend/element_ready/spaciaz-projects-expand.default', addHandler);
    });
})(jQuery);