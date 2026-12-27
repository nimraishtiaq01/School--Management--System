<?php $allowed = ['admin']; include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<?php
$message = "";
$type = "info";

// All students (used by both dropdowns on this page)
$student_list = [];
$res = mysqli_query($conn, "SELECT id, gr_no, roll_no, name, class FROM students ORDER BY class, roll_no");
while ($row = mysqli_fetch_assoc($res)) {
    $student_list[] = $row;
}

// Create a new login
if (isset($_POST['save'])) {
    $name       = mysqli_real_escape_string($conn, $_POST['name']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $user_role  = $_POST['role'];
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $student_id = (int) ($_POST['student_id'] ?? 0);

    if (!in_array($user_role, ['teacher', 'student'])) {
        $message = "Invalid role!";
        $type = "danger";
    } elseif ($user_role == 'student' && $student_id == 0) {
        $message = "Please select a student for this login!";
        $type = "danger";
    } else {
        $sid_sql = ($user_role == 'student') ? $student_id : "NULL";

        $sql = "INSERT INTO users (name, email, password, role, student_id)
                VALUES ('$name', '$email', '$password', '$user_role', $sid_sql)";

        if (mysqli_query($conn, $sql)) {
            $message = "Login created! Email: " . htmlspecialchars($_POST['email']);
            $type = "success";
        } else {
            $message = "Error: this email may already exist.";
            $type = "danger";
        }
    }
}

// Link an existing student login to a student
if (isset($_POST['link'])) {
    $uid = (int) $_POST['user_id'];
    $sid = (int) $_POST['student_id'];

    if ($sid > 0) {
        mysqli_query($conn, "UPDATE users SET student_id = $sid WHERE id = $uid AND role = 'student'");
        $message = "Login linked to the student successfully!";
        $type = "success";
    } else {
        $message = "Please select a student to link.";
        $type = "danger";
    }
}

// Delete a login (admin accounts cannot be deleted)
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    if ($id != $_SESSION['user_id']) {
        mysqli_query($conn, "DELETE FROM users WHERE id = $id AND role != 'admin'");
    }
    header("Location: manage_users.php");
    exit;
}

$users = mysqli_query($conn, "SELECT users.*, students.name AS student_name, students.gr_no AS student_gr
                              FROM users
                              LEFT JOIN students ON students.id = users.student_id
                              ORDER BY users.id DESC");
?>

<div class="content">

  <div class="topbar"><h5 class="m-0">Users / Logins</h5></div>

  <?php if ($message != "") { ?>
    <div class="alert alert-<?php echo $type; ?>"><?php echo $message; ?></div>
  <?php } ?>

  <!-- Create login form -->
  <div class="card shadow-sm border-0 p-4 mb-4">
    <h6 class="fw-bold mb-3">Create New Login</h6>
    <form method="POST">
      <div class="row g-3">

        <div class="col-md-4">
          <label class="form-label">Full Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>

        <div class="col-md-4">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>

        <div class="col-md-4">
          <label class="form-label">Password</label>
          <input type="text" name="password" class="form-control" minlength="6" required>
        </div>

        <div class="col-md-4">
          <label class="form-label">Role</label>
          <select name="role" id="role" class="form-select" required>
            <option value="teacher">Teacher</option>
            <option value="student">Student</option>
          </select>
        </div>

        <div class="col-md-8" id="studentBox" style="display:none;">
          <label class="form-label">Which Student?</label>
          <select name="student_id" class="form-select">
            <option value="0">Select student</option>
            <?php foreach ($student_list as $s) { ?>
              <option value="<?php echo $s['id']; ?>">
                <?php echo htmlspecialchars($s['name'] . " (" . $s['gr_no'] . " - " . $s['class'] . ")"); ?>
              </option>
            <?php } ?>
          </select>
        </div>

      </div>

      <button type="submit" name="save" class="btn btn-primary mt-3">Create Login</button>
    </form>
  </div>

  <!-- All logins -->
  <div class="card shadow-sm border-0">
    <div class="table-responsive">
      <table class="table table-hover m-0 align-middle">
        <thead class="table-light">
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Student</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($u = mysqli_fetch_assoc($users)) { ?>
            <tr>
              <td><?php echo htmlspecialchars($u['name']); ?></td>
              <td><?php echo htmlspecialchars($u['email']); ?></td>
              <td><span class="badge bg-primary"><?php echo ucfirst($u['role']); ?></span></td>
              <td>
                <?php if ($u['role'] == 'student' && !$u['student_name']) { ?>

                  <!-- Not linked yet: pick a student and link -->
                  <form method="POST" class="d-flex gap-2">
                    <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                    <select name="student_id" class="form-select form-select-sm" style="min-width:200px;">
                      <option value="0">Not linked, select student</option>
                      <?php foreach ($student_list as $s) { ?>
                        <option value="<?php echo $s['id']; ?>">
                          <?php echo htmlspecialchars($s['name'] . " (" . $s['gr_no'] . ")"); ?>
                        </option>
                      <?php } ?>
                    </select>
                    <button type="submit" name="link" class="btn btn-success btn-sm">Link</button>
                  </form>

                <?php } elseif ($u['student_name']) { ?>
                  <?php echo htmlspecialchars($u['student_name']); ?>
                  <small class="text-muted">(<?php echo htmlspecialchars($u['student_gr']); ?>)</small>
                <?php } else { echo "-"; } ?>
              </td>
              <td>
                <?php if ($u['role'] != 'admin') { ?>
                  <a href="manage_users.php?delete=<?php echo $u['id']; ?>"
                     class="btn btn-danger btn-sm"
                     onclick="return confirm('Delete this login?')">Delete</a>
                <?php } ?>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<script>
  // Show the student dropdown only when the role is Student
  var roleBox = document.getElementById('role');
  var studentBox = document.getElementById('studentBox');

  roleBox.addEventListener('change', function () {
    studentBox.style.display = (roleBox.value === 'student') ? 'block' : 'none';
  });
</script>

<?php include 'includes/footer.php'; ?>