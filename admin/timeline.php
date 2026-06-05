<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>2NE1 Admin | Timeline</title>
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
    mysqli_query($conn, "DELETE FROM $tbl_timeline WHERE timeline_id = $id");
    $_SESSION['status'] = "Timeline entry deleted.";
    header("Location: timeline.php");
    exit();
}

// To reorder entries
if (($action === 'move_up' || $action === 'move_down') && $id) {
    $current = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM $tbl_timeline WHERE timeline_id = $id"));
    if ($current) {
        $direction = $action === 'move_up' ? '<' : '>';
        $order_dir = $action === 'move_up' ? 'DESC' : 'ASC';
        $swap = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT * FROM $tbl_timeline
             WHERE sort_order $direction {$current['sort_order']}
             ORDER BY sort_order $order_dir LIMIT 1"
        ));
        if ($swap) {
            mysqli_query($conn, "UPDATE $tbl_timeline SET sort_order = {$swap['sort_order']} WHERE timeline_id = $id");
            mysqli_query($conn, "UPDATE $tbl_timeline SET sort_order = {$current['sort_order']} WHERE timeline_id = {$swap['timeline_id']}");
        }
    }
    header("Location: timeline.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $year_label = mysqli_real_escape_string($conn, trim($_POST['year_label'] ?? ''));
    $title      = mysqli_real_escape_string($conn, trim($_POST['title']      ?? ''));
    $content    = mysqli_real_escape_string($conn, trim($_POST['content']    ?? ''));
    $sort_order = (int)($_POST['sort_order'] ?? 0);
    $edit_id    = (int)($_POST['edit_id']    ?? 0);

    if ($year_label && $title && $content) {
        if ($edit_id) {
            mysqli_query($conn,
                "UPDATE $tbl_timeline
                 SET year_label='$year_label', title='$title', content='$content', sort_order=$sort_order
                 WHERE timeline_id=$edit_id"
            );
            $_SESSION['status'] = "Timeline entry updated.";
        } else {

            $max = mysqli_fetch_assoc(mysqli_query($conn, "SELECT MAX(sort_order) as m FROM $tbl_timeline"));
            $sort_order = ($max['m'] ?? 0) + 1;
            mysqli_query($conn,
                "INSERT INTO $tbl_timeline (year_label, title, content, sort_order)
                 VALUES ('$year_label', '$title', '$content', $sort_order)"
            );
            $_SESSION['status'] = "Timeline entry added.";
        }
    } else {
        $_SESSION['status'] = "Error: All fields are required.";
    }
    header("Location: timeline.php");
    exit();
}

$edit_item = null;
if ($action === 'edit' && $id) {
    $edit_item = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM $tbl_timeline WHERE timeline_id = $id"));
}

$items = mysqli_query($conn, "SELECT * FROM $tbl_timeline ORDER BY sort_order ASC");
$count = mysqli_num_rows($items);
$items_list = [];
while ($row = mysqli_fetch_assoc($items)) $items_list[] = $row;
?>

