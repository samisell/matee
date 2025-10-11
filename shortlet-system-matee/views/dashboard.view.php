<?php
$page_title = 'My Dashboard';
$active_page = 'dashboard';
include 'partials/_header.php';

// The user and properties variables are now passed from the DashboardController
$user = $_SESSION['user'];

// Flash messages
$success_message = $_SESSION['success_message'] ?? null;
$error_message = $_SESSION['error_message'] ?? null;
unset($_SESSION['success_message'], $_SESSION['error_message']);
?>

<!-- Page Header -->
<section class="page-header-section" style="background-image: url('https://images.unsplash.com/photo-1505373877841-8d25f7d46678?w=1600');">
    <div class="container">
        <h1 class="luxury-title">My <span class="gold-text">Dashboard</span></h1>
        <p class="subtitle">Welcome back, <?= htmlspecialchars($user['name']) ?>!</p>
    </div>
</section>

<!-- Dashboard Section -->
<section class="dashboard-section" style="padding: 80px 0; background: var(--light);">
    <div class="container">
        <div class="dashboard-container">
            <aside class="sidebar" style="width: 280px; background: white; border-radius: 15px; padding: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.05);">
                <h3 class="feature-title">Navigation</h3>
                <ul class="nav-links">
                    <li><a href="#dashboard" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="#bookings"><i class="fas fa-calendar-check"></i> My Bookings</a></li>
                    <li><a href="#calendar-tab"><i class="fas fa-calendar-alt"></i> Calendar</a></li>
                    <li><a href="#book-stay"><i class="fas fa-calendar-plus"></i> Book a Stay</a></li>
                    <li><a href="#profile"><i class="fas fa-user-circle"></i> Profile</a></li>
                    <li><a href="#book-service"><i class="fas fa-concierge-bell"></i> Book a Service</a></li>
                    <li><a href="/logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </aside>
            <main class="main-content">
                <!-- Dashboard Content -->
                <div id="dashboard" class="tab-content active">
                    <div class="card" style="background: linear-gradient(135deg, var(--secondary), #34495e); color: white; border: none;">
                        <h4>Welcome, <?= htmlspecialchars($user['name']) ?>!</h4>
                        <p class="mb-0">From here you can manage your bookings and view your profile.</p>
                    </div>
                    <div class="grid">
                        <div class="card">
                            <h4 class="feature-title"><i class="fas fa-suitcase-rolling" style="color: var(--primary);"></i> Upcoming Bookings</h4>
                            <p>You have <strong><?= $upcoming_bookings_count ?></strong> upcoming bookings.</p>
                            <a href="#bookings" class="btn btn-sm btn-outline-dark mt-2">View Bookings</a>
                        </div>
                        <div class="card">
                            <h4 class="feature-title"><i class="fas fa-history" style="color: var(--primary);"></i> Booking History</h4>
                            <p>You have stayed with us <strong><?= $past_bookings_count ?></strong> times.</p>
                            <a href="#bookings" class="btn btn-sm btn-outline-dark mt-2">View History</a>
                        </div>
                        <div class="card">
                            <h4 class="feature-title"><i class="fas fa-envelope" style="color: var(--primary);"></i> Messages</h4>
                            <p>You have <strong>0</strong> unread messages.</p>
                            <a href="#" class="btn btn-sm btn-outline-dark mt-2">Read Messages</a>
                        </div>
                    </div>
                </div>

                <!-- My Bookings Content -->
                <div id="bookings" class="tab-content">
                    <div class="card">
                        <h4 class="feature-title">My Bookings</h4>
                        <table id="bookings-table" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Property</th>
                                    <th>Check-in</th>
                                    <th>Check-out</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bookings as $booking): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($booking->property->title) ?></td>
                                        <td><?= date('F j, Y', strtotime($booking->start_date)) ?></td>
                                        <td><?= date('F j, Y', strtotime($booking->end_date)) ?></td>
                                        <td><span class="badge bg-primary"><?= ucfirst($booking->status) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Calendar Content -->
                <div id="calendar-tab" class="tab-content">
                    <div class="card">
                        <h4 class="feature-title">My Calendar</h4>
                        <div id="calendar"></div>
                    </div>
                </div>

                <!-- Book a Stay Content -->
                <div id="book-stay" class="tab-content">
                    <div class="card">
                        <h4 class="feature-title">Book a Stay</h4>
                        <?php if ($error_message): ?>
                            <div class="alert alert-danger"><?= $error_message ?></div>
                        <?php endif; ?>
                        <form action="/dashboard" method="POST" id="book-stay-form">
                            <input type="hidden" name="action" value="create_booking">
                            <div class="form-group">
                                <label for="property_id">Select Property</label>
                                <select id="property_id" name="property_id" class="form-control" required>
                                    <?php foreach ($properties as $property): ?>
                                        <option value="<?= $property->id ?>"><?= htmlspecialchars($property->title) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="start_date">Check-in Date</label>
                                <input type="date" id="start_date" name="start_date" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="end_date">Check-out Date</label>
                                <input type="date" id="end_date" name="end_date" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="num_days">Number of Days</label>
                                <input type="text" id="num_days" name="num_days" class="form-control" readonly>
                            </div>
                            <div class="form-group">
                                    <label for="number_of_guests">Number of Guests</label>
                                    <input type="number" id="number_of_guests" name="number_of_guests" class="form-control" min="1" required>
                                </div>
                                <div class="form-group">
                                    <label for="payment_method">Payment Method</label>
                                    <select name="payment_method" id="payment_method" class="form-control" required>
                                        <option value="flutterwave">Flutterwave</option>
                                        <option value="paystack">Paystack</option>
                                        <option value="offline">Offline Payment</option>
                                    </select>
                                </div>
                            <button type="submit" class="btn btn-primary">Book Now</button>
                        </form>
                    </div>
                </div>

