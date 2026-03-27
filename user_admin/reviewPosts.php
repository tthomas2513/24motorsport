<?php
require '../config.php';
if (!isAdmin()) die("Access denied");

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reject'])) {
    $id = intval($_POST['id']);
    $reason = $mysqli->real_escape_string($_POST['reason']);
    $mysqli->query("UPDATE articles SET status = 'rejected', rejection_reason = '$reason' WHERE id = $id");
} elseif (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    $mysqli->query("UPDATE articles SET status = 'approved' WHERE id = $id");
}

// Fetch pending posts
$result = $mysqli->query("SELECT * FROM articles WHERE status = 'pending'");
$pending_posts = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Review Posts | <?= SITE_NAME ?></title>
    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />
    <!-- Font Awesome -->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <!-- Google fonts-->
    <link href="https://fonts.googleapis.com/css?family=Lora:400,700,400italic,700italic" rel="stylesheet" type="text/css" />
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800" rel="stylesheet" type="text/css" />
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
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

        .review-container {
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
        }

        .post-card {
            background-color: rgba(217, 217, 217, 0.1);
            border: 1px solid var(--light-accent);
            border-radius: 5px;
            margin-bottom: 1.5rem;
            padding: 1.5rem;
        }

        .post-card h5 {
            color: var(--light-accent);
            font-weight: 600;
        }

        .post-card p {
            color: var(--light-accent);
            opacity: 0.9;
        }

        .btn-approve {
            background-color: #28a745;
            border-color: #28a745;
            color: white;
        }

        .btn-approve:hover {
            background-color: #218838;
            border-color: #218838;
        }

        .btn-reject {
            background-color: var(--main-accent);
            border-color: var(--main-accent);
            color: white;
        }

        .btn-reject:hover {
            background-color: #e04a4a;
            border-color: #e04a4a;
        }

        .btn-back {
            background-color: var(--light-accent);
            border-color: var(--light-accent);
            color: var(--main-dark);
        }

        .btn-back:hover {
            background-color: #c0c0c0;
            border-color: #c0c0c0;
        }

        .modal-content {
            background-color: var(--main-dark);
            border: 1px solid var(--light-accent);
        }

        .modal-header {
            border-bottom: 1px solid var(--light-accent);
        }

        .modal-footer {
            border-top: 1px solid var(--light-accent);
        }

        .form-control {
            background-color: rgba(217, 217, 217, 0.1);
            border: 1px solid var(--light-accent);
            color: var(--light-accent);
        }

        .form-control:focus {
            background-color: rgba(217, 217, 217, 0.2);
            border-color: var(--main-accent);
            box-shadow: 0 0 0 0.25rem rgba(255, 87, 87, 0.25);
            color: var(--light-accent);
        }

        .alert-info {
            background-color: rgba(23, 162, 184, 0.2);
            border-color: var(--light-accent);
            color: var(--light-accent);
        }
    </style>
</head>
<body>
    <?php include '../assets/header.php'; ?>

    <main class="container px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-md-10 col-lg-8 col-xl-7">
                <div class="review-container">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h1>Pending Posts</h1>
                        <a href="../index.php" class="btn btn-back">
                            <i class="bi bi-arrow-left"></i> Back to Home
                        </a>
                    </div>

                    <?php if (empty($pending_posts)): ?>
                        <div class="alert alert-info">No pending posts to review.</div>
                    <?php else: ?>
                        <?php foreach ($pending_posts as $post): ?>
                            <div class="post-card">
                                <h5><?= htmlspecialchars($post['title']) ?></h5>
                                <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>
                                <div class="d-flex gap-2">
                                    <a href="?approve=<?= $post['id'] ?>" class="btn btn-approve">Approve</a>
                                    <button class="btn btn-reject" data-bs-toggle="modal" data-bs-target="#rejectModal<?= $post['id'] ?>">
                                        Reject
                                    </button>
                                </div>

                                <!-- Reject Modal -->
                                <div class="modal fade" id="rejectModal<?= $post['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form method="POST">
                                                <input type="hidden" name="id" value="<?= $post['id'] ?>">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" style="color: var(--light-accent)">Reject Post</h5>
                                                </div>
                                                <div class="modal-body">
                                                    <label class="form-label">Reason:</label>
                                                    <textarea name="reason" class="form-control" rows="3" required></textarea>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" name="reject" class="btn btn-reject">Confirm Reject</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <?php include '../assets/footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>