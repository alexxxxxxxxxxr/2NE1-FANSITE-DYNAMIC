<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>2NE1 Admin | Member Socials</title>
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

if ($action === 'delete' && $id) {
    mysqli_query($conn, "DELETE FROM $tbl_member_socials WHERE social_id=$id");
    $_SESSION['status'] = "Social deleted.";
    header("Location: member_socials.php"); exit();
}

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $mid      = (int)$_POST['member_id'];
    $platform = mysqli_real_escape_string($conn, trim($_POST['platform']));
    $handle   = mysqli_real_escape_string($conn, trim($_POST['handle']));
    $sort     = (int)$_POST['sort_order'];
    mysqli_query($conn, "INSERT INTO $tbl_member_socials (member_id, platform, handle, sort_order)
                         VALUES ($mid, '$platform', '$handle', $sort)");
    $_SESSION['status'] = "Social added.";
    header("Location: member_socials.php"); exit();
}

if ($action === 'edit' && $id && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $mid      = (int)$_POST['member_id'];
    $platform = mysqli_real_escape_string($conn, trim($_POST['platform']));
    $handle   = mysqli_real_escape_string($conn, trim($_POST['handle']));
    $sort     = (int)$_POST['sort_order'];
    mysqli_query($conn, "UPDATE $tbl_member_socials SET member_id=$mid, platform='$platform',
                         handle='$handle', sort_order=$sort WHERE social_id=$id");
    $_SESSION['status'] = "Social updated.";
    header("Location: member_socials.php"); exit();
}
// Multi-level sorting (para same ang order sa lahat)
$rows = mysqli_query($conn, "SELECT ms.*, m.stage_name FROM $tbl_member_socials ms
    JOIN $tbl_members m ON ms.member_id = m.member_id
    ORDER BY m.member_id, ms.sort_order");

$edit_row = null;
if ($action === 'edit' && $id) {
    $q = mysqli_query($conn, "SELECT * FROM $tbl_member_socials WHERE social_id=$id");
    $edit_row = mysqli_fetch_assoc($q);
}
?>

<div class="admin-wrapper">
  <?php include("../includes/sidebar.php"); ?>
  <main class="main-content">

    <div class="topbar">
      <div class="page-title">MEMBER <span>SOCIALS</span></div>
      <a href="?action=add" class="btn-pink"><i class="fa-solid fa-plus"></i> Add Social</a>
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
        <?php echo $action === 'add' ? 'Add Social' : 'Edit Social'; ?>
      </div>
      <form method="POST">
        <div class="row g-3">
          <div class="col-md-3">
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
          <div class="col-md-3">
            <label class="form-label-2ne1">Platform *</label>
            <input type="text" class="form-control-2ne1" name="platform" required
              placeholder="e.g. Instagram, X, YouTube"
              value="<?php echo $edit_row ? htmlspecialchars($edit_row['platform']) : ''; ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label-2ne1">Handle *</label>
            <input type="text" class="form-control-2ne1" name="handle" required
              placeholder="e.g. @daraxxi"
              value="<?php echo $edit_row ? htmlspecialchars($edit_row['handle']) : ''; ?>">
          </div>
          <div class="col-md-2">
            <label class="form-label-2ne1">Sort Order</label>
            <input type="number" class="form-control-2ne1" name="sort_order" min="0"
              value="<?php echo $edit_row ? $edit_row['sort_order'] : '0'; ?>">
          </div>
        </div>
        <div class="d-flex gap-2 mt-2">
          <button type="submit" class="btn-pink">
            <i class="fa-solid fa-floppy-disk"></i>
            <?php echo $action === 'add' ? 'Save Social' : 'Update Social'; ?>
          </button>
          <a href="member_socials.php" class="btn-outline-pink">Cancel</a>
        </div>
      </form>
    </div>
    <?php endif; ?>

    <div class="data-card">
      <div class="data-card-header">
        <div class="data-card-title">All Member Socials</div>
      </div>
      <table class="table-2ne1">
        <thead>
          <tr>
            <th>#</th>
            <th>Member</th>
            <th>Platform</th>
            <th>Handle</th>
            <th>Order</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php while ($r = mysqli_fetch_assoc($rows)): ?>
          <tr>
            <td><?php echo $r['social_id']; ?></td>
            <td><span class="badge-pink"><?php echo htmlspecialchars($r['stage_name']); ?></span></td>
            <td style="color:var(--white);"><?php echo htmlspecialchars($r['platform']); ?></td>
            <td style="color:var(--muted);"><?php echo htmlspecialchars($r['handle']); ?></td>
            <td><?php echo $r['sort_order']; ?></td>
            <td>
              <div class="d-flex gap-1">
                <a href="?action=edit&id=<?php echo $r['social_id']; ?>" class="btn-icon">
                  <i class="fa-solid fa-pen"></i>
                </a>
                <a href="?action=delete&id=<?php echo $r['social_id']; ?>" class="btn-icon danger"
                   onclick="return confirm('Delete this social?')">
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