<script>
    document.getElementById('payment_method').addEventListener('change', function () {
        const form = document.getElementById('book-stay-form');
        if (this.value === 'offline') {
            form.action = '/dashboard';
        } else {
            form.action = '/payment/process';
        }
    });
</script>

                <!-- Profile Content -->
                <div id="profile" class="tab-content">
                    <div class="card">
                        <h4 class="feature-title">Update Profile</h4>
                        <?php if ($success_message): ?>
                            <div class="alert alert-success"><?= $success_message ?></div>
                        <?php endif; ?>
                        <?php if ($error_message): ?>
                            <div class="alert alert-danger"><?= $error_message ?></div>
                        <?php endif; ?>
                        <form id="profileUpdateForm" method="POST" action="/dashboard" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="profile_picture">Profile Picture</label>
                                <input type="file" id="profile_picture" name="profile_picture" class="form-control">
                                <?php if (isset($user['profile_picture'])): ?>
                                    <img src="/<?= $user['profile_picture'] ?>" alt="Profile Picture" width="100" class="mt-2">
                                <?php endif; ?>
                            </div>
                            <div class="form-group">
                                <label for="name">Full Name</label>
                                <input type="text" id="name" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                        </form>
                    </div>
                    <div class="card mt-4">
                        <h4 class="feature-title">Change Password</h4>
                        <form id="passwordUpdateForm" method="POST" action="/dashboard/change-password">
                            <div class="form-group">
                                <label for="current_password">Current Password</label>
                                <input type="password" id="current_password" name="current_password" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="new_password">New Password</label>
                                <input type="password" id="new_password" name="new_password" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="confirm_password">Confirm New Password</label>
                                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Change Password</button>
                        </form>
                    </div>
                </div>

                <!-- Book a Service Content -->
                <div id="book-service" class="tab-content">
                    <div class="card">
                        <h4 class="feature-title">Book a New Stay</h4>
                        <div class="property-list">
                            <?php if (isset($properties) && !$properties->isEmpty()): ?>
                                <?php foreach ($properties as $property): ?>
                                    <div class="property-item card mb-3">
                                        <div class="row g-0">
                                            <div class="col-md-4">
                                                <img src="<?= htmlspecialchars(json_decode($property->images)[0] ?? 'https://via.placeholder.com/150') ?>" class="img-fluid rounded-start" alt="<?= htmlspecialchars($property->title) ?>">
                                            </div>
                                            <div class="col-md-8">
                                                <div class="card-body">
                                                    <h5 class="card-title"><?= htmlspecialchars($property->title) ?></h5>
                                                    <p class="card-text"><?= htmlspecialchars(substr($property->description, 0, 100)) ?>...</p>
                                                    <p class="card-text"><small class="text-muted"><?= htmlspecialchars($property->address) ?></small></p>
                                                    <a href="/booking?property_id=<?= $property->id ?>" class="btn btn-primary">Book Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p>No properties available for booking at the moment.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>
</section>

<?php
include 'partials/_footer.php';
?>

<style>
.tab-content { display: none; }
.tab-content.active { display: block; }
.nav-links a.active { color: var(--primary); font-weight: bold; }
</style>

<script>
$(document).ready(function() {
    // Tab switching
    $('.nav-links a').on('click', function(e) {
        e.preventDefault();
        var target = $(this).attr('href');

        $('.nav-links a').removeClass('active');
        $(this).addClass('active');

        $('.tab-content').removeClass('active');
        $(target).addClass('active');

        // Update URL hash
        window.location.hash = target;
    });

    // On page load, check hash and show correct tab
    if (window.location.hash) {
        $('.nav-links a[href="' + window.location.hash + '"]').trigger('click');
    }

    // Handle clicks on dashboard buttons to switch tabs
    $('a[href="#bookings"]').on('click', function(e) {
        e.preventDefault();
        $('.nav-links a[href="#bookings"]').trigger('click');
    });

    // Calculate number of days
    function calculateDays() {
        const checkinDate = new Date($('#start_date').val());
        const checkoutDate = new Date($('#end_date').val());

        if (checkinDate && checkoutDate && checkinDate < checkoutDate) {
            const diffTime = Math.abs(checkoutDate - checkinDate);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            $('#num_days').val(diffDays);
        } else {
            $('#num_days').val('');
        }
    }

    $('#start_date, #end_date').on('change', calculateDays);

    // Disable booked dates
    var bookedDates = [];
    function getBookedDates(propertyId) {
        $.ajax({
            url: '/api/bookings/' + propertyId,
            method: 'GET',
            success: function(data) {
                bookedDates = data;
                $('#start_date, #end_date').datepicker('setDatesDisabled', bookedDates);
            }
        });
    }

    $('#property_id').on('change', function() {
        var propertyId = $(this).val();
        getBookedDates(propertyId);
    });

    // Initialize datepickers
    $('#start_date, #end_date').datepicker({
        format: 'yyyy-mm-dd',
        autoclose: true,
        todayHighlight: true,
        datesDisabled: bookedDates
    });

    // FullCalendar initialization
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        events: <?php echo json_encode($bookings); ?>,
        eventDidMount: function(info) {
            var tooltip = new Tooltip(info.el, {
                title: info.event.extendedProps.description,
                placement: 'top',
                trigger: 'hover',
                container: 'body'
            });
        },
        eventColor: '#3498db',
        eventRender: function(event, element) {
            element.find('.fc-title').append('<br/>' + event.description);
        }
    });

    $('a[data-toggle="tab"][href="#calendar-tab"]').on('shown.bs.tab', function (e) {
        calendar.render();
    });
});
</script>