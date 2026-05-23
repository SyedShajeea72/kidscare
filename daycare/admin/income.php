<?php
include('../includes/session.php');
include('../includes/db.php');
include('../includes/functions.php');

requireAdminLogin();

$action = $_GET['action'] ?? 'list';
$message = '';
$error = '';

// Handle Add/Edit/Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_name = sanitize($_POST['student_name'] ?? '');
    $category = sanitize($_POST['category'] ?? '');
    $amount = floatval($_POST['amount'] ?? 0);
    $date = $_POST['date'] ?? '';
    $notes = sanitize($_POST['notes'] ?? '');

    if (empty($student_name) || empty($category) || empty($date)) {
        $error = 'Please fill all required fields!';
    } elseif ($action === 'add') {
        $stmt = $conn->prepare("INSERT INTO income (student_name, category, amount, date, notes) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdss", $student_name, $category, $amount, $date, $notes);
        if ($stmt->execute()) {
            $message = '✓ Income entry added successfully!';
            $action = 'list';
        } else {
            $error = 'Failed to add income entry!';
        }
        $stmt->close();
    } elseif ($action === 'edit' && !empty($_POST['id'])) {
        $id = intval($_POST['id']);
        $stmt = $conn->prepare("UPDATE income SET student_name=?, category=?, amount=?, date=?, notes=? WHERE id=?");
        $stmt->bind_param("ssdssi", $student_name, $category, $amount, $date, $notes, $id);
        if ($stmt->execute()) {
            $message = '✓ Income entry updated successfully!';
            $action = 'list';
        } else {
            $error = 'Failed to update income entry!';
        }
        $stmt->close();
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM income WHERE id=?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = '✓ Income entry deleted successfully!';
    } else {
        $error = 'Failed to delete income entry!';
    }
    $stmt->close();
    $action = 'list';
}

// Get income data for edit
$income = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = $conn->query("SELECT * FROM income WHERE id=$id");
    $income = $result->fetch_assoc();
    if (!$income) {
        $error = 'Income entry not found!';
        $action = 'list';
    }
}

// Get all income entries
$search_month = sanitize($_GET['month'] ?? '');
$query = "SELECT * FROM income";
if (!empty($search_month)) {
    $query .= " WHERE MONTH(date)=" . intval(substr($search_month, 5));
}
$query .= " ORDER BY date DESC";
$income_entries = $conn->query($query);

// Get monthly summary
$monthly_summary = $conn->query("SELECT DATE_FORMAT(date, '%M %Y') as month, SUM(amount) as total FROM income GROUP BY MONTH(date), YEAR(date) ORDER BY date DESC LIMIT 12");

