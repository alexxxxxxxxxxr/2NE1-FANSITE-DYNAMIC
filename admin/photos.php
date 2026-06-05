<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>2NE1 Admin | Photos</title>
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
$error  = '';

if ($action === 'delete' && $id) {
    $res = mysqli_query($conn, "SELECT image_path FROM $tbl_photos WHERE photo_id=$id");
    $row = mysqli_fetch_assoc($res);
    // Only delete the file if local upload (not a URL)
    if ($row && strpos($row['image_path'], 'http') !== 0 && file_exists('../' . $row['image_path'])) {
        unlink('../' . $row['image_path']);
    }
    mysqli_query($conn, "DELETE FROM $tbl_photos WHERE photo_id=$id");
    $_SESSION['status'] = "Photo deleted.";
    header("Location: photos.php"); exit();
}

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $source = $_POST['source'] ?? 'file'; // 'file' or 'url'
    $cap    = mysqli_real_escape_string($conn, trim($_POST['caption']));
    $cat    = mysqli_real_escape_string($conn, trim($_POST['category']));
    
    $mmid   = ($cat === 'Members' && !empty($_POST['member_id']))     ? (int)$_POST['member_id'] : 'NULL';
    $aid    = ($cat === 'Discography' && !empty($_POST['album_id'])) ? (int)$_POST['album_id']  : 'NULL';
    $eid    = ($cat === 'Events' && !empty($_POST['event_id']))      ? (int)$_POST['event_id']  : 'NULL';

    $image_path = '';

    //  URL
    if ($source === 'url') {
        $url = trim($_POST['image_url']);
        if (empty($url)) {
            $error = "Please enter an image URL.";
        } elseif (!filter_var($url, FILTER_VALIDATE_URL)) {
            $error = "That doesn't look like a valid URL.";
        } else {
            $image_path = $url; // store the full URL directly
        }

    // LOCAL
        if (!isset($_FILES['photo_file']) || $_FILES['photo_file']['error'] !== 0) {
            $error = "Please select a photo file.";
        } else {
            $allowed   = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $file_type = $_FILES['photo_file']['type'];
            $file_size = $_FILES['photo_file']['size'];

            if (!in_array($file_type, $allowed)) {
                $error = "Only JPG, PNG, GIF, and WEBP files are allowed.";
            } elseif ($file_size > 5 * 1024 * 1024) {
                $error = "File is too large. Maximum is 5MB.";
            } else {
                $subfolder  = strtolower($cat);
                $upload_dir = "../assets/photo_assets/uploads/$subfolder/";
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

                $ext      = pathinfo($_FILES['photo_file']['name'], PATHINFO_EXTENSION);
                $filename = time() . '_' . uniqid() . '.' . strtolower($ext);

                if (move_uploaded_file($_FILES['photo_file']['tmp_name'], $upload_dir . $filename)) {
                    $image_path = "assets/photo_assets/uploads/$subfolder/$filename";
                } else {
                    $error = "Upload failed. Check that the uploads folder is writable.";
                }
            }
        }
    }

    if (empty($error) && !empty($image_path)) {
        $ip = mysqli_real_escape_string($conn, $image_path);
        mysqli_query($conn, "INSERT INTO $tbl_photos (image_path, caption, category, member_id, album_id, event_id)
                             VALUES ('$ip', '$cap', '$cat', $mmid, $aid, $eid)");
        $_SESSION['status'] = "Photo added successfully.";
        header("Location: photos.php"); exit();
    }
}

