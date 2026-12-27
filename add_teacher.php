<?php $allowed = ['admin']; include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<?php
$message = "";

if (isset($_POST['save'])) {
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);

    $sql = "INSERT INTO teachers (name, subject, phone, email)
            VALUES ('$name', '$subject', '$phone', '$email')";

    if (mysqli_query($conn, $sql)) {
        $message = "Teacher added successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<div class="content">

  <div class="topbar d-flex justify-content-between align-items-center">
    <h5 class="m-0">Add New Teacher</h5>
    <a href="teachers.php" class="btn btn-secondary btn-sm">Back</a>
  </div>

  <?php if ($message != "") { ?>
    <div class="alert alert-info"><?php echo $message; ?></div>
  <?php } ?>

  <div class="card shadow-sm border-0 p-4">
    <form method="POST">
      <div class="row g-3">

        <div class="col-md-6">
          <label class="form-label">Full Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Subject</label>
          <input type="text" name="subject" class="form-control" placeholder="Maths, English..." required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Phone</label>
          <input type="text" name="phone" class="form-control">
        </div>

        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control">
        </div>

      </div>

      <button type="submit" name="save" class="btn btn-primary mt-3">Save Teacher</button>
    </form>
  </div>

</div>

<?php include 'includes/footer.php'; ?>