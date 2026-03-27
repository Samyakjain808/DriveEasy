<?php
$pageTitle = 'Add New Car';
require __DIR__ . '/../layout/header.php';
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">

            <?php if ($msg = getFlash('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($msg) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="cr-card p-4 p-md-5">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="cr-icon-circle cr-icon-primary">
                        <i class="bi bi-plus-circle fs-4"></i>
                    </div>
                    <div>
                        <h1 class="h4 fw-bold mb-0">Add New Car</h1>
                        <small class="text-muted">Add a vehicle to your fleet</small>
                    </div>
                </div>

                <form action="<?= BASE_URL ?>/controllers/add_car.php" method="POST"
                      class="needs-validation" novalidate>

                    <div class="mb-3">
                        <label for="model" class="form-label fw-semibold">Car Model</label>
                        <input type="text" id="model" name="model" class="form-control"
                               placeholder="e.g. Toyota Camry 2023" required>
                        <div class="invalid-feedback">Please enter the car model.</div>
                    </div>

                    <div class="mb-3">
                        <label for="vehicle_number" class="form-label fw-semibold">Vehicle Number</label>
                        <input type="text" id="vehicle_number" name="vehicle_number" class="form-control"
                               placeholder="e.g. MH-12-AB-1234"
                               style="text-transform:uppercase" required>
                        <div class="form-text">Enter the official vehicle registration number.</div>
                        <div class="invalid-feedback">Vehicle number is required.</div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="seating_capacity" class="form-label fw-semibold">Seating Capacity</label>
                            <input type="number" id="seating_capacity" name="seating_capacity"
                                   class="form-control" placeholder="5" min="1" max="20" required>
                            <div class="invalid-feedback">Enter a value between 1 and 20.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="rent_per_day" class="form-label fw-semibold">Rent per Day (₹)</label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" id="rent_per_day" name="rent_per_day"
                                       class="form-control" placeholder="1500.00"
                                       min="1" step="0.01" required>
                            </div>
                            <div class="invalid-feedback">Please enter a valid amount.</div>
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary flex-fill py-2 fw-semibold">
                            <i class="bi bi-plus-circle me-2"></i>Add Car
                        </button>
                        <a href="<?= BASE_URL ?>/views/dashboard/agency.php"
                           class="btn btn-outline-secondary flex-fill py-2">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
