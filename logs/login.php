<?php
session_start();

// Prevent caching of login page
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

if (isset($_SESSION['admin_username'])) {
    header("Location: ../admin/dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    require_once "../includes/conn.php";

    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password_input = trim($_POST['password']);

    $result = mysqli_query($conn, "SELECT * FROM $tbl_admins WHERE username='$username'");

    if (mysqli_num_rows($result) === 1) {
        $admin = mysqli_fetch_assoc($result);
        $authenticated = false;

        if (password_verify($password_input, $admin['password'])) {
            $authenticated = true;
        } 
        else if ($admin['password'] === hash('sha256', $password_input)) {
            $authenticated = true;
            $new_hash = password_hash($password_input, PASSWORD_DEFAULT);
            mysqli_query($conn, "UPDATE $tbl_admins SET password='$new_hash' WHERE admin_id={$admin['admin_id']}");
        }

        if ($authenticated) {
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_id']       = $admin['admin_id'];
            header("Location: ../admin/dashboard.php");
            exit();
        } else {
            $error = "Invalid username or password.";
        }
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2NE1 Admin | Login</title>
    <?php
    $css_depth = '../';
    include "../includes/css.php";
    ?>
</head>
<body class="login-page">

    <div class="login-bg"></div>

    <div class="login-box">

        <div class="login-logo">
            <div class="wordmark">2NE1</div>
            <div class="tagline">Admin Portal</div>
        </div>

        <div class="login-divider"></div>
        <div class="login-title">Sign In</div>

        <?php if ($error): ?>
            <div class="alert-2ne1 error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <label class="form-label-2ne1">Username</label>
            <input type="text" class="form-control-2ne1" name="username" required autocomplete="username">

            <label class="form-label-2ne1">Password</label>
            <input type="password" class="form-control-2ne1" name="password" required autocomplete="current-password">

            <button type="submit" name="login" class="btn-login">
                LOGIN
            </button>
        </form>

        <div class="register-link">
            No account? <a href="register.php">Register here</a>
        </div>

    </div>

    <?php
    $css_depth = '../';
    include "../includes/js.php";
    ?>
</body>
</html>