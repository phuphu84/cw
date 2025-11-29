<?php
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/DatabaseConnection.php';

authStartSession();

$emailInput = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$email = filter_var($emailInput, FILTER_VALIDATE_EMAIL) ? $emailInput : '';

if ($email === '' || $password === '') {
    header('Location: index.php?error=1');
    exit;
}

$user = authenticateUser($pdo, $email, $password);

if ($user === null) {
    header('Location: index.php?error=1');
    exit;
}

loginUser($user);

$redirect = $user['role'] === 'admin' ? '../admin/index.php' : '../questions.php';
header('Location: ' . $redirect);
exit;
