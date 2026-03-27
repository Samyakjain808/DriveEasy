<?php
// Controller entry: GET /controllers/logout.php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../controllers/AuthController.php';

(new AuthController())->handleLogout();
