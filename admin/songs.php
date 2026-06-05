<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>2NE1 Admin | Songs</title>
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

$action   = $_GET['action']   ?? 'list';
$id       = isset($_GET['id'])       ? (int)$_GET['id']       : 0;
$album_id = isset($_GET['album_id']) ? (int)$_GET['album_id'] : 0;

if ($action === 'delete' && $id) {
    mysqli_query($conn, "DELETE FROM $tbl_songs WHERE song_id=$id");
    $_SESSION['status'] = "Song deleted.";
    header("Location: songs.php" . ($album_id ? "?album_id=$album_id" : "")); exit();
}
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $aid = (int)$_POST['album_id'];
    $t   = mysqli_real_escape_string($conn, trim($_POST['title']));
    $tn  = (int)$_POST['track_number'];
    $dur = mysqli_real_escape_string($conn, trim($_POST['duration']));
    mysqli_query($conn, "INSERT INTO $tbl_songs (album_id,title,track_number,duration) VALUES ($aid,'$t',$tn,'$dur')");
    $_SESSION['status'] = "Song added.";
    header("Location: songs.php?album_id=$aid"); exit();
}
if ($action === 'edit' && $id && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $aid = (int)$_POST['album_id'];
    $t   = mysqli_real_escape_string($conn, trim($_POST['title']));
    $tn  = (int)$_POST['track_number'];
    $dur = mysqli_real_escape_string($conn, trim($_POST['duration']));
    mysqli_query($conn, "UPDATE $tbl_songs SET album_id=$aid,title='$t',track_number=$tn,duration='$dur' WHERE song_id=$id");
    $_SESSION['status'] = "Song updated.";
    header("Location: songs.php?album_id=$aid"); exit();
}

$where = $album_id ? "WHERE s.album_id=$album_id" : '';
$rows  = mysqli_query($conn, "SELECT s.*, a.title as album_title FROM $tbl_songs s
                               LEFT JOIN $tbl_albums a ON s.album_id=a.album_id
                               $where ORDER BY s.album_id, s.track_number");
$albums_list = mysqli_query($conn, "SELECT album_id, title FROM $tbl_albums ORDER BY title");

$edit_row = null;
if ($action === 'edit' && $id) {
    $q = mysqli_query($conn, "SELECT * FROM $tbl_songs WHERE song_id=$id");
    $edit_row = mysqli_fetch_assoc($q);
}
$current_album = $album_id ? mysqli_fetch_assoc(mysqli_query($conn,"SELECT title FROM $tbl_albums WHERE album_id=$album_id")) : null;
?>
<div class="admin-wrapper">
<?php include("../includes/sidebar.php"); ?> 
  <main class="main-content">
    <div class="topbar">
      <div class="page-title">SO<span>NGS</span></div>
      <a href="?action=add<?php echo $album_id?"&album_id=$album_id":''; ?>" class="btn-pink"><i class="fa-solid fa-plus"></i> Add Song</a>
    </div>
   <?php if ($current_album): ?>
    <div style="margin-bottom:16px;font-size:13px;color:var(--muted);">
      Filtering by album: <span style="color:var(--hot-pink);font-weight:600;">
        <?php echo htmlspecialchars($current_album['title']); ?>
      </span>
      — <a href="songs.php" class="btn-outline-pink">Show all songs</a>  <!-- fixed -->
    </div>
  <?php endif; ?>

    <?php if (isset($_SESSION['status'])): ?>
      <div class="alert-2ne1 success"><i class="fa-solid fa-circle-check"></i> <?php echo $_SESSION['status']; unset($_SESSION['status']); ?></div>
    <?php endif; ?>

    <?php if ($action === 'add' || ($action === 'edit' && $edit_row)): ?>
    <div class="form-card mb-4">
      <div class="data-card-title mb-3"><?php echo $action==='add'?'Add New Song':'Edit Song'; ?></div>
      <form method="POST">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label-2ne1">Album *</label>
            <select class="form-control-2ne1" name="album_id" required>
              <?php
              $al2 = mysqli_query($conn, "SELECT album_id, title FROM $tbl_albums ORDER BY title");
              while ($a = mysqli_fetch_assoc($al2)):
                $sel = ($edit_row && $edit_row['album_id']==$a['album_id']) || (!$edit_row && $album_id==$a['album_id']) ? 'selected' : '';
              ?>
                <option value="<?php echo $a['album_id']; ?>" <?php echo $sel; ?>><?php echo htmlspecialchars($a['title']); ?></option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label-2ne1">Song Title *</label>
            <input type="text" class="form-control-2ne1" name="title" required
              value="<?php echo $edit_row ? htmlspecialchars($edit_row['title']) : ''; ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label-2ne1">Track #</label>
            <input type="number" class="form-control-2ne1" name="track_number" min="1"
              value="<?php echo $edit_row ? $edit_row['track_number'] : ''; ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label-2ne1">Duration (e.g. 3:45)</label>
            <input type="text" class="form-control-2ne1" name="duration" placeholder="0:00"
              value="<?php echo $edit_row ? htmlspecialchars($edit_row['duration']) : ''; ?>">
          </div>
        </div>
        <div class="d-flex gap-2 mt-2">
          <button type="submit" class="btn-pink"><i class="fa-solid fa-floppy-disk"></i> <?php echo $action==='add'?'Save Song':'Update Song'; ?></button>
          <a href="songs.php<?php echo $album_id?"?album_id=$album_id":''; ?>" class="btn-outline-pink">Cancel</a>
        </div>
      </form>
    </div>
    <?php endif; ?>

    <div class="data-card">
      <div class="data-card-header"><div class="data-card-title">All Songs</div></div>
      <table class="table-2ne1">
        <thead><tr><th>#</th><th>Track</th><th>Title</th><th>Album</th><th>Duration</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($r = mysqli_fetch_assoc($rows)): ?>
          <tr>
            <td><?php echo $r['song_id']; ?></td>
            <td><?php echo $r['track_number']; ?></td>
            <td style="color:var(--white);font-weight:600;"><?php echo htmlspecialchars($r['title']); ?></td>
            <td><span class="badge-gray"><?php echo htmlspecialchars($r['album_title']); ?></span></td>
            <td><?php echo htmlspecialchars($r['duration'] ?: '—'); ?></td>
            <td>
              <div class="d-flex gap-1">
                <a href="?action=edit&id=<?php echo $r['song_id']; ?><?php echo $album_id?"&album_id=$album_id":''; ?>" class="btn-icon"><i class="fa-solid fa-pen"></i></a>
                <a href="?action=delete&id=<?php echo $r['song_id']; ?><?php echo $album_id?"&album_id=$album_id":''; ?>" class="btn-icon danger"
                   onclick="return confirm('Delete this song?')"><i class="fa-solid fa-trash"></i></a>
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
