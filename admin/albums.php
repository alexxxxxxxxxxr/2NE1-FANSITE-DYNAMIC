<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>2NE1 Admin | Albums</title>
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
//DELETE
if ($action === 'delete' && $id) {
    mysqli_query($conn, "DELETE FROM $tbl_albums WHERE album_id=$id");
    $_SESSION['status'] = "Album deleted.";
    header("Location: albums.php"); exit();
}
//ADD 
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $t  = mysqli_real_escape_string($conn, trim($_POST['title']));
    $at = mysqli_real_escape_string($conn, trim($_POST['album_type']));
    $rd = mysqli_real_escape_string($conn, trim($_POST['release_date']));
    $ci = mysqli_real_escape_string($conn, trim($_POST['cover_image']));
    $d  = mysqli_real_escape_string($conn, trim($_POST['description']));
    $yt = mysqli_real_escape_string($conn, trim($_POST['youtube_url']));
    mysqli_query($conn, "INSERT INTO $tbl_albums (title,album_type,release_date,cover_image,description,youtube_url)
                         VALUES ('$t','$at','$rd','$ci','$d','$yt')");
    $_SESSION['status'] = "Album added.";
    header("Location: albums.php"); exit();
}
//EDIT
if ($action === 'edit' && $id && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $t  = mysqli_real_escape_string($conn, trim($_POST['title']));
    $at = mysqli_real_escape_string($conn, trim($_POST['album_type']));
    $rd = mysqli_real_escape_string($conn, trim($_POST['release_date']));
    $ci = mysqli_real_escape_string($conn, trim($_POST['cover_image']));
    $d  = mysqli_real_escape_string($conn, trim($_POST['description']));
    $yt = mysqli_real_escape_string($conn, trim($_POST['youtube_url']));
    mysqli_query($conn, "UPDATE $tbl_albums SET title='$t',album_type='$at',release_date='$rd',
                         cover_image='$ci',description='$d',youtube_url='$yt' WHERE album_id=$id");
    $_SESSION['status'] = "Album updated.";
    header("Location: albums.php"); exit();
}
//SELECT + SEARCH
$search = '';
$where  = '';
if (!empty($_GET['q'])) {
    $search = mysqli_real_escape_string($conn, trim($_GET['q']));
    $where  = "WHERE title LIKE '%$search%' OR album_type LIKE '%$search%'";
}
$rows = mysqli_query($conn, "SELECT * FROM $tbl_albums $where ORDER BY release_date DESC");

$edit_row = null;
if ($action === 'edit' && $id) {
    $q = mysqli_query($conn, "SELECT * FROM $tbl_albums WHERE album_id=$id");
    $edit_row = mysqli_fetch_assoc($q);
}
// Kinds to ng Albums, ito yung nsa dropdown
$types = [
    'EP',
    'Studio Album',
    'Digital Single',
    'Debut Single',
    'Promotional Single',
    'Live Album',
    'Compilation',
    'Compilation / Japanese Album'
];

?>
<div class="admin-wrapper">
  <?php include("../includes/sidebar.php"); ?> 
  <main class="main-content">
    <div class="topbar">
      <div class="page-title">AL<span>BUMS</span></div>
      <a href="?action=add" class="btn-pink"><i class="fa-solid fa-plus"></i> Add Album</a>
    </div>

    <?php if (isset($_SESSION['status'])): ?>
      <div class="alert-2ne1 success"><i class="fa-solid fa-circle-check"></i> <?php echo $_SESSION['status']; unset($_SESSION['status']); ?></div>
    <?php endif; ?>

    <?php if ($action === 'add' || ($action === 'edit' && $edit_row)): ?>
    <div class="form-card mb-4">
      <div class="data-card-title mb-3"><?php echo $action === 'add' ? 'Add New Album' : 'Edit Album'; ?></div>
      <form method="POST">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label-2ne1">Title *</label>
            <input type="text" class="form-control-2ne1" name="title" required
              value="<?php echo $edit_row ? htmlspecialchars($edit_row['title']) : ''; ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label-2ne1">Type</label>
            <select class="form-control-2ne1" name="album_type">
              <?php foreach ($types as $t): ?>
                <option value="<?php echo $t; ?>" <?php echo ($edit_row && $edit_row['album_type']==$t)?'selected':''; ?>><?php echo $t; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label-2ne1">Release Date</label>
            <input type="date" class="form-control-2ne1" name="release_date"
              value="<?php echo $edit_row ? $edit_row['release_date'] : ''; ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label-2ne1">Cover Image URL</label>
            <input type="text" class="form-control-2ne1" name="cover_image" placeholder="assets/photo_assets/filename.jpg"
              value="<?php echo $edit_row ? htmlspecialchars($edit_row['cover_image']) : ''; ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label-2ne1">YouTube URL (MV/Teaser)</label>
            <input type="text" class="form-control-2ne1" name="youtube_url" placeholder="https://youtube.com/..."
              value="<?php echo $edit_row ? htmlspecialchars($edit_row['youtube_url']) : ''; ?>">
          </div>
          <div class="col-12">
            <label class="form-label-2ne1">Description</label>
            <textarea class="form-control-2ne1" name="description"><?php echo $edit_row ? htmlspecialchars($edit_row['description']) : ''; ?></textarea>
          </div>
        </div>
        <div class="d-flex gap-2 mt-2">
          <button type="submit" class="btn-pink"><i class="fa-solid fa-floppy-disk"></i> <?php echo $action==='add'?'Save Album':'Update Album'; ?></button>
          <a href="albums.php" class="btn-outline-pink">Cancel</a>
        </div>
      </form>
    </div>
    <?php endif; ?>

    <div class="data-card">
      <div class="data-card-header">
        <div class="data-card-title">All Albums</div>
        <form method="GET" class="search-wrap">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" class="search-input" name="q" placeholder="Search albums..." value="<?php echo htmlspecialchars($search); ?>">
        </form>
      </div>
      <table class="table-2ne1">
        <thead><tr><th>#</th><th>Cover</th><th>Title</th><th>Type</th><th>Released</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($r = mysqli_fetch_assoc($rows)): ?>
          <tr>
            <td><?php echo $r['album_id']; ?></td>
            <td>
              <?php if ($r['cover_image']): ?>
                <img src="<?php echo htmlspecialchars('../' . $r['cover_image']); ?>" class="thumb-img" alt="">
              <?php else: ?>
                <div class="thumb-placeholder"><i class="fa-solid fa-record-vinyl"></i></div>
              <?php endif; ?>
            </td>
            <td style="color:var(--white);font-weight:600;"><?php echo htmlspecialchars($r['title']); ?></td>
            <td><span class="badge-pink"><?php echo htmlspecialchars($r['album_type']); ?></span></td>
            <td><?php echo $r['release_date'] ? date('Y', strtotime($r['release_date'])) : '—'; ?></td>
            <td>
              <div class="d-flex gap-1">
                <a href="songs.php?album_id=<?php echo $r['album_id']; ?>" class="btn-icon" title="Songs"><i class="fa-solid fa-music"></i></a>
                <a href="?action=edit&id=<?php echo $r['album_id']; ?>" class="btn-icon" title="Edit"><i class="fa-solid fa-pen"></i></a>
                <a href="?action=delete&id=<?php echo $r['album_id']; ?>" class="btn-icon danger" title="Delete"
                   onclick="return confirm('Delete this album and all its songs?')"><i class="fa-solid fa-trash"></i></a>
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
