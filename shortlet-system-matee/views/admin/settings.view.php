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
                        <h3 class="card-title">Settings</h3>
                    </div>
                    <div class="card-body">
                        <form action="/admin/settings" method="POST">
                            <div class="form-group">
                                <label for="site-title">Site Title</label>
                                <input type="text" name="site_title" id="site-title" class="form-control" value="<?= $settings['site_title'] ?? '' ?>">
                            </div>
                            <div class="form-group">
                                <label for="bank_name">Bank Name</label>
                                <input type="text" name="bank_name" id="bank_name" class="form-control" value="<?= $settings['bank_name'] ?? '' ?>">
                            </div>
                            <div class="form-group">
                                <label for="account_number">Account Number</label>
                                <input type="text" name="account_number" id="account_number" class="form-control" value="<?= $settings['account_number'] ?? '' ?>">
                            </div>
                            <div class="form-group">
                                <label for="account_name">Account Name</label>
                                <input type="text" name="account_name" id="account_name" class="form-control" value="<?= $settings['account_name'] ?? '' ?>">
                            </div>
                            <hr>
                            <h5>Flutterwave API Details</h5>
                            <div class="form-group">
                                <label for="flutterwave_public_key">Public Key</label>
                                <input type="text" name="flutterwave_public_key" id="flutterwave_public_key" class="form-control" value="<?= $settings['flutterwave_public_key'] ?? '' ?>">
                            </div>
                            <div class="form-group">
                                <label for="flutterwave_secret_key">Secret Key</label>
                                <input type="text" name="flutterwave_secret_key" id="flutterwave_secret_key" class="form-control" value="<?= $settings['flutterwave_secret_key'] ?? '' ?>">
                            </div>
                            <hr>
                            <h5>Paystack API Details</h5>
                            <div class="form-group">
                                <label for="paystack_public_key">Public Key</label>
                                <input type="text" name="paystack_public_key" id="paystack_public_key" class="form-control" value="<?= $settings['paystack_public_key'] ?? '' ?>">
                            </div>
                            <div class="form-group">
                                <label for="paystack_secret_key">Secret Key</label>
                                <input type="text" name="paystack_secret_key" id="paystack_secret_key" class="form-control" value="<?= $settings['paystack_secret_key'] ?? '' ?>">
                            </div>
                            <hr>
                            <h5>Email SMTP Details</h5>
                            <div class="form-group">
                                <label for="smtp-host">SMTP Host</label>
                                <input type="text" name="smtp_host" id="smtp-host" class="form-control" value="<?= $settings['smtp_host'] ?? '' ?>">
                            </div>
                            <div class="form-group">
                                <label for="smtp-port">SMTP Port</label>
                                <input type="text" name="smtp_port" id="smtp-port" class="form-control" value="<?= $settings['smtp_port'] ?? '' ?>">
                            </div>
                            <div class="form-group">
                                <label for="smtp-user">SMTP User</label>
                                <input type="text" name="smtp_user" id="smtp-user" class="form-control" value="<?= $settings['smtp_user'] ?? '' ?>">
                            </div>
                            <div class="form-group">
                                <label for="smtp-pass">SMTP Password</label>
                                <input type="password" name="smtp_pass" id="smtp-pass" class="form-control" value="<?= $settings['smtp_pass'] ?? '' ?>">
                            </div>
                            <button type="submit" class="btn btn-primary">Save Settings</button>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>
</section>

<?php include_once __DIR__ . '/../partials/_footer.php'; ?>