// Get category summary
$category_summary = $conn->query("SELECT category, SUM(amount) as total FROM income GROUP BY category");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Income Management - KidsCare Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light" style="background: linear-gradient(90deg, var(--primary) 0%, #7FC3E8 100%); box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
        <div class="container-fluid">
            <a class="navbar-brand" href="#" style="color: white; font-weight: 700; font-size: 1.5rem;">🏫 KidsCare Admin</a>
            <div class="d-flex align-items-center">
                <span style="color: white; margin-right: 20px;">👤 <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid" style="margin-top: 30px; margin-bottom: 40px;">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                <div class="sidebar">
                    <div class="sidebar-title">📊 Menu</div>
                    <a href="dashboard.php" class="sidebar-link">Dashboard</a>
                    <a href="students.php" class="sidebar-link">Students</a>
                    <a href="income.php" class="sidebar-link active">Income</a>
                    <a href="expenditure.php" class="sidebar-link">Expenditure</a>
                    <a href="reports.php" class="sidebar-link">Reports</a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9">
                <?php if (!empty($message)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($action === 'list'): ?>
                    <!-- List View -->
                    <h2 style="color: var(--primary); font-weight: 700; margin-bottom: 30px;">💰 Income Management</h2>

                    <!-- Stats -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="stat-card pink">
                                <div style="font-size: 2rem;">📊</div>
                                <div class="stat-label">Total Income (This Month)</div>
                                <div class="stat-number" style="font-size: 1.8rem;">
                                    <?php
                                    $result = $conn->query("SELECT SUM(amount) as total FROM income WHERE MONTH(date)=MONTH(NOW())");
                                    $row = $result->fetch_assoc();
                                    echo formatCurrency($row['total'] ?? 0);
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="stat-card green">
                                <div style="font-size: 2rem;">🎯</div>
                                <div class="stat-label">Total Entries</div>
                                <div class="stat-number">
                                    <?php echo $conn->query("SELECT COUNT(*) as count FROM income")->fetch_assoc()['count']; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <form method="GET" class="d-flex gap-2">
                                        <input type="month" name="month" class="form-control" value="<?php echo htmlspecialchars($search_month); ?>">
                                        <button type="submit" class="btn btn-primary">🔍 Filter</button>
                                    </form>
                                </div>
                                <div class="col-md-4 text-end">
                                    <a href="income.php?action=add" class="btn btn-success">➕ Add Income</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">📈 Income by Category</div>
                                <div class="card-body">
                                    <table class="table mb-0">
                                        <?php
                                        $total = 0;
                                        while ($row = $category_summary->fetch_assoc()) {
                                            echo '<tr>';
                                            echo '<td><strong>' . htmlspecialchars($row['category']) . '</strong></td>';
                                            echo '<td class="text-end"><strong>' . formatCurrency($row['total']) . '</strong></td>';
                                            echo '</tr>';
                                            $total += $row['total'];
                                        }
                                        echo '<tr style="background: #F8F9FA; font-weight: 600;"><td><strong>Total</strong></td><td class="text-end"><strong>' . formatCurrency($total) . '</strong></td></tr>';
                                        ?>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">📅 Monthly Summary</div>
                                <div class="card-body">
                                    <table class="table mb-0 table-sm">
                                        <?php
                                        while ($row = $monthly_summary->fetch_assoc()) {
                                            echo '<tr>';
                                            echo '<td><strong>' . $row['month'] . '</strong></td>';
                                            echo '<td class="text-end"><strong>' . formatCurrency($row['total']) . '</strong></td>';
                                            echo '</tr>';
                                        }
                                        ?>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body" style="padding: 0;">
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Student Name</th>
                                            <th>Category</th>
                                            <th>Amount</th>
                                            <th>Date</th>
                                            <th>Notes</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if ($income_entries->num_rows > 0) {
                                            while ($row = $income_entries->fetch_assoc()) {
                                                echo '<tr>';
                                                echo '<td>' . htmlspecialchars($row['student_name']) . '</td>';
                                                echo '<td><span class="badge bg-info">' . htmlspecialchars($row['category']) . '</span></td>';
                                                echo '<td><strong>' . formatCurrency($row['amount']) . '</strong></td>';
                                                echo '<td>' . formatDate($row['date']) . '</td>';
                                                echo '<td>' . htmlspecialchars($row['notes']) . '</td>';
                                                echo '<td>';
                                                echo '<a href="income.php?action=edit&id=' . $row['id'] . '" class="btn btn-sm btn-warning">✏️ Edit</a> ';
                                                echo '<a href="income.php?delete=' . $row['id'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure?\')">🗑️ Delete</a>';
                                                echo '</td>';
                                                echo '</tr>';
                                            }
                                        } else {
                                            echo '<tr><td colspan="6" class="text-center text-muted">No income entries found</td></tr>';
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                <?php elseif ($action === 'add' || ($action === 'edit' && $income)): ?>
                    <!-- Form View -->
                    <h2 style="color: var(--primary); font-weight: 700; margin-bottom: 30px;"><?php echo ($action === 'add') ? '➕ Add Income' : '✏️ Edit Income'; ?></h2>

                    <div class="card">
                        <div class="card-body">
                            <form method="POST">
                                <?php if ($action === 'edit'): ?>
                                    <input type="hidden" name="id" value="<?php echo $income['id']; ?>">
                                <?php endif; ?>

                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <label for="student_name" class="form-label" style="font-weight: 600;">Student Name *</label>
                                        <input type="text" class="form-control" id="student_name" name="student_name" value="<?php echo $income['student_name'] ?? ''; ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="category" class="form-label" style="font-weight: 600;">Category *</label>
                                        <select class="form-select" id="category" name="category" required>
                                            <option value="">Select Category</option>
                                            <option value="Monthly Fee" <?php echo (($income['category'] ?? '') === 'Monthly Fee') ? 'selected' : ''; ?>>Monthly Fee</option>
                                            <option value="Admission Fee" <?php echo (($income['category'] ?? '') === 'Admission Fee') ? 'selected' : ''; ?>>Admission Fee</option>
                                            <option value="Day Care Fee" <?php echo (($income['category'] ?? '') === 'Day Care Fee') ? 'selected' : ''; ?>>Day Care Fee</option>
                                            <option value="ECA Fee" <?php echo (($income['category'] ?? '') === 'ECA Fee') ? 'selected' : ''; ?>>ECA Fee</option>
                                            <option value="Phonics Fee" <?php echo (($income['category'] ?? '') === 'Phonics Fee') ? 'selected' : ''; ?>>Phonics Fee</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <label for="amount" class="form-label" style="font-weight: 600;">Amount (₹) *</label>
                                        <input type="number" class="form-control" id="amount" name="amount" step="0.01" value="<?php echo $income['amount'] ?? ''; ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="date" class="form-label" style="font-weight: 600;">Date *</label>
                                        <input type="date" class="form-control" id="date" name="date" value="<?php echo $income['date'] ?? ''; ?>" required>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="notes" class="form-label" style="font-weight: 600;">Notes</label>
                                    <textarea class="form-control" id="notes" name="notes" rows="4"><?php echo $income['notes'] ?? ''; ?></textarea>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">💾 Save</button>
                                    <a href="income.php" class="btn btn-secondary">🔙 Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>

                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
