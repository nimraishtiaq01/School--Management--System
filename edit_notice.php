<?php $allowed = ['admin']; include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<?php
$message = "";

if (!isset($_GET['id'])) {
    header("Location: notices.php");
    exit;
}
$id = (int) $_GET['id'];

if (isset($_POST['update'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $text  = mysqli_real_escape_string($conn, $_POST['message']);

    mysqli_query($conn, "UPDATE notices SET title='$title', message='$text' WHERE id=$id");
    $message = "Notice updated successfully!";
}

$result = mysqli_query($conn, "SELECT * FROM notices WHERE id = $id");
$notice = mysqli_fetch_assoc($result);

if (!$notice) {
    header("Location: notices.php");
    exit;
}
?>

<div class="content">

  <div class="topbar d-flex justify-content-between align-items-center">
    <h5 class="m-0">Edit Notice</h5>
    <a href="notices.php" class="btn btn-secondary btn-sm">Back</a>
  </div>

  <?php if ($message != "") { ?>
    <div class="alert alert-success"><?php echo $message; ?></div>
  <?php } ?>

  <div class="card shadow-sm border-0 p-4">
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control"
               value="<?php echo htmlspecialchars($notice['title']); ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Message</label>
        <textarea name="message" class="form-control" rows="4" required><?php echo htmlspecialchars($notice['message']); ?></textarea>
      </div>
      <button type="submit" name="update" class="btn btn-primary">Update Notice</button>
    </form>
  </div>

</div>

<?php include 'includes/footer.php'; ?>