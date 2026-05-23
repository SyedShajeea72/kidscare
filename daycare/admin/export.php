<?php
include('../includes/session.php');
include('../includes/db.php');
include('../includes/functions.php');

requireAdminLogin();

// Since PhpSpreadsheet might not be installed, we'll create a simple CSV export instead
// which Excel can easily open

$type = $_GET['type'] ?? 'monthly';
$month = $_GET['month'] ?? date('Y-m');

$year = intval(substr($month, 0, 4));
$month_num = intval(substr($month, 5, 2));
$month_name = getMonthName($month_num);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="KidsCare_Report_' . $month_name . '_' . $year . '.csv"');

$output = fopen('php://output', 'w');

// BOM for proper UTF-8 encoding
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Title
fputcsv($output, array('KIDSCARE DAYCARE MANAGEMENT SYSTEM'));
fputcsv($output, array('Monthly Report - ' . $month_name . ' ' . $year));
fputcsv($output, array(''));

// Financial Summary
fputcsv($output, array('FINANCIAL SUMMARY'));
fputcsv($output, array(''));

$income_total = $conn->query("SELECT SUM(amount) as total FROM income WHERE MONTH(date)=$month_num AND YEAR(date)=$year")->fetch_assoc()['total'] ?? 0;
$expense_total = $conn->query("SELECT SUM(amount) as total FROM expenditure WHERE MONTH(date)=$month_num AND YEAR(date)=$year")->fetch_assoc()['total'] ?? 0;
$balance = $income_total - $expense_total;

fputcsv($output, array('Total Income', formatCurrency($income_total)));
fputcsv($output, array('Total Expense', formatCurrency($expense_total)));
fputcsv($output, array('Net Balance', formatCurrency($balance)));
fputcsv($output, array(''));

// Income Details
fputcsv($output, array('INCOME DETAILS'));
fputcsv($output, array(''));
fputcsv($output, array('Student Name', 'Category', 'Amount', 'Date', 'Notes'));

$income_data = $conn->query("SELECT * FROM income WHERE MONTH(date)=$month_num AND YEAR(date)=$year ORDER BY date");
while ($row = $income_data->fetch_assoc()) {
    fputcsv($output, array($row['student_name'], $row['category'], $row['amount'], $row['date'], $row['notes']));
}

fputcsv($output, array(''));

// Expense Details
fputcsv($output, array('EXPENSE DETAILS'));
fputcsv($output, array(''));
fputcsv($output, array('Expense Type', 'Amount', 'Date', 'Description'));

$expense_data = $conn->query("SELECT * FROM expenditure WHERE MONTH(date)=$month_num AND YEAR(date)=$year ORDER BY date");
while ($row = $expense_data->fetch_assoc()) {
    fputcsv($output, array($row['expense_type'], $row['amount'], $row['date'], $row['description']));
}

fputcsv($output, array(''));

// Student Fee Collection Summary
fputcsv($output, array('STUDENT ENROLLMENT'));
fputcsv($output, array(''));
fputcsv($output, array('Student Name', 'Parent Name', 'Phone', 'Program', 'Monthly Fee', 'Admission Fee'));

$student_data = $conn->query("SELECT * FROM students WHERE status='active' ORDER BY admission_date DESC");
while ($row = $student_data->fetch_assoc()) {
    fputcsv($output, array($row['student_name'], $row['parent_name'], $row['phone'], $row['program'], $row['monthly_fee'], $row['admission_fee']));
}

fclose($output);
exit;
?>
