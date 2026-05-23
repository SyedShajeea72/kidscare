<?php
session_start();
include('../includes/db.php');
include('../includes/functions.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username and password are required!';
    } else {
        // Check admin credentials
        $stmt = $conn->prepare("SELECT id, username, password FROM admins WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $admin = $result->fetch_assoc();
            if (verifyPassword($password, $admin['password'])) {
                // Login successful
                setAdminSession($admin['id'], $admin['username']);
                header("Location: dashboard.php");
                exit();
            } else {
                $error = 'Invalid password!';
            }
        } else {
            $error = 'Invalid username!';
        }
        $stmt->close();
    }
}

// Redirect to login if already logged in
if (isAdminLoggedIn()) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - KidsCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body style="background: linear-gradient(135deg, #E8F4F8 0%, #FFF0F6 100%); min-height: 100vh; display: flex; align-items: center;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card" style="border: none; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.1);">
                    <div class="card-body p-5">
                        <!-- Logo -->
                        <div style="text-align: center; margin-bottom: 30px;">
                            <div style="font-size: 3rem; margin-bottom: 10px;">🏫</div>
                            <h2 style="color: var(--primary); font-weight: 700;">KidsCare Admin</h2>
                            <p style="color: #7F8C8D; margin-bottom: 0;">Management Dashboard</p>
                        </div>

                        <!-- Error Alert -->
                        <?php if ($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>❌ Error!</strong> <?php echo htmlspecialchars($error); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <!-- Login Form -->
                        <form method="POST">
                            <div class="mb-4">
                                <label for="username" class="form-label" style="font-weight: 600;">Username</label>
                                <input type="text" class="form-control" id="username" name="username" placeholder="Enter username" required>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label" style="font-weight: 600;">Password</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100" style="padding: 12px; font-weight: 600; border-radius: 10px;">🔓 Login</button>
                        </form>

                        <!-- Demo Credentials -->
                        <div style="background: #F8F9FA; padding: 15px; border-radius: 10px; margin-top: 25px; font-size: 0.9rem;">
                            <p style="color: var(--primary); font-weight: 600; margin-bottom: 8px;">📝 Demo Credentials:</p>
                            <p style="margin: 5px 0;"><strong>Username:</strong> admin</p>
                            <p style="margin: 5px 0;"><strong>Password:</strong> admin123</p>
                        </div>

                        <!-- Back to Home -->
                        <div style="text-align: center; margin-top: 20px;">
                            <a href="../index.php" style="color: var(--primary); text-decoration: none; font-weight: 600;">← Back to Home</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
