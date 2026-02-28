<?php
// authentication bootstrap for protected pages
session_start();

// redirect user to login page if not authenticated
if (!isset($_SESSION['username'])) {
    header('Location: ../index.php');
    exit;
}

// optional: enforce admin role for pages under /admin
if (isset($_SESSION['user_role']) && $_SESSION['user_role'] !== 'Admin') {
    // if a non-admin somehow reaches an admin page, take them back to the reader dashboard
    header('Location: ../reader/dashboard.php');
    exit;
}
