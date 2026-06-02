<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Checks if the admin is logged in.
 * If not logged in, redirects to login.php.
 */
function check_admin_login() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header("Location: login.php");
        exit;
    }
}

/**
 * Checks if the user is already logged in.
 * If logged in, redirects to the dashboard.
 * Used on the login page to prevent double login.
 */
function check_already_logged_in() {
    if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
        header("Location: dashboard.php");
        exit;
    }
}
?>
