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
    $expense_type = sanitize($_POST['expense_type'] ?? '');
    $amount = floatval($_POST['amount'] ?? 0);
    $date = $_POST['date'] ?? '';
    $description = sanitize($_POST['description'] ?? '');

    if (empty($expense_type) || empty($date)) {
        $error = 'Please fill all required fields!';
    } elseif ($action === 'add') {
        $stmt = $conn->prepare("INSERT INTO expenditure (expense_type, amount, date, description) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sdss", $expense_type, $amount, $date, $description);
        if ($stmt->execute()) {
            $message = '✓ Expense entry added successfully!';
            $action = 'list';
        } else {
            $error = 'Failed to add expense entry!';
        }
        $stmt->close();
    } elseif ($action === 'edit' && !empty($_POST['id'])) {
        $id = intval($_POST['id']);
        $stmt = $conn->prepare("UPDATE expenditure SET expense_type=?, amount=?, date=?, description=? WHERE id=?");
        $stmt->bind_param("sdssi", $expense_type, $amount, $date, $description, $id);
        if ($stmt->execute()) {
            $message = '✓ Expense entry updated successfully!';
            $action = 'list';
        } else {
            $error = 'Failed to update expense entry!';
        }
        $stmt->close();
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM expenditure WHERE id=?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = '✓ Expense entry deleted successfully!';
    } else {
        $error = 'Failed to delete expense entry!';
    }
    $stmt->close();
    $action = 'list';
}

// Get expense data for edit
$expense = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = $conn->query("SELECT * FROM expenditure WHERE id=$id");
    $expense = $result->fetch_assoc();
    if (!$expense) {
        $error = 'Expense entry not found!';
        $action = 'list';
    }
}

// Get all expense entries
$search_month = sanitize($_GET['month'] ?? '');
$query = "SELECT * FROM expenditure";
if (!empty($search_month)) {
    $query .= " WHERE MONTH(date)=" . intval(substr($search_month, 5));
}
$query .= " ORDER BY date DESC";
$expense_entries = $conn->query($query);

// Get category summary
$category_summary = $conn->query("SELECT expense_type, SUM(amount) as total FROM expenditure GROUP BY expense_type");

