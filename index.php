<?php
$title = 'Home';
require 'includes/header.php';
$programmes = $conn->query("SELECT name, duration FROM programmes ORDER BY name");
?>
<section class="hero">
  <h1>Welcome to the Department of Computing</h1>
  <p>We prepare students for careers in software development, networking, data and business technology.
     Use this portal to register, view your academic details and keep your records up to date.</p>
  <a class="btn" href="register.php">Register Now</a>
  <a class="btn btn-light" href="login.php">Student Login</a>
</section>

<section class="card">
  <h2>Academic Programmes</h2>
  <div class="table-wrap">
    <table>
      <thead><tr><th>#</th><th>Programme</th><th>Duration</th></tr></thead>
      <tbody>
      <?php $i = 1; while ($p = $programmes->fetch_assoc()): ?>
        <tr><td><?= $i++ ?></td><td><?= e($p['name']) ?></td><td><?= e($p['duration']) ?></td></tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require 'includes/footer.php'; ?>