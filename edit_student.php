<?php $allowed = ['admin']; include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<?php
$message = "";

// Kis student ko edit karna hai
if (!isset($_GET['id'])) {
    header("Location: students.php");
    exit;
}
$id = (int) $_GET['id'];

// Save button dabne par update karo
if (isset($_POST['update'])) {
    $roll    = mysqli_real_escape_string($conn, $_POST['roll_no']);
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $class   = mysqli_real_escape_string($conn, $_POST['class']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $sql = "UPDATE students SET
              roll_no = '$roll',
              name    = '$name',
              class   = '$class',
              phone   = '$phone',
              address = '$address'
            WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        $message = "Student updated successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}

// Student ka purana data nikalo
$result  = mysqli_query($conn, "SELECT * FROM students WHERE id = $id");
$student = mysqli_fetch_assoc($result);

if (!$student) {
    header("Location: students.php");
    exit;
}
?>

<div class="content">

  <div class="topbar d-flex justify-content-between align-items-center">
    <h5 class="m-0">Edit Student</h5>
    <a href="students.php" class="btn btn-secondary btn-sm">Back</a>
  </div>

  <?php if ($message != "") { ?>
    <div class="alert alert-info"><?php echo $message; ?></div>
  <?php } ?>

  <div class="card shadow-sm border-0 p-4">
    <form method="POST">
      <div class="row g-3">

        <div class="col-md-6">
          <label class="form-label">Roll No</label>
          <input type="text" name="roll_no" class="form-control"
                 value="<?php echo htmlspecialchars($student['roll_no']); ?>" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Full Name</label>
          <input type="text" name="name" class="form-control"
                 value="<?php echo htmlspecialchars($student['name']); ?>" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Class</label>
          <select name="class" class="form-select" required>
            <?php for ($i = 1; $i <= 10; $i++) {
              $c = "Class " . $i;
              $selected = ($student['class'] == $c) ? "selected" : "";
            ?>
              <option value="<?php echo $c; ?>" <?php echo $selected; ?>><?php echo $c; ?></option>
            <?php } ?>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Phone</label>
          <input type="text" name="phone" class="form-control"
                 value="<?php echo htmlspecialchars($student['phone']); ?>">
        </div>

        <div class="col-12">
          <label class="form-label">Address</label>
          <textarea name="address" class="form-control" rows="2"><?php echo htmlspecialchars($student['address']); ?></textarea>
        </div>

      </div>

      <button type="submit" name="update" class="btn btn-primary mt-3">Update Student</button>
    </form>
  </div>

</div>

<?php include 'includes/footer.php'; ?>