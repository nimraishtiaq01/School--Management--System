<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<?php
$message = "";
$type = "info";

if (isset($_POST['change'])) {
    $current = $_POST['current_password'];
    $new     = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];
    $uid     = (int) $_SESSION['user_id'];

    $res  = mysqli_query($conn, "SELECT password FROM users WHERE id = $uid");
    $user = mysqli_fetch_assoc($res);

    if (!password_verify($current, $user['password'])) {
        $message = "Current password is wrong!";
        $type = "danger";
    } elseif (strlen($new) < 6) {
        $message = "New password must be at least 6 characters.";
        $type = "danger";
    } elseif ($new != $confirm) {
        $message = "New password and confirm password do not match!";
        $type = "danger";
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users SET password = '$hash' WHERE id = $uid");
        $message = "Password changed successfully!";
        $type = "success";
    }
}
?>

<div class="content">

  <div class="topbar"><h5 class="m-0">Change Password</h5></div>

  <?php if ($message != "") { ?>
    <div class="alert alert-<?php echo $type; ?>"><?php echo $message; ?></div>
  <?php } ?>

  <div class="card shadow-sm border-0 p-4" style="max-width:500px;">
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Current Password</label>
        <input type="password" name="current_password" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">New Password</label>
        <input type="password" name="new_password" class="form-control" minlength="6" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Confirm New Password</label>
        <input type="password" name="confirm_password" class="form-control" minlength="6" required>
      </div>
      <button type="submit" name="change" class="btn btn-primary">Change Password</button>
    </form>
  </div>

</div>

<?php include 'includes/footer.php'; ?>