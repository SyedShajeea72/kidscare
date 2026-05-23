<?php
include('../includes/session.php');
include('../includes/db.php');
include('../includes/functions.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit();
}

$username = sanitize($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    header('Location: login.php?error=' . urlencode('Username and password are required.'));
    exit();
}

$stmt = $conn->prepare('SELECT id, username, password FROM admins WHERE username = ? LIMIT 1');
$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows === 1) {
    $admin = $result->fetch_assoc();
    if (verifyPassword($password, $admin['password'])) {
        setAdminSession($admin['id'], $admin['username']);
        header('Location: dashboard.php');
        exit();
    }
}

header('Location: login.php?error=' . urlencode('Invalid username or password.'));
exit();
