$(document).ready(function () {
    // Smooth scrolling for anchor links
    $('a[href^="#"]').on('click', function (e) {
        e.preventDefault();
        var target = $(this.getAttribute('href'));
        if (target.length) {
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 80
            }, 1000);
        }
    });

    // Fade in animation on scroll
    function checkFadeIn() {
        $('.fade-in').each(function () {
            var elementTop = $(this).offset().top;
            var viewportBottom = $(window).scrollTop() + $(window).height();

            if (elementTop < viewportBottom - 100) {
                $(this).addClass('visible');
            }
        });
    }

    // Initial check
    checkFadeIn();

    // Check on scroll
    $(window).on('scroll', function () {
        checkFadeIn();
    });

    // Pricing card hover effect
    $('.pricing-card').hover(
        function () {
            $(this).css('border-color', '#d4af37');
        },
        function () {
            $(this).css('border-color', 'transparent');
        }
    );

    // Feature card animation
    $('.feature-card').hover(
        function () {
            $(this).find('.feature-icon').css({
                'transform': 'scale(1.2) rotate(5deg)',
                'transition': 'all 0.3s ease'
            });
        },
        function () {
            $(this).find('.feature-icon').css({
                'transform': 'scale(1) rotate(0deg)'
            });
        }
    );

    // Floating badge animation
    $('.floating-badge').on('click', function () {
        $('html, body').animate({
            scrollTop: $('#pricing').offset().top - 80
        }, 1000);
    });
});