
<?php
session_start();

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    require_once "../includes/conn.php";

    $username         = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password         = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $invite_input     = mysqli_real_escape_string($conn, trim($_POST['invite_code']));

    if (empty($username) || empty($password) || empty($confirm_password) || empty($invite_input)) {
        $error = "Please fill in all fields.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        // Check invite code (must exist, not yet used)
        $code_check = mysqli_query($conn,
            "SELECT * FROM invite_codes WHERE code='$invite_input' AND used=0"
        );

        if (mysqli_num_rows($code_check) === 0) {
            $error = "Invalid or already used invite code.";
        } else {
            $code_row = mysqli_fetch_assoc($code_check);

            // Check username uniqueness
            $check = mysqli_query($conn, "SELECT admin_id FROM admins WHERE username='$username'");
            if (mysqli_num_rows($check) > 0) {
                $error = "Username already exists.";
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $ins = mysqli_query($conn,
                    "INSERT INTO admins (username, password) VALUES ('$username', '$hashed')"
                );
                if ($ins) {
                    // Mark the invite code as used
                    $new_admin_id = mysqli_insert_id($conn);
                    mysqli_query($conn,
                        "UPDATE invite_codes SET used=1, used_by='$username', used_at=NOW()
                         WHERE code_id={$code_row['code_id']}"
                    );
                    $success = "Account created! You can now log in.";
                } else {
                    $error = "Registration failed: " . mysqli_error($conn);
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2NE1 Admin |Register</title>
    <?php
    $css_depth = '../';
    include "../includes/css.php";
    ?>
</head>
<body class="login-page">

    <div class="login-bg"></div>

    <div class="reg-box">

        <div class="reg-logo">2NE1</div>
        <div class="reg-sub">Create Admin Account</div>

        <?php if ($error): ?>
            <div class="alert-2ne1 error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert-2ne1 success">
                <i class="fa-solid fa-circle-check"></i>
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <label class="form-label-2ne1">Invite Code</label>
            <input type="text" class="form-control-2ne1" name="invite_code"
                   placeholder="Enter your invite code" required
                   value="<?php echo htmlspecialchars($_POST['invite_code'] ?? ''); ?>">

            <label class="form-label-2ne1">Username</label>
            <input type="text" class="form-control-2ne1" name="username" required
                   value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">

            <label class="form-label-2ne1">Password</label>
            <input type="password" class="form-control-2ne1" name="password" required>

            <label class="form-label-2ne1">Confirm Password</label>
            <input type="password" class="form-control-2ne1" name="confirm_password" required>

            <button type="submit" name="register" class="btn-login">
                REGISTER
            </button>
        </form>

        <div class="back-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>

    </div>

    <?php
    $css_depth = '../';
    include "../includes/js.php";
    ?>
</body>
</html>

