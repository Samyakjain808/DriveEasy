<?php
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/config.php';

// Already logged in → redirect to appropriate dashboard
if (isLoggedIn()) {
    $role = $_SESSION['user_role'];
    header('Location: ' . BASE_URL . '/views/dashboard/' . $role . '.php');
    exit;
}

$pageTitle = 'Welcome';
require __DIR__ . '/views/layout/header.php';
?>

<div class="container">
    <!-- Hero -->
    <div class="cr-hero-banner rounded-4 mb-5 p-5 text-center">
        <h1 class="display-4 fw-bold text-white mb-3">
            <i class="bi bi-car-front-fill me-3"></i>DriveEasy
        </h1>
        <p class="lead text-white-50 mb-4">Premium cars. Transparent pricing. Simple bookings.</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="<?= BASE_URL ?>/views/cars/list.php" class="btn btn-light btn-lg fw-semibold px-5">
                <i class="bi bi-grid me-2"></i>Browse Cars
            </a>
            <a href="<?= BASE_URL ?>/views/auth/register_customer.php" class="btn btn-outline-light btn-lg px-5">
                <i class="bi bi-person-plus me-2"></i>Get Started
            </a>
        </div>
    </div>

    <!-- Feature highlights -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="cr-card p-4 text-center h-100">
                <div class="display-4 mb-3">🔐</div>
                <h5 class="fw-bold">Secure Booking</h5>
                <p class="text-muted small mb-0">All payments and data protected with industry-standard security.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="cr-card p-4 text-center h-100">
                <div class="display-4 mb-3">🚗</div>
                <h5 class="fw-bold">Wide Fleet</h5>
                <p class="text-muted small mb-0">Choose from economy to luxury — sedans, SUVs, and more.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="cr-card p-4 text-center h-100">
                <div class="display-4 mb-3">📱</div>
                <h5 class="fw-bold">Easy Management</h5>
                <p class="text-muted small mb-0">Track bookings, manage your fleet, and view revenue anytime.</p>
            </div>
        </div>
    </div>

    <!-- CTA row -->
    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="cr-card p-4 d-flex align-items-center gap-4">
                <div class="cr-icon-circle cr-icon-success flex-shrink-0">
                    <i class="bi bi-person-fill fs-3"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">I'm a Customer</h5>
                    <p class="text-muted small mb-2">Browse and book from our fleet in minutes.</p>
                    <a href="<?= BASE_URL ?>/views/auth/register_customer.php" class="btn btn-success btn-sm">
                        Register as Customer →
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="cr-card p-4 d-flex align-items-center gap-4">
                <div class="cr-icon-circle cr-icon-warning flex-shrink-0">
                    <i class="bi bi-building fs-3"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">I'm an Agency</h5>
                    <p class="text-muted small mb-2">List your cars and manage your rental business.</p>
                    <a href="<?= BASE_URL ?>/views/auth/register_agency.php" class="btn btn-warning btn-sm text-dark">
                        Register as Agency →
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/views/layout/footer.php'; ?>
