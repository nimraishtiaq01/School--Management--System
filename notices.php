<?php $allowed = ['admin']; include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<?php
$message = "";

// Post a new notice
if (isset($_POST['save'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $text  = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO notices (title, message) VALUES ('$title', '$text')";
    if (mysqli_query($conn, $sql)) {
        $message = "Notice posted successfully!";
    }
}

// Delete a notice
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    mysqli_query($conn, "DELETE FROM notices WHERE id = $id");
    header("Location: notices.php");
    exit;
}

$notices = mysqli_query($conn, "SELECT * FROM notices ORDER BY id DESC");
?>

<div class="content">

  <div class="topbar"><h5 class="m-0">Notice Board</h5></div>

  <?php if ($message != "") { ?>
    <div class="alert alert-success"><?php echo $message; ?></div>
  <?php } ?>

  <!-- New notice form -->
  <div class="card shadow-sm border-0 p-3 mb-4">
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Message</label>
        <textarea name="message" class="form-control" rows="3" required></textarea>
      </div>
      <button type="submit" name="save" class="btn btn-primary">Post Notice</button>
    </form>
  </div>

  <!-- All notices -->
  <?php if (mysqli_num_rows($notices) == 0) { ?>
    <div class="alert alert-info">No notices yet.</div>
  <?php } ?>

  <?php while ($n = mysqli_fetch_assoc($notices)) { ?>
    <div class="card shadow-sm border-0 mb-3 notice-card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <h6 class="fw-bold"><?php echo htmlspecialchars($n['title']); ?></h6>
          <small class="text-muted"><?php echo date('d M Y', strtotime($n['created_at'])); ?></small>
        </div>
        <p class="mb-2"><?php echo nl2br(htmlspecialchars($n['message'])); ?></p>

        <a href="edit_notice.php?id=<?php echo $n['id']; ?>"
           class="btn btn-warning btn-sm">Edit</a>

        <a href="notices.php?delete=<?php echo $n['id']; ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Delete this notice?')">Delete</a>
      </div>
    </div>
  <?php } ?>

</div>

<?php include 'includes/footer.php'; ?>