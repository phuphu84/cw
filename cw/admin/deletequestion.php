<?php
require __DIR__ . '/login/Check.php';

include __DIR__ . '/../includes/DatabaseConnection.php';

$sql = 'DELETE FROM question WHERE id = :id';
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $_POST['id']);
$stmt->execute();

header('location: questions.php');
?>