<div class="admin-wrapper">
  <?php include("../includes/sidebar.php"); ?>

  <main class="main-content">
    <div class="topbar">
      <div class="page-title">GROUP <span>TIMELINE</span></div>
      <div style="font-size:1.4rem;color:var(--muted);font-family:var(--font-display);">
        <?php echo $count; ?> entries
      </div>
    </div>

    <?php if (isset($_SESSION['status'])): ?>
      <div class="alert-2ne1 success">
        <i class="fa-solid fa-circle-check"></i>
        <?php echo $_SESSION['status']; unset($_SESSION['status']); ?>
      </div>
    <?php endif; ?>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;align-items:start;">

      <div class="data-card">
        <div class="data-card-header" style="border-bottom:1px solid var(--dark-border);padding-bottom:15px;margin-bottom:20px;">
          <div class="data-card-title">
            <?php echo $edit_item ? 'Edit Entry' : 'Add New Entry'; ?>
          </div>
        </div>

        <form method="POST" action="">
          <?php if ($edit_item): ?>
            <input type="hidden" name="edit_id" value="<?php echo $edit_item['timeline_id']; ?>">
            <input type="hidden" name="sort_order" value="<?php echo $edit_item['sort_order']; ?>">
          <?php endif; ?>

          <div style="margin-bottom:16px;">
            <label class="form-label-2ne1">Year Label</label>
            <input type="text" name="year_label" class="form-control-2ne1"
                   placeholder="e.g. 2009  or  2016 – PRESENT"
                   value="<?php echo htmlspecialchars($edit_item['year_label'] ?? ''); ?>">
            <div style="font-size:1.2rem;color:var(--muted);margin-top:4px;">
              This appears as the pink badge on the timeline.
            </div>
          </div>

          <div style="margin-bottom:16px;">
            <label class="form-label-2ne1">Title</label>
            <input type="text" name="title" class="form-control-2ne1"
                   placeholder="e.g. The Formation Years"
                   value="<?php echo htmlspecialchars($edit_item['title'] ?? ''); ?>">
          </div>

          <div style="margin-bottom:16px;">
            <label class="form-label-2ne1">Content (HTML allowed)</label>
            <textarea name="content" class="form-control-2ne1"
                      rows="10"
                      placeholder="<p>Your paragraph here...</p>&#10;<ul><li>Bullet point</li></ul>&#10;<p class=&quot;highlight_text&quot;>Highlighted quote</p>"
                      style="font-family:monospace;font-size:1.3rem;"><?php echo htmlspecialchars($edit_item['content'] ?? ''); ?></textarea>
            <div style="font-size:1.2rem;color:var(--muted);margin-top:4px;">
              Supported tags: &lt;p&gt; &lt;ul&gt; &lt;li&gt; &lt;strong&gt; — Add
              <code style="color:var(--hot-pink);">class="highlight_text"</code> to a &lt;p&gt; for the pink quote style.
            </div>
          </div>

          <div style="display:flex;gap:12px;">
            <button type="submit" class="btn-pink">
              <i class="fa-solid fa-<?php echo $edit_item ? 'floppy-disk' : 'plus'; ?>"></i>
              <?php echo $edit_item ? 'Save Changes' : 'Add Entry'; ?>
            </button>
            <?php if ($edit_item): ?>
              <a href="timeline.php" class="btn-outline-pink">Cancel</a>
            <?php endif; ?>
          </div>
        </form>
      </div>

      <!-- List -->
      <div class="data-card">
        <div class="data-card-header" style="border-bottom:1px solid var(--dark-border);padding-bottom:15px;margin-bottom:20px;">
          <div class="data-card-title">All Entries (<?php echo $count; ?>)</div>
        </div>

        <?php if (empty($items_list)): ?>
          <div style="text-align:center;padding:40px;color:var(--muted);">
            <i class="fa-solid fa-timeline" style="font-size:3rem;color:rgba(255,105,180,0.2);display:block;margin-bottom:12px;"></i>
            No timeline entries yet. Add one on the left.
          </div>
        <?php else: ?>
          <div style="display:flex;flex-direction:column;gap:12px;">
          <?php foreach ($items_list as $i => $item): ?>
            <div style="background:#111;border:1px solid <?php echo ($edit_item && $edit_item['timeline_id'] == $item['timeline_id']) ? 'var(--hot-pink)' : 'var(--dark-border)'; ?>;border-radius:8px;padding:16px;">

              <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;">
                <div style="flex:1;min-width:0;">
                  <span style="display:inline-block;background:var(--hot-pink);color:black;padding:2px 10px;border-radius:20px;font-family:var(--font-display);font-size:1.1rem;margin-bottom:6px;">
                    <?php echo htmlspecialchars($item['year_label']); ?>
                  </span>
                  <div style="font-family:var(--font-display);font-size:1.4rem;color:white;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    <?php echo htmlspecialchars($item['title']); ?>
                  </div>
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;flex-shrink:0;">
                  <div style="display:flex;gap:4px;">
                    <a href="?action=move_up&id=<?php echo $item['timeline_id']; ?>"
                       title="Move Up"
                       style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;background:rgba(255,255,255,0.05);border:1px solid var(--dark-border);border-radius:4px;color:var(--muted);font-size:1.1rem;<?php echo $i === 0 ? 'pointer-events:none;opacity:0.3;' : ''; ?>">
                      <i class="fa-solid fa-chevron-up"></i>
                    </a>
                    <a href="?action=move_down&id=<?php echo $item['timeline_id']; ?>"
                       title="Move Down"
                       style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;background:rgba(255,255,255,0.05);border:1px solid var(--dark-border);border-radius:4px;color:var(--muted);font-size:1.1rem;<?php echo $i === count($items_list) - 1 ? 'pointer-events:none;opacity:0.3;' : ''; ?>">
                      <i class="fa-solid fa-chevron-down"></i>
                    </a>
                  </div>

                  <div style="display:flex;gap:4px;">
                    <a href="?action=edit&id=<?php echo $item['timeline_id']; ?>"
                       style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;background:rgba(255,105,180,0.1);border:1px solid rgba(255,105,180,0.3);border-radius:4px;color:var(--hot-pink);font-size:1.1rem;"
                       onmouseover="this.style.background='var(--hot-pink)';this.style.color='black';"
                       onmouseout="this.style.background='rgba(255,105,180,0.1)';this.style.color='var(--hot-pink)';">
                      <i class="fa-solid fa-pen"></i>
                    </a>
                    <a href="?action=delete&id=<?php echo $item['timeline_id']; ?>"
                       onclick="return confirm('Delete this timeline entry?')"
                       style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;background:rgba(255,0,0,0.1);border:1px solid rgba(255,0,0,0.3);border-radius:4px;color:#ff3333;font-size:1.1rem;"
                       onmouseover="this.style.background='#ff3333';this.style.color='white';"
                       onmouseout="this.style.background='rgba(255,0,0,0.1)';this.style.color='#ff3333';">
                      <i class="fa-solid fa-trash"></i>
                    </a>
                  </div>
                </div>
              </div>

            </div>
          <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

    </div>
  </main>
</div>

<script src="../assets/script.js"></script>
</body>
</html>