<?php
require '../config.php';

// Only posters allowed
if (!isPoster()) {
    header('Location: ../index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $mysqli->real_escape_string($_POST['title']);
    $content = $mysqli->real_escape_string($_POST['content']);
    $poster_id = $_SESSION['user_id'];

    $query = "INSERT INTO articles (title, content, poster_id, status) 
          VALUES ('$title', '$content', $poster_id, 'pending')";
    $mysqli->query($query);
    header('Location: ../index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Create new article - 24Motorsports" />
    <title>New Article | <?= SITE_NAME ?></title>
    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />
    <!-- Font Awesome -->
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
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .article-container {
            background-color: rgba(84, 84, 84, 0.9);
            border-radius: 8px;
            padding: 2rem;
            margin-top: 2rem;
            border-left: 3px solid var(--main-accent);
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.3);
        }

        h1 {
            color: var(--light-accent);
            border-bottom: 1px solid var(--main-accent);
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .form-control {
            background-color: rgba(217, 217, 217, 0.1);
            border: 1px solid var(--light-accent);
            color: var(--light-accent);
            margin-bottom: 1rem;
        }

        .form-control:focus {
            background-color: rgba(217, 217, 217, 0.2);
            border-color: var(--main-accent);
            box-shadow: 0 0 0 0.25rem rgba(255, 87, 87, 0.25);
            color: var(--light-accent);
        }

        .btn-racing {
            background-color: var(--main-accent);
            border-color: var(--main-accent);
            color: white;
            font-weight: 600;
            padding: 0.5rem 1.5rem;
            transition: all 0.3s ease;
        }

        .btn-racing:hover {
            background-color: #e04a4a;
            border-color: #e04a4a;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <?php include '../assets/header.php'; ?>

    <!-- Main Content -->
    <main class="container px-4 px-lg-5 flex-grow-1">
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-md-10 col-lg-8 col-xl-7">
                <div class="article-container">
                    <h1>Create New Article</h1>
                    <form method="POST">
                        <div class="mb-3">
                            <input type="text" name="title" class="form-control form-control-lg" placeholder="Article Title" required>
                        </div>
                        <div class="mb-3">
                            <textarea name="content" class="form-control" placeholder="Your content here..." rows="8" required></textarea>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-racing">Publish Article</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <?php include '../assets/footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>