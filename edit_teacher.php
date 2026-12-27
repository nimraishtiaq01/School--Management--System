<?php $allowed = ['admin']; include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<?php
$message = "";

if (!isset($_GET['id'])) {
    header("Location: teachers.php");
    exit;
}
$id = (int) $_GET['id'];

if (isset($_POST['update'])) {
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);

    $sql = "UPDATE teachers SET name='$name', subject='$subject', phone='$phone', email='$email' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        $message = "Teacher update ho gaya!";
    }
}

$result  = mysqli_query($conn, "SELECT * FROM teachers WHERE id = $id");
$teacher = mysqli_fetch_assoc($result);

if (!$teacher) {
    header("Location: teachers.php");
    exit;
}
?>

<div class="content">

  <div class="topbar d-flex justify-content-between align-items-center">
    <h5 class="m-0">Edit Teacher</h5>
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
          <input type="text" name="name" class="form-control"
                 value="<?php echo htmlspecialchars($teacher['name']); ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Subject</label>
          <input type="text" name="subject" class="form-control"
                 value="<?php echo htmlspecialchars($teacher['subject']); ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Phone</label>
          <input type="text" name="phone" class="form-control"
                 value="<?php echo htmlspecialchars($teacher['phone']); ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control"
                 value="<?php echo htmlspecialchars($teacher['email']); ?>">
        </div>
      </div>
      <button type="submit" name="update" class="btn btn-primary mt-3">Update Teacher</button>
    </form>
  </div>

</div>

<?php include 'includes/footer.php'; ?>