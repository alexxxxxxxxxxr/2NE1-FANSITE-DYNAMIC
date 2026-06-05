<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>2NE1 Admin | Members</title>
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

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$id     = isset($_GET['id'])     ? (int)$_GET['id'] : 0;
$error  = '';

if ($action === 'delete' && $id) {
    mysqli_query($conn, "DELETE FROM $tbl_members WHERE member_id=$id");
    $_SESSION['status'] = "Member deleted.";
    header("Location: members.php"); exit();
}

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $sn  = mysqli_real_escape_string($conn, trim($_POST['stage_name']));
    $fn  = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $bd  = mysqli_real_escape_string($conn, trim($_POST['birthdate']));
    $pos = mysqli_real_escape_string($conn, trim($_POST['position']));
    $bio = mysqli_real_escape_string($conn, trim($_POST['bio']));
    $img = mysqli_real_escape_string($conn, trim($_POST['profile_image']));

    mysqli_query($conn, "INSERT INTO $tbl_members (stage_name,full_name,birthdate,position,bio,profile_image)
                         VALUES ('$sn','$fn','$bd','$pos','$bio','$img')");
    $_SESSION['status'] = "Member added.";
    header("Location: members.php"); exit();
}

if ($action === 'edit' && $id && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $sn  = mysqli_real_escape_string($conn, trim($_POST['stage_name']));
    $fn  = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $bd  = mysqli_real_escape_string($conn, trim($_POST['birthdate']));
    $pos = mysqli_real_escape_string($conn, trim($_POST['position']));
    $bio = mysqli_real_escape_string($conn, trim($_POST['bio']));
    $img = mysqli_real_escape_string($conn, trim($_POST['profile_image']));

    mysqli_query($conn, "UPDATE $tbl_members SET stage_name='$sn',full_name='$fn',birthdate='$bd',
                         position='$pos',bio='$bio',profile_image='$img' WHERE member_id=$id");
    $_SESSION['status'] = "Member updated.";
    header("Location: members.php"); exit();
}

$search = '';
$where  = '';
if (isset($_GET['q']) && trim($_GET['q']) !== '') {
    $search = mysqli_real_escape_string($conn, trim($_GET['q']));
    $where  = "WHERE stage_name LIKE '%$search%' OR full_name LIKE '%$search%' OR position LIKE '%$search%'";
}
$rows = mysqli_query($conn, "SELECT * FROM $tbl_members $where ORDER BY member_id");

$edit_row = null;
if ($action === 'edit' && $id) {
    $q = mysqli_query($conn, "SELECT * FROM $tbl_members WHERE member_id=$id");
    $edit_row = mysqli_fetch_assoc($q);
}
?>

<div class="admin-wrapper">
  <?php include("../includes/sidebar.php"); ?>  
  <main class="main-content">

    <div class="topbar">
      <div class="page-title">MEM<span>BERS</span></div>
      <a href="?action=add" class="btn-pink"><i class="fa-solid fa-plus"></i> Add Member</a>
    </div>

    <?php if (isset($_SESSION['status'])): ?>
      <div class="alert-2ne1 success"><i class="fa-solid fa-circle-check"></i> <?php echo $_SESSION['status']; unset($_SESSION['status']); ?></div>
    <?php endif; ?>

    <?php if ($action === 'add' || ($action === 'edit' && $edit_row)): ?>
    <div class="form-card mb-4">
      <div class="data-card-title mb-3"><?php echo $action === 'add' ? 'Add New Member' : 'Edit Member'; ?></div>
      <form method="POST" action="">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label-2ne1">Stage Name *</label>
            <input type="text" class="form-control-2ne1" name="stage_name" required
              value="<?php echo $edit_row ? htmlspecialchars($edit_row['stage_name']) : ''; ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label-2ne1">Full Name *</label>
            <input type="text" class="form-control-2ne1" name="full_name" required
              value="<?php echo $edit_row ? htmlspecialchars($edit_row['full_name']) : ''; ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label-2ne1">Birthdate</label>
            <input type="date" class="form-control-2ne1" name="birthdate"
              value="<?php echo $edit_row ? $edit_row['birthdate'] : ''; ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label-2ne1">Position</label>
            <input type="text" class="form-control-2ne1" name="position" placeholder="e.g. Main Vocalist"
              value="<?php echo $edit_row ? htmlspecialchars($edit_row['position']) : ''; ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label-2ne1">Profile Image URL</label>
            <input type="text" class="form-control-2ne1" name="profile_image" placeholder="assets/photo_assets/filename.jpg"
              value="<?php echo $edit_row ? htmlspecialchars($edit_row['profile_image']) : ''; ?>">
          </div>
          <div class="col-12">
            <label class="form-label-2ne1">Bio</label>
            <textarea class="form-control-2ne1" name="bio"><?php echo $edit_row ? htmlspecialchars($edit_row['bio']) : ''; ?></textarea>
          </div>
        </div>
        <div class="d-flex gap-2 mt-2">
          <button type="submit" class="btn-pink"><i class="fa-solid fa-floppy-disk"></i> <?php echo $action === 'add' ? 'Save Member' : 'Update Member'; ?></button>
          <a href="members.php" class="btn-outline-pink">Cancel</a>
        </div>
      </form>
    </div>
    <?php endif; ?>

    <div class="data-card">
      <div class="data-card-header">
        <div class="data-card-title">All Members</div>
        <form method="GET" class="search-wrap">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" class="search-input" name="q" placeholder="Search members..." value="<?php echo htmlspecialchars($search); ?>">
        </form>
      </div>
      <table class="table-2ne1">
        <thead>
          <tr><th>#</th><th>Photo</th><th>Stage Name</th><th>Full Name</th><th>Position</th><th>Birthdate</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php while ($r = mysqli_fetch_assoc($rows)): ?>
          <tr>
            <td><?php echo $r['member_id']; ?></td>
            <td>
              <?php if (!empty($r['profile_image'])): ?>
                <img src="<?php echo htmlspecialchars('../' . $r['profile_image']); ?>" class="thumb-img" alt="">
              <?php else: ?>
                <div class="thumb-placeholder"><i class="fa-solid fa-user"></i></div>
              <?php endif; ?>
            </td>
            <td style="color:var(--white);font-weight:600;"><?php echo htmlspecialchars($r['stage_name']); ?></td>
            <td><?php echo htmlspecialchars($r['full_name']); ?></td>
            <td><span class="badge-pink"><?php echo htmlspecialchars($r['position']); ?></span></td>
            <td><?php echo $r['birthdate'] ? date('M d, Y', strtotime($r['birthdate'])) : '—'; ?></td>
            <td>
              <div class="d-flex gap-1">
                <a href="?action=edit&id=<?php echo $r['member_id']; ?>" class="btn-icon" title="Edit"><i class="fa-solid fa-pen"></i></a>
                <a href="?action=delete&id=<?php echo $r['member_id']; ?>" class="btn-icon danger" title="Delete"
                   onclick="return confirm('Delete <?php echo htmlspecialchars($r['stage_name']); ?>?')"><i class="fa-solid fa-trash"></i></a>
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
