<?php
// Start session
session_start();

// If no user status is set, redirect to login
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}
?>