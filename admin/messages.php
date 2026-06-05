<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>2NE1 Admin | Fan Messages</title>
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
    $delete_query = "DELETE FROM $tbl_messages WHERE message_id = $id";
    if (mysqli_query($conn, $delete_query)) {
        $_SESSION['status'] = "Message deleted successfully.";
    } else {
        $_SESSION['status'] = "Error: Could not delete message.";
    }
    header("Location: messages.php"); 
    exit();
}

// Pagkuha ng mga message (latest)
$messages = mysqli_query($conn, "SELECT * FROM $tbl_messages ORDER BY message_id DESC");
$count = mysqli_num_rows($messages); // Para mabilang kung ilang message na
?>

<div class="admin-wrapper">
  <?php include("../includes/sidebar.php"); ?>
  
  <main class="main-content">
    <div class="topbar">
      <div class="page-title">FAN <span>MESSAGES</span></div>
      <div style="font-size: 1.4rem; color: var(--muted); font-family: var(--font-display);">
        Inbox Node Active
      </div>
    </div>

    <?php if (isset($_SESSION['status'])): ?>
      <div class="alert-2ne1 success">
        <i class="fa-solid fa-circle-check"></i>
        <?php echo $_SESSION['status']; unset($_SESSION['status']); ?>
      </div>
    <?php endif; ?>

    <div class="data-card">
      <div class="data-card-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--dark-border); padding-bottom: 15px;">
        <div class="data-card-title">Incoming Transmissions (<?php echo $count; ?>)</div>
      </div>

      <?php if ($count > 0): ?>
        <div style="overflow-x: auto; padding: 10px;">
          <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 1.3rem;">
            <thead>
              <tr style="border-bottom: 2px solid var(--dark-border); color: var(--hot-pink); font-family: var(--font-heading); letter-spacing: 1px;">
                <th style="padding: 15px;">SENDER</th>
                <th style="padding: 15px;">EMAIL</th>
                <th style="padding: 15px; width: 50%;">MESSAGE</th>
                <th style="padding: 15px;">RECEIVED AT</th>
                <th style="padding: 15px; text-align: center;">ACTION</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = mysqli_fetch_assoc($messages)): ?>
                <tr style="border-bottom: 1px solid rgba(255,105,180,0.05); transition: background 0.2s;" onmouseover="this.style.background='rgba(255,105,180,0.02)'" onmouseout="this.style.background='transparent'">
                  
                  <td style="padding: 15px; font-weight: bold; color: white;">
                    <i class="fa-solid fa-user" style="color: var(--hot-pink); margin-right: 8px; font-size: 1.1rem;"></i>
                    <?php echo htmlspecialchars($row['name']); ?>
                  </td>
                  
                  <td style="padding: 15px; color: #aaa;">
                    <?php echo htmlspecialchars($row['email']); ?>
                  </td>
                  
                  <td style="padding: 15px; color: whitesmoke; line-height: 1.6; word-break: break-word;"> <!-- word-break para hindi lumabas sa box kapag sobrang haba -->
                    <?php echo nl2br(htmlspecialchars($row['message'])); ?> <!-- nl2br para sa line breaks -->
                  </td>
                  
                  <td style="padding: 15px; color: var(--muted); white-space: nowrap;">
                    <i class="fa-solid fa-clock" style="font-size: 1.1rem; margin-right: 4px;"></i>
                    <?php echo date('M d, Y @ h:i A', strtotime($row['created_at'])); ?>
                  </td>
                  
                  <td style="padding: 15px; text-align: center; vertical-align: middle;">
                    <a href="?action=delete&id=<?php echo $row['message_id']; ?>"
                       onclick="return confirm('Are you sure you want to permanently erase this message connection record?')"
                       class="btn-icon danger"
                       style="display: inline-flex; align-items: center; justify-content: center; background: rgba(255,0,0,0.1); border: 1px solid rgba(255,0,0,0.3); width: 35px; height: 35px; border-radius: 6px; color: #ff3333; transition: all 0.2s;"
                       onmouseover="this.style.background='#ff3333'; this.style.color='white';"
                       onmouseout="this.style.background='rgba(255,0,0,0.1)'; this.style.color='#ff3333';">
                      <i class="fa-solid fa-trash"></i>
                    </a>
                  </td>

                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div style="text-align: center; padding: 60px 20px; color: var(--muted);">
          <div style="width: 70px; height: 70px; background: #111; border: 1px solid var(--dark-border); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 2.5rem; color: rgba(255,105,180,0.2);">
            <i class="fa-solid fa-tray"></i>
          </div>
          <div style="font-family: var(--font-heading); font-size: 1.6rem; color: white; margin-bottom: 5px;">Inbox is Clean</div>
          <p style="font-size: 1.3rem; max-width: 320px; margin: 0 auto; line-height: 1.5;">No fan transmissions logged from the contact terminal interface yet.</p>
        </div>
      <?php endif; ?>
    </div>
  </main>
</div>

<script src="../assets/script.js"></script>
</body>
</html>