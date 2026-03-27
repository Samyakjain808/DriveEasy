<?php
// Controller entry: POST /controllers/login.php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../controllers/AuthController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/views/auth/login.php'); exit;
}

(new AuthController())->handleLogin();
