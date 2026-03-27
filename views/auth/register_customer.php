<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/config.php';
if (isLoggedIn()) { header('Location: ' . BASE_URL . '/index.php'); exit; }
$pageTitle = 'Register as Customer';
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
                    <div class="cr-icon-circle cr-icon-success mx-auto mb-3">
                        <i class="bi bi-person-plus fs-2"></i>
                    </div>
                    <h1 class="h3 fw-bold">Create Customer Account</h1>
                    <p class="text-muted">Browse and book cars instantly</p>
                </div>

                <form action="<?= BASE_URL ?>/controllers/register_customer.php" method="POST" novalidate
                      id="registerForm">

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Full Name</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="bi bi-person text-muted"></i>
                            </span>
                            <input type="text" id="name" name="name" class="form-control border-start-0 ps-0"
                                   placeholder="John Doe" required autocomplete="name">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="bi bi-envelope text-muted"></i>
                            </span>
                            <input type="email" id="email" name="email" class="form-control border-start-0 ps-0"
                                   placeholder="you@example.com" required autocomplete="email">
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
                                   placeholder="Min 8 characters" required autocomplete="new-password"
                                   minlength="8">
                            <button class="btn btn-outline-secondary border-start-0"
                                    type="button" id="togglePassword" title="Show/hide">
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

                    <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                        <i class="bi bi-check-circle me-2"></i>Create Account
                    </button>
                </form>

                <div class="text-center mt-4">
                    <small class="text-muted">
                        Already have an account?
                        <a href="<?= BASE_URL ?>/views/auth/login.php" class="text-decoration-none fw-semibold">Login</a>
                    </small><br>
                    <small class="text-muted">
                        Registering as an agency?
                        <a href="<?= BASE_URL ?>/views/auth/register_agency.php" class="text-decoration-none">Agency sign-up</a>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
