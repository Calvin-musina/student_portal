<?php
$title = 'Edit Student';
require 'includes/config.php';
require_admin();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$st = $conn->prepare("SELECT id, reg_no, full_name, email, phone, programme_id, year_of_study FROM students WHERE id=? AND role='student'");
$st->bind_param('i', $id);
$st->execute();
$s = $st->get_result()->fetch_assoc();
if (!$s) { die('Student not found.'); }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $pid = (int)($_POST['programme_id'] ?? 0);
    $yr = (int)($_POST['year_of_study'] ?? 0);

    if (strlen($name) < 3) $errors[] = 'Enter the full name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email.';
    if (!preg_match('/^[0-9+]{10,15}$/', $phone)) $errors[] = 'Enter a valid phone number.';
    if ($yr < 1 || $yr > 4) $errors[] = 'Year must be 1-4.';

    if (!$errors) {
        $u = $conn->prepare("UPDATE students SET full_name=?, email=?, phone=?, programme_id=?, year_of_study=? WHERE id=?");
        $u->bind_param('sssiii', $name, $email, $phone, $pid, $yr, $id);
        try { $u->execute(); header('Location: students.php?updated=1'); exit; }
        catch (mysqli_sql_exception $ex) { $errors[] = 'That email is already used by another student.'; }
    }
    $s = array_merge($s, ['full_name'=>$name,'email'=>$email,'phone'=>$phone,'programme_id'=>$pid,'year_of_study'=>$yr]);
}
$programmes = $conn->query("SELECT id, name FROM programmes ORDER BY name");
require 'includes/header.php';
?>
<section class="card narrow">
  <h2>Edit: <?= e($s['reg_no']) ?></h2>
  <?php foreach ($errors as $er): ?><div class="alert error"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
    <label>Full Name<input name="full_name" value="<?= e($s['full_name']) ?>" required></label>
    <label>Email<input type="email" name="email" value="<?= e($s['email']) ?>" required></label>
    <label>Phone<input name="phone" value="<?= e($s['phone']) ?>" required></label>
    <label>Programme
      <select name="programme_id">
        <?php while ($p = $programmes->fetch_assoc()): ?>
          <option value="<?= $p['id'] ?>" <?= $s['programme_id'] == $p['id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option>
        <?php endwhile; ?>
      </select>
    </label>
    <label>Year of Study
      <select name="year_of_study">
        <?php for ($y = 1; $y <= 4; $y++): ?><option value="<?= $y ?>" <?= $s['year_of_study'] == $y ? 'selected' : '' ?>>Year <?= $y ?></option><?php endfor; ?>
      </select>
    </label>
    <button class="btn" type="submit">Save Changes</button>
    <a class="btn btn-light" href="students.php">Cancel</a>
  </form>
</section>
<?php require 'includes/footer.php'; ?>