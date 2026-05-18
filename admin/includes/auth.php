<?php
session_start();

// Ensure the user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Ensure $pdo is available
if (!isset($pdo)) {
    require_once __DIR__ . '/../../includes/db.php';
}
?>
