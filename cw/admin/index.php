<?php
require __DIR__ . '/login/Check.php';

$title = 'Internet Question Database';
ob_start();
include __DIR__ . '../../templates/admin_home.html.php';
$output = ob_get_clean();
include __DIR__ . '../../templates/adminlayout.html.php';
?>
