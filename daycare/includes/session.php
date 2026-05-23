<?php
// Session Management

session_start();

// Check if admin is logged in
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_username']);
}

// Require admin login
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header("Location: ../admin/login.php");
        exit();
    }
}

// Logout admin
function logoutAdmin() {
    session_destroy();
    header("Location: ../admin/login.php");
    exit();
}

// Set admin session
function setAdminSession($id, $username) {
    $_SESSION['admin_id'] = $id;
    $_SESSION['admin_username'] = $username;
}
?>
