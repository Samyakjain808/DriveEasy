<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/BookingModel.php';

requireCustomer();
$user         = currentUser();
$bookingModel = new BookingModel();
$bookings     = $bookingModel->getByCustomer($user['id']);

$pageTitle = 'My Bookings';
require __DIR__ . '/../layout/header.php';
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-0"><i class="bi bi-bookmark-check me-2 text-primary"></i>My Bookings</h1>
            <p class="text-muted mb-0">Your rental history and upcoming trips</p>
        </div>
        <a href="<?= BASE_URL ?>/views/cars/list.php" class="btn btn-primary">
            <i class="bi bi-plus me-1"></i>New Booking
        </a>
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

    <?php if (empty($bookings)): ?>
        <div class="cr-card text-center py-5 px-3">
            <i class="bi bi-calendar-x display-2 text-muted opacity-50"></i>
            <h4 class="mt-3 text-muted">No Bookings Yet</h4>
            <p class="text-muted">Browse our cars and make your first booking!</p>
            <a href="<?= BASE_URL ?>/views/cars/list.php" class="btn btn-primary">Browse Cars</a>
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-lg-2 g-4">
            <?php foreach ($bookings as $b): ?>
                <?php
                    $endDate  = date('d M Y', strtotime($b['start_date'] . ' +' . $b['days'] . ' days'));
                    $startStr = date('d M Y', strtotime($b['start_date']));
                    $statusClass = $b['status'] === 'confirmed' ? 'success' : 'secondary';
                    $today    = new DateTime('today');
                    $bookEnd  = new DateTime($b['start_date']);
                    $bookEnd->modify('+' . $b['days'] . ' days');
                    $canCancel = $b['status'] === 'confirmed' && $bookEnd > $today;
                ?>
                <div class="col">
                    <div class="cr-card h-100 p-0 overflow-hidden">
                        <!-- Status header -->
                        <div class="cr-booking-header bg-<?= $statusClass ?>-subtle p-3 d-flex justify-content-between align-items-center">
                            <div class="fw-semibold text-<?= $statusClass ?>">
                                <i class="bi bi-<?= $b['status'] === 'confirmed' ? 'check-circle' : 'x-circle' ?>-fill me-1"></i>
                                <?= ucfirst($b['status']) ?>
                            </div>
                            <span class="text-muted small">Booking #<?= (int)$b['id'] ?></span>
                        </div>
                        <div class="p-4">
                            <h5 class="fw-bold mb-1"><?= htmlspecialchars($b['car_model']) ?></h5>
                            <p class="text-muted small mb-3">
                                <i class="bi bi-hash me-1"></i><?= htmlspecialchars($b['vehicle_number']) ?>
                                &nbsp;·&nbsp;
                                <i class="bi bi-building me-1"></i><?= htmlspecialchars($b['agency_name']) ?>
                            </p>

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <div class="cr-info-box">
                                        <div class="cr-info-label">Start Date</div>
                                        <div class="cr-info-value"><?= $startStr ?></div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="cr-info-box">
                                        <div class="cr-info-label">Return Date</div>
                                        <div class="cr-info-value"><?= $endDate ?></div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="cr-info-box">
                                        <div class="cr-info-label">Duration</div>
                                        <div class="cr-info-value"><?= (int)$b['days'] ?> day<?= $b['days'] > 1 ? 's' : '' ?></div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="cr-info-box cr-info-highlight">
                                        <div class="cr-info-label">Total Paid</div>
                                        <div class="cr-info-value fw-bold text-primary">₹<?= number_format($b['total_amount'], 2) ?></div>
                                    </div>
                                </div>
                            </div>

                            <?php if ($canCancel): ?>
                                <form action="<?= BASE_URL ?>/controllers/cancel_booking.php" method="POST"
                                      onsubmit="return confirm('Cancel this booking?')">
                                    <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                        <i class="bi bi-x-circle me-1"></i>Cancel Booking
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
