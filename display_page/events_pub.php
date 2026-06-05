<?php
$page_title  = 'Events';
$root        = '../';
$active_page = 'events';
include("../includes/header.php");
include("../includes/conn.php");

$filter = isset($_GET['status']) ? $_GET['status'] : '';
$where  = $filter ? "WHERE status='" . mysqli_real_escape_string($conn, $filter) . "'" : '';
$events = mysqli_query($conn, "SELECT * FROM $tbl_events $where ORDER BY event_date DESC");
?>

<section class="events_schedule">
  <div class="events_head">
    <h3>EVENTS</h3>
  </div>

  <div style="display:flex;justify-content:center;gap:1.5rem;margin-bottom:5rem;flex-wrap:wrap;">
    <a href="events_pub.php"
       style="padding:1rem 2.5rem;border-radius:0.5rem;font-family:var(--font-heading);font-size:1.3rem;letter-spacing:0.05em;text-decoration:none;transition:all 0.3s ease;
              <?php echo !$filter ? 'background:var(--clr-hot-pink);color:black;' : 'background:transparent;border:1px solid var(--clr-hot-pink);color:var(--clr-hot-pink);'; ?>">
      All
    </a>
    <?php foreach (['Upcoming', 'Completed', 'Cancelled'] as $status): ?>
    <a href="?status=<?php echo $status; ?>"
       style="padding:1rem 2.5rem;border-radius:0.5rem;font-family:var(--font-heading);font-size:1.3rem;letter-spacing:0.05em;text-decoration:none;transition:all 0.3s ease;
              <?php echo $filter === $status ? 'background:var(--clr-hot-pink);color:black;' : 'background:transparent;border:1px solid var(--clr-hot-pink);color:var(--clr-hot-pink);'; ?>">
      <?php echo $status; ?>
    </a>
    <?php endforeach; ?>
  </div>

  <div class="schedule_content">
  <?php
  $has = false;
  while ($e = mysqli_fetch_assoc($events)):
    $has = true;
    $dt  = new DateTime($e['event_date']);
    $status_colors = [
      'Upcoming'  => 'background:#1a3a1a;color:#4caf50;border:1px solid #4caf50;',
      'Cancelled' => 'background:#3a1a1a;color:#f44336;border:1px solid #f44336;',
      'Completed' => 'background:#2a2a2a;color:var(--clr-grey);border:1px solid rgba(255,255,255,0.2);',
    ];
    $badge_style = $status_colors[$e['status']] ?? $status_colors['Completed'];
  ?>
    <div class="schedule">
      <h3><?php echo $dt->format('d M'); ?></h3>
      <h3><?php echo htmlspecialchars($e['event_name']); ?></h3>
      <?php if (!empty($e['event_image'])): ?>
        <img src="<?php echo htmlspecialchars('../' . $e['event_image']); ?>" alt="">
      <?php else: ?>
        <div style="width:100%;height:9rem;background:#222;border-radius:0.4rem;display:flex;align-items:center;justify-content:center;color:rgba(255,105,180,0.3);font-size:2.5rem;">
          <i class="fa-solid fa-calendar-days"></i>
        </div>
      <?php endif; ?>
      <div>
        <?php if ($e['venue']): ?>
          <div style="font-size:1.4rem;color:var(--clr-grey);margin-bottom:0.5rem;">
            <i class="fa-solid fa-location-dot" style="color:var(--clr-hot-pink);margin-right:0.5rem;"></i>
            <?php echo htmlspecialchars($e['venue']); ?>
          </div>
        <?php endif; ?>
        <?php if ($e['location']): ?>
          <div style="font-size:1.3rem;color:#666;"><?php echo htmlspecialchars($e['location']); ?></div>
        <?php endif; ?>
        <?php if ($e['description']): ?>
          <div style="font-size:1.3rem;color:#888;margin-top:0.8rem;">
            <?php echo htmlspecialchars(substr($e['description'], 0, 120)) . (strlen($e['description']) > 120 ? '…' : ''); ?>
          </div>
        <?php endif; ?>
      </div>
      <h3 style="<?php echo $badge_style; ?>"><?php echo htmlspecialchars($e['status']); ?></h3>
    </div>
  <?php endwhile; ?>
  <?php if (!$has): ?>
    <div style="text-align:center;padding:5rem;color:var(--clr-grey);font-size:1.6rem;">No events found.</div>
  <?php endif; ?>
  </div>
</section>

<?php include("../includes/footer.php"); ?>