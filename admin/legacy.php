<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>2NE1 Admin | Legacy</title>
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
    mysqli_query($conn, "DELETE FROM $tbl_legacy WHERE legacy_id=$id");
    $_SESSION['status'] = "Legacy item deleted.";
    header("Location: legacy.php"); exit();
}

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($conn, trim($_POST['title']));
    $desc  = mysqli_real_escape_string($conn, trim($_POST['description']));
    $img   = mysqli_real_escape_string($conn, trim($_POST['image_path']));
    $sort  = (int)$_POST['sort_order'];
    mysqli_query($conn, "INSERT INTO $tbl_legacy (title, description, image_path, sort_order)
                         VALUES ('$title','$desc','$img',$sort)");
    $_SESSION['status'] = "Legacy item added.";
    header("Location: legacy.php"); exit();
}

if ($action === 'edit' && $id && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($conn, trim($_POST['title']));
    $desc  = mysqli_real_escape_string($conn, trim($_POST['description']));
    $img   = mysqli_real_escape_string($conn, trim($_POST['image_path']));
    $sort  = (int)$_POST['sort_order']; // Type Casting, to make sure na int 
    mysqli_query($conn, "UPDATE $tbl_legacy SET title='$title', description='$desc',
                         image_path='$img', sort_order=$sort WHERE legacy_id=$id");
    $_SESSION['status'] = "Legacy item updated.";
    header("Location: legacy.php"); exit();
}

$rows = mysqli_query($conn, "SELECT * FROM $tbl_legacy ORDER BY sort_order ASC");

$edit_row = null;
if ($action === 'edit' && $id) {
    $q = mysqli_query($conn, "SELECT * FROM $tbl_legacy WHERE legacy_id=$id");
    $edit_row = mysqli_fetch_assoc($q);
}
?>

<div class="admin-wrapper">
  <?php include("../includes/sidebar.php"); ?>
  <main class="main-content">

    <div class="topbar">
      <div class="page-title">LEG<span>ACY</span></div>
      <a href="?action=add" class="btn-pink"><i class="fa-solid fa-plus"></i> Add Item</a>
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
        <?php echo $action === 'add' ? 'Add Legacy Item' : 'Edit Legacy Item'; ?>
      </div>
      <form method="POST">
        <div class="row g-3">
          <div class="col-md-8">
            <label class="form-label-2ne1">Title *</label>
            <input type="text" class="form-control-2ne1" name="title" required
              value="<?php echo $edit_row ? htmlspecialchars($edit_row['title']) : ''; ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label-2ne1">Sort Order</label>
            <input type="number" class="form-control-2ne1" name="sort_order" min="0"
              value="<?php echo $edit_row ? $edit_row['sort_order'] : '0'; ?>">
          </div>
          <div class="col-md-12">
            <label class="form-label-2ne1">Image Path</label>
            <input type="text" class="form-control-2ne1" name="image_path"
              placeholder="assets/photo_assets/filename.jpg"
              value="<?php echo $edit_row ? htmlspecialchars($edit_row['image_path']) : ''; ?>">
          </div>
          <div class="col-12">
            <label class="form-label-2ne1">Description</label>
            <textarea class="form-control-2ne1" name="description"><?php echo $edit_row ? htmlspecialchars($edit_row['description']) : ''; ?></textarea>
          </div>
        </div>
        <div class="d-flex gap-2 mt-2">
          <button type="submit" class="btn-pink">
            <i class="fa-solid fa-floppy-disk"></i>
            <?php echo $action === 'add' ? 'Save Item' : 'Update Item'; ?>
          </button>
          <a href="legacy.php" class="btn-outline-pink">Cancel</a>
        </div>
      </form>
    </div>
    <?php endif; ?>

    <div class="data-card">
      <div class="data-card-header">
        <div class="data-card-title">All Legacy Items</div>
      </div>
      <table class="table-2ne1">
        <thead>
          <tr>
            <th>#</th>
            <th>Image</th>
            <th>Title</th>
            <th>Description</th>
            <th>Order</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php while ($r = mysqli_fetch_assoc($rows)): ?>
          <tr>
            <td><?php echo $r['legacy_id']; ?></td>
            <td>
              <?php if ($r['image_path']): ?>
                <img src="<?php echo htmlspecialchars('../' . $r['image_path']); ?>" class="thumb-img" alt="">
              <?php else: ?>
                <div class="thumb-placeholder"><i class="fa-solid fa-image"></i></div>
              <?php endif; ?>
            </td>
            <td style="color:var(--white);font-weight:600;">
              <?php echo htmlspecialchars($r['title']); ?>
            </td>
            <td style="max-width:300px;color:var(--muted);font-size:1.2rem;">
              <?php echo htmlspecialchars(substr($r['description'], 0, 80)) . (strlen($r['description']) > 80 ? '…' : ''); ?>
            </td>
            <td><?php echo $r['sort_order']; ?></td>
            <td>
              <div class="d-flex gap-1">
                <a href="?action=edit&id=<?php echo $r['legacy_id']; ?>" class="btn-icon" title="Edit">
                  <i class="fa-solid fa-pen"></i>
                </a>
                <a href="?action=delete&id=<?php echo $r['legacy_id']; ?>" class="btn-icon danger" title="Delete"
                   onclick="return confirm('Delete this legacy item?')">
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