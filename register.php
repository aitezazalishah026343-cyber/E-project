<?php
session_start();
include "config/db.php";

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard.php");
        die();
    } else {
        header("Location: index.php");
        die();
    }
}

$error = "";
$first_name = "";
$last_name = "";
$email = "";

if (isset($_POST['submit'])) {
    if (isset($_POST['first_name'])) {
        $first_name = $_POST['first_name'];
    }
    if (isset($_POST['last_name'])) {
        $last_name = $_POST['last_name'];
    }
    if (isset($_POST['email'])) {
        $email = $_POST['email'];
    }
    $password = "";
    if (isset($_POST['password'])) {
        $password = $_POST['password'];
    }

    if ($first_name == '' || $last_name == '' || $email == '' || $password == '') {
        $error = "All required fields must be filled.";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email address.";
    } else if (strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";
    } else {
        $safeEmail = mysqli_real_escape_string($conn, $email);
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$safeEmail' LIMIT 1");

        if ($check && mysqli_num_rows($check) > 0) {
            $error = "This email is already registered.";
        } else {
            $num = 1;
            $maxRes = mysqli_query($conn, "SELECT MAX(id) AS max_id FROM users");
            if ($maxRes && mysqli_num_rows($maxRes) > 0) {
                $maxRow = mysqli_fetch_array($maxRes);
                if (isset($maxRow['max_id']) && $maxRow['max_id'] != '') {
                    $num = $maxRow['max_id'] + 1;
                }
            }

            $user_id = "user_" . $num;
            $chkCode = mysqli_query($conn, "SELECT id FROM users WHERE user_id = '$user_id' LIMIT 1");
            while ($chkCode && mysqli_num_rows($chkCode) > 0) {
                $num++;
                $user_id = "user_" . $num;
                $chkCode = mysqli_query($conn, "SELECT id FROM users WHERE user_id = '$user_id' LIMIT 1");
            }

            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $role = "user";

            $safeUserId = mysqli_real_escape_string($conn, $user_id);
            $safeFirst  = mysqli_real_escape_string($conn, $first_name);
            $safeLast   = mysqli_real_escape_string($conn, $last_name);
            $safePass   = mysqli_real_escape_string($conn, $hashed);

            $insertSql = "INSERT INTO users (user_id, first_name, last_name, email, password, role)
                          VALUES ('$safeUserId', '$safeFirst', '$safeLast', '$safeEmail', '$safePass', '$role')";

            if (mysqli_query($conn, $insertSql)) {
                header("Location: login.php?registered=1");
                die();
            } else {
                $error = "Registration failed. Please try again.";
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
    <title>Register - SOUND Entertainment</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background-color: #000000;
            color: #6C7293;
            font-family: "Open Sans", sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
        }

        h1, h2, h3, .h3 {
            font-family: "Roboto", sans-serif;
            font-weight: 700;
            color: #ffffff;
        }

        .auth-card {
            width: 100%;
            max-width: 540px;
            background-color: #191C24;
            border: 1px solid #000000;
            border-radius: 5px;
        }

        .brand-badge {
            display: inline-block;
            font-family: "Roboto", sans-serif;
            font-weight: 700;
            letter-spacing: 1px;
            font-size: 13px;
            color: #EB1616;
            background-color: #000000;
            border: 1px solid #EB1616;
            padding: 6px 14px;
            border-radius: 20px;
        }

        .form-label {
            font-size: 14px;
            font-weight: 500;
            color: #ffffff;
        }

        .form-control {
            background-color: #000000;
            border: 1px solid #000000;
            color: #6C7293;
            padding: 10px 12px;
            border-radius: 5px;
        }

        .form-control:focus {
            background-color: #000000;
            color: #ffffff;
            border-color: #f58b8b;
            box-shadow: 0 0 0 .25rem rgba(235, 22, 22, 0.25);
        }

        .form-control::placeholder {
            color: #6C7293;
        }

        .text-muted-custom {
            color: #6C7293;
        }

        .btn-accent {
            background-color: #EB1616;
            border: 1px solid #EB1616;
            color: #ffffff;
            font-weight: 600;
            border-radius: 5px;
            transition: .5s;
        }

        .btn-accent:hover,
        .btn-accent:focus {
            background-color: #c81313;
            border-color: #bc1212;
            color: #ffffff;
            box-shadow: 0 0 0 .25rem rgba(238, 57, 57, 0.5);
        }

        .link-accent {
            color: #EB1616;
            text-decoration: none;
        }

        .link-accent:hover {
            color: #bc1212;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="auth-card p-4 p-sm-5">
        <div class="text-center mb-4">
            <span class="brand-badge mb-3">SOUND ENTERTAINMENT</span>
            <h1 class="h3 fw-bold mb-1">Create Account</h1>
            <p class="text-muted-custom small mb-0">Join SOUND to rate music and write reviews</p>
        </div>

        <?php if ($error != "") { ?>
            <div class="alert alert-danger py-2 px-3 small" role="alert">
                <?php echo $error; ?>
            </div>
        <?php } ?>

        <form method="POST" action="register.php" novalidate>
            <div class="row g-3">
                <div class="col-sm-6">
                    <label for="first_name" class="form-label">First Name *</label>
                    <input
                        type="text"
                        id="first_name"
                        name="first_name"
                        class="form-control"
                        placeholder="Alex"
                        required
                        value="<?php echo $first_name; ?>"
                    >
                </div>

                <div class="col-sm-6">
                    <label for="last_name" class="form-label">Last Name *</label>
                    <input
                        type="text"
                        id="last_name"
                        name="last_name"
                        class="form-control"
                        placeholder="Rivera"
                        required
                        value="<?php echo $last_name; ?>"
                    >
                </div>

                <div class="col-12">
                    <label for="email" class="form-label">Email *</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        placeholder="you@example.com"
                        required
                        value="<?php echo $email; ?>"
                    >
                </div>

                <div class="col-12">
                    <label for="password" class="form-label">Password *</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        minlength="8"
                        placeholder="At least 8 characters"
                        required
                    >
                    <div class="form-text text-muted-custom">Minimum 8 characters.</div>
                </div>

                <div class="col-12 mt-3">
                    <button type="submit" name="submit" class="btn btn-accent w-100 py-2">
                        Create Account
                    </button>
                </div>
            </div>
        </form>

        <p class="text-center text-muted-custom small mt-4 mb-0">
            Already have an account? <a href="login.php" class="link-accent fw-semibold">Login</a>
        </p>
    </div>
</body>
</html>