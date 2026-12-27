<?php $allowed = ['admin', 'teacher']; include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<?php
$message = "";

// Class and date (from the URL, or from the form when saving)
$class = "";
$date  = date('Y-m-d');

if (isset($_GET['class'])) {
    $class = mysqli_real_escape_string($conn, $_GET['class']);
}
if (isset($_GET['date']) && $_GET['date'] != "") {
    $date = mysqli_real_escape_string($conn, $_GET['date']);
}

// Save attendance
if (isset($_POST['save'])) {
    $class = mysqli_real_escape_string($conn, $_POST['class']);
    $date  = mysqli_real_escape_string($conn, $_POST['date']);

    foreach ($_POST['status'] as $student_id => $status) {
        $student_id = (int) $student_id;

        // Only these three values are allowed
        if (!in_array($status, ['Present', 'Absent', 'Leave'])) {
            $status = 'Present';
        }

        // Update if it already exists, otherwise create it
        $sql = "INSERT INTO attendance (student_id, attendance_date, status)
                VALUES ($student_id, '$date', '$status')
                ON DUPLICATE KEY UPDATE status = '$status'";
        mysqli_query($conn, $sql);
    }

    $message = "Attendance saved successfully!";
}

// Students of the selected class (with any attendance already saved for that day)
$students = null;
if ($class != "") {
    $sql = "SELECT students.id, students.gr_no, students.roll_no, students.name, attendance.status
            FROM students
            LEFT JOIN attendance
              ON attendance.student_id = students.id
              AND attendance.attendance_date = '$date'
            WHERE students.class = '$class'
            ORDER BY students.roll_no";
    $students = mysqli_query($conn, $sql);
}
?>

<div class="content">

  <div class="topbar">
    <h5 class="m-0">Attendance</h5>
  </div>

  <?php if ($message != "") { ?>
    <div class="alert alert-success"><?php echo $message; ?></div>
  <?php } ?>

  <!-- Choose class and date -->
  <div class="card shadow-sm border-0 p-3 mb-4">
    <form method="GET" class="row g-3 align-items-end">
      <div class="col-md-5">
        <label class="form-label">Class</label>
        <select name="class" class="form-select" required>
          <option value="">Select class</option>
          <?php for ($i = 1; $i <= 10; $i++) {
            $c = "Class " . $i;
            $selected = ($class == $c) ? "selected" : "";
          ?>
            <option value="<?php echo $c; ?>" <?php echo $selected; ?>><?php echo $c; ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Date</label>
        <input type="date" name="date" class="form-control"
               value="<?php echo htmlspecialchars($date); ?>" required>
      </div>
      <div class="col-md-3">
        <button class="btn btn-dark w-100">Show Students</button>
      </div>
    </form>
  </div>

  <!-- Students list and attendance -->
  <?php if ($students != null) { ?>

    <?php if (mysqli_num_rows($students) == 0) { ?>
      <div class="alert alert-warning">No students in this class yet.</div>
    <?php } else { ?>

      <form method="POST">
        <input type="hidden" name="class" value="<?php echo htmlspecialchars($class); ?>">
        <input type="hidden" name="date" value="<?php echo htmlspecialchars($date); ?>">

        <div class="card shadow-sm border-0">
          <div class="table-responsive">
            <table class="table table-hover m-0 align-middle">
              <thead class="table-light">
                <tr>
                  <th>GR No</th>
                  <th>Roll No</th>
                  <th>Name</th>
                  <th>Present</th>
                  <th>Absent</th>
                  <th>Leave</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($s = mysqli_fetch_assoc($students)) {
                  // If nothing saved yet, Present is selected by default
                  $current = $s['status'] ? $s['status'] : 'Present';
                ?>
                  <tr>
                    <td><?php echo htmlspecialchars($s['gr_no']); ?></td>
                    <td><?php echo htmlspecialchars($s['roll_no']); ?></td>
                    <td><?php echo htmlspecialchars($s['name']); ?></td>
                    <td>
                      <input type="radio" class="form-check-input"
                             name="status[<?php echo $s['id']; ?>]" value="Present"
                             <?php if ($current == 'Present') echo 'checked'; ?>>
                    </td>
                    <td>
                      <input type="radio" class="form-check-input"
                             name="status[<?php echo $s['id']; ?>]" value="Absent"
                             <?php if ($current == 'Absent') echo 'checked'; ?>>
                    </td>
                    <td>
                      <input type="radio" class="form-check-input"
                             name="status[<?php echo $s['id']; ?>]" value="Leave"
                             <?php if ($current == 'Leave') echo 'checked'; ?>>
                    </td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        </div>

        <button type="submit" name="save" class="btn btn-primary mt-3">
          <i class="bi bi-check-circle"></i> Save Attendance
        </button>
      </form>

    <?php } ?>
  <?php } ?>

</div>

<?php include 'includes/footer.php'; ?>