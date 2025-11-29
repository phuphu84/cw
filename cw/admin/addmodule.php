<?php
require __DIR__ . '/login/Check.php';

try {
    include '../includes/DatabaseConnection.php';
    include '../includes/DatabaseFunctions.php';

    $errors = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $moduleName = trim($_POST['module_name'] ?? '');

        if ($moduleName === '') {
            $errors[] = 'Module name is required.';
        }

        if (empty($errors)) {
            insertModule($pdo, $moduleName);
            header('Location: modules.php');
            exit;
        }
    }

    $title = 'Add module';
    ob_start();
    include '../templates/addmodule.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'Error adding module';
    $output = 'Database error: ' . $e->getMessage();
}

include '../templates/adminlayout.html.php';
?>
