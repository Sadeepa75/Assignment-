<?php
// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Redirect to dashboard if logged in, otherwise redirect to login page
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: dashboard.php");
} else {
    header("Location: login.php");
}
exit;
?>
