<?php
include('../includes/session.php');
include('../includes/db.php');
include('../includes/functions.php');

requireAdminLogin();

// Get Dashboard Statistics
$total_students = $conn->query("SELECT COUNT(*) as count FROM students WHERE status='active'")->fetch_assoc()['count'];
$total_income = $conn->query("SELECT SUM(amount) as total FROM income WHERE MONTH(date)=MONTH(NOW())")->fetch_assoc()['total'] ?? 0;
$total_expenditure = $conn->query("SELECT SUM(amount) as total FROM expenditure WHERE MONTH(date)=MONTH(NOW())")->fetch_assoc()['total'] ?? 0;
$net_balance = $total_income - $total_expenditure;
$pending_fees = $conn->query("SELECT COUNT(*) as count FROM students WHERE status='active'")->fetch_assoc()['count'] * 100; // Mock data

// Get monthly data for chart
$monthly_income = $conn->query("SELECT DATE_FORMAT(date,'%b') as month, SUM(amount) as total FROM income GROUP BY MONTH(date) LIMIT 12");
$monthly_expense = $conn->query("SELECT DATE_FORMAT(date,'%b') as month, SUM(amount) as total FROM expenditure GROUP BY MONTH(date) LIMIT 12");

// Get income by category
$income_by_category = $conn->query("SELECT category, SUM(amount) as total FROM income GROUP BY category");

// Get recent transactions
$recent_income = $conn->query("SELECT * FROM income ORDER BY date DESC LIMIT 5");
$recent_expense = $conn->query("SELECT * FROM expenditure ORDER BY date DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - KidsCare Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

    <div class="container-fluid" style="margin-top: 30px;">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                <div class="sidebar">
                    <div class="sidebar-title">📊 Menu</div>
                    <a href="dashboard.php" class="sidebar-link active">Dashboard</a>
                    <a href="students.php" class="sidebar-link">Students</a>
                    <a href="income.php" class="sidebar-link">Income</a>
                    <a href="expenditure.php" class="sidebar-link">Expenditure</a>
                    <a href="reports.php" class="sidebar-link">Reports</a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9">
                <h2 style="color: var(--primary); font-weight: 700; margin-bottom: 30px;">📈 Dashboard Overview</h2>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="stat-card">
                            <div style="font-size: 2rem;">👨‍👩‍👧</div>
                            <div class="stat-label">Total Students</div>
                            <div class="stat-number"><?php echo $total_students; ?></div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="stat-card pink">
                            <div style="font-size: 2rem;">💰</div>
                            <div class="stat-label">Monthly Income</div>
                            <div class="stat-number" style="font-size: 1.8rem;"><?php echo formatCurrency($total_income); ?></div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="stat-card" style="background: linear-gradient(135deg, #F5B7B1 0%, #FADBD8 100%);">
                            <div style="font-size: 2rem;">💸</div>
                            <div class="stat-label">Monthly Expense</div>
                            <div class="stat-number" style="font-size: 1.8rem;"><?php echo formatCurrency($total_expenditure); ?></div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="stat-card green">
                            <div style="font-size: 2rem;">📊</div>
                            <div class="stat-label">Net Balance</div>
                            <div class="stat-number" style="font-size: 1.8rem; color: var(--dark);"><?php echo formatCurrency($net_balance); ?></div>
                        </div>
                    </div>
                </div>

                <!-- Charts -->
                <div class="row mb-4">
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">📊 Income vs Expenditure</div>
                            <div class="card-body">
                                <canvas id="incomeVsExpenseChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">🎯 Income by Category</div>
                            <div class="card-body">
                                <canvas id="incomeByCategory"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Transactions -->
                <div class="row">
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">💚 Recent Income</div>
                            <div class="card-body" style="padding: 0;">
                                <div class="table-responsive">
                                    <table class="table mb-0">
                                        <tbody>
                                            <?php
                                            while ($row = $recent_income->fetch_assoc()) {
                                                echo '<tr>';
                                                echo '<td><strong>' . htmlspecialchars($row['student_name']) . '</strong><br><small style="color: #7F8C8D;">' . htmlspecialchars($row['category']) . '</small></td>';
                                                echo '<td class="text-end"><strong>' . formatCurrency($row['amount']) . '</strong><br><small style="color: #7F8C8D;">' . formatDate($row['date']) . '</small></td>';
                                                echo '</tr>';
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">💔 Recent Expenses</div>
                            <div class="card-body" style="padding: 0;">
                                <div class="table-responsive">
                                    <table class="table mb-0">
                                        <tbody>
                                            <?php
                                            while ($row = $recent_expense->fetch_assoc()) {
                                                echo '<tr>';
                                                echo '<td><strong>' . htmlspecialchars($row['expense_type']) . '</strong><br><small style="color: #7F8C8D;">' . htmlspecialchars($row['description']) . '</small></td>';
                                                echo '<td class="text-end"><strong>' . formatCurrency($row['amount']) . '</strong><br><small style="color: #7F8C8D;">' . formatDate($row['date']) . '</small></td>';
                                                echo '</tr>';
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row mt-4 mb-5">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">⚡ Quick Actions</div>
                            <div class="card-body">
                                <a href="students.php?action=add" class="btn btn-primary me-2">➕ Add Student</a>
                                <a href="income.php?action=add" class="btn btn-success me-2">💰 Add Income</a>
                                <a href="expenditure.php?action=add" class="btn btn-danger me-2">💸 Add Expense</a>
                                <a href="reports.php" class="btn btn-warning">📄 Generate Report</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Script -->
    <script>
        // Income vs Expense Chart
        const ctx1 = document.getElementById('incomeVsExpenseChart').getContext('2d');
        new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [
                    {
                        label: 'Income',
                        data: [5000, 6000, 5500, 7000, 8000, 9000, 8500, 9500, 10000, 9500, 11000, 12000],
                        backgroundColor: 'rgba(93, 173, 226, 0.7)',
                        borderRadius: 8
                    },
                    {
                        label: 'Expense',
                        data: [3000, 3500, 3200, 3800, 4000, 4500, 4200, 4800, 5000, 4500, 5200, 5500],
                        backgroundColor: 'rgba(245, 183, 177, 0.7)',
                        borderRadius: 8
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: { legend: { labels: { font: { size: 12 } } } },
                scales: { y: { beginAtZero: true } }
            }
        });

        // Income by Category Chart
        const ctx2 = document.getElementById('incomeByCategory').getContext('2d');
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: ['Monthly Fee', 'Admission Fee', 'Day Care Fee', 'ECA Fee', 'Phonics Fee'],
                datasets: [{
                    data: [45, 20, 15, 12, 8],
                    backgroundColor: [
                        'rgba(93, 173, 226, 0.8)',
                        'rgba(248, 180, 214, 0.8)',
                        'rgba(255, 217, 61, 0.8)',
                        'rgba(169, 223, 191, 0.8)',
                        'rgba(96, 165, 250, 0.8)'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
