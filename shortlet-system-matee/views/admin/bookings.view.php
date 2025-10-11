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
                        <h3 class="card-title">All Bookings</h3>
                    </div>
                    <div class="card-body">
                        <table id="bookings-table" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Guest</th>
                                    <th>Property</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Total Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bookings as $booking) : ?>
                                    <tr>
                                        <td><?= $booking->id ?></td>
                                        <td><?= $booking->guest->name ?></td>
                                        <td><?= $booking->property->name ?></td>
                                        <td><?= $booking->start_date ?></td>
                                        <td><?= $booking->end_date ?></td>
                                        <td><?= $booking->total_amount ?></td>
                                        <td><?= $booking->status ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>
</section>

<?php include_once __DIR__ . '/../partials/_footer.php'; ?>