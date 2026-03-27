<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/UserModel.php';

class AuthController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // ─────────────────────────────────────────
    //  LOGIN
    // ─────────────────────────────────────────
    public function showLogin(): void
    {
        require __DIR__ . '/../views/auth/login.php';
    }

    public function handleLogin(): void
    {
        $email    = trim(filter_input(INPUT_POST, 'email',    FILTER_SANITIZE_EMAIL) ?? '');
        $password = trim(filter_input(INPUT_POST, 'password', FILTER_DEFAULT)        ?? '');

        if (empty($email) || empty($password)) {
            setFlash('error', 'Email and password are required.');
            header('Location: ' . BASE_URL . '/views/auth/login.php');
            exit;
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !$this->userModel->verifyPassword($password, $user['password'])) {
            setFlash('error', 'Invalid email or password.');
            header('Location: ' . BASE_URL . '/views/auth/login.php');
            exit;
        }

        // Regenerate session ID to prevent fixation
        session_regenerate_id(true);

        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];

        setFlash('success', 'Welcome back, ' . htmlspecialchars($user['name']) . '!');

        if ($user['role'] === 'agency') {
            header('Location: ' . BASE_URL . '/views/dashboard/agency.php');
        } else {
            header('Location: ' . BASE_URL . '/views/dashboard/customer.php');
        }
        exit;
    }

    // ─────────────────────────────────────────
    //  REGISTER CUSTOMER
    // ─────────────────────────────────────────
    public function showRegisterCustomer(): void
    {
        require __DIR__ . '/../views/auth/register_customer.php';
    }

    public function handleRegisterCustomer(): void
    {
        $this->handleRegister('customer');
    }

    // ─────────────────────────────────────────
    //  REGISTER AGENCY
    // ─────────────────────────────────────────
    public function showRegisterAgency(): void
    {
        require __DIR__ . '/../views/auth/register_agency.php';
    }

    public function handleRegisterAgency(): void
    {
        $this->handleRegister('agency');
    }

    // ─────────────────────────────────────────
    //  LOGOUT
    // ─────────────────────────────────────────
    public function handleLogout(): void
    {
        session_unset();
        session_destroy();
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }

    // ─────────────────────────────────────────
    //  SHARED REGISTER LOGIC
    // ─────────────────────────────────────────
    private function handleRegister(string $role): void
    {
        $name     = trim(filter_input(INPUT_POST, 'name',     FILTER_DEFAULT)        ?? '');
        $email    = trim(filter_input(INPUT_POST, 'email',    FILTER_SANITIZE_EMAIL) ?? '');
        $password = trim(filter_input(INPUT_POST, 'password', FILTER_DEFAULT)        ?? '');
        $confirm  = trim(filter_input(INPUT_POST, 'confirm',  FILTER_DEFAULT)        ?? '');

        $backUrl = BASE_URL . '/views/auth/register_' . $role . '.php';

        // Validation
        if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
            setFlash('error', 'All fields are required.');
            header('Location: ' . $backUrl); exit;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            setFlash('error', 'Invalid email address.');
            header('Location: ' . $backUrl); exit;
        }
        if (strlen($password) < MIN_PASS_LEN) {
            setFlash('error', 'Password must be at least ' . MIN_PASS_LEN . ' characters.');
            header('Location: ' . $backUrl); exit;
        }
        if ($password !== $confirm) {
            setFlash('error', 'Passwords do not match.');
            header('Location: ' . $backUrl); exit;
        }
        if ($this->userModel->emailExists($email)) {
            setFlash('error', 'An account with this email already exists.');
            header('Location: ' . $backUrl); exit;
        }

        $userId = $this->userModel->create($name, $email, $password, $role);

        // Auto-login after registration
        session_regenerate_id(true);
        $_SESSION['user_id']   = $userId;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_role'] = $role;

        setFlash('success', 'Account created! Welcome, ' . htmlspecialchars($name) . '!');

        $redirect = ($role === 'agency')
            ? BASE_URL . '/views/dashboard/agency.php'
            : BASE_URL . '/views/dashboard/customer.php';

        header('Location: ' . $redirect);
        exit;
    }
}