$rows = mysqli_query($conn, "SELECT p.*, m.stage_name, a.title as album_title, e.event_name
                              FROM $tbl_photos p
                              LEFT JOIN $tbl_members m ON p.member_id = m.member_id
                              LEFT JOIN $tbl_albums  a ON p.album_id  = a.album_id
                              LEFT JOIN $tbl_events  e ON p.event_id  = e.event_id
                              ORDER BY p.photo_id DESC");
$count = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM $tbl_photos"))[0];
?>

<div class="admin-wrapper">
  <?php include("../includes/sidebar.php"); ?>
  <main class="main-content">

    <div class="topbar">
      <div class="page-title">PHO<span>TOS</span></div>
      <a href="?action=add" class="btn-pink"><i class="fa-solid fa-upload"></i> Add Photo</a>
    </div>

    <?php if (isset($_SESSION['status'])): ?>
      <div class="alert-2ne1 success">
        <i class="fa-solid fa-circle-check"></i>
        <?php echo $_SESSION['status']; unset($_SESSION['status']); ?>
      </div>
    <?php endif; ?>

    <?php if ($error): ?>
      <div class="alert-2ne1 error">
        <i class="fa-solid fa-circle-exclamation"></i>
        <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>

    <?php if ($action === 'add'): ?>
    <div class="form-card mb-4">
      <div class="data-card-title mb-3">Add New Photo</div>

      <div style="display:flex;gap:12px;margin-bottom:24px;">
        <button type="button" class="btn-pink" id="btn-file" onclick="switchSource('file')">
          <i class="fa-solid fa-computer"></i> Upload from Computer
        </button>
        <button type="button" class="btn-outline-pink" id="btn-url" onclick="switchSource('url')">
          <i class="fa-solid fa-link"></i> Use URL from Internet
        </button>
      </div>

      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="source" id="source-input" value="file">

        <div class="row g-3">

          <!-- FILE UPLOAD panel -->
          <div class="col-12" id="panel-file">
            <label class="form-label-2ne1">Photo File</label>
            <input type="file" class="form-control-2ne1" name="photo_file"
                   accept="image/*" onchange="previewFile(this)">
            <div style="font-size:1.2rem;color:var(--muted);margin-top:4px;">
              JPG, PNG, GIF, WEBP — Max 5MB
            </div>
            <div id="file-preview" style="display:none;margin-top:12px;">
              <img id="preview-img" src="" alt="Preview"
                   style="max-height:180px;border-radius:8px;border:1px solid var(--dark-border);">
            </div>
          </div>

          <!-- URL panel -->
          <div class="col-12" id="panel-url" style="display:none;">
            <label class="form-label-2ne1">Image URL from Internet</label>
            <input type="text" class="form-control-2ne1" name="image_url"
                   placeholder="https://example.com/photo.jpg"
                   oninput="previewUrl(this.value)">
            <div style="font-size:1.2rem;color:var(--muted);margin-top:4px;">
              Paste any image URL — e.g. from Google Images, Pinterest, etc.
            </div>
            <div id="url-preview" style="display:none;margin-top:12px;">
              <img id="url-preview-img" src="" alt="Preview"
                   style="max-height:180px;border-radius:8px;border:1px solid var(--dark-border);"
                   onerror="this.parentElement.style.display='none'">
            </div>
          </div>

          <!-- Category -->
          <div class="col-md-4">
            <label class="form-label-2ne1">Category *</label>
            <select class="form-control-2ne1" name="category"
                    id="catSelect" onchange="toggleRelated(this.value)">
              <option value="Members">Members</option>
              <option value="Discography">Discography</option>
              <option value="Events">Events</option>
            </select>
          </div>

          <!-- Caption -->
          <div class="col-md-8">
            <label class="form-label-2ne1">Caption</label>
            <input type="text" class="form-control-2ne1"
                   name="caption" placeholder="Optional caption...">
          </div>

          <!-- Member -->
          <div class="col-md-6" id="rel-member">
            <label class="form-label-2ne1">Member</label>
            <select class="form-control-2ne1" name="member_id">
              <option value="">— None —</option>
              <?php
              $ml = mysqli_query($conn, "SELECT member_id, stage_name FROM $tbl_members ORDER BY stage_name");
              while ($m = mysqli_fetch_assoc($ml)): ?>
                <option value="<?php echo $m['member_id']; ?>">
                  <?php echo htmlspecialchars($m['stage_name']); ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>

          <!-- Album -->
          <div class="col-md-6" id="rel-album" style="display:none;">
            <label class="form-label-2ne1">Album</label>
            <select class="form-control-2ne1" name="album_id">
              <option value="">— None —</option>
              <?php
              $al = mysqli_query($conn, "SELECT album_id, title FROM $tbl_albums ORDER BY title");
              while ($a = mysqli_fetch_assoc($al)): ?>
                <option value="<?php echo $a['album_id']; ?>">
                  <?php echo htmlspecialchars($a['title']); ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>

          <!-- Event -->
          <div class="col-md-6" id="rel-event" style="display:none;">
            <label class="form-label-2ne1">Event</label>
            <select class="form-control-2ne1" name="event_id">
              <option value="">— None —</option>
              <?php
              $el = mysqli_query($conn, "SELECT event_id, event_name FROM $tbl_events ORDER BY event_name");
              while ($e = mysqli_fetch_assoc($el)): ?>
                <option value="<?php echo $e['event_id']; ?>">
                  <?php echo htmlspecialchars($e['event_name']); ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>

        </div>

        <div class="d-flex gap-2 mt-3">
          <button type="submit" class="btn-pink">
            <i class="fa-solid fa-floppy-disk"></i> Save Photo
          </button>
          <a href="photos.php" class="btn-outline-pink">Cancel</a>
        </div>
      </form>
    </div>
    <?php endif; ?>

    <!-- Grid ng Photo -->
    <div class="data-card">
      <div class="data-card-header">
        <div class="data-card-title">All Photos (<?php echo $count; ?>)</div>
      </div>

      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:16px;padding:20px;">
      <?php while ($r = mysqli_fetch_assoc($rows)):
        // If URL, use directly. If local, add ../
        $src = (strpos($r['image_path'], 'http') === 0) ? $r['image_path'] : '../' . $r['image_path'];
      ?>
        <div style="background:var(--dark);border:1px solid var(--dark-border);border-radius:8px;overflow:hidden;position:relative;">
          <img src="<?php echo htmlspecialchars($src); ?>" alt=""
               style="width:100%;aspect-ratio:1;object-fit:cover;display:block;"
               onerror="this.style.background='#222';this.src='';">
          <div style="padding:10px;">
            <span class="badge-pink"><?php echo $r['category']; ?></span>
            <?php if ($r['stage_name']): ?>
              <div style="font-size:1.2rem;color:var(--muted);margin-top:4px;"><?php echo htmlspecialchars($r['stage_name']); ?></div>
            <?php elseif ($r['album_title']): ?>
              <div style="font-size:1.2rem;color:var(--muted);margin-top:4px;"><?php echo htmlspecialchars($r['album_title']); ?></div>
            <?php elseif ($r['event_name']): ?>
              <div style="font-size:1.2rem;color:var(--muted);margin-top:4px;"><?php echo htmlspecialchars($r['event_name']); ?></div>
            <?php endif; ?>
            <?php if ($r['caption']): ?>
              <div style="font-size:1.1rem;color:#666;margin-top:2px;"><?php echo htmlspecialchars($r['caption']); ?></div>
            <?php endif; ?>
          </div>
          <a href="?action=delete&id=<?php echo $r['photo_id']; ?>"
             onclick="return confirm('Delete this photo?')"
             class="btn-icon danger"
             style="position:absolute;top:8px;right:8px;background:rgba(0,0,0,0.7);">
            <i class="fa-solid fa-trash"></i>
          </a>
        </div>
      <?php endwhile; ?>
      </div>
    </div>

  </main>
</div>

<script>
function switchSource(type) {
    document.getElementById('source-input').value = type;
    document.getElementById('panel-file').style.display = type === 'file' ? '' : 'none';
    document.getElementById('panel-url').style.display  = type === 'url'  ? '' : 'none';
    document.getElementById('btn-file').className = type === 'file' ? 'btn-pink'         : 'btn-outline-pink';
    document.getElementById('btn-url').className  = type === 'url'  ? 'btn-pink'         : 'btn-outline-pink';
}
function toggleRelated(cat) {
    document.getElementById('rel-member').style.display = cat === 'Members'     ? '' : 'none';
    document.getElementById('rel-album').style.display  = cat === 'Discography' ? '' : 'none';
    document.getElementById('rel-event').style.display  = cat === 'Events'      ? '' : 'none';
}
function previewFile(input) {
    const preview = document.getElementById('file-preview');
    const img     = document.getElementById('preview-img');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { img.src = e.target.result; preview.style.display = 'block'; };
        reader.readAsDataURL(input.files[0]);
    }
}
function previewUrl(url) {
    const preview = document.getElementById('url-preview');
    const img     = document.getElementById('url-preview-img');
    if (url.startsWith('http')) {
        img.src = url;
        preview.style.display = 'block';
    } else {
        preview.style.display = 'none';
    }
}
</script>
<script src="../assets/script.js"></script>
</body>
</html>