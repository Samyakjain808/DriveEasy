<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/CarModel.php';
require_once __DIR__ . '/../../models/BookingModel.php';

requireCustomer();
$user         = currentUser();
$carModel     = new CarModel();
$bookingModel = new BookingModel();
$bookings     = $bookingModel->getByCustomer($user['id']);
$cars         = $carModel->getAll();
$totalSpent   = array_sum(array_column(
    array_filter($bookings, fn($b) => $b['status'] === 'confirmed'),
    'total_amount'
));

$pageTitle = 'Customer Dashboard';
require __DIR__ . '/../layout/header.php';
?>

<div class="container">
    <!-- Greeting -->
    <div class="cr-dashboard-greeting mb-5">
        <h1 class="fw-bold">
            Good <?= (date('H') < 12) ? 'Morning' : ((date('H') < 18) ? 'Afternoon' : 'Evening') ?>,
            <?= htmlspecialchars($user['name']) ?>! 👋
        </h1>
        <p class="text-muted lead">Ready for your next adventure?</p>
    </div>

    <?php if ($msg = getFlash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($msg) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Stats -->
    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <div class="cr-stat-card cr-stat-blue">
                <div class="cr-stat-icon"><i class="bi bi-bookmark-check"></i></div>
                <div>
                    <div class="cr-stat-value"><?= count($bookings) ?></div>
                    <div class="cr-stat-label">Total Bookings</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="cr-stat-card cr-stat-green">
                <div class="cr-stat-icon"><i class="bi bi-check-circle"></i></div>
                <div>
                    <div class="cr-stat-value">
                        <?= count(array_filter($bookings, fn($b) => $b['status'] === 'confirmed')) ?>
                    </div>
                    <div class="cr-stat-label">Active</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="cr-stat-card cr-stat-yellow">
                <div class="cr-stat-icon"><i class="bi bi-currency-rupee"></i></div>
                <div>
                    <div class="cr-stat-value">₹<?= number_format($totalSpent, 0) ?></div>
                    <div class="cr-stat-label">Total Spent</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick actions -->
    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="cr-action-card text-center p-5">
                <div class="display-4 mb-3">🚗</div>
                <h5 class="fw-bold">Browse Cars</h5>
                <p class="text-muted small mb-3">Explore <?= count($cars) ?> available vehicles</p>
                <a href="<?= BASE_URL ?>/views/cars/list.php" class="btn btn-primary px-4">
                    <i class="bi bi-grid me-2"></i>View All Cars
                </a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="cr-action-card text-center p-5">
                <div class="display-4 mb-3">📋</div>
                <h5 class="fw-bold">My Bookings</h5>
                <p class="text-muted small mb-3">Track your current and past rentals</p>
                <a href="<?= BASE_URL ?>/views/bookings/my_bookings.php" class="btn btn-outline-primary px-4">
                    <i class="bi bi-bookmark-check me-2"></i>View Bookings
                </a>
            </div>
        </div>
    </div>

    <!-- Recent bookings -->
    <?php if (!empty($bookings)): ?>
        <h4 class="fw-bold mb-3"><i class="bi bi-clock-history me-2 text-muted"></i>Recent Bookings</h4>
        <div class="cr-card p-0 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light border-bottom">
                        <tr>
                            <th class="ps-4">Car</th>
                            <th>Dates</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($bookings, 0, 5) as $b): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold"><?= htmlspecialchars($b['car_model']) ?></div>
                                    <div class="text-muted small"><?= htmlspecialchars($b['vehicle_number']) ?></div>
                                </td>
                                <td>
                                    <?= date('d M Y', strtotime($b['start_date'])) ?>
                                    <span class="text-muted small ms-1">(<?= $b['days'] ?>d)</span>
                                </td>
                                <td class="fw-bold">₹<?= number_format($b['total_amount'], 2) ?></td>
                                <td>
                                    <span class="badge bg-<?= $b['status'] === 'confirmed' ? 'success' : 'secondary' ?> rounded-pill">
                                        <?= ucfirst($b['status']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php if (count($bookings) > 5): ?>
                <div class="p-3 text-center border-top">
                    <a href="<?= BASE_URL ?>/views/bookings/my_bookings.php" class="text-decoration-none small">
                        View all <?= count($bookings) ?> bookings <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
