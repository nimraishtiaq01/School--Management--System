<?php $allowed = ['admin', 'teacher']; include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>
<?php include 'includes/functions.php'; ?>

<?php
// Delete a result (admin only)
if (isset($_GET['delete']) && $_SESSION['role'] == 'admin') {
    $id = (int) $_GET['delete'];
    mysqli_query($conn, "DELETE FROM results WHERE id = $id");
    header("Location: results.php");
    exit;
}

// Search: every word must match the name, GR no, roll no or class
$search = "";
$where  = "1=1";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
    $words  = preg_split('/[\s()\-,]+/', $search, -1, PREG_SPLIT_NO_EMPTY);

    foreach ($words as $w) {
        $w = mysqli_real_escape_string($conn, $w);
        $where .= " AND (students.name LIKE '%$w%'
                    OR students.roll_no LIKE '%$w%'
                    OR students.gr_no LIKE '%$w%'
                    OR students.class LIKE '%$w%')";
    }
}

$sql = "SELECT results.*, students.name, students.roll_no, students.gr_no, students.class
        FROM results
        JOIN students ON students.id = results.student_id
        WHERE $where
        ORDER BY results.id DESC";
$results = mysqli_query($conn, $sql);
?>

<div class="content">

  <div class="topbar d-flex justify-content-between align-items-center">
    <h5 class="m-0">Results</h5>
    <a href="add_result.php" class="btn btn-primary btn-sm">
      <i class="bi bi-plus-circle"></i> Add Result
    </a>
  </div>

  <form method="GET" class="mb-3 d-flex gap-2">
    <input type="text" name="search" class="form-control"
           placeholder="Search by name, GR no, roll no or class"
           value="<?php echo htmlspecialchars($search); ?>">
    <button class="btn btn-dark">Search</button>
    <a href="results.php" class="btn btn-outline-secondary">Reset</a>
  </form>

  <div class="card shadow-sm border-0">
    <div class="table-responsive">
      <table class="table table-hover m-0 align-middle">
        <thead class="table-light">
          <tr>
            <th>Student</th>
            <th>Class</th>
            <th>Exam</th>
            <th>Subject</th>
            <th>Marks</th>
            <th>%</th>
            <th>Grade</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>

          <?php if (mysqli_num_rows($results) == 0) { ?>
            <tr>
              <td colspan="8" class="text-muted">No results found.</td>
            </tr>
          <?php } ?>

          <?php while ($r = mysqli_fetch_assoc($results)) {
            $percentage = round(($r['marks'] / $r['total_marks']) * 100, 1);
            $grade = getGrade($percentage);
            $badge = ($grade == "F") ? "bg-danger" : "bg-success";
          ?>
            <tr>
              <td>
                <?php echo htmlspecialchars($r['name']); ?>
                <br>
                <small class="text-muted">
                  <?php echo htmlspecialchars($r['gr_no']); ?> | Roll <?php echo htmlspecialchars($r['roll_no']); ?>
                </small>
              </td>
              <td><?php echo htmlspecialchars($r['class']); ?></td>
              <td><?php echo htmlspecialchars($r['exam_name']); ?></td>
              <td><?php echo htmlspecialchars($r['subject']); ?></td>
              <td><?php echo $r['marks']; ?> / <?php echo $r['total_marks']; ?></td>
              <td><?php echo $percentage; ?>%</td>
              <td><span class="badge <?php echo $badge; ?>"><?php echo $grade; ?></span></td>
              <td>
                <a href="edit_result.php?id=<?php echo $r['id']; ?>"
                   class="btn btn-warning btn-sm">Edit</a>

                <?php if ($_SESSION['role'] == 'admin') { ?>
                  <a href="results.php?delete=<?php echo $r['id']; ?>"
                     class="btn btn-danger btn-sm"
                     onclick="return confirm('Delete this result?')">Delete</a>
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