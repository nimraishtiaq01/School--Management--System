<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<?php
$notices = mysqli_query($conn, "SELECT * FROM notices ORDER BY id DESC");
?>

<div class="content">

  <div class="topbar"><h5 class="m-0">Notice Board</h5></div>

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
        <p class="mb-0"><?php echo nl2br(htmlspecialchars($n['message'])); ?></p>
      </div>
    </div>
  <?php } ?>

</div>

<?php include 'includes/footer.php'; ?>