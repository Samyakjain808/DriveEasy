<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/CarModel.php';
require_once __DIR__ . '/../../models/BookingModel.php';

requireAgency();
$user         = currentUser();
$carModel     = new CarModel();
$bookingModel = new BookingModel();

$cars         = $carModel->getByAgency($user['id']);
$bookings     = $bookingModel->getByAgency($user['id']);
$totalRevenue = array_sum(array_column(
    array_filter($bookings, fn($b) => $b['status'] === 'confirmed'),
    'total_amount'
));

$pageTitle = 'Agency Dashboard';
require __DIR__ . '/../layout/header.php';
?>

<div class="container">
    <!-- Greeting -->
    <div class="cr-dashboard-greeting mb-5">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <h1 class="fw-bold">
                    <?= htmlspecialchars($user['name']) ?>
                    <span class="badge bg-warning text-dark fs-6 ms-2 align-middle">Agency</span>
                </h1>
                <p class="text-muted lead mb-0">Manage your fleet and view bookings</p>
            </div>
            <a href="<?= BASE_URL ?>/views/cars/add.php" class="btn btn-primary btn-lg">
                <i class="bi bi-plus-circle me-2"></i>Add New Car
            </a>
        </div>
    </div>

    <?php if ($msg = getFlash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($msg) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($msg = getFlash('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($msg) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Stats -->
    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <div class="cr-stat-card cr-stat-blue">
                <div class="cr-stat-icon"><i class="bi bi-car-front"></i></div>
                <div>
                    <div class="cr-stat-value"><?= count($cars) ?></div>
                    <div class="cr-stat-label">Cars in Fleet</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="cr-stat-card cr-stat-green">
                <div class="cr-stat-icon"><i class="bi bi-journal-check"></i></div>
                <div>
                    <div class="cr-stat-value"><?= count($bookings) ?></div>
                    <div class="cr-stat-label">Total Bookings</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="cr-stat-card cr-stat-yellow">
                <div class="cr-stat-icon"><i class="bi bi-currency-rupee"></i></div>
                <div>
                    <div class="cr-stat-value">₹<?= number_format($totalRevenue, 0) ?></div>
                    <div class="cr-stat-label">Revenue</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fleet Management -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0"><i class="bi bi-car-front me-2 text-primary"></i>My Fleet</h4>
        <a href="<?= BASE_URL ?>/views/cars/add.php" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-plus me-1"></i>Add Car
        </a>
    </div>

    <?php if (empty($cars)): ?>
        <div class="cr-card text-center py-5 mb-5">
            <i class="bi bi-car-front display-2 text-muted opacity-50"></i>
            <h4 class="mt-3 text-muted">No Cars Yet</h4>
            <p class="text-muted">Add your first car to start receiving bookings.</p>
            <a href="<?= BASE_URL ?>/views/cars/add.php" class="btn btn-primary">Add Your First Car</a>
        </div>
    <?php else: ?>
        <div class="cr-card p-0 overflow-hidden mb-5">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-4">Model</th>
                            <th>Vehicle No.</th>
                            <th>Seats</th>
                            <th>Rate/Day</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cars as $car): ?>
                            <tr>
                                <td class="ps-4 fw-semibold"><?= htmlspecialchars($car['model']) ?></td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-hash me-1"></i><?= htmlspecialchars($car['vehicle_number']) ?>
                                    </span>
                                </td>
                                <td><i class="bi bi-people me-1 text-muted"></i><?= (int)$car['seating_capacity'] ?></td>
                                <td class="fw-semibold text-success">₹<?= number_format($car['rent_per_day'], 2) ?></td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="<?= BASE_URL ?>/views/cars/edit.php?id=<?= (int)$car['id'] ?>"
                                           class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil me-1"></i>Edit
                                        </a>
                                        <form action="<?= BASE_URL ?>/controllers/delete_car.php" method="POST"
                                              onsubmit="return confirm('Delete this car? All bookings will be removed.')">
                                            <input type="hidden" name="id" value="<?= (int)$car['id'] ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="bi bi-trash me-1"></i>Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <!-- Recent Bookings -->
    <?php if (!empty($bookings)): ?>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0"><i class="bi bi-journal-check me-2 text-warning"></i>Recent Bookings</h4>
            <a href="<?= BASE_URL ?>/views/bookings/agency_bookings.php" class="btn btn-outline-warning btn-sm">
                View All
            </a>
        </div>
        <div class="cr-card p-0 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light border-bottom">
                        <tr>
                            <th class="ps-4">Customer</th>
                            <th>Car</th>
                            <th>Dates</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($bookings, 0, 5) as $b): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold"><?= htmlspecialchars($b['customer_name']) ?></div>
                                    <div class="text-muted small"><?= htmlspecialchars($b['customer_email']) ?></div>
                                </td>
                                <td><?= htmlspecialchars($b['car_model']) ?></td>
                                <td>
                                    <?= date('d M Y', strtotime($b['start_date'])) ?>
                                    <span class="text-muted small">(<?= $b['days'] ?>d)</span>
                                </td>
                                <td class="fw-bold text-success">₹<?= number_format($b['total_amount'], 2) ?></td>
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
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
