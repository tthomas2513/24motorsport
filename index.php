<?php
require 'config.php';

// Fetch approved articles
$query = "SELECT articles.*, users.username 
          FROM articles 
          JOIN users ON articles.poster_id = users.id 
          WHERE status = 'approved'
          ORDER BY created_at DESC";
$result = $mysqli->query($query);
$articles = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Latest motorsport news and racing updates" />
    <meta name="author" content="" />
    <title>24Motorsports | Racing News</title>
    <link rel="icon" type="image/x-icon" href="assets/24.ico" />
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
            color: var(--main-dark);
        }

        .masthead {
            background-image: url('assets/img/racefansdotnet-7172831_HiRes.jpg') !important;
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

        /* Buttons */
        .btn-racing {
            background-color: var(--main-accent);
            border-color: var(--main-accent);
            color: white;
        }

        .btn-racing:hover {
            background-color: #e04a4a;
            border-color: #e04a4a;
        }

        /* Cards */
        .post-preview {
            border-left: 3px solid var(--main-accent);
            padding-left: 15px;
        }

        .post-title {
            color: var(--light-accent);
        }

        .post-subtitle {
            color: var(--light-accent);
            opacity: 0.9;
        }

        .post-meta {
            color: var(--light-accent) !important;
        }

        /* Footer */
        footer {
            background-color: var(--main-accent);
        }

        .fa-circle {
            color: var(--main-dark) !important;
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
            <div class="col-md-10 col-lg-8 col-xl-7">
                <?php if (empty($articles)): ?>
                    <div class="post-preview">
                        <h2 class="post-title">No articles yet</h2>
                        <h3 class="post-subtitle">Check back later for racing updates!</h3>
                    </div>
                <?php else: ?>
                    <?php foreach ($articles as $article): ?>
                        <div class="post-preview" onclick="window.location='article.php?id=<?= $article['id'] ?>'">
                            <h2 class="post-title"><?= htmlspecialchars($article['title']) ?></h2>
                            <p class="post-subtitle"><?= nl2br(htmlspecialchars(mb_substr($article['content'], 0, 200))) ?>...</p>
                            <p class="post-meta">Posted by <?= htmlspecialchars($article['username']) ?></p>
                        </div>
                        <hr class="my-4" />
                    <?php endforeach; ?>
                <?php endif; ?>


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