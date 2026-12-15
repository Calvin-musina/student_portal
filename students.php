<?php
$title = 'Student Records';
require 'includes/config.php';
require_admin();

// DELETE (POST + CSRF, never via a plain link)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    csrf_check();
    $id = (int)$_POST['delete_id'];
    if ($id !== (int)$_SESSION['student_id']) { // admin cannot delete themselves
        $d = $conn->prepare("DELETE FROM students WHERE id=? AND role='student'");
        $d->bind_param('i', $id);
        $d->execute();
    }
    header('Location: students.php?deleted=1'); exit;
}

// SEARCH
$q = trim($_GET['q'] ?? '');
$like = "%$q%";
$st = $conn->prepare("SELECT s.id, s.reg_no, s.full_name, s.email, s.phone, s.year_of_study, p.name AS programme
                      FROM students s JOIN programmes p ON p.id=s.programme_id
                      WHERE s.role='student' AND (s.reg_no LIKE ? OR s.full_name LIKE ? OR s.email LIKE ? OR p.name LIKE ?)
                      ORDER BY s.full_name");
$st->bind_param('ssss', $like, $like, $like, $like);
$st->execute();
$rows = $st->get_result();
require 'includes/header.php';
?>
<h1>Student Records</h1>
<?php if (isset($_GET['deleted'])): ?><div class="alert success">Record deleted.</div><?php endif; ?>
<?php if (isset($_GET['updated'])): ?><div class="alert success">Record updated.</div><?php endif; ?>

<form method="get" class="search">
  <input name="q" placeholder="Search by name, reg no, email or programme" value="<?= e($q) ?>">
  <button class="btn" type="submit">Search</button>
  <?php if ($q): ?><a class="btn btn-light" href="students.php">Clear</a><?php endif; ?>
</form>

<div class="table-wrap">
  <table>
    <thead><tr><th>Reg No.</th><th>Name</th><th>Email</th><th>Phone</th><th>Programme</th><th>Year</th><th>Actions</th></tr></thead>
    <tbody>
    <?php if ($rows->num_rows === 0): ?>
      <tr><td colspan="7">No records found.</td></tr>
    <?php endif; ?>
    <?php while ($r = $rows->fetch_assoc()): ?>
      <tr>
        <td><?= e($r['reg_no']) ?></td><td><?= e($r['full_name']) ?></td><td><?= e($r['email']) ?></td>
        <td><?= e($r['phone']) ?></td><td><?= e($r['programme']) ?></td><td><?= (int)$r['year_of_study'] ?></td>
        <td class="actions">
          <a class="btn btn-sm" href="edit.php?id=<?= (int)$r['id'] ?>">Edit</a>
          <form method="post" onsubmit="return confirm('Delete this student record?');">
            <?= csrf_field() ?>
            <input type="hidden" name="delete_id" value="<?= (int)$r['id'] ?>">
            <button class="btn btn-sm btn-danger" type="submit">Delete</button>
          </form>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php require 'includes/footer.php'; ?>
