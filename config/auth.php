<?php
require_once __DIR__ . '/config.php';

// ─────────────────────────────────────────
//  Start session securely (call once early)
// ─────────────────────────────────────────
function startSecureSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_name(SESSION_NAME);
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => false,      // set TRUE on HTTPS
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
        session_start();
    }
}

// ─────────────────────────────────────────
//  Auth helpers
// ─────────────────────────────────────────
function isLoggedIn(): bool
{
    startSecureSession();
    return isset($_SESSION['user_id']);
}

function currentUser(): ?array
{
    startSecureSession();
    if (!isLoggedIn()) return null;
    return [
        'id'   => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'],
        'role' => $_SESSION['user_role'],
    ];
}

function isCustomer(): bool
{
    return isLoggedIn() && $_SESSION['user_role'] === 'customer';
}

function isAgency(): bool
{
    return isLoggedIn() && $_SESSION['user_role'] === 'agency';
}

// ─────────────────────────────────────────
//  Access-control guards
// ─────────────────────────────────────────
function requireLogin(string $redirectTo = '/views/auth/login.php'): void
{
    if (!isLoggedIn()) {
        $_SESSION['flash_error'] = 'Please log in to continue.';
        header('Location: ' . BASE_URL . $redirectTo);
        exit;
    }
}

function requireRole(string $role): void
{
    requireLogin();
    $user = currentUser();
    if ($user['role'] !== $role) {
        http_response_code(403);
        $_SESSION['flash_error'] = 'You do not have permission to access that page.';
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }
}

function requireCustomer(): void  { requireRole('customer'); }
function requireAgency(): void    { requireRole('agency'); }

// ─────────────────────────────────────────
//  Flash messages
// ─────────────────────────────────────────
function setFlash(string $type, string $message): void
{
    startSecureSession();
    $_SESSION['flash_' . $type] = $message;
}

function getFlash(string $type): ?string
{
    startSecureSession();
    $key = 'flash_' . $type;
    if (isset($_SESSION[$key])) {
        $msg = $_SESSION[$key];
        unset($_SESSION[$key]);
        return $msg;
    }
    return null;
}

// Bootstrap the session on every include
startSecureSession();
