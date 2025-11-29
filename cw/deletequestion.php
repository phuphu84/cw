<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/Auth.php';

requireLogin();
$currentUser = currentUser();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $basePath = defined('AUTH_BASE_PATH') ? AUTH_BASE_PATH : '';
    header('Location: ' . $basePath . '/questions.php');
    exit;
}

try {
    include __DIR__ . '/includes/DatabaseConnection.php';
    include __DIR__ . '/includes/DatabaseFunctions.php';

    $questionId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($questionId === false || $questionId === null) {
        $status = 'notfound';
    } else {
        $deleted = deleteUserQuestion($pdo, $questionId, (int) ($currentUser['id'] ?? 0));
        $status = $deleted ? 'deleted' : 'notfound';
    }

    $basePath = defined('AUTH_BASE_PATH') ? AUTH_BASE_PATH : '';
    header('Location: ' . $basePath . '/questions.php?status=' . $status);
    exit;

} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
    include __DIR__ . '/templates/layout.html.php';
}