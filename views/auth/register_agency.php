<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/config.php';
if (isLoggedIn()) { header('Location: ' . BASE_URL . '/index.php'); exit; }
$pageTitle = 'Register as Agency';
require __DIR__ . '/../layout/header.php';
?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">

            <?php if ($msg = getFlash('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($msg) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="cr-card p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="cr-icon-circle cr-icon-warning mx-auto mb-3">
                        <i class="bi bi-building fs-2"></i>
                    </div>
                    <h1 class="h3 fw-bold">Register Your Agency</h1>
                    <p class="text-muted">List and manage your fleet online</p>
                </div>

                <form action="<?= BASE_URL ?>/controllers/register_agency.php" method="POST" novalidate>

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Agency Name</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="bi bi-building text-muted"></i>
                            </span>
                            <input type="text" id="name" name="name"
                                   class="form-control border-start-0 ps-0"
                                   placeholder="e.g. SpeedWheels Rentals" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Agency Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="bi bi-envelope text-muted"></i>
                            </span>
                            <input type="email" id="email" name="email"
                                   class="form-control border-start-0 ps-0"
                                   placeholder="contact@agency.com" required autocomplete="email">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="bi bi-lock text-muted"></i>
                            </span>
                            <input type="password" id="password" name="password"
                                   class="form-control border-start-0 ps-0 border-end-0"
                                   placeholder="Min 8 characters" required minlength="8">
                            <button class="btn btn-outline-secondary border-start-0"
                                    type="button" id="togglePassword">
                                <i class="bi bi-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                        <div class="cr-password-strength mt-2" id="passwordStrength"></div>
                    </div>

                    <div class="mb-4">
                        <label for="confirm" class="form-label fw-semibold">Confirm Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="bi bi-lock-fill text-muted"></i>
                            </span>
                            <input type="password" id="confirm" name="confirm"
                                   class="form-control border-start-0 ps-0"
                                   placeholder="Repeat password" required>
                        </div>
                        <div id="confirmMsg" class="form-text"></div>
                    </div>

                    <button type="submit" class="btn btn-warning w-100 py-2 fw-semibold text-dark">
                        <i class="bi bi-building-check me-2"></i>Register Agency
                    </button>
                </form>

                <div class="text-center mt-4">
                    <small class="text-muted">
                        Already have an account?
                        <a href="<?= BASE_URL ?>/views/auth/login.php" class="text-decoration-none fw-semibold">Login</a>
                    </small><br>
                    <small class="text-muted">
                        Registering as customer?
                        <a href="<?= BASE_URL ?>/views/auth/register_customer.php" class="text-decoration-none">Customer sign-up</a>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
