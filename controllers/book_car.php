<?php
// Controller entry: POST /controllers/book_car.php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../controllers/BookingController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/views/cars/list.php'); exit;
}

(new BookingController())->handleBook();
