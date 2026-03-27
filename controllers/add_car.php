<?php
// Controller entry: GET /views/cars/add.php → POST /controllers/add_car.php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../controllers/CarController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/views/cars/add.php'); exit;
}

(new CarController())->handleAddCar();
