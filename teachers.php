<?php $allowed = ['admin']; include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<?php
// Delete a teacher
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    mysqli_query($conn, "DELETE FROM teachers WHERE id = $id");
    header("Location: teachers.php");
    exit;
}

$teachers = mysqli_query($conn, "SELECT * FROM teachers ORDER BY id DESC");
?>

<div class="content">

  <div class="topbar d-flex justify-content-between align-items-center">
    <h5 class="m-0">All Teachers</h5>
    <a href="add_teacher.php" class="btn btn-primary btn-sm">
      <i class="bi bi-plus-circle"></i> Add Teacher
    </a>
  </div>

  <div class="card shadow-sm border-0">
    <div class="table-responsive">
      <table class="table table-hover m-0 align-middle">
        <thead class="table-light">
          <tr>
            <th>Name</th>
            <th>Subject</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>

          <?php if (mysqli_num_rows($teachers) == 0) { ?>
            <tr>
              <td colspan="5" class="text-muted">No teachers added yet.</td>
            </tr>
          <?php } ?>

          <?php while ($t = mysqli_fetch_assoc($teachers)) { ?>
            <tr>
              <td><?php echo htmlspecialchars($t['name']); ?></td>
              <td><?php echo htmlspecialchars($t['subject']); ?></td>
              <td><?php echo htmlspecialchars($t['phone']); ?></td>
              <td><?php echo htmlspecialchars($t['email']); ?></td>
              <td>
                <a href="edit_teacher.php?id=<?php echo $t['id']; ?>"
                   class="btn btn-warning btn-sm">Edit</a>

                <a href="teachers.php?delete=<?php echo $t['id']; ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Delete this teacher?')">Delete</a>
              </td>
            </tr>
          <?php } ?>

        </tbody>
      </table>
    </div>
  </div>

</div>

<?php include 'includes/footer.php'; ?>