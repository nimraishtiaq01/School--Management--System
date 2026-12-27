<?php $allowed = ['admin']; include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<?php
$message = "";

if (!isset($_GET['id'])) {
    header("Location: fees.php");
    exit;
}
$id = (int) $_GET['id'];

if (isset($_POST['update'])) {
    $month  = mysqli_real_escape_string($conn, $_POST['month']);
    $amount = (int) $_POST['amount'];
    $status = $_POST['status'];

    if (!in_array($status, ['Paid', 'Unpaid'])) {
        $status = 'Unpaid';
    }

    // Paid fee gets a date, Unpaid fee has no date
    $paid_date = ($status == 'Paid') ? "IFNULL(paid_date, CURDATE())" : "NULL";

    mysqli_query($conn, "UPDATE fees SET month='$month', amount=$amount,
                         status='$status', paid_date=$paid_date WHERE id=$id");
    $message = "Fee updated successfully!";
}

$result = mysqli_query($conn, "SELECT fees.*, students.name, students.class
                               FROM fees
                               JOIN students ON students.id = fees.student_id
                               WHERE fees.id = $id");
$fee = mysqli_fetch_assoc($result);

if (!$fee) {
    header("Location: fees.php");
    exit;
}
?>

<div class="content">

  <div class="topbar d-flex justify-content-between align-items-center">
    <h5 class="m-0">Edit Fee</h5>
    <a href="fees.php" class="btn btn-secondary btn-sm">Back</a>
  </div>

  <?php if ($message != "") { ?>
    <div class="alert alert-success"><?php echo $message; ?></div>
  <?php } ?>

  <div class="card shadow-sm border-0 p-4">
    <p class="text-muted">
      Student: <strong><?php echo htmlspecialchars($fee['name']); ?></strong>
      (<?php echo htmlspecialchars($fee['class']); ?>)
    </p>

    <form method="POST">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Month</label>
          <input type="text" name="month" class="form-control"
                 value="<?php echo htmlspecialchars($fee['month']); ?>" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Amount</label>
          <input type="number" name="amount" class="form-control" min="1"
                 value="<?php echo $fee['amount']; ?>" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Status</label>
          <select name="status" class="form-select">
            <option value="Unpaid" <?php if ($fee['status'] == 'Unpaid') echo 'selected'; ?>>Unpaid</option>
            <option value="Paid"   <?php if ($fee['status'] == 'Paid') echo 'selected'; ?>>Paid</option>
          </select>
        </div>
      </div>

      <button type="submit" name="update" class="btn btn-primary mt-3">Update Fee</button>
    </form>
  </div>

</div>

<?php include 'includes/footer.php'; ?>