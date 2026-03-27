<?php
// Controller entry: POST /controllers/cancel_booking.php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../controllers/BookingController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/views/bookings/my_bookings.php'); exit;
}

$id = (int) filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id <= 0) {
    setFlash('error', 'Invalid booking ID.');
    header('Location: ' . BASE_URL . '/views/bookings/my_bookings.php'); exit;
}

(new BookingController())->handleCancel($id);
