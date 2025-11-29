<?php
require_once __DIR__ . '/../../includes/Auth.php';

logoutUser();
header('Location: ../../login/index.php?logged_out=1');
exit;
?>
