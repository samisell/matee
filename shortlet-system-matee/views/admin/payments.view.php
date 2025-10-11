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
                        <h3 class="card-title">Offline Payments</h3>
                    </div>
                    <div class="card-body">
                        <table id="payments-table" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Guest</th>
                                    <th>Property</th>
                                    <th>Total Amount</th>
                                    <th>Payment Method</th>
                                    <th>Payment Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bookings as $booking) : ?>
                                    <tr>
                                        <td><?= $booking->id ?></td>
                                        <td><?= $booking->guest->name ?></td>
                                        <td><?= $booking->property->name ?></td>
                                        <td><?= $booking->total_amount ?></td>
                                        <td><?= $booking->payment_method ?></td>
                                        <td><?= $booking->payment_status ?></td>
                                        <td>
                                            <?php if ($booking->payment_status !== 'approved') : ?>
                                                <form action="/admin/payments/approve" method="POST" style="display:inline;">
                                                    <input type="hidden" name="booking_id" value="<?= $booking->id ?>">
                                                    <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                                </form>
                                            <?php else : ?>
                                                <span class="badge bg-success">Approved</span>
                                            <?php endif; ?>
                                        </td>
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