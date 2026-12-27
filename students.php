<?php $allowed = ['admin', 'teacher']; include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<?php
// Delete a student (admin only)
if (isset($_GET['delete']) && $_SESSION['role'] == 'admin') {
    $id = (int) $_GET['delete'];
    mysqli_query($conn, "DELETE FROM students WHERE id = $id");
    header("Location: students.php");
    exit;
}

// Search by name, GR no or roll no
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

$sql = "SELECT * FROM students
        WHERE name LIKE '%$search%'
           OR roll_no LIKE '%$search%'
           OR gr_no LIKE '%$search%'
        ORDER BY id DESC";
$students = mysqli_query($conn, $sql);
?>

<div class="content">

  <div class="topbar d-flex justify-content-between align-items-center">
    <h5 class="m-0">All Students</h5>

    <?php if ($_SESSION['role'] == 'admin') { ?>
      <a href="add_student.php" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle"></i> Add Student
      </a>
    <?php } ?>
  </div>

  <form method="GET" class="mb-3 d-flex gap-2">
    <input type="text" name="search" class="form-control"
           placeholder="Search by name, GR no or roll no"
           value="<?php echo htmlspecialchars($search); ?>">
    <button class="btn btn-dark">Search</button>
    <a href="students.php" class="btn btn-outline-secondary">Reset</a>
  </form>

  <div class="card shadow-sm border-0">
    <div class="table-responsive">
      <table class="table table-hover m-0">
        <thead class="table-light">
          <tr>
            <th>GR No</th>
            <th>Roll No</th>
            <th>Name</th>
            <th>Class</th>
            <th>Phone</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>

          <?php if (mysqli_num_rows($students) == 0) { ?>
            <tr>
              <td colspan="6" class="text-muted">No students found.</td>
            </tr>
          <?php } ?>

          <?php while ($s = mysqli_fetch_assoc($students)) { ?>
            <tr>
              <td><?php echo htmlspecialchars($s['gr_no']); ?></td>
              <td><?php echo htmlspecialchars($s['roll_no']); ?></td>
              <td><?php echo htmlspecialchars($s['name']); ?></td>
              <td><?php echo htmlspecialchars($s['class']); ?></td>
              <td><?php echo htmlspecialchars($s['phone']); ?></td>
              <td>
                <a href="report_card.php?id=<?php echo $s['id']; ?>"
                   class="btn btn-info btn-sm" target="_blank">Report</a>

                <?php if ($_SESSION['role'] == 'admin') { ?>
                  <a href="edit_student.php?id=<?php echo $s['id']; ?>"
                     class="btn btn-warning btn-sm">Edit</a>

                  <a href="students.php?delete=<?php echo $s['id']; ?>"
                     class="btn btn-danger btn-sm"
                     onclick="return confirm('Delete this student?')">Delete</a>
                <?php } ?>
              </td>
            </tr>
          <?php } ?>

        </tbody>
      </table>
    </div>
  </div>

</div>

<?php include 'includes/footer.php'; ?>