/**
 * Exam Papers – General frontend scripts
 * Handles: archive filtering, category navigation, general UI.
 */
(function ($) {
    'use strict';

    // Animate paper cards on scroll (Intersection Observer)
    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    $(entry.target).addClass('ep-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        $('.ep-paper-card, .ep-category-card').each(function () {
            observer.observe(this);
        });
    } else {
        // Fallback: show all immediately
        $('.ep-paper-card, .ep-category-card').addClass('ep-visible');
    }

    // Category filter tabs (if present)
    $(document).on('click', '.ep-filter-tab', function () {
        $('.ep-filter-tab').removeClass('active');
        $(this).addClass('active');
    });

})(jQuery);
