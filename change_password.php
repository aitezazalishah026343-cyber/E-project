<?php
include "config/db.php";
include "includes/helpers.php";
requireLogin("login.php");

$message = "";
$messageType = "danger";

if (isset($_POST['submit'])) {
    $currentPassword = '';
    if (isset($_POST['current_password'])) {
        $currentPassword = $_POST['current_password'];
    }
    $newPassword = '';
    if (isset($_POST['new_password'])) {
        $newPassword = $_POST['new_password'];
    }
    $confirmPassword = '';
    if (isset($_POST['confirm_password'])) {
        $confirmPassword = $_POST['confirm_password'];
    }

    if ($currentPassword == '' || strlen($newPassword) < 8 || $newPassword != $confirmPassword) {
        $message = "New password must be at least 8 characters and match the confirmation.";
    } else {
        $userId = $_SESSION['user_id'];
        $res = mysqli_query($conn, "SELECT password FROM users WHERE id = '$userId'");
        $user = false;
        if ($res) {
            $user = mysqli_fetch_array($res);
        }

        if ($user && password_verify($currentPassword, $user['password'])) {
            $hashed = mysqli_real_escape_string($conn, password_hash($newPassword, PASSWORD_DEFAULT));
            $update = mysqli_query($conn, "UPDATE users SET password = '$hashed' WHERE id = '$userId'");

            if ($update) {
                session_regenerate_id(true);
                $message = "Password updated!";
                $messageType = "success";
            } else {
                $message = "Could not update password.";
            }
        } else {
            $message = "Current password is incorrect.";
        }
    }
}

$isAdmin = (isset($_SESSION['role']) && $_SESSION['role'] == 'admin');
$pageTitle = "Change Password - SOUND";
$basePath = "";
if ($isAdmin) {
    $activePage = "dashboard";
} else {
    $activePage = "account";
}
include "includes/header.php";
?>

<div class="row justify-content-center my-4">
    <div class="col-md-7 col-lg-5">
        <div class="card p-4">
            <h2 class="mb-4">Change Password</h2>

            <?php if ($message != '') { ?>
                <div class="alert alert-<?= e($messageType) ?>"><?= e($message) ?></div>
            <?php } ?>

            <form method="POST">
                <label class="form-label">Current Password</label>
                <input type="password" name="current_password" class="form-control mb-3" required>

                <label class="form-label">New Password</label>
                <input type="password" name="new_password" class="form-control mb-3" minlength="8" required>

                <label class="form-label">Confirm New Password</label>
                <input type="password" name="confirm_password" class="form-control mb-4" minlength="8" required>

                <button type="submit" name="submit" class="btn btn-primary w-100">Update Password</button>
            </form>

            <div class="d-flex gap-2 mt-3">
                <?php if ($isAdmin) { ?>
                    <a href="admin/dashboard.php" class="btn btn-outline-accent flex-fill">Dashboard</a>
                <?php } else { ?>
                    <a href="user/profile.php" class="btn btn-outline-accent flex-fill">My Profile</a>
                <?php } ?>
                <a href="index.php" class="btn btn-outline-light flex-fill">Home</a>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
