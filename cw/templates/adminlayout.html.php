<?php $currentUser = $currentUser ?? currentUser(); ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= $title ?></title>
  <link rel="stylesheet" href="../questions.css">
</head>
<body>
<header id ="admin">
  <h1>Internet Question Database Admin Area 
    Manage questions, modules and users
  </h1>
</header>

<nav>
  <ul>
    <li><a href="questions.php">Questions List</a></li>
    <li><a href="addquestion.php">Add a new question</a></li>
    <li><a href="users.php">Users</a></li>
    <li><a href="modules.php">Modules</a></li>
    <li><a href="contacts.php">Contacts</a></li>
    <li><a href="../questions.php">Public Site</a></li>
    <li><a href="../login/Logout.php">Logout (<?= htmlspecialchars($currentUser['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>)</a></li>
  </ul>
</nav>

<main>
  <?= $output ?>
</main>
</body>
</html>
