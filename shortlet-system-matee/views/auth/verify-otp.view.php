<?php
$page_title = 'Verify OTP';
include __DIR__ . '/../../views/partials/_header.php';
?>

<section class="vh-100">
    <div class="container py-5 h-100">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                <div class="card shadow-2-strong" style="border-radius: 1rem;">
                    <div class="card-body p-5 text-center">

                        <h3 class="mb-5">Verify OTP</h3>

                        <?php if (isset($_SESSION['flash_error'])) : ?>
                            <div class="alert alert-danger" role="alert">
                                <?= htmlspecialchars($_SESSION['flash_error']) ?>
                                <?php unset($_SESSION['flash_error']); ?>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($_SESSION['flash_success'])) : ?>
                            <div class="alert alert-success" role="alert">
                                <?= htmlspecialchars($_SESSION['flash_success']) ?>
                                <?php unset($_SESSION['flash_success']); ?>
                            </div>
                        <?php endif; ?>

                        <form action="/verify-otp" method="POST" class="d-inline">
                            <div class="form-outline mb-4">
                                <input type="text" id="otp" name="otp" class="form-control form-control-lg" />
                                <label class="form-label" for="otp">OTP</label>
                            </div>

                            <button class="btn btn-primary btn-lg btn-block" type="submit">Verify</button>
                        </form>

                        <form action="/resend-otp" method="POST" class="d-inline">
                            <button class="btn btn-secondary btn-lg btn-block" type="submit">Resend OTP</button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include __DIR__ . '/../../views/partials/_footer.php';
?>