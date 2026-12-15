<?php
$title = 'Register';
require 'includes/config.php';
$errors = [];
$old = ['reg_no'=>'','full_name'=>'','email'=>'','phone'=>'','programme_id'=>'','year_of_study'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($old as $k => $_) $old[$k] = trim($_POST[$k] ?? '');
    $pass = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    // Server-side validation (never trust the browser alone)
    if (!preg_match('/^[A-Za-z0-9\/-]{4,30}$/', $old['reg_no'])) $errors[] = 'Registration number must be 4-30 letters/numbers.';
    if (strlen($old['full_name']) < 3) $errors[] = 'Enter your full name.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (!preg_match('/^[0-9+]{10,15}$/', $old['phone'])) $errors[] = 'Enter a valid phone number.';
    if ($old['programme_id'] === '') $errors[] = 'Select a programme.';
    if (!in_array((int)$old['year_of_study'], [1,2,3,4], true)) $errors[] = 'Select a year of study.';
    if (strlen($pass) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($pass !== $confirm) $errors[] = 'Passwords do not match.';

    if (!$errors) {
        // Prepared statement -> prevents SQL injection
        $chk = $conn->prepare("SELECT id FROM students WHERE reg_no=? OR email=?");
        $chk->bind_param('ss', $old['reg_no'], $old['email']);
        $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            $errors[] = 'Registration number or email already exists.';
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT); // never store plain passwords
            $ins = $conn->prepare("INSERT INTO students (reg_no, full_name, email, phone, programme_id, year_of_study, password) VALUES (?,?,?,?,?,?,?)");
            $pid = (int)$old['programme_id']; $yr = (int)$old['year_of_study'];
            $ins->bind_param('ssssiis', $old['reg_no'], $old['full_name'], $old['email'], $old['phone'], $pid, $yr, $hash);
            $ins->execute();
            header('Location: login.php?registered=1'); exit;
        }
    }
}
$programmes = $conn->query("SELECT id, name FROM programmes ORDER BY name");
require 'includes/header.php';
?>
<section class="card narrow">
  <h2>Student Registration</h2>
  <?php foreach ($errors as $er): ?><div class="alert error"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post" autocomplete="off">
    <?= csrf_field() ?>
    <label>Registration No.<input name="reg_no" value="<?= e($old['reg_no']) ?>" required></label>
    <label>Full Name<input name="full_name" value="<?= e($old['full_name']) ?>" required></label>
    <label>Email<input type="email" name="email" value="<?= e($old['email']) ?>" required></label>
    <label>Phone<input name="phone" value="<?= e($old['phone']) ?>" required></label>
    <label>Programme
      <select name="programme_id" required>
        <option value="">-- Select --</option>
        <?php while ($p = $programmes->fetch_assoc()): ?>
          <option value="<?= $p['id'] ?>" <?= $old['programme_id'] == $p['id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option>
        <?php endwhile; ?>
      </select>
    </label>
    <label>Year of Study
      <select name="year_of_study" required>
        <option value="">-- Select --</option>
        <?php for ($y = 1; $y <= 4; $y++): ?><option value="<?= $y ?>" <?= $old['year_of_study'] == $y ? 'selected' : '' ?>>Year <?= $y ?></option><?php endfor; ?>
      </select>
    </label>
    <label>Password<input type="password" name="password" minlength="8" required></label>
    <label>Confirm Password<input type="password" name="confirm" minlength="8" required></label>
    <button class="btn" type="submit">Register</button>
  </form>
</section>
<?php require 'includes/footer.php'; ?>