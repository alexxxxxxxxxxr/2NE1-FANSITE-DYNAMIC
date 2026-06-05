<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>2NE1 Admin | Events</title>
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

// Kukunin kung anong gagawin 
$action = $_GET['action'] ?? 'list';
// Kukunin ang ID ng event kung may gagawin ba 
$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($action === 'delete' && $id) {
    mysqli_query($conn, "DELETE FROM $tbl_events WHERE event_id=$id");
    $_SESSION['status'] = "Event deleted.";
    header("Location: events.php"); exit();
}

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $en = mysqli_real_escape_string($conn, trim($_POST['event_name']));
    $ed = mysqli_real_escape_string($conn, trim($_POST['event_date']));
    $v  = mysqli_real_escape_string($conn, trim($_POST['venue']));
    $l  = mysqli_real_escape_string($conn, trim($_POST['location']));
    $et = mysqli_real_escape_string($conn, trim($_POST['event_type']));
    $s  = mysqli_real_escape_string($conn, trim($_POST['status']));
    $ei = mysqli_real_escape_string($conn, trim($_POST['event_image']));
    $d  = mysqli_real_escape_string($conn, trim($_POST['description']));
    
    mysqli_query($conn, "INSERT INTO $tbl_events (event_name,event_date,venue,location,event_type,status,event_image,description)
                         VALUES ('$en','$ed','$v','$l','$et','$s','$ei','$d')");
    $_SESSION['status'] = "Event added.";
    header("Location: events.php"); exit();
}

