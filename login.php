<?php
session_start();
include "config/db.php";
include "includes/helpers.php";

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: index.php");
    }
    die();
}

$error = "";
$email = "";

if (isset($_POST['submit'])) {
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    $safeEmail = mysqli_real_escape_string($conn, $email);
    $res = mysqli_query(
        $conn,
        "SELECT id, user_id, first_name, last_name, email, password, role
         FROM users WHERE email = '$safeEmail' LIMIT 1"
    );

    if ($res && mysqli_num_rows($res) > 0) {
        $user = mysqli_fetch_array($res);
        if (password_verify($password, $user['password'])) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_code'] = $user['user_id'];
            $_SESSION['fName'] = $user['first_name'];
            $_SESSION['lName'] = $user['last_name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: index.php");
            }
            die();
        } else {
            $error = "Invalid email or password.";
        }
    } else {
        $error = "Invalid email or password.";
    }
}

$pageTitle = "Login - SOUND Entertainment";
$basePath = "";
include "includes/header.php";
?>

<div class="row justify-content-center my-4">
    <div class="col-md-7 col-lg-5">
        <div class="card p-4 p-md-5">
            <h2 class="fw-bold mb-1 text-center">Sign In</h2>
            <p class="text-muted small text-center mb-4">Log in to your SOUND account</p>

            <?php if (isset($_GET['registered'])) { ?>
                <div class="alert alert-success">Account created. You can log in now.</div>
            <?php } ?>

            <?php if ($error) { ?>
                <div class="alert alert-danger"><?= e($error) ?></div>
            <?php } ?>

            <form method="POST" action="login.php">
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control"
                           placeholder="you@example.com" value="<?= e($email) ?>" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control"
                           placeholder="Your password" required>
                </div>

                <button type="submit" name="submit" class="btn btn-primary w-100 py-2">Login</button>
            </form>

            <p class="text-center text-muted small mt-4 mb-0">
                New here? <a href="register.php" class="link-accent fw-semibold">Create an account</a>
            </p>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
