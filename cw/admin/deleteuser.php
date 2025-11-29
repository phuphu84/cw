<?php
require __DIR__ . '/login/Check.php';

include __DIR__ . '/../includes/DatabaseConnection.php';
include __DIR__ . '/../includes/DatabaseFunctions.php';

if (isset($_POST['id'])) {
    deleteUser($pdo, (int)$_POST['id']);
}

header('Location: users.php');
exit;
?>
