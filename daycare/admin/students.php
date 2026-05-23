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
    $parent_name = sanitize($_POST['parent_name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $admission_date = $_POST['admission_date'] ?? '';
    $program = sanitize($_POST['program'] ?? '');
    $monthly_fee = floatval($_POST['monthly_fee'] ?? 0);
    $admission_fee = floatval($_POST['admission_fee'] ?? 0);
    $notes = sanitize($_POST['notes'] ?? '');

    if (empty($student_name) || empty($parent_name) || empty($phone)) {
        $error = 'Please fill all required fields!';
    } elseif ($action === 'add') {
        $stmt = $conn->prepare("INSERT INTO students (student_name, parent_name, phone, admission_date, program, monthly_fee, admission_fee, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssdds", $student_name, $parent_name, $phone, $admission_date, $program, $monthly_fee, $admission_fee, $notes);
        if ($stmt->execute()) {
            $message = '✓ Student added successfully!';
            $action = 'list';
        } else {
            $error = 'Failed to add student!';
        }
        $stmt->close();
    } elseif ($action === 'edit' && !empty($_POST['id'])) {
        $id = intval($_POST['id']);
        $stmt = $conn->prepare("UPDATE students SET student_name=?, parent_name=?, phone=?, admission_date=?, program=?, monthly_fee=?, admission_fee=?, notes=? WHERE id=?");
        $stmt->bind_param("sssssddsi", $student_name, $parent_name, $phone, $admission_date, $program, $monthly_fee, $admission_fee, $notes, $id);
        if ($stmt->execute()) {
            $message = '✓ Student updated successfully!';
            $action = 'list';
        } else {
            $error = 'Failed to update student!';
        }
        $stmt->close();
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM students WHERE id=?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = '✓ Student deleted successfully!';
    } else {
        $error = 'Failed to delete student!';
    }
    $stmt->close();
    $action = 'list';
}

// Get student data for edit
$student = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = $conn->query("SELECT * FROM students WHERE id=$id");
    $student = $result->fetch_assoc();
    if (!$student) {
        $error = 'Student not found!';
        $action = 'list';
    }
}

// Get all students
$search = sanitize($_GET['search'] ?? '');
$query = "SELECT * FROM students WHERE status='active'";
if (!empty($search)) {
    $query .= " AND (student_name LIKE '%$search%' OR parent_name LIKE '%$search%' OR phone LIKE '%$search%')";
}
$students = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management - KidsCare Admin</title>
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
                    <a href="students.php" class="sidebar-link active">Students</a>
                    <a href="income.php" class="sidebar-link">Income</a>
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
                    <h2 style="color: var(--primary); font-weight: 700; margin-bottom: 30px;">👨‍👩‍👧‍👦 Student Management</h2>

                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <form method="GET" class="d-flex gap-2">
                                        <input type="text" name="search" class="form-control" placeholder="Search by name, parent, or phone..." value="<?php echo htmlspecialchars($search); ?>">
                                        <button type="submit" class="btn btn-primary">🔍 Search</button>
                                    </form>
                                </div>
                                <div class="col-md-4 text-end">
                                    <a href="students.php?action=add" class="btn btn-success">➕ Add New Student</a>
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
                                            <th>Parent Name</th>
                                            <th>Phone</th>
                                            <th>Program</th>
                                            <th>Fee</th>
                                            <th>Admission</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if ($students->num_rows > 0) {
                                            while ($row = $students->fetch_assoc()) {
                                                echo '<tr>';
                                                echo '<td><strong>' . htmlspecialchars($row['student_name']) . '</strong></td>';
                                                echo '<td>' . htmlspecialchars($row['parent_name']) . '</td>';
                                                echo '<td>' . htmlspecialchars($row['phone']) . '</td>';
                                                echo '<td><span class="badge bg-primary">' . htmlspecialchars($row['program']) . '</span></td>';
                                                echo '<td>' . formatCurrency($row['monthly_fee']) . '</td>';
                                                echo '<td>' . formatDate($row['admission_date']) . '</td>';
                                                echo '<td>';
                                                echo '<a href="students.php?action=edit&id=' . $row['id'] . '" class="btn btn-sm btn-warning">✏️ Edit</a> ';
                                                echo '<a href="students.php?delete=' . $row['id'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure?\')">🗑️ Delete</a>';
                                                echo '</td>';
                                                echo '</tr>';
                                            }
                                        } else {
                                            echo '<tr><td colspan="7" class="text-center text-muted">No students found</td></tr>';
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                <?php elseif ($action === 'add' || ($action === 'edit' && $student)): ?>
                    <!-- Form View -->
                    <h2 style="color: var(--primary); font-weight: 700; margin-bottom: 30px;"><?php echo ($action === 'add') ? '➕ Add New Student' : '✏️ Edit Student'; ?></h2>

                    <div class="card">
                        <div class="card-body">
                            <form method="POST">
                                <?php if ($action === 'edit'): ?>
                                    <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
                                <?php endif; ?>

                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <label for="student_name" class="form-label" style="font-weight: 600;">Student Name *</label>
                                        <input type="text" class="form-control" id="student_name" name="student_name" value="<?php echo $student['student_name'] ?? ''; ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="parent_name" class="form-label" style="font-weight: 600;">Parent Name *</label>
                                        <input type="text" class="form-control" id="parent_name" name="parent_name" value="<?php echo $student['parent_name'] ?? ''; ?>" required>
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <label for="phone" class="form-label" style="font-weight: 600;">Phone Number *</label>
                                        <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo $student['phone'] ?? ''; ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="admission_date" class="form-label" style="font-weight: 600;">Admission Date *</label>
                                        <input type="date" class="form-control" id="admission_date" name="admission_date" value="<?php echo $student['admission_date'] ?? ''; ?>" required>
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <label for="program" class="form-label" style="font-weight: 600;">Program *</label>
                                        <select class="form-select" id="program" name="program" required>
                                            <option value="">Select Program</option>
                                            <option value="Day Care" <?php echo (($student['program'] ?? '') === 'Day Care') ? 'selected' : ''; ?>>Day Care</option>
                                            <option value="Pre-KG" <?php echo (($student['program'] ?? '') === 'Pre-KG') ? 'selected' : ''; ?>>Pre-KG</option>
                                            <option value="Evening Phonics" <?php echo (($student['program'] ?? '') === 'Evening Phonics') ? 'selected' : ''; ?>>Evening Phonics</option>
                                            <option value="ECA Activities" <?php echo (($student['program'] ?? '') === 'ECA Activities') ? 'selected' : ''; ?>>ECA Activities</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="monthly_fee" class="form-label" style="font-weight: 600;">Monthly Fee (₹) *</label>
                                        <input type="number" class="form-control" id="monthly_fee" name="monthly_fee" step="0.01" value="<?php echo $student['monthly_fee'] ?? ''; ?>" required>
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <label for="admission_fee" class="form-label" style="font-weight: 600;">Admission Fee (₹) *</label>
                                        <input type="number" class="form-control" id="admission_fee" name="admission_fee" step="0.01" value="<?php echo $student['admission_fee'] ?? ''; ?>" required>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="notes" class="form-label" style="font-weight: 600;">Notes</label>
                                    <textarea class="form-control" id="notes" name="notes" rows="4"><?php echo $student['notes'] ?? ''; ?></textarea>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">💾 Save</button>
                                    <a href="students.php" class="btn btn-secondary">🔙 Cancel</a>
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
