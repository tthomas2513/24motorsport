<!-- Navigation-->
        <nav class="navbar navbar-expand-lg navbar-dark" id="mainNav">
            <div class="container px-4 px-lg-5">
                <a class="navbar-brand" href="index.php">
                    <img src="assets/img/24.png" alt="24Motorsports" height="30" class="d-inline-block align-top me-2">
                    24Motorsports
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarResponsive">
                    <ul class="navbar-nav ms-auto py-4 py-lg-0">
                        <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="index.php">Home</a></li>
                        <?php if (isLoggedIn()): ?>
                            <?php if (isPoster()): ?>
                                <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="user_poster/createArticle.php">New Post</a></li>
                            <?php endif; ?>
                            <?php if (isAdmin()): ?>
                                <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="user_admin/reviewPosts.php">Review Posts</a></li>
                            <?php endif; ?>
                            <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="logout.php">Logout</a></li>
                        <?php else: ?>
                            <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="login.php">Login</a></li>
                            <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="register.php">Register</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>