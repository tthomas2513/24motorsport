<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // MySQLi query
    $stmt = $mysqli->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];  // Matches your config's `currentUserRole()`
        header('Location: index.php');
        exit;
    } else {
        $error = "Invalid credentials!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Login to 24Motorsports" />
    <meta name="author" content="" />
    <title>Login | 24Motorsports</title>
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <!-- Font Awesome icons (free version)-->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <!-- Google fonts-->
    <link href="https://fonts.googleapis.com/css?family=Lora:400,700,400italic,700italic" rel="stylesheet" type="text/css" />
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800" rel="stylesheet" type="text/css" />
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="css/styles.css" rel="stylesheet" />
    <style>
        <?= GLOBAL_CSS ?>
        :root {
            --main-dark: #545454;
            --main-accent: #ff5757;
            --light-accent: #d9d9d9;
            --text-light: #f8f9fa;
        }

        body {
            background-color: var(--main-dark);
            color: var(--light-accent);
        }

        .masthead {
            background-image: url('assets/img/24.png') !important;
            background-position: center 30%;
        }

        .login-container {
            background-color: rgba(84, 84, 84, 0.9);
            border-radius: 10px;
            padding: 30px;
            margin-top: 50px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
            border-left: 3px solid var(--main-accent);
        }

        h2 {
            color: var(--light-accent);
            margin-bottom: 20px;
            border-bottom: 1px solid var(--main-accent);
            padding-bottom: 10px;
        }

        .form-control {
            background-color: rgba(217, 217, 217, 0.1);
            border: 1px solid var(--light-accent);
            color: var(--light-accent);
        }

        .form-control:focus {
            background-color: rgba(217, 217, 217, 0.2);
            color: var(--light-accent);
            border-color: var(--main-accent);
            box-shadow: 0 0 0 0.25rem rgba(255, 87, 87, 0.25);
        }

        .btn-primary {
            background-color: var(--main-accent);
            border-color: var(--main-accent);
        }

        .btn-primary:hover {
            background-color: #e04a4a;
            border-color: #e04a4a;
        }

        .alert-danger {
            background-color: rgba(255, 87, 87, 0.2);
            border-color: var(--main-accent);
            color: var(--light-accent);
        }

        .test-credentials {
            color: var(--light-accent);
            opacity: 0.8;
            font-size: 0.9rem;
        }

        .test-credentials strong {
            color: var(--main-accent);
        }
    </style>
</head>
<body>
    <?php include 'assets/header.php'; ?>

    <!-- Page Header-->
    <header class="masthead">
        <div class="container position-relative px-4 px-lg-5">
            <div class="row gx-4 gx-lg-5 justify-content-center">
                <div class="col-md-10 col-lg-8 col-xl-7">
                    <div class="site-heading text-white">
                        <h1 style="visibility: hidden;">24Motorsports</h1>
                        <span class="subheading" style="visibility: hidden;">The Pulse of Racing</span>
                        <span class="subheading" >The Pulse of Racing</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content-->
    <div class="container px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="login-container">
                    <h2>Login</h2>
                    <?php if (isset($error)) echo "<div class='alert alert-danger mb-3'>$error</div>"; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <input type="text" name="username" placeholder="Username" required class="form-control">
                        </div>
                        <div class="mb-3">
                            <input type="password" name="password" placeholder="Password" required class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>

    <?php include 'assets/footer.php'; ?>

    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS-->
    <script src="js/scripts.js"></script>
</body>
</html>