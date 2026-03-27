<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/CarModel.php';

$carModel = new CarModel();
$cars     = $carModel->getAll();
$today    = date('Y-m-d');
$pageTitle = 'Browse Cars';
require __DIR__ . '/../layout/header.php';
?>

<div class="container">

    <!-- Hero Banner -->
    <div class="cr-hero-banner rounded-4 mb-5 p-5 text-center">
        <h1 class="display-5 fw-bold text-white mb-2">
            <i class="bi bi-car-front-fill me-3"></i>Find Your Perfect Ride
        </h1>
        <p class="lead text-white-50 mb-0">
            Browse our fleet of <?= count($cars) ?> available vehicle<?= count($cars) !== 1 ? 's' : '' ?>
        </p>
    </div>

    <!-- Flash messages -->
    <?php if ($msg = getFlash('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($msg) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($msg = getFlash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mb-4">
            <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($msg) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Agency notice -->
    <?php if ($user && $user['role'] === 'agency'): ?>
        <div class="alert alert-info mb-4">
            <i class="bi bi-info-circle-fill me-2"></i>
            You are logged in as an <strong>Agency</strong>. Booking is restricted to customers only.
        </div>
    <?php endif; ?>

    <!-- Cars Grid -->
    <?php if (empty($cars)): ?>
        <div class="text-center py-5">
            <i class="bi bi-car-front display-1 text-muted opacity-50"></i>
            <h3 class="mt-3 text-muted">No Cars Available</h3>
            <p class="text-muted">Check back later or register as an agency to add cars.</p>
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
            <?php foreach ($cars as $car): ?>
                <div class="col">
                    <div class="cr-car-card h-100">
                        <!-- Car header -->
                        <div class="cr-car-header p-4 pb-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5 class="fw-bold mb-1"><?= htmlspecialchars($car['model']) ?></h5>
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-hash me-1"></i><?= htmlspecialchars($car['vehicle_number']) ?>
                                    </span>
                                </div>
                                <div class="cr-price-tag">
                                    <div class="fw-bold fs-5">₹<?= number_format($car['rent_per_day'], 0) ?></div>
                                    <div class="small text-muted">/day</div>
                                </div>
                            </div>
                        </div>

                        <div class="p-4 pt-3">
                            <!-- Specs -->
                            <div class="d-flex gap-3 mb-3 flex-wrap">
                                <div class="cr-spec-badge">
                                    <i class="bi bi-people-fill me-1 text-primary"></i>
                                    <?= (int)$car['seating_capacity'] ?> Seats
                                </div>
                                <div class="cr-spec-badge">
                                    <i class="bi bi-building me-1 text-secondary"></i>
                                    <?= htmlspecialchars($car['agency_name']) ?>
                                </div>
                            </div>

                            <!-- Booking form or login prompt -->
                            <?php if (!$user): ?>
                                <!-- Public visitor -->
                                <a href="<?= BASE_URL ?>/views/auth/login.php"
                                   class="btn btn-outline-primary w-100 mt-2">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Login to Book
                                </a>

                            <?php elseif ($user['role'] === 'customer'): ?>
                                <!-- Customer — show booking form -->
                                <form action="<?= BASE_URL ?>/controllers/book_car.php" method="POST"
                                      class="needs-validation booking-form mt-2" novalidate>
                                    <input type="hidden" name="car_id"
                                           value="<?= (int)$car['id'] ?>">

                                    <div class="mb-2">
                                        <label class="form-label small fw-semibold mb-1">
                                            <i class="bi bi-calendar me-1"></i>Start Date
                                        </label>
                                        <input type="date" name="start_date" class="form-control form-control-sm"
                                               min="<?= $today ?>" required>
                                        <div class="invalid-feedback">Please select a valid start date.</div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold mb-1">
                                            <i class="bi bi-clock me-1"></i>Duration
                                        </label>
                                        <select name="days" class="form-select form-select-sm" required>
                                            <option value="" disabled selected>Select days</option>
                                            <?php for ($d = 1; $d <= 30; $d++): ?>
                                                <option value="<?= $d ?>">
                                                    <?= $d ?> day<?= $d > 1 ? 's' : '' ?>
                                                    — ₹<?= number_format($d * $car['rent_per_day'], 0) ?>
                                                </option>
                                            <?php endfor; ?>
                                        </select>
                                        <div class="invalid-feedback">Please select a duration.</div>
                                    </div>

                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="bi bi-calendar-check me-2"></i>Book Now
                                    </button>
                                </form>

                            <?php else: ?>
                                <!-- Agency — blocked -->
                                <button class="btn btn-secondary w-100 mt-2 disabled" aria-disabled="true">
                                    <i class="bi bi-lock me-2"></i>Agencies cannot book
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
