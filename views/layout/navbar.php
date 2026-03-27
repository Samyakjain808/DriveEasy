<?php
// auth.php already required by header.php, so $user is available
$currentPath = $_SERVER['PHP_SELF'];
?>
<nav class="navbar navbar-expand-lg navbar-dark cr-navbar sticky-top">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= BASE_URL ?>/index.php">
            <i class="bi bi-car-front-fill fs-4"></i>
            <span>DriveEasy</span>
        </a>

        <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($currentPath, 'list.php') ? 'active' : '' ?>"
                       href="<?= BASE_URL ?>/views/cars/list.php">
                        <i class="bi bi-grid me-1"></i>Browse Cars
                    </a>
                </li>

                <?php if ($user && $user['role'] === 'agency'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= str_contains($currentPath, 'agency.php') ? 'active' : '' ?>"
                           href="<?= BASE_URL ?>/views/dashboard/agency.php">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= str_contains($currentPath, 'add.php') ? 'active' : '' ?>"
                           href="<?= BASE_URL ?>/views/cars/add.php">
                            <i class="bi bi-plus-circle me-1"></i>Add Car
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= str_contains($currentPath, 'agency_bookings') ? 'active' : '' ?>"
                           href="<?= BASE_URL ?>/views/bookings/agency_bookings.php">
                            <i class="bi bi-journal-check me-1"></i>Bookings
                        </a>
                    </li>
                <?php elseif ($user && $user['role'] === 'customer'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= str_contains($currentPath, 'customer.php') ? 'active' : '' ?>"
                           href="<?= BASE_URL ?>/views/dashboard/customer.php">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= str_contains($currentPath, 'my_bookings') ? 'active' : '' ?>"
                           href="<?= BASE_URL ?>/views/bookings/my_bookings.php">
                            <i class="bi bi-bookmark-check me-1"></i>My Bookings
                        </a>
                    </li>
                <?php endif; ?>
            </ul>

            <!-- Right-side user menu -->
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <?php if ($user): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#"
                           id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="cr-avatar">
                                <?= strtoupper(substr($user['name'], 0, 1)) ?>
                            </span>
                            <span class="d-none d-lg-inline"><?= htmlspecialchars($user['name']) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li>
                                <span class="dropdown-item-text fw-semibold text-muted small px-3">
                                    Signed in as <strong><?= htmlspecialchars($user['role']) ?></strong>
                                </span>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="<?= BASE_URL ?>/controllers/logout.php">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/views/auth/login.php">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary btn-sm px-3 ms-1"
                           href="<?= BASE_URL ?>/views/auth/register_customer.php">
                            Register
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
