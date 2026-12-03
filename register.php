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
$first_name = "";
$last_name = "";
$email = "";
$address = "";
$phone = "";

if (isset($_POST['submit'])) {
    $first_name = isset($_POST['first_name']) ? $_POST['first_name'] : '';
    $last_name = isset($_POST['last_name']) ? $_POST['last_name'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $address = isset($_POST['address']) ? $_POST['address'] : '';
    $phone = isset($_POST['phone']) ? $_POST['phone'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($first_name == '' || $last_name == '' || $email == '' || $password == '') {
        $error = "All required fields must be filled.";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email address.";
    } else if ($phone != '' && !preg_match('/^[0-9+\-\s]{7,20}$/', $phone)) {
        $error = "Enter a valid phone number.";
    } else if (strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";
    } else {
        $safeEmail = mysqli_real_escape_string($conn, $email);
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$safeEmail' LIMIT 1");

        if ($check && mysqli_num_rows($check) > 0) {
            $error = "This email is already registered.";
        } else {
            $res = mysqli_query($conn, "SELECT COALESCE(MAX(id), 0) + 1 AS next_id FROM users");
            $num = 1;
            if ($res) {
                $numRow = mysqli_fetch_array($res);
                $num = $numRow['next_id'];
            }

            do {
                $user_id = "user_" . $num;
                $chk = mysqli_query($conn, "SELECT id FROM users WHERE user_id = '$user_id' LIMIT 1");
                $taken = ($chk && mysqli_num_rows($chk) > 0);
                $num++;
            } while ($taken);

            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $role = "user";

            $safeFirst = mysqli_real_escape_string($conn, $first_name);
            $safeLast = mysqli_real_escape_string($conn, $last_name);
            $safeAddress = mysqli_real_escape_string($conn, $address);
            $safePhone = mysqli_real_escape_string($conn, $phone);
            $safeHashed = mysqli_real_escape_string($conn, $hashed);

            $insertQuery = "INSERT INTO users (user_id, first_name, last_name, email, password, address, phone, role)
                            VALUES ('$user_id', '$safeFirst', '$safeLast', '$safeEmail', '$safeHashed', '$safeAddress', '$safePhone', '$role')";

            if (mysqli_query($conn, $insertQuery)) {
                header("Location: login.php?registered=1");
                die();
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}

$pageTitle = "Register - SOUND Entertainment";
$basePath = "";
include "includes/header.php";
?>

<div class="row justify-content-center my-4">
    <div class="col-md-8 col-lg-6">
        <div class="card p-4 p-md-5">
            <h2 class="fw-bold mb-1 text-center">Create Account</h2>
            <p class="text-muted small text-center mb-4">Join SOUND to rate music and write reviews</p>

            <?php if ($error) { ?>
                <div class="alert alert-danger"><?= e($error) ?></div>
            <?php } ?>

            <form method="POST" action="register.php">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">First Name *</label>
                        <input name="first_name" class="form-control" required value="<?= e($first_name) ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Last Name *</label>
                        <input name="last_name" class="form-control" required value="<?= e($last_name) ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" required
                               placeholder="you@example.com" value="<?= e($email) ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control"
                               placeholder="Optional" value="<?= e($phone) ?>">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control"
                               placeholder="Optional" value="<?= e($address) ?>">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Password (min 8 characters) *</label>
                        <input type="password" name="password" class="form-control" minlength="8" required>
                    </div>

                    <div class="col-12 mt-3">
                        <button type="submit" name="submit" class="btn btn-primary w-100 py-2">Create Account</button>
                    </div>
                </div>
            </form>

            <p class="text-center text-muted small mt-4 mb-0">
                Already have an account? <a href="login.php" class="link-accent fw-semibold">Login</a>
            </p>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
