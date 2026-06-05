<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>2NE1 Admin | Member Trivia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400..900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@100..900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="../assets/style.css">
  <link rel="stylesheet" href="../assets/admin.css">
</head>
<body>
<?php
include("../includes/session.php");
include("../includes/conn.php");

$action = $_GET['action'] ?? 'list';
$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// DELETE
if ($action === 'delete' && $id) {
    mysqli_query($conn, "DELETE FROM $tbl_member_trivia WHERE trivia_id=$id");
    $_SESSION['status'] = "Trivia deleted.";
    header("Location: member_trivia.php"); exit();
}

// ADD
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $mid  = (int)$_POST['member_id'];
    $fact = mysqli_real_escape_string($conn, trim($_POST['fact']));
    $sort = (int)$_POST['sort_order'];
    mysqli_query($conn, "INSERT INTO $tbl_member_trivia (member_id, fact, sort_order)
                         VALUES ($mid, '$fact', $sort)");
    $_SESSION['status'] = "Trivia added.";
    header("Location: member_trivia.php"); exit();
}

// EDIT
if ($action === 'edit' && $id && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $mid  = (int)$_POST['member_id'];
    $fact = mysqli_real_escape_string($conn, trim($_POST['fact']));
    $sort = (int)$_POST['sort_order'];
    mysqli_query($conn, "UPDATE $tbl_member_trivia SET member_id=$mid, fact='$fact',
                         sort_order=$sort WHERE trivia_id=$id");
    $_SESSION['status'] = "Trivia updated.";
    header("Location: member_trivia.php"); exit();
}

$rows = mysqli_query($conn, "SELECT mt.*, m.stage_name FROM $tbl_member_trivia mt
                              JOIN $tbl_members m ON mt.member_id = m.member_id
                              ORDER BY m.member_id, mt.sort_order");

$edit_row = null;
if ($action === 'edit' && $id) {
    $q = mysqli_query($conn, "SELECT * FROM $tbl_member_trivia WHERE trivia_id=$id");
    $edit_row = mysqli_fetch_assoc($q);
}
?>

<div class="admin-wrapper">
  <?php include("../includes/sidebar.php"); ?>
  <main class="main-content">

    <div class="topbar">
      <div class="page-title">MEMBER <span>TRIVIA</span></div>
      <a href="?action=add" class="btn-pink"><i class="fa-solid fa-plus"></i> Add Trivia</a>
    </div>

    <?php if (isset($_SESSION['status'])): ?>
      <div class="alert-2ne1 success">
        <i class="fa-solid fa-circle-check"></i>
        <?php echo htmlspecialchars($_SESSION['status']); unset($_SESSION['status']); ?>
      </div>
    <?php endif; ?>

    <?php if ($action === 'add' || ($action === 'edit' && $edit_row)): ?>
    <div class="form-card mb-4">
      <div class="data-card-title mb-3">
        <?php echo $action === 'add' ? 'Add Trivia' : 'Edit Trivia'; ?>
      </div>
      <form method="POST">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label-2ne1">Member *</label>
            <select class="form-control-2ne1" name="member_id" required>
              <?php
              $all_members = mysqli_query($conn, "SELECT member_id, stage_name FROM $tbl_members ORDER BY member_id");
              while ($m = mysqli_fetch_assoc($all_members)):
                $sel = ($edit_row && $edit_row['member_id'] == $m['member_id']) ? 'selected' : '';
              ?>
                <option value="<?php echo $m['member_id']; ?>" <?php echo $sel; ?>>
                  <?php echo htmlspecialchars($m['stage_name']); ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label-2ne1">Sort Order</label>
            <input type="number" class="form-control-2ne1" name="sort_order" min="0"
              value="<?php echo $edit_row ? $edit_row['sort_order'] : '0'; ?>">
          </div>
          <div class="col-12">
            <label class="form-label-2ne1">Trivia Fact *</label>
            <textarea class="form-control-2ne1" name="fact" required
              placeholder="e.g. Moved to the Philippines at age 10..."><?php echo $edit_row ? htmlspecialchars($edit_row['fact']) : ''; ?></textarea>
          </div>
        </div>
        <div class="d-flex gap-2 mt-2">
          <button type="submit" class="btn-pink">
            <i class="fa-solid fa-floppy-disk"></i>
            <?php echo $action === 'add' ? 'Save Trivia' : 'Update Trivia'; ?>
          </button>
          <a href="member_trivia.php" class="btn-outline-pink">Cancel</a>
        </div>
      </form>
    </div>
    <?php endif; ?>

    <div class="data-card">
      <div class="data-card-header">
        <div class="data-card-title">All Member Trivia</div>
      </div>
      <table class="table-2ne1">
        <thead>
          <tr>
            <th>#</th>
            <th>Member</th>
            <th>Fact</th>
            <th>Order</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php while ($r = mysqli_fetch_assoc($rows)): ?>
          <tr>
            <td><?php echo $r['trivia_id']; ?></td>
            <td><span class="badge-pink"><?php echo htmlspecialchars($r['stage_name']); ?></span></td>
            <td style="color:var(--muted);font-size:1.2rem;max-width:500px;">
              <?php echo htmlspecialchars(substr($r['fact'], 0, 120)) . (strlen($r['fact']) > 120 ? '…' : ''); ?>
            </td>
            <td><?php echo $r['sort_order']; ?></td>
            <td>
              <div class="d-flex gap-1">
                <a href="?action=edit&id=<?php echo $r['trivia_id']; ?>" class="btn-icon">
                  <i class="fa-solid fa-pen"></i>
                </a>
                <a href="?action=delete&id=<?php echo $r['trivia_id']; ?>" class="btn-icon danger"
                   onclick="return confirm('Delete this trivia fact?')">
                  <i class="fa-solid fa-trash"></i>
                </a>
              </div>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>

  </main>
</div>
<script src="../assets/script.js"></script>
</body>
</html>