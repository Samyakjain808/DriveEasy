<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/BookingModel.php';

requireAgency();
$user         = currentUser();
$bookingModel = new BookingModel();
$bookings     = $bookingModel->getByAgency($user['id']);

// Compute totals
$totalRevenue  = array_sum(array_column($bookings, 'total_amount'));
$totalBookings = count($bookings);
$confirmed     = count(array_filter($bookings, fn($b) => $b['status'] === 'confirmed'));

$pageTitle = 'Booking Management';
require __DIR__ . '/../layout/header.php';
?>

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-0"><i class="bi bi-journal-check me-2 text-warning"></i>Booking Management</h1>
            <p class="text-muted mb-0">All reservations for your fleet</p>
        </div>
        <a href="<?= BASE_URL ?>/views/cars/list.php" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-grid me-1"></i>Browse Fleet
        </a>
    </div>

    <!-- Stats row -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="cr-stat-card cr-stat-blue">
                <div class="cr-stat-icon"><i class="bi bi-journal-check"></i></div>
                <div>
                    <div class="cr-stat-value"><?= $totalBookings ?></div>
                    <div class="cr-stat-label">Total Bookings</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="cr-stat-card cr-stat-green">
                <div class="cr-stat-icon"><i class="bi bi-check-circle"></i></div>
                <div>
                    <div class="cr-stat-value"><?= $confirmed ?></div>
                    <div class="cr-stat-label">Confirmed</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="cr-stat-card cr-stat-yellow">
                <div class="cr-stat-icon"><i class="bi bi-currency-rupee"></i></div>
                <div>
                    <div class="cr-stat-value">₹<?= number_format($totalRevenue, 0) ?></div>
                    <div class="cr-stat-label">Total Revenue</div>
                </div>
            </div>
        </div>
    </div>

    <?php if ($msg = getFlash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($msg) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($bookings)): ?>
        <div class="cr-card text-center py-5">
            <i class="bi bi-journal-x display-2 text-muted opacity-50"></i>
            <h4 class="mt-3 text-muted">No Bookings Yet</h4>
            <p class="text-muted">Once customers book your cars, they'll appear here.</p>
        </div>
    <?php else: ?>
        <div class="cr-card p-0 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="bookingsTable">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Customer</th>
                            <th>Car</th>
                            <th>Start Date</th>
                            <th>Duration</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $i => $b): ?>
                            <tr>
                                <td class="ps-4 text-muted"><?= $i + 1 ?></td>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($b['customer_name']) ?></div>
                                    <div class="text-muted small"><?= htmlspecialchars($b['customer_email']) ?></div>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($b['car_model']) ?></div>
                                    <div class="text-muted small">
                                        <i class="bi bi-hash"></i><?= htmlspecialchars($b['vehicle_number']) ?>
                                    </div>
                                </td>
                                <td><?= date('d M Y', strtotime($b['start_date'])) ?></td>
                                <td>
                                    <?= (int)$b['days'] ?> day<?= $b['days'] > 1 ? 's' : '' ?>
                                    <div class="text-muted small">
                                        ends <?= date('d M', strtotime($b['start_date'] . ' +' . $b['days'] . ' days')) ?>
                                    </div>
                                </td>
                                <td class="fw-bold text-success">₹<?= number_format($b['total_amount'], 2) ?></td>
                                <td>
                                    <span class="badge bg-<?= $b['status'] === 'confirmed' ? 'success' : 'secondary' ?> rounded-pill px-3">
                                        <?= ucfirst($b['status']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
