<?php
// Controller entry: GET/POST /views/cars/edit.php?id=N → POST /controllers/edit_car.php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../controllers/CarController.php';

$controller = new CarController();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = (int) filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if ($id <= 0) { header('Location: ' . BASE_URL . '/views/dashboard/agency.php'); exit; }
    $controller->showEditCar($id);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($id <= 0) { header('Location: ' . BASE_URL . '/views/dashboard/agency.php'); exit; }
    $controller->handleEditCar($id);
    exit;
}

header('Location: ' . BASE_URL . '/views/dashboard/agency.php');
