<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/config.php';
// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/index.php'); exit;
}
$pageTitle = 'Login';
require __DIR__ . '/../layout/header.php';
?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">

            <!-- Flash messages -->
            <?php if ($msg = getFlash('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($msg) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if ($msg = getFlash('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($msg) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="cr-card p-4 p-md-5">
                <!-- Icon -->
                <div class="text-center mb-4">
                    <div class="cr-icon-circle mx-auto mb-3">
                        <i class="bi bi-person-fill fs-2"></i>
                    </div>
                    <h1 class="h3 fw-bold">Welcome back</h1>
                    <p class="text-muted">Sign in to your account</p>
                </div>

                <form action="<?= BASE_URL ?>/controllers/login.php" method="POST" novalidate>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="bi bi-envelope text-muted"></i>
                            </span>
                            <input type="email" id="email" name="email" class="form-control border-start-0 ps-0"
                                   placeholder="you@example.com" required autocomplete="email">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="bi bi-lock text-muted"></i>
                            </span>
                            <input type="password" id="password" name="password"
                                   class="form-control border-start-0 ps-0 border-end-0"
                                   placeholder="••••••••" required autocomplete="current-password">
                            <button class="btn btn-outline-secondary border-start-0"
                                    type="button" id="togglePassword" title="Show/hide password">
                                <i class="bi bi-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                    </button>
                </form>

                <hr class="my-4">

                <div class="text-center">
                    <p class="text-muted mb-2 small">Don't have an account?</p>
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="<?= BASE_URL ?>/views/auth/register_customer.php"
                           class="btn btn-outline-primary btn-sm px-3">
                            <i class="bi bi-person-plus me-1"></i>Customer
                        </a>
                        <a href="<?= BASE_URL ?>/views/auth/register_agency.php"
                           class="btn btn-outline-secondary btn-sm px-3">
                            <i class="bi bi-building me-1"></i>Agency
                        </a>
                    </div>
                </div>
            </div>

            <!-- Demo credentials -->
            <div class="cr-card mt-3 p-3">
                <p class="text-muted small fw-semibold mb-2">
                    <i class="bi bi-info-circle me-1"></i>Demo Credentials
                </p>
                <div class="row g-2">
                    <div class="col-6">
                        <div class="bg-light rounded p-2 small">
                            <div class="fw-semibold text-primary">Agency</div>
                            <div>agency@demo.com</div>
                            <div class="text-muted">password</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-light rounded p-2 small">
                            <div class="fw-semibold text-success">Customer</div>
                            <div>customer@demo.com</div>
                            <div class="text-muted">password</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
