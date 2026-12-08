<?php
session_start();
include "config/db.php";
include "includes/helpers.php";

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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #0b0d13;
            --card-bg: #131722;
            --input-bg: #1a2030;
            --border-subtle: rgba(255, 255, 255, 0.09);
            --accent: #7c5cff;
            --accent-hover: #6847f5;
            --text-muted: #9aa3b8;
        }

        body {
            min-height: 100vh;
            background: radial-gradient(circle at top, rgba(124, 92, 255, 0.16), transparent 45%), var(--bg-dark);
            color: #f3f5fa;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .auth-card {
            width: 100%;
            max-width: 440px;
            background: var(--card-bg);
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            font-size: 0.85rem;
            color: #b8a6ff;
            background: rgba(124, 92, 255, 0.12);
            border: 1px solid rgba(124, 92, 255, 0.28);
            padding: 0.35rem 0.75rem;
            border-radius: 999px;
        }

        .form-label {
            font-size: 0.875rem;
            font-weight: 500;
            color: #d6dce9;
        }

        .form-control {
            background-color: var(--input-bg);
            border: 1px solid var(--border-subtle);
            color: #ffffff;
            padding: 0.65rem 0.85rem;
            border-radius: 10px;
        }

        .form-control:focus {
            background-color: var(--input-bg);
            color: #ffffff;
            border-color: var(--accent);
            box-shadow: 0 0 0 0.2rem rgba(124, 92, 255, 0.2);
        }

        .form-control::placeholder {
            color: #6f7891;
        }

        .text-muted-custom {
            color: var(--text-muted);
        }

        .btn-accent {
            background-color: var(--accent);
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 10px;
            transition: background-color 0.15s ease, transform 0.1s ease;
        }

        .btn-accent:hover {
            background-color: var(--accent-hover);
            color: #fff;
        }

        .btn-accent:active {
            transform: scale(0.99);
        }

        .link-accent {
            color: #a893ff;
            text-decoration: none;
        }

        .link-accent:hover {
            color: #c4b5ff;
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