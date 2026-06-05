<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2NE1 Admin | Invite Codes</title>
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

// To generate a new code
if ($action === 'generate') {
    // Generate a random 12-character uppercase code ex. 2NE1-XXXX-XXXX
    $raw  = strtoupper(bin2hex(random_bytes(4))); 
    $code = '2NE1-' . substr($raw, 0, 4) . '-' . substr($raw, 4, 4);
    $creator = mysqli_real_escape_string($conn, $_SESSION['admin_username']);
    mysqli_query($conn, "INSERT INTO invite_codes (code, created_by) VALUES ('$code', '$creator')");
    $_SESSION['status'] = "New invite code generated: $code";
    header("Location: invite_codes.php"); exit();
}

// Delete generated code
if ($action === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    mysqli_query($conn, "DELETE FROM invite_codes WHERE code_id=$id");
    $_SESSION['status'] = "Invite code deleted.";
    header("Location: invite_codes.php"); exit();
}

$codes = mysqli_query($conn, "SELECT * FROM invite_codes ORDER BY code_id DESC");
?>

<div class="admin-wrapper">
    <?php include("../includes/sidebar.php"); ?>
    <main class="main-content">

        <div class="topbar">
            <div class="page-title">INVITE <span>CODES</span></div>
            <a href="?action=generate" class="btn-pink"
               onclick="return confirm('Generate a new invite code?')">
                <i class="fa-solid fa-key"></i> Generate Code
            </a>
        </div>

        <?php if (isset($_SESSION['status'])): ?>
            <div class="alert-2ne1 success">
                <i class="fa-solid fa-circle-check"></i>
                <?php echo htmlspecialchars($_SESSION['status']); unset($_SESSION['status']); ?>
            </div>
        <?php endif; ?>

        <!-- Info box -->
        <div class="data-card mb-4" style="border-left: 3px solid var(--clr-hot-pink);">
            <p style="font-size:1.4rem; color:var(--clr-grey); line-height:1.8;padding-left:1rem;">
                <i class="fa-solid fa-circle-info" style="color:var(--clr-hot-pink); margin-right:.6rem;"></i>
                Generate a one-time code and share it with whoever you want to give admin access.
                Each code can only be used once. Once used, it shows who registered with it.
            </p>
        </div>

        <div class="data-card">
            <div class="data-card-header">
                <div class="data-card-title">All Invite Codes</div>
            </div>
            <table class="table-2ne1">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Code</th>
                        <th>Created By</th>
                        <th>Created At</th>
                        <th>Status</th>
                        <th>Used By</th>
                        <th>Used At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($codes)): ?>
                    <tr>
                        <td><?php echo $row['code_id']; ?></td>
                        <td>
                            <code style="font-size:1.4rem; color:var(--clr-hot-pink);
                                         background:rgba(255,105,180,0.08);
                                         padding:.3rem .8rem; border-radius:.4rem;
                                         letter-spacing:.05em;">
                                <?php echo htmlspecialchars($row['code']); ?>
                            </code>
                            <button onclick="copyCode('<?php echo htmlspecialchars($row['code']); ?>')"
                                    style="background:none;border:none;cursor:pointer;
                                           color:var(--clr-grey);margin-left:.5rem;"
                                    title="Copy">
                                <i class="fa-regular fa-copy"></i>
                            </button>
                        </td>
                        <td><?php echo htmlspecialchars($row['created_by']); ?></td>
                        <td><?php echo date('M d, Y g:i A', strtotime($row['created_at'])); ?></td>
                        <td>
                            <?php if ($row['used']): ?>
                                <span style="background:#2a2a2a;color:var(--clr-grey);
                                             border:1px solid rgba(255,255,255,0.15);
                                             padding:.3rem .9rem; border-radius:2rem;
                                             font-size:1.2rem;">Used</span>
                            <?php else: ?>
                                <span style="background:#1a3a1a;color:#4caf50;
                                             border:1px solid #4caf50;
                                             padding:.3rem .9rem; border-radius:2rem;
                                             font-size:1.2rem;">Active</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $row['used_by'] ? htmlspecialchars($row['used_by']) : '—'; ?></td>
                        <td><?php echo $row['used_at'] ? date('M d, Y', strtotime($row['used_at'])) : '—'; ?></td>
                        <td>
                            <?php if (!$row['used']): ?>
                                <a href="?action=delete&id=<?php echo $row['code_id']; ?>"
                                   class="btn-icon danger" title="Revoke"
                                   onclick="return confirm('Revoke this code?')">
                                    <i class="fa-solid fa-ban"></i>
                                </a>
                            <?php else: ?>
                                <span style="color:#444;">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </main>
</div>

<script src="../assets/script.js"></script>
<script>
function copyCode(code) {
    navigator.clipboard.writeText(code).then(() => {
        // Quick visual feedback
        const btns = document.querySelectorAll('button[onclick^="copyCode"]');
        btns.forEach(b => {
            if (b.getAttribute('onclick').includes(code)) {
                const icon = b.querySelector('i');
                icon.className = 'fa-solid fa-check';
                icon.style.color = '#4caf50';
                setTimeout(() => {
                    icon.className = 'fa-regular fa-copy';
                    icon.style.color = '';
                }, 1500);
            }
        });
    });
}
</script>
</body>
</html>