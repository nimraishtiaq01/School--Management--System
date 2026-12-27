<?php $allowed = ['admin', 'teacher']; include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<?php
$message = "";
$type = "info";

if (isset($_POST['save'])) {
    $student_id = (int) $_POST['student_id'];
    $exam       = mysqli_real_escape_string($conn, $_POST['exam_name']);
    $subject    = mysqli_real_escape_string($conn, $_POST['subject']);
    $marks      = (int) $_POST['marks'];
    $total      = (int) $_POST['total_marks'];

    if ($marks > $total) {
        $message = "	Marks cannot be greater than total marks!";
        $type = "danger";
    } else {
        $sql = "INSERT INTO results (student_id, exam_name, subject, marks, total_marks)
                VALUES ($student_id, '$exam', '$subject', $marks, $total)";

        if (mysqli_query($conn, $sql)) {
            $message = "	Result saved successfully!";
            $type = "success";
        } else {
            $message = "Error: " . mysqli_error($conn);
            $type = "danger";
        }
    }
}

// Dropdown ke liye saare students
$students = mysqli_query($conn, "SELECT id, gr_no, roll_no, name, class FROM students ORDER BY class, roll_no");
?>

<div class="content">

  <div class="topbar d-flex justify-content-between align-items-center">
    <h5 class="m-0">Add Result</h5>
    <a href="results.php" class="btn btn-secondary btn-sm">Back</a>
  </div>

  <?php if ($message != "") { ?>
    <div class="alert alert-<?php echo $type; ?>"><?php echo $message; ?></div>
  <?php } ?>

  <div class="card shadow-sm border-0 p-4">
    <form method="POST">
      <div class="row g-3">

        <div class="col-md-6">
          <label class="form-label">Student</label>
          <select name="student_id" class="form-select" required>
            <option value="">Select student</option>
            <?php while ($s = mysqli_fetch_assoc($students)) { ?>
              <option value="<?php echo $s['id']; ?>">
                <?php echo htmlspecialchars($s['name'] . " (" . $s['class'] . " - Roll " . $s['roll_no'] . ")"); ?>
              </option>
            <?php } ?>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Exam</label>
          <select name="exam_name" class="form-select" required>
            <option value="Mid Term">Mid Term</option>
            <option value="Final Term">Final Term</option>
            <option value="Monthly Test">Monthly Test</option>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label">Subject</label>
          <input type="text" name="subject" class="form-control" placeholder="Maths, English..." required>
        </div>

        <div class="col-md-4">
          <label class="form-label">Marks Obtained</label>
          <input type="number" name="marks" class="form-control" min="0" required>
        </div>

        <div class="col-md-4">
          <label class="form-label">Total Marks</label>
          <input type="number" name="total_marks" class="form-control" value="100" min="1" required>
        </div>

      </div>

      <button type="submit" name="save" class="btn btn-primary mt-3">Save Result</button>
    </form>
  </div>

</div>

<?php include 'includes/footer.php'; ?>