<?php
require __DIR__ . '/login/Check.php';

try {
    include '../includes/DatabaseConnection.php';
    include '../includes/DatabaseFunctions.php';

    $users = allUsers($pdo);
    $title = 'User list';

    ob_start();
    include '../templates/users.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}

include '../templates/adminlayout.html.php';
?>
