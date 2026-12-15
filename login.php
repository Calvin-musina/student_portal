<?php
$title = 'Login';
require 'includes/config.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $reg = trim($_POST['reg_no'] ?? '');
    $pass = $_POST['password'] ?? '';
    $st = $conn->prepare("SELECT id, full_name, password, role FROM students WHERE reg_no=?");
    $st->bind_param('s', $reg);
    $st->execute();
    $u = $st->get_result()->fetch_assoc();

    if ($u && password_verify($pass, $u['password'])) {
        session_regenerate_id(true); // prevents session fixation
        $_SESSION['student_id'] = $u['id'];
        $_SESSION['name'] = $u['full_name'];
        $_SESSION['role'] = $u['role'];
        header('Location: dashboard.php'); exit;
    }
    $error = 'Invalid registration number or password.'; // same message for both = no user enumeration
}
require 'includes/header.php';
?>
<section class="card narrow">
  <h2>Student Login</h2>
  <?php if (isset($_GET['registered'])): ?><div class="alert success">Registration successful. Please log in.</div><?php endif; ?>
  <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <?= csrf_field() ?>
    <label>Registration No.<input name="reg_no" required></label>
    <label>Password<input type="password" name="password" required></label>
    <button class="btn" type="submit">Login</button>
  </form>
</section>
<?php require 'includes/footer.php'; ?>