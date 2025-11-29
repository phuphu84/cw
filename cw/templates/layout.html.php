<?php $currentUser = $currentUser ?? currentUser(); ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= $title ?></title>
  <link rel="stylesheet" href="questions.css">
</head>
<body>
<header>
  <h1>Internet Question Database </h1>
</header>

<nav>
  <ul>
    <li><a href="index.php">Home</a></li>
    <li><a href="questions.php">Questions List</a></li>
    <?php if ($currentUser !== null): ?>
      <li><a href="addquestion.php">Add a new question</a></li>
    <?php endif; ?>
    <li><a href="contact.php">Contact</a></li>
    <?php if ($currentUser !== null && ($currentUser['role'] ?? '') === 'admin'): ?>
      <li><a href="admin/index.php">Admin Area</a></li>
    <?php endif; ?>
    <?php if ($currentUser !== null): ?>
      <li><a href="login/Logout.php">Logout (<?= htmlspecialchars($currentUser['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>)</a></li>
    <?php else: ?>
      <li><a href="login/index.php">Login</a></li>
      <li><a href="login/signup.php">Sign up</a></li>
    <?php endif; ?>
  </ul>
</nav>

<main>
  <?= $output ?>
</main>
</body>
</html>
