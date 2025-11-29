<?php
require __DIR__ . '/login/Check.php';

include __DIR__ . '/../includes/DatabaseConnection.php';
include __DIR__ . '/../includes/DatabaseFunctions.php';

if (isset($_POST['id'])) {
    deleteContact($pdo, (int)$_POST['id']);
}

header('Location: contacts.php');
exit;