if ($action === 'edit' && $id && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $en = mysqli_real_escape_string($conn, trim($_POST['event_name']));
    $ed = mysqli_real_escape_string($conn, trim($_POST['event_date']));
    $v  = mysqli_real_escape_string($conn, trim($_POST['venue']));
    $l  = mysqli_real_escape_string($conn, trim($_POST['location']));
    $et = mysqli_real_escape_string($conn, trim($_POST['event_type']));
    $s  = mysqli_real_escape_string($conn, trim($_POST['status']));
    $ei = mysqli_real_escape_string($conn, trim($_POST['event_image']));
    $d  = mysqli_real_escape_string($conn, trim($_POST['description']));
    
    mysqli_query($conn, "UPDATE $tbl_events SET event_name='$en',event_date='$ed',venue='$v',location='$l',
                         event_type='$et',status='$s',event_image='$ei',description='$d' WHERE event_id=$id");
    $_SESSION['status'] = "Event updated.";
    header("Location: events.php"); exit();
}

$search = '';
$where  = '';
if (!empty($_GET['q'])) {
    $search = mysqli_real_escape_string($conn, trim($_GET['q']));
    $where  = "WHERE event_name LIKE '%$search%' OR venue LIKE '%$search%' OR location LIKE '%$search%'";
}

$rows = mysqli_query($conn, "SELECT * FROM $tbl_events $where ORDER BY event_date DESC");

$edit_row = null;
if ($action === 'edit' && $id) {
    $q = mysqli_query($conn, "SELECT * FROM $tbl_events WHERE event_id=$id");
    $edit_row = mysqli_fetch_assoc($q);
}

// Mga type to ng event
$etypes   = ['Concert','Tour','Award Show','Festival','Other'];
// Mga status ng event
$statuses = ['Upcoming','Completed','Cancelled'];
?>

<div class="admin-wrapper">
  
  <?php include("../includes/sidebar.php"); ?>  
  
  <main class="main-content">
    
    <div class="topbar">
      <div class="page-title">EV<span>ENTS</span></div>
      <a href="?action=add" class="btn-pink"><i class="fa-solid fa-plus"></i> Add Event</a>
    </div>
    
    <?php if (isset($_SESSION['status'])): ?>
      <div class="alert-2ne1 success">
        <i class="fa-solid fa-circle-check"></i> 
        <?php echo $_SESSION['status']; unset($_SESSION['status']); ?>
      </div>
    <?php endif; ?>

    <?php if ($action === 'add' || ($action === 'edit' && $edit_row)): ?>
    <div class="form-card mb-4">
      <div class="data-card-title mb-3"><?php echo $action==='add'?'Add New Event':'Edit Event'; ?></div>
      
      <form method="POST">
        <div class="row g-3">
          
          <div class="col-md-8">
            <label class="form-label-2ne1">Event Name *</label>
            <input type="text" class="form-control-2ne1" name="event_name" required
              value="<?php echo $edit_row ? htmlspecialchars($edit_row['event_name']) : ''; ?>">
          </div>
          
          <div class="col-md-4">
            <label class="form-label-2ne1">Date *</label>
            <input type="date" class="form-control-2ne1" name="event_date" required
              value="<?php echo $edit_row ? $edit_row['event_date'] : ''; ?>">
          </div>
          
          <div class="col-md-6">
            <label class="form-label-2ne1">Venue</label>
            <input type="text" class="form-control-2ne1" name="venue"
              value="<?php echo $edit_row ? htmlspecialchars($edit_row['venue']) : ''; ?>">
          </div>
          
          <div class="col-md-6">
            <label class="form-label-2ne1">Location (City, Country)</label>
            <input type="text" class="form-control-2ne1" name="location"
              value="<?php echo $edit_row ? htmlspecialchars($edit_row['location']) : ''; ?>">
          </div>
          
          <div class="col-md-4">
            <label class="form-label-2ne1">Type</label>
            <select class="form-control-2ne1" name="event_type">
              <?php foreach ($etypes as $et): ?>
                <option value="<?php echo $et; ?>" <?php echo ($edit_row && $edit_row['event_type']==$et)?'selected':''; ?>><?php echo $et; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          
          <div class="col-md-4">
            <label class="form-label-2ne1">Status</label>
            <select class="form-control-2ne1" name="status">
              <?php foreach ($statuses as $st): ?>
                <option value="<?php echo $st; ?>" <?php echo ($edit_row && $edit_row['status']==$st)?'selected':''; ?>><?php echo $st; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          
          <div class="col-md-4">
            <label class="form-label-2ne1">Event Image</label>
            <input type="text" class="form-control-2ne1" name="event_image"
              placeholder="assets/photo_assets/filename.jpg"
              value="<?php echo $edit_row ? htmlspecialchars($edit_row['event_image']) : ''; ?>">
          </div>
          
          <div class="col-12">
            <label class="form-label-2ne1">Description</label>
            <textarea class="form-control-2ne1" name="description"><?php echo $edit_row ? htmlspecialchars($edit_row['description']) : ''; ?></textarea>
          </div>
        </div>
        
        <div class="d-flex gap-2 mt-2">
          <button type="submit" class="btn-pink"><i class="fa-solid fa-floppy-disk"></i> <?php echo $action==='add'?'Save Event':'Update Event'; ?></button>
          <a href="events.php" class="btn-outline-pink">Cancel</a>
        </div>
      </form>
    </div>
    <?php endif; ?>


    <div class="data-card">
      <div class="data-card-header">
        <div class="data-card-title">All Events</div>
        
        <form method="GET" class="search-wrap">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" class="search-input" name="q" placeholder="Search events..." value="<?php echo htmlspecialchars($search); ?>">
        </form>
      </div>
      
      <table class="table-2ne1">
        <thead>
          <tr>
            <th>#</th>
            <th>Event</th>
            <th>Date</th>
            <th>Venue</th>
            <th>Type</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php while ($r = mysqli_fetch_assoc($rows)):
          // Depende sa status ng event (Green, red, gray)
          $status_badge = $r['status'] === 'Upcoming' ? 'badge-green' : ($r['status'] === 'Cancelled' ? 'badge-red' : 'badge-gray');
        ?>
          <tr>
            <td><?php echo $r['event_id']; ?></td>
            <td style="color:var(--white);font-weight:600;"><?php echo htmlspecialchars($r['event_name']); ?></td>
            <!-- Date to, pag meron i-coconvert, pag wala - -->
            <td><?php echo $r['event_date'] ? date('M d, Y', strtotime($r['event_date'])) : '—'; ?></td>
            <td><?php echo htmlspecialchars($r['venue'] ?: '—'); ?></td>
            <td><span class="badge-pink"><?php echo htmlspecialchars($r['event_type']); ?></span></td>
            <td><span class="<?php echo $status_badge; ?>"><?php echo $r['status']; ?></span></td>
            
            <td>
              <div class="d-flex gap-1">
                <a href="?action=edit&id=<?php echo $r['event_id']; ?>" class="btn-icon"><i class="fa-solid fa-pen"></i></a>
                
                <a href="?action=delete&id=<?php echo $r['event_id']; ?>" class="btn-icon danger"
                   onclick="return confirm('Delete this event?')"><i class="fa-solid fa-trash"></i></a>
              </div>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>

<script src="../assets/script.js?v=<?php echo time(); ?>"></script>
</body>
</html>