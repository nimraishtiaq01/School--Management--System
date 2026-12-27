<?php $allowed = ['admin']; include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<?php
$message = "";
$type = "info";

if (isset($_POST['save'])) {
    $gr      = mysqli_real_escape_string($conn, trim($_POST['gr_no']));
    $roll    = mysqli_real_escape_string($conn, $_POST['roll_no']);
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $class   = mysqli_real_escape_string($conn, $_POST['class']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    // GR number must be unique
    $check = mysqli_query($conn, "SELECT id FROM students WHERE gr_no = '$gr'");

    if (mysqli_num_rows($check) > 0) {
        $message = "This GR number already exists. Please use a different one.";
        $type = "danger";
    } else {
        $sql = "INSERT INTO students (gr_no, roll_no, name, class, phone, address)
                VALUES ('$gr', '$roll', '$name', '$class', '$phone', '$address')";

        if (mysqli_query($conn, $sql)) {
            $message = "Student added successfully!";
            $type = "success";
        } else {
            $message = "Error: " . mysqli_error($conn);
            $type = "danger";
        }
    }
}
?>

<div class="content">

  <div class="topbar d-flex justify-content-between align-items-center">
    <h5 class="m-0">Add New Student</h5>
    <a href="students.php" class="btn btn-secondary btn-sm">Back</a>
  </div>

  <?php if ($message != "") { ?>
    <div class="alert alert-<?php echo $type; ?>"><?php echo $message; ?></div>
  <?php } ?>

  <div class="card shadow-sm border-0 p-4">
    <form method="POST">
      <div class="row g-3">

        <div class="col-md-4">
          <label class="form-label">GR No</label>
          <input type="text" name="gr_no" class="form-control" placeholder="GR-1013" required>
        </div>

        <div class="col-md-4">
          <label class="form-label">Roll No</label>
          <input type="text" name="roll_no" class="form-control" required>
        </div>

        <div class="col-md-4">
          <label class="form-label">Full Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Class</label>
          <select name="class" class="form-select" required>
            <option value="">Select class</option>
            <?php for ($i = 1; $i <= 10; $i++) { ?>
              <option value="Class <?php echo $i; ?>">Class <?php echo $i; ?></option>
            <?php } ?>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Phone</label>
          <input type="text" name="phone" class="form-control">
        </div>

        <div class="col-12">
          <label class="form-label">Address</label>
          <textarea name="address" class="form-control" rows="2"></textarea>
        </div>

      </div>

      <button type="submit" name="save" class="btn btn-primary mt-3">Save Student</button>
    </form>
  </div>

</div>

<?php include 'includes/footer.php'; ?>