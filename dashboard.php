<?php
$title = 'Dashboard';
require 'includes/config.php';
require_login();

$st = $conn->prepare("SELECT s.*, p.name AS programme FROM students s JOIN programmes p ON p.id=s.programme_id WHERE s.id=?");
$st->bind_param('i', $_SESSION['student_id']);
$st->execute();
$me = $st->get_result()->fetch_assoc();

$total = ($_SESSION['role'] === 'admin') ? $conn->query("SELECT COUNT(*) c FROM students WHERE role='student'")->fetch_assoc()['c'] : null;
require 'includes/header.php';
?>
<h1>Hello, <?= e($me['full_name']) ?></h1>
<?php if ($total !== null): ?>
  <div class="stat"><strong><?= (int)$total ?></strong> registered students &middot; <a href="students.php">Manage records</a></div>
<?php endif; ?>
<section class="card">
  <h2>My Details</h2>
  <div class="table-wrap">
    <table>
      <tr><th>Registration No.</th><td><?= e($me['reg_no']) ?></td></tr>
      <tr><th>Full Name</th><td><?= e($me['full_name']) ?></td></tr>
      <tr><th>Email</th><td><?= e($me['email']) ?></td></tr>
      <tr><th>Phone</th><td><?= e($me['phone']) ?></td></tr>
      <tr><th>Programme</th><td><?= e($me['programme']) ?></td></tr>
      <tr><th>Year of Study</th><td>Year <?= (int)$me['year_of_study'] ?></td></tr>
      <tr><th>Registered On</th><td><?= e($me['created_at']) ?></td></tr>
    </table>
  </div>
</section>
<?php require 'includes/footer.php'; ?>