<?php $allowed = ['admin', 'teacher']; include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<?php
$message = "";
$type = "success";

if (!isset($_GET['id'])) {
    header("Location: results.php");
    exit;
}
$id = (int) $_GET['id'];

if (isset($_POST['update'])) {
    $exam    = mysqli_real_escape_string($conn, $_POST['exam_name']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $marks   = (int) $_POST['marks'];
    $total   = (int) $_POST['total_marks'];

    if ($marks > $total) {
        $message = "Marks cannot be greater than total marks!";
        $type = "danger";
    } else {
        mysqli_query($conn, "UPDATE results SET exam_name='$exam', subject='$subject',
                             marks=$marks, total_marks=$total WHERE id=$id");
        $message = "Result updated successfully!";
    }
}

$result = mysqli_query($conn, "SELECT results.*, students.name, students.class
                               FROM results
                               JOIN students ON students.id = results.student_id
                               WHERE results.id = $id");
$r = mysqli_fetch_assoc($result);

if (!$r) {
    header("Location: results.php");
    exit;
}
?>

<div class="content">

  <div class="topbar d-flex justify-content-between align-items-center">
    <h5 class="m-0">Edit Result</h5>
    <a href="results.php" class="btn btn-secondary btn-sm">Back</a>
  </div>

  <?php if ($message != "") { ?>
    <div class="alert alert-<?php echo $type; ?>"><?php echo $message; ?></div>
  <?php } ?>

  <div class="card shadow-sm border-0 p-4">
    <p class="text-muted">
      Student: <strong><?php echo htmlspecialchars($r['name']); ?></strong>
      (<?php echo htmlspecialchars($r['class']); ?>)
    </p>

    <form method="POST">
      <div class="row g-3">

        <div class="col-md-6">
          <label class="form-label">Exam</label>
          <select name="exam_name" class="form-select">
            <?php foreach (["Mid Term", "Final Term", "Monthly Test"] as $e) { ?>
              <option value="<?php echo $e; ?>" <?php if ($r['exam_name'] == $e) echo 'selected'; ?>>
                <?php echo $e; ?>
              </option>
            <?php } ?>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Subject</label>
          <input type="text" name="subject" class="form-control"
                 value="<?php echo htmlspecialchars($r['subject']); ?>" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Marks Obtained</label>
          <input type="number" name="marks" class="form-control" min="0"
                 value="<?php echo $r['marks']; ?>" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Total Marks</label>
          <input type="number" name="total_marks" class="form-control" min="1"
                 value="<?php echo $r['total_marks']; ?>" required>
        </div>

      </div>

      <button type="submit" name="update" class="btn btn-primary mt-3">Update Result</button>
    </form>
  </div>

</div>

<?php include 'includes/footer.php'; ?>