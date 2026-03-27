<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $mysqli->real_escape_string($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $mysqli->query("INSERT INTO users (username, password, role) 
                   VALUES ('$username', '$password', 'poster')");
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Register for 24Motorsports" />
    <meta name="author" content="" />
    <title>Register | 24Motorsports</title>
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <!-- Font Awesome icons (free version)-->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <!-- Google fonts-->
    <link href="https://fonts.googleapis.com/css?family=Lora:400,700,400italic,700italic" rel="stylesheet" type="text/css" />
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800" rel="stylesheet" type="text/css" />
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
            
            min-height: 300px;
            background-image: url('assets/img/E_fRRUjX0AUix5N.jpg') !important;
            background-position: center 30%;
        }

        .register-container {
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
            margin-bottom: 15px;
        }

        .form-control:focus {
            background-color: rgba(217, 217, 217, 0.2);
            color: var(--light-accent);
            border-color: var(--main-accent);
            box-shadow: 0 0 0 0.25rem rgba(255, 87, 87, 0.25);
        }

        .btn-racing {
            background-color: var(--main-accent);
            border-color: var(--main-accent);
            color: white;
            width: 100%;
            padding: 10px;
            font-weight: bold;
        }

        .btn-racing:hover {
            background-color: #e04a4a;
            border-color: #e04a4a;
        }

        .login-link {
            color: var(--main-accent);
            text-decoration: none;
        }

        .login-link:hover {
            color: var(--light-accent);
            text-decoration: underline;
        }

        .form-text {
            margin-top: 20px;
            text-align: center;
            color: var(--light-accent);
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
                        <h1>24Motorsports</h1>
                        <span class="subheading">The Pulse of Racing</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content-->
    <div class="container px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="register-container">
                    <h2>Register as Poster</h2>
                    <form method="POST">
                        <div class="mb-3">
                            <input type="text" name="username" class="form-control" placeholder="Username" required>
                        </div>
                        <div class="mb-3">
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>
                        <button type="submit" class="btn btn-racing">Register</button>
                    </form>
                    <p class="form-text">Already have an account? <a href="login.php" class="login-link">Login</a></p>
                </div>
            </div>
        </div>
    </div>

    <?php include 'assets/footer.php'; ?>

    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>