<?php
session_start();

define('SITE_NAME', '24Motorsports');

// 3) Quick MySQLi connection (XAMPP defaults: root / no password)
$mysqli = new mysqli(
    'localhost',      // host
    'root',           // user
    '',               // password
    'motorsport_db'   // database name
);

// 4) Halt on error
if ($mysqli->connect_error) {
    die('DB Connect Error: ' . $mysqli->connect_error);
}

// 5) Helper functions for auth checks
function isLoggedIn(): bool {
    return !empty($_SESSION['user_id']);
}
function currentUserRole(): ?string {
    return $_SESSION['user_role'] ?? null;
}
function isPoster(): bool {
    return currentUserRole() === 'poster';
}
function isAdmin(): bool {
    return currentUserRole() === 'admin';
}

define('GLOBAL_CSS', '
    :root {
        --main-dark: #545454;
        --main-accent: #ff5757;
        --light-accent: #d9d9d9;
        --text-light: #f8f9fa;
    }
    /* Header Styles */
    .navbar {
        background-color: var(--main-accent) !important;
        padding: 0.5rem 0;
    }
    .navbar-brand, .nav-link {
        color: var(--text-light) !important;
    }
    .nav-link:hover {
        color: var(--main-dark) !important;
    }
    /* Footer Styles */
    footer {
        background-color: var(--main-accent) !important;
        padding: 2rem 0 !important;
        border-top: none !important;
    }
    .fa-circle {
        color: var(--main-dark) !important;
    }
    .text-muted {
        color: var(--text-light) !important;
    }
');
