<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Student Portal') ?> | Department Portal</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container nav-wrap">
    <a class="brand" href="index.php">Department of Computing</a>
    <input type="checkbox" id="menu-toggle" class="menu-toggle">
    <label for="menu-toggle" class="menu-btn">&#9776;</label>
    <nav class="nav">
      <a href="index.php">Home</a>
      <?php if (!empty($_SESSION['student_id'])): ?>
        <a href="dashboard.php">Dashboard</a>
        <?php if ($_SESSION['role'] === 'admin'): ?><a href="students.php">Student Records</a><?php endif; ?>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="register.php">Register</a>
        <a href="login.php">Login</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container">