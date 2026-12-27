<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: fees.php");
    exit;
}
$id = (int) $_GET['id'];

$result = mysqli_query($conn, "SELECT fees.*, students.name, students.roll_no, students.class
                               FROM fees
                               JOIN students ON students.id = fees.student_id
                               WHERE fees.id = $id");
$f = mysqli_fetch_assoc($result);
// A student can only see their own receipt
if ($f && $_SESSION['role'] == 'student' && $f['student_id'] != (int) $_SESSION['student_id']) {
    header("Location: student_home.php");
    exit;
}

if (!$f) {
    header("Location: fees.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Fee Receipt</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    @media print { .no-print { display: none; } }
  </style>
</head>
<body class="bg-light">
  <div class="container my-5" style="max-width: 600px;">
    <div class="card shadow border-0 p-4">
      <h3 class="text-center fw-bold">My School</h3>
      <p class="text-center text-muted">Fee Receipt</p>
      <hr>
      <p><strong>Receipt No:</strong> #<?php echo $f['id']; ?></p>
      <p><strong>Student:</strong> <?php echo htmlspecialchars($f['name']); ?></p>
      <p><strong>Roll No:</strong> <?php echo htmlspecialchars($f['roll_no']); ?></p>
      <p><strong>Class:</strong> <?php echo htmlspecialchars($f['class']); ?></p>
      <p><strong>Month:</strong> <?php echo htmlspecialchars($f['month']); ?></p>
      <p><strong>Amount Paid:</strong> Rs <?php echo $f['amount']; ?></p>
      <p><strong>Date:</strong> <?php echo $f['paid_date']; ?></p>
      <hr>
      <p class="text-center text-success fw-bold fs-4">PAID</p>

      <div class="d-flex flex-wrap gap-2 no-print">
        <button onclick="window.print()" class="btn btn-primary">
          <i class="bi bi-printer"></i> Print Receipt
        </button>
        <a href="fees.php" class="btn btn-secondary">
          <i class="bi bi-arrow-left"></i> Back to Fees
        </a>
        <a href="dashboard.php" class="btn btn-dark">
          <i class="bi bi-speedometer2"></i> Dashboard
        </a>
      </div>
    </div>
  </div>
</body>
</html>