// Get monthly summary
$monthly_summary = $conn->query("SELECT DATE_FORMAT(date, '%M %Y') as month, SUM(amount) as total FROM expenditure GROUP BY MONTH(date), YEAR(date) ORDER BY date DESC LIMIT 12");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expenditure Management - KidsCare Admin</title>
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
                    <a href="income.php" class="sidebar-link">Income</a>
                    <a href="expenditure.php" class="sidebar-link active">Expenditure</a>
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
                    <h2 style="color: var(--primary); font-weight: 700; margin-bottom: 30px;">💸 Expenditure Management</h2>

                    <!-- Stats -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="stat-card" style="background: linear-gradient(135deg, #F5B7B1 0%, #FADBD8 100%);">
                                <div style="font-size: 2rem;">📊</div>
                                <div class="stat-label">Total Expense (This Month)</div>
                                <div class="stat-number" style="font-size: 1.8rem; color: var(--dark);">
                                    <?php
                                    $result = $conn->query("SELECT SUM(amount) as total FROM expenditure WHERE MONTH(date)=MONTH(NOW())");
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
                                    <?php echo $conn->query("SELECT COUNT(*) as count FROM expenditure")->fetch_assoc()['count']; ?>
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
                                    <a href="expenditure.php?action=add" class="btn btn-danger">➕ Add Expense</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">📈 Expense by Category</div>
                                <div class="card-body">
                                    <table class="table mb-0 table-sm">
                                        <?php
                                        $total = 0;
                                        while ($row = $category_summary->fetch_assoc()) {
                                            echo '<tr>';
                                            echo '<td><strong>' . htmlspecialchars($row['expense_type']) . '</strong></td>';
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
                                            <th>Expense Type</th>
                                            <th>Amount</th>
                                            <th>Date</th>
                                            <th>Description</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if ($expense_entries->num_rows > 0) {
                                            while ($row = $expense_entries->fetch_assoc()) {
                                                echo '<tr>';
                                                echo '<td><span class="badge bg-danger">' . htmlspecialchars($row['expense_type']) . '</span></td>';
                                                echo '<td><strong>' . formatCurrency($row['amount']) . '</strong></td>';
                                                echo '<td>' . formatDate($row['date']) . '</td>';
                                                echo '<td>' . htmlspecialchars($row['description']) . '</td>';
                                                echo '<td>';
                                                echo '<a href="expenditure.php?action=edit&id=' . $row['id'] . '" class="btn btn-sm btn-warning">✏️ Edit</a> ';
                                                echo '<a href="expenditure.php?delete=' . $row['id'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure?\')">🗑️ Delete</a>';
                                                echo '</td>';
                                                echo '</tr>';
                                            }
                                        } else {
                                            echo '<tr><td colspan="5" class="text-center text-muted">No expense entries found</td></tr>';
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                <?php elseif ($action === 'add' || ($action === 'edit' && $expense)): ?>
                    <!-- Form View -->
                    <h2 style="color: var(--primary); font-weight: 700; margin-bottom: 30px;"><?php echo ($action === 'add') ? '➕ Add Expense' : '✏️ Edit Expense'; ?></h2>

                    <div class="card">
                        <div class="card-body">
                            <form method="POST">
                                <?php if ($action === 'edit'): ?>
                                    <input type="hidden" name="id" value="<?php echo $expense['id']; ?>">
                                <?php endif; ?>

                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <label for="expense_type" class="form-label" style="font-weight: 600;">Expense Type *</label>
                                        <select class="form-select" id="expense_type" name="expense_type" required>
                                            <option value="">Select Type</option>
                                            <option value="Rent" <?php echo (($expense['expense_type'] ?? '') === 'Rent') ? 'selected' : ''; ?>>Rent</option>
                                            <option value="Staff Salary" <?php echo (($expense['expense_type'] ?? '') === 'Staff Salary') ? 'selected' : ''; ?>>Staff Salary</option>
                                            <option value="Electricity" <?php echo (($expense['expense_type'] ?? '') === 'Electricity') ? 'selected' : ''; ?>>Electricity</option>
                                            <option value="Water Bill" <?php echo (($expense['expense_type'] ?? '') === 'Water Bill') ? 'selected' : ''; ?>>Water Bill</option>
                                            <option value="Food/Snacks" <?php echo (($expense['expense_type'] ?? '') === 'Food/Snacks') ? 'selected' : ''; ?>>Food/Snacks</option>
                                            <option value="Toys" <?php echo (($expense['expense_type'] ?? '') === 'Toys') ? 'selected' : ''; ?>>Toys</option>
                                            <option value="Books" <?php echo (($expense['expense_type'] ?? '') === 'Books') ? 'selected' : ''; ?>>Books</option>
                                            <option value="Cleaning" <?php echo (($expense['expense_type'] ?? '') === 'Cleaning') ? 'selected' : ''; ?>>Cleaning</option>
                                            <option value="Transport" <?php echo (($expense['expense_type'] ?? '') === 'Transport') ? 'selected' : ''; ?>>Transport</option>
                                            <option value="Miscellaneous" <?php echo (($expense['expense_type'] ?? '') === 'Miscellaneous') ? 'selected' : ''; ?>>Miscellaneous</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="amount" class="form-label" style="font-weight: 600;">Amount (₹) *</label>
                                        <input type="number" class="form-control" id="amount" name="amount" step="0.01" value="<?php echo $expense['amount'] ?? ''; ?>" required>
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <label for="date" class="form-label" style="font-weight: 600;">Date *</label>
                                        <input type="date" class="form-control" id="date" name="date" value="<?php echo $expense['date'] ?? ''; ?>" required>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="description" class="form-label" style="font-weight: 600;">Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="4"><?php echo $expense['description'] ?? ''; ?></textarea>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">💾 Save</button>
                                    <a href="expenditure.php" class="btn btn-secondary">🔙 Cancel</a>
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
