<?php
require 'config.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$articleId = (int)$_GET['id'];
$stmt = $mysqli->prepare("SELECT articles.*, users.username 
                         FROM articles 
                         JOIN users ON articles.poster_id = users.id 
                         WHERE articles.id = ?");
$stmt->bind_param('i', $articleId);
$stmt->execute();
$article = $stmt->get_result()->fetch_assoc();

if (!$article) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="<?= htmlspecialchars(mb_substr($article['content'], 0, 160)) ?>" />
    <meta name="author" content="<?= htmlspecialchars($article['username']) ?>" />
    <title><?= htmlspecialchars($article['title']) ?> | 24Motorsports</title>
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
            background-color: #545454;
            color: var(--light-accent);
        }

        .masthead {
            background-image: url('assets/img/nE9KQ1U.jpg') !important;
            background-position: center 30%;
        }

        /* Navigation */
        .navbar {
            background-color: var(--main-accent) !important;
        }

        .navbar-brand,
        .nav-link {
            color: var(--text-light) !important;
        }

        .nav-link:hover {
            color: var(--main-dark) !important;
        }

        /* Article Content */
        .article-content {
            color: var(--light-accent);
            line-height: 1.8;
            font-size: 1.1rem;
        }

        .article-header {
            color: var(--light-accent) !important;
            border-bottom: 2px solid var(--main-accent);
            padding-bottom: 15px;
            margin-bottom: 30px;
            
        }

        /* Footer */
        footer {
            background-color: var(--main-accent);
        }

        .fa-circle {
            color: var(--main-dark) !important;
        }

        /* Back button */
        .btn-back {
            color: var(--light-accent);
            border-color: var(--light-accent);
        }
        .btn-back:hover {
            background-color: var(--light-accent);
            color: var(--main-dark);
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
                        <h1><?= htmlspecialchars($article['title']) ?></h1>
                        <span class="subheading">By <?= htmlspecialchars($article['username']) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content-->
    <div class="container px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-md-10 col-lg-8 col-xl-7">
                <article>
                    <div class="article-header">
                        <div class="text-muted mb-3" >
                            Published on <?= date('F j, Y', strtotime($article['created_at'])) ?>
                        </div>
                    </div>
                    
                    <div class="article-content">
                        <?= nl2br(htmlspecialchars($article['content'])) ?>
                    </div>
                    
                    <div class="mt-5">
                        <a href="index.php" class="btn btn-back btn-outline-light">
                            ← Back to Articles
                        </a>
                    </div>
                </article>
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