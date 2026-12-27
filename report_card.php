<?php
session_start();
include 'config/db.php';
include 'includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: students.php");
    exit;
}
$id = (int) $_GET['id'];
// A student can only see their own report card
if ($_SESSION['role'] == 'student' && $id != (int) $_SESSION['student_id']) {
    header("Location: student_home.php");
    exit;
}

// Student ki detail
$res = mysqli_query($conn, "SELECT * FROM students WHERE id = $id");
$student = mysqli_fetch_assoc($res);
if (!$student) {
    header("Location: students.php");
    exit;
}

// Exam chunna (default: sab)
$exam = "";
if (isset($_GET['exam'])) {
    $exam = mysqli_real_escape_string($conn, $_GET['exam']);
}

$sql = "SELECT * FROM results WHERE student_id = $id";
if ($exam != "") {
    $sql .= " AND exam_name = '$exam'";
}
$sql .= " ORDER BY exam_name, subject";
$results = mysqli_query($conn, $sql);

$total_obtained = 0;
$total_marks    = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Report Card</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f4f6fb; }
    .report { max-width: 800px; margin: 30px auto; background: white; padding: 35px;
              border-radius: 15px; border-top: 8px solid #4f46e5; }
    @media print {
      .no-print { display: none; }
      body { background: white; }
      .report { margin: 0; box-shadow: none; }
    }
  </style>
</head>
<body>

<div class="report shadow">

  <div class="text-center mb-4">
    <h2 class="fw-bold">My School</h2>
    <p class="text-muted m-0">Student Report Card</p>
  </div>

  <div class="row mb-3">
    <div class="col-6"><strong>Name:</strong> <?php echo htmlspecialchars($student['name']); ?></div>
    <div class="col-6"><strong>GR No:</strong> <?php echo htmlspecialchars($student['gr_no']); ?></div>
    <div class="col-6"><strong>Roll No:</strong> <?php echo htmlspecialchars($student['roll_no']); ?></div>
    <div class="col-6"><strong>Class:</strong> <?php echo htmlspecialchars($student['class']); ?></div>
    <div class="col-6"><strong>Exam:</strong> <?php echo $exam != "" ? htmlspecialchars($exam) : "All Exams"; ?></div>
  </div>

  <!-- Exam chunne ka form (print mein nahi aata) -->
  <form method="GET" class="no-print d-flex gap-2 mb-3">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <select name="exam" class="form-select" style="max-width:220px">
      <option value="">All Exams</option>
      <?php foreach (["Mid Term", "Final Term", "Monthly Test"] as $e) { ?>
        <option value="<?php echo $e; ?>" <?php if ($exam == $e) echo "selected"; ?>><?php echo $e; ?></option>
      <?php } ?>
    </select>
    <button class="btn btn-dark">Show</button>
  </form>

  <table class="table table-bordered">
    <thead class="table-light">
      <tr>
        <th>Exam</th>
        <th>Subject</th>
        <th>Marks</th>
        <th>Total</th>
        <th>%</th>
        <th>Grade</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($r = mysqli_fetch_assoc($results)) {
        $pct = round(($r['marks'] / $r['total_marks']) * 100, 1);
        $total_obtained += $r['marks'];
        $total_marks    += $r['total_marks'];
      ?>
        <tr>
          <td><?php echo htmlspecialchars($r['exam_name']); ?></td>
          <td><?php echo htmlspecialchars($r['subject']); ?></td>
          <td><?php echo $r['marks']; ?></td>
          <td><?php echo $r['total_marks']; ?></td>
          <td><?php echo $pct; ?>%</td>
          <td><?php echo getGrade($pct); ?></td>
        </tr>
      <?php } ?>
    </tbody>
  </table>

  <?php
  if ($total_marks > 0) {
      $overall = round(($total_obtained / $total_marks) * 100, 1);
      $overall_grade = getGrade($overall);
      $remark = ($overall_grade == "F") ? "FAIL" : "PASS";
  ?>
    <div class="alert <?php echo $remark == 'PASS' ? 'alert-success' : 'alert-danger'; ?> text-center fs-5">
      Total: <strong><?php echo $total_obtained; ?> / <?php echo $total_marks; ?></strong> &nbsp;|&nbsp;
      Percentage: <strong><?php echo $overall; ?>%</strong> &nbsp;|&nbsp;
      Grade: <strong><?php echo $overall_grade; ?></strong> &nbsp;|&nbsp;
      Result: <strong><?php echo $remark; ?></strong>
    </div>
  <?php } else { ?>
    <div class="alert alert-warning">No results added for this student yet.</div>
  <?php } ?>

  <div class="d-flex justify-content-between mt-5">
    <span>Class Teacher: ____________</span>
    <span>Principal: ____________</span>
  </div>

  <div class="mt-4 no-print">
    <button onclick="window.print()" class="btn btn-primary">Print Report Card</button>
    <a href="students.php" class="btn btn-secondary">Back</a>
  </div>

</div>

</body>
</html>