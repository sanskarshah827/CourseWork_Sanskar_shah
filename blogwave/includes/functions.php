<?php
// Start session
session_start();

// Simple security functions
function escape($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if ($_SESSION['role'] != 'admin') {
        die("Admin access only");
    }
}
?>