<?php
// Controller entry: POST /controllers/delete_car.php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../controllers/CarController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/views/dashboard/agency.php'); exit;
}

$id = (int) filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id <= 0) {
    setFlash('error', 'Invalid car ID.');
    header('Location: ' . BASE_URL . '/views/dashboard/agency.php'); exit;
}

(new CarController())->handleDeleteCar($id);
