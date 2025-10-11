$(document).ready(function () {
    // Smooth scrolling for anchor links
    $('a[href^="#"]').on('click', function (e) {
        const href = $(this).attr('href');

        // Check if it's a valid on-page anchor and not just "#"
        if (href.length > 1 && $(href).length) {
            e.preventDefault();
            const target = $(href);
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 80
            }, 1000);
        }
        // If it's just href="#" or not a valid target, do nothing and let the browser handle it
        // or allow other scripts (like the calculator) to proceed.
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

    // Calculator functionality
    $('#calculatorForm').on('submit', function (e) {
        e.preventDefault();

        var roomType = $('#roomType').val();
        var nights = parseInt($('#nights').val());
        var airportPickup = $('#airport').is(':checked');
        var extraCleaning = $('#cleaning').is(':checked');
        var checkInDate = $('#checkIn').val();

        // Base rates
        var rates = {
            '5bed': { single: 300000, multiple: 250000 },
            '4bed': { single: 250000, multiple: 220000 }
        };

        // Calculate accommodation cost
        var rate = nights === 1 ? rates[roomType].single : rates[roomType].multiple;
        var accommodationCost = rate * nights;

        // Calculate additional services
        var additionalCost = 0;
        if (airportPickup) additionalCost += 50000;
        if (extraCleaning) additionalCost += 25000;

        // Total cost
        var totalCost = accommodationCost + additionalCost;

        // Format currency
        function formatCurrency(amount) {
            return '₦' + amount.toLocaleString('en-NG');
        }

        // Display result
        $('#totalAmount').text(formatCurrency(totalCost));

        // Create breakdown text
        var roomName = roomType === '5bed' ? '5-Bedroom' : '4-Bedroom';
        var breakdownText = nights + ' night(s) in ' + roomName + ' Duplex (' + formatCurrency(rate) + '/night)';

        if (additionalCost > 0) {
            breakdownText += ' + Additional Services (' + formatCurrency(additionalCost) + ')';
        }

        // Update the "Book Now" button link
        var bookingUrl = '/pages/booking.php?id=' + roomType;
        bookingUrl += '&nights=' + nights;
        if (checkInDate) {
            bookingUrl += '&checkin=' + checkInDate;
        }
        $('#calculatorBookNowBtn').attr('href', bookingUrl);

        $('#breakdownText').text(breakdownText);
        $('#resultBox').fadeIn();

        // Scroll to result
        $('html, body').animate({
            scrollTop: $('#resultBox').offset().top - 100
        }, 500);
    });

    // Set minimum date for check-in to today
    var today = new Date().toISOString().split('T')[0];
    $('#checkIn').attr('min', today);

    // Update nights when dates change
    $('#checkIn').on('change', function () {
        var checkInDate = new Date($(this).val());
        if (!isNaN(checkInDate.getTime())) {
            // Suggest a default 2-night stay
            $('#nights').val(2);
        }
    });

    // Booking Page Calculator
    if ($('#bookingForm').length) {
        const rates = {
            '5bed': { single: 300000, multiple: 250000 },
            '4bed': { single: 250000, multiple: 220000 }
        };

        const formatCurrency = (amount) => '₦' + amount.toLocaleString('en-NG');

        const updateBookingSummary = () => {
            const roomType = $('#bookingRoomType').val();
            const nights = parseInt($('#bookingNights').val()) || 0;
            const airportPickup = $('#bookingAirport').is(':checked');
            const extraCleaning = $('#bookingCleaning').is(':checked');

            if (!roomType || nights <= 0) {
                // Reset if values are invalid
                $('#summaryRate').text('₦0');
                $('#summaryAccommodation').text('₦0');
                $('#summaryServices').text('₦0');
                $('#summaryTotal').text('₦0');
                return;
            }

            // Calculate accommodation cost
            const rate = nights === 1 ? rates[roomType].single : rates[roomType].multiple;
            const accommodationCost = rate * nights;

            // Calculate additional services
            let additionalCost = 0;
            if (airportPickup) additionalCost += 50000;
            if (extraCleaning) additionalCost += 25000;

            // Total cost
            const totalCost = accommodationCost + additionalCost;

            // Update summary card
            $('#summaryRate').text(formatCurrency(rate));
            $('#summaryAccommodation').text(formatCurrency(accommodationCost));
            $('#summaryServices').text(formatCurrency(additionalCost));
            $('#summaryTotal').text(formatCurrency(totalCost));

            // Update hidden input for form submission
            $('#totalAmountInput').val(totalCost);
        };

        // Set minimum date for check-in to today
        const today = new Date().toISOString().split('T')[0];
        $('#bookingCheckIn').attr('min', today);

        // Event listeners to update summary on change
        $('#bookingNights, #bookingAirport, #bookingCleaning').on('change input', updateBookingSummary);

        // Initial calculation
        updateBookingSummary();
    }

    // Show selected filename on custom file upload button
    $('#receiptUpload').on('change', function () {
        const fileName = $(this).val().split('\\').pop();
        $('#fileName').text(fileName || 'Choose a file...');
    });

    // Gallery Page Filter
    $('.filter-btn').on('click', function () {
        // Button active state
        $('.filter-btn').removeClass('active');
        $(this).addClass('active');

        const filterValue = $(this).attr('data-filter');

        if (filterValue === '*') {
            $('.gallery-item-wrapper').removeClass('hidden');
        } else {
            // Hide all, then show the filtered ones
            $('.gallery-item-wrapper').addClass('hidden');
            $('.gallery-item-wrapper' + filterValue).removeClass('hidden');
        }
    });

    // Trigger layout adjustment after filtering if using a library like Isotope/Masonry
    // For this simple filter, it's not strictly necessary but good practice for complex grids.

});