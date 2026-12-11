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
$email = "";

if (isset($_POST['submit'])) {
    if (isset($_POST['email'])) {
        $email = $_POST['email'];
    }
    $password = "";
    if (isset($_POST['password'])) {
        $password = $_POST['password'];
    }

    if ($email == '' || $password == '') {
        $error = "Please enter both email and password.";
    } else {
        $safeEmail = mysqli_real_escape_string($conn, $email);
        $sql = "SELECT id, user_id, first_name, last_name, email, password, role
                FROM users WHERE email = '$safeEmail' LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_array($result);

            if (password_verify($password, $user['password'])) {
                session_regenerate_id(true);

                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_code'] = $user['user_id'];
                $_SESSION['fName']     = $user['first_name'];
                $_SESSION['lName']     = $user['last_name'];
                $_SESSION['email']     = $user['email'];
                $_SESSION['role']      = $user['role'];

                if ($user['role'] == 'admin') {
                    header("Location: admin/dashboard.php");
                    die();
                } else {
                    header("Location: index.php");
                    die();
                }
            } else {
                $error = "Invalid email or password.";
            }
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SOUND Entertainment</title>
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
            max-width: 440px;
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
            <h1 class="h3 fw-bold mb-1">Sign In</h1>
            <p class="text-muted-custom small mb-0">Log in to your SOUND account</p>
        </div>

        <?php if (isset($_GET['registered'])) { ?>
            <div class="alert alert-success py-2 px-3 small" role="alert">
                Account created. You can log in now.
            </div>
        <?php } ?>

        <?php if (isset($_GET['required'])) { ?>
            <div class="alert alert-warning py-2 px-3 small" role="alert">
                Please log in first to access the home page.
            </div>
        <?php } ?>

        <?php if ($error != "") { ?>
            <div class="alert alert-danger py-2 px-3 small" role="alert">
                <?php echo $error; ?>
            </div>
        <?php } ?>

        <form method="POST" action="login.php" novalidate>
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    placeholder="you@example.com"
                    value="<?php echo $email; ?>"
                    required
                >
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Your password"
                    required
                >
            </div>

            <button type="submit" name="submit" class="btn btn-accent w-100 py-2">
                Login
            </button>
        </form>

        <p class="text-center text-muted-custom small mt-4 mb-0">
            New here? <a href="register.php" class="link-accent fw-semibold">Create an account</a>
        </p>
    </div>
</body>
</html>