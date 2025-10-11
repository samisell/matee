<?php include_once __DIR__ . '/../partials/_header.php'; ?>

<section class="dashboard-section" style="padding: 80px 0; background: var(--light);">
    <div class="container">
        <div class="dashboard-container">
            <aside class="sidebar" style="width: 280px; background: white; border-radius: 15px; padding: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.05);">
                <?php include_once __DIR__ . '/../partials/_sidebar.php'; ?>
            </aside>
            <main class="main-content">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Booking Calendar</h3>
                    </div>
                    <div class="card-body">
                        <div id="calendar"></div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</section>

<?php include_once __DIR__ . '/../partials/_footer.php'; ?>

<script>
    $(document).ready(function() {
        $('#calendar').fullCalendar({
            events: '/api/bookings',
            eventColor: '#3498db',
            eventRender: function(event, element) {
                element.find('.fc-title').append('<br/>' + event.description);
            }
        });
    });
</script>