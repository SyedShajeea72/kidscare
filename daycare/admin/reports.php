<?php
include('../includes/session.php');
include('../includes/db.php');
include('../includes/functions.php');

requireAdminLogin();

$report_type = $_GET['type'] ?? 'monthly';
$report_month = $_GET['month'] ?? date('Y-m');

// Parse month
$year = intval(substr($report_month, 0, 4));
$month = intval(substr($report_month, 5, 2));

// Get report data
$income_total = $conn->query("SELECT SUM(amount) as total FROM income WHERE MONTH(date)=$month AND YEAR(date)=$year")->fetch_assoc()['total'] ?? 0;
$expense_total = $conn->query("SELECT SUM(amount) as total FROM expenditure WHERE MONTH(date)=$month AND YEAR(date)=$year")->fetch_assoc()['total'] ?? 0;
$balance = $income_total - $expense_total;

// Get detailed data
$income_data = $conn->query("SELECT category, COUNT(*) as count, SUM(amount) as total FROM income WHERE MONTH(date)=$month AND YEAR(date)=$year GROUP BY category");
$expense_data = $conn->query("SELECT expense_type, COUNT(*) as count, SUM(amount) as total FROM expenditure WHERE MONTH(date)=$month AND YEAR(date)=$year GROUP BY expense_type");
$student_data = $conn->query("SELECT * FROM students WHERE status='active' LIMIT 20");

$month_name = getMonthName($month);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - KidsCare Admin</title>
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
                    <a href="expenditure.php" class="sidebar-link">Expenditure</a>
                    <a href="reports.php" class="sidebar-link active">Reports</a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9">
                <h2 style="color: var(--primary); font-weight: 700; margin-bottom: 30px;">📄 Reports & Analytics</h2>

                <!-- Report Filters -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="report_month" class="form-label" style="font-weight: 600;">Select Month</label>
                                <input type="month" id="report_month" name="report_month" class="form-control" value="<?php echo $report_month; ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="report_type" class="form-label" style="font-weight: 600;">Report Type</label>
                                <select id="report_type" class="form-select">
                                    <option value="monthly" <?php echo ($report_type === 'monthly') ? 'selected' : ''; ?>>Monthly Report</option>
                                    <option value="daily" <?php echo ($report_type === 'daily') ? 'selected' : ''; ?>>Daily Report</option>
                                    <option value="yearly" <?php echo ($report_type === 'yearly') ? 'selected' : ''; ?>>Yearly Report</option>
                                </select>
                            </div>
                        </div>
                        <div style="margin-top: 15px;">
                            <button onclick="updateReport()" class="btn btn-primary">🔄 Update Report</button>
                            <a href="export.php?type=monthly&month=<?php echo $report_month; ?>" class="btn btn-success">📥 Export to Excel</a>
                            <button onclick="window.print()" class="btn btn-info">🖨️ Print</button>
                        </div>
                    </div>
                </div>

                <!-- Report Summary -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stat-card pink">
                            <div style="font-size: 2rem;">💚</div>
                            <div class="stat-label">Total Income</div>
                            <div class="stat-number" style="font-size: 1.5rem;"><?php echo formatCurrency($income_total); ?></div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="stat-card" style="background: linear-gradient(135deg, #F5B7B1 0%, #FADBD8 100%);">
                            <div style="font-size: 2rem;">💔</div>
                            <div class="stat-label">Total Expense</div>
                            <div class="stat-number" style="font-size: 1.5rem;"><?php echo formatCurrency($expense_total); ?></div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="stat-card green">
                            <div style="font-size: 2rem;">📊</div>
                            <div class="stat-label">Net Balance</div>
                            <div class="stat-number" style="font-size: 1.5rem;"><?php echo formatCurrency($balance); ?></div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="stat-card yellow">
                            <div style="font-size: 2rem;">👨‍👩‍👧</div>
                            <div class="stat-label">Active Students</div>
                            <div class="stat-number">
                                <?php echo $conn->query("SELECT COUNT(*) as count FROM students WHERE status='active'")->fetch_assoc()['count']; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Income & Expense Breakdown -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">📈 Income Breakdown (<?php echo $month_name; ?>)</div>
                            <div class="card-body">
                                <table class="table mb-0 table-sm">
                                    <thead>
                                        <tr>
                                            <th>Category</th>
                                            <th>Count</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $income_grand_total = 0;
                                        while ($row = $income_data->fetch_assoc()) {
                                            echo '<tr>';
                                            echo '<td><strong>' . htmlspecialchars($row['category']) . '</strong></td>';
                                            echo '<td>' . $row['count'] . '</td>';
                                            echo '<td class="text-end"><strong>' . formatCurrency($row['total']) . '</strong></td>';
                                            echo '</tr>';
                                            $income_grand_total += $row['total'];
                                        }
                                        echo '<tr style="background: #F8F9FA;"><td colspan="2"><strong>Total</strong></td><td class="text-end"><strong>' . formatCurrency($income_grand_total) . '</strong></td></tr>';
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">📉 Expense Breakdown (<?php echo $month_name; ?>)</div>
                            <div class="card-body">
                                <table class="table mb-0 table-sm">
                                    <thead>
                                        <tr>
                                            <th>Type</th>
                                            <th>Count</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $expense_grand_total = 0;
                                        while ($row = $expense_data->fetch_assoc()) {
                                            echo '<tr>';
                                            echo '<td><strong>' . htmlspecialchars($row['expense_type']) . '</strong></td>';
                                            echo '<td>' . $row['count'] . '</td>';
                                            echo '<td class="text-end"><strong>' . formatCurrency($row['total']) . '</strong></td>';
                                            echo '</tr>';
                                            $expense_grand_total += $row['total'];
                                        }
                                        echo '<tr style="background: #F8F9FA;"><td colspan="2"><strong>Total</strong></td><td class="text-end"><strong>' . formatCurrency($expense_grand_total) . '</strong></td></tr>';
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Report Period Summary -->
                <div class="card">
                    <div class="card-header">📋 Report Summary for <?php echo $month_name . ' ' . $year; ?></div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-4">
                                <h6 style="color: var(--primary); font-weight: 600;">TOTAL INCOME</h6>
                                <p style="font-size: 1.5rem; font-weight: 700; color: var(--primary);"><?php echo formatCurrency($income_total); ?></p>
                            </div>
                            <div class="col-md-4">
                                <h6 style="color: var(--danger); font-weight: 600;">TOTAL EXPENSE</h6>
                                <p style="font-size: 1.5rem; font-weight: 700; color: var(--danger);"><?php echo formatCurrency($expense_total); ?></p>
                            </div>
                            <div class="col-md-4">
                                <h6 style="color: var(--success); font-weight: 600;">NET BALANCE</h6>
                                <p style="font-size: 1.5rem; font-weight: 700; color: var(--success);"><?php echo formatCurrency($balance); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateReport() {
            const month = document.getElementById('report_month').value;
            const type = document.getElementById('report_type').value;
            window.location.href = `reports.php?type=${type}&month=${month}`;
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
