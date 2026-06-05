<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2NE1 Admin | Dashboard</title>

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

// Ito yung count ng bawat table para sa stat cards
$cnt_members = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM $tbl_members"))[0];
$cnt_albums  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM $tbl_albums"))[0];
$cnt_songs   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM $tbl_songs"))[0];
$cnt_events  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM $tbl_events"))[0];
$cnt_photos  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM $tbl_photos"))[0];

// Dito nakalagay yung recent na inilagay na members at upcoming events para makita agad sa dashboard
$recent_members = mysqli_query($conn, "SELECT * FROM $tbl_members ORDER BY member_id DESC LIMIT 4");
$upcoming       = mysqli_query($conn, "SELECT * FROM $tbl_events WHERE status='Upcoming' ORDER BY event_date ASC LIMIT 5");
?>

<div class="admin-wrapper">

    <?php include("../includes/sidebar.php"); ?>

    <main class="main-content">

        <!-- Dashboard Header -->
        <div class="topbar">
            <div class="page-title">DASH<span>BOARD</span></div>
            <div class="topbar-right">
                <div class="admin-badge">
                    Logged in as <span><?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                </div>
            </div>
        </div>

        <!-- Kapag may ginawa ka dito lalabas yung Successful -->
        <?php if (isset($_SESSION['status'])): ?>
            <div class="alert-2ne1 success">
                <i class="fa-solid fa-circle-check"></i>
                <?php echo htmlspecialchars($_SESSION['status']); unset($_SESSION['status']); ?>
            </div>
        <?php endif; ?>

        <!-- Yung counting sa taas -->
        <div class="stats-grid mb-4">

            <div class="stat-card">
                <div class="stat-number"><?php echo $cnt_members; ?></div>
                <div class="stat-label">Members</div>
                <i class="fa-solid fa-star stat-icon"></i>
            </div>

            <div class="stat-card">
                <div class="stat-number"><?php echo $cnt_albums; ?></div>
                <div class="stat-label">Albums</div>
                <i class="fa-solid fa-record-vinyl stat-icon"></i>
            </div>

            <div class="stat-card">
                <div class="stat-number"><?php echo $cnt_songs; ?></div>
                <div class="stat-label">Songs</div>
                <i class="fa-solid fa-music stat-icon"></i>
            </div>

            <div class="stat-card">
                <div class="stat-number"><?php echo $cnt_events; ?></div>
                <div class="stat-label">Events</div>
                <i class="fa-solid fa-calendar-days stat-icon"></i>
            </div>

            <div class="stat-card">
                <div class="stat-number"><?php echo $cnt_photos; ?></div>
                <div class="stat-label">Photos</div>
                <i class="fa-solid fa-images stat-icon"></i>
            </div>

        </div>

        <div class="dashboard-panels mb-4">

            <!-- Current laman ng members -->
            <div class="data-card">
                <div class="data-card-header">
                    <div class="data-card-title">Members</div>
                    <a href="members.php" class="btn-outline-pink">
                        <i class="fa-solid fa-arrow-right"></i> Manage
                    </a>
                </div>
                <table class="table-2ne1">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Photo</th>
                            <th>Stage Name</th>
                            <th>Position</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($m = mysqli_fetch_assoc($recent_members)): ?>
                        <tr>
                            <td><?php echo $m['member_id']; ?></td>
                            <td>
                                <?php if ($m['profile_image']): ?>
                                <img src="../<?php echo htmlspecialchars($m['profile_image']); ?>" class="thumb-img" alt="">                                
                                <?php else: ?>
                                    <div class="thumb-placeholder"><i class="fa-solid fa-user"></i></div>
                                <?php endif; ?>
                            </td>
                            <td style="color:var(--white);font-weight:600;">
                                <?php echo htmlspecialchars($m['stage_name']); ?>
                            </td>
                            <td><span class="badge-pink"><?php echo htmlspecialchars($m['position']); ?></span></td>
                            <td>
                                <a href="members.php?action=edit&id=<?php echo $m['member_id']; ?>" class="btn-icon">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- Upcoming Events -->
            <div class="data-card">
                <div class="data-card-header">
                    <div class="data-card-title">Upcoming Events</div>
                    <a href="events.php" class="btn-outline-pink">
                        <i class="fa-solid fa-arrow-right"></i> Manage
                    </a>
                </div>
                <table class="table-2ne1">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Event</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($e = mysqli_fetch_assoc($upcoming)):
                        $dt = new DateTime($e['event_date']);
                    ?>
                        <tr>
                            <td><?php echo $e['event_id']; ?></td>
                            <td style="color:var(--white);">
                                <?php echo htmlspecialchars($e['event_name']); ?>
                            </td>
                            <td><?php echo $dt->format('M d, Y'); ?></td>
                            <td><span class="badge-green"><?php echo $e['status']; ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        </div>

        <!-- Quick actions/add  -->
        <div class="data-card">
            <div class="data-card-header">
                <div class="data-card-title">Quick Actions</div>
            </div>
            <div class="quick-actions">
                <a href="members.php?action=add" class="btn-pink">
                    <i class="fa-solid fa-plus"></i> Add Member
                </a>
                <a href="albums.php?action=add" class="btn-pink">
                    <i class="fa-solid fa-plus"></i> Add Album
                </a>
                <a href="songs.php?action=add" class="btn-pink">
                    <i class="fa-solid fa-plus"></i> Add Song
                </a>
                <a href="events.php?action=add" class="btn-pink">
                    <i class="fa-solid fa-plus"></i> Add Event
                </a>
                <a href="photos.php?action=add" class="btn-pink">
                    <i class="fa-solid fa-plus"></i> Add Photo
                </a>
            </div>
        </div>

    </main>
</div>

<script src="../assets/script.js"></script>
</body>
</html>