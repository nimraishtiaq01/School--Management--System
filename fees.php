<?php $allowed = ['admin']; include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<?php
$message = "";

// Add a new fee
if (isset($_POST['save'])) {
    $student_id = (int) $_POST['student_id'];
    $month      = mysqli_real_escape_string($conn, $_POST['month']);
    $amount     = (int) $_POST['amount'];

    $sql = "INSERT INTO fees (student_id, month, amount) VALUES ($student_id, '$month', $amount)";
    if (mysqli_query($conn, $sql)) {
        $message = "Fee added successfully!";
    }
}

// Mark a fee as paid
if (isset($_GET['paid'])) {
    $id = (int) $_GET['paid'];
    mysqli_query($conn, "UPDATE fees SET status='Paid', paid_date=CURDATE() WHERE id=$id");
    header("Location: fees.php");
    exit;
}

// Delete a fee
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    mysqli_query($conn, "DELETE FROM fees WHERE id=$id");
    header("Location: fees.php");
    exit;
}

// Status filter
$status = "";
if (isset($_GET['status'])) {
    $status = mysqli_real_escape_string($conn, $_GET['status']);
}

$sql = "SELECT fees.*, students.name, students.roll_no, students.gr_no, students.class
        FROM fees
        JOIN students ON students.id = fees.student_id";
if ($status != "") {
    $sql .= " WHERE fees.status = '$status'";
}
$sql .= " ORDER BY fees.id DESC";
$fees = mysqli_query($conn, $sql);

// Students for the dropdown
$students = mysqli_query($conn, "SELECT id, gr_no, roll_no, name, class FROM students ORDER BY class, roll_no");
?>

<div class="content">

  <div class="topbar"><h5 class="m-0">Fees</h5></div>

  <?php if ($message != "") { ?>
    <div class="alert alert-success"><?php echo $message; ?></div>
  <?php } ?>

  <!-- Add fee form -->
  <div class="card shadow-sm border-0 p-3 mb-4">
    <form method="POST" class="row g-3 align-items-end">
      <div class="col-md-4">
        <label class="form-label">Student</label>
        <select name="student_id" class="form-select" required>
          <option value="">Select student</option>
          <?php while ($s = mysqli_fetch_assoc($students)) { ?>
            <option value="<?php echo $s['id']; ?>">
              <?php echo htmlspecialchars($s['name'] . " (" . $s['gr_no'] . " - " . $s['class'] . ")"); ?>
            </option>
          <?php } ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Month</label>
        <input type="text" name="month" class="form-control" placeholder="January 2027" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Amount</label>
        <input type="number" name="amount" class="form-control" min="1" required>
      </div>
      <div class="col-md-2">
        <button type="submit" name="save" class="btn btn-primary w-100">Add Fee</button>
      </div>
    </form>
  </div>

  <!-- Filter -->
  <form method="GET" class="mb-3 d-flex gap-2">
    <select name="status" class="form-select" style="max-width:200px">
      <option value="">All</option>
      <option value="Paid"   <?php if ($status == "Paid") echo "selected"; ?>>Paid</option>
      <option value="Unpaid" <?php if ($status == "Unpaid") echo "selected"; ?>>Unpaid</option>
    </select>
    <button class="btn btn-dark">Filter</button>
    <a href="fees.php" class="btn btn-outline-secondary">Reset</a>
  </form>

  <!-- Fees list -->
  <div class="card shadow-sm border-0">
    <div class="table-responsive">
      <table class="table table-hover m-0 align-middle">
        <thead class="table-light">
          <tr>
            <th>Student</th>
            <th>Class</th>
            <th>Month</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>

          <?php if (mysqli_num_rows($fees) == 0) { ?>
            <tr>
              <td colspan="6" class="text-muted">No fee records found.</td>
            </tr>
          <?php } ?>

          <?php while ($f = mysqli_fetch_assoc($fees)) { ?>
            <tr>
              <td>
                <?php echo htmlspecialchars($f['name']); ?>
                <br>
                <small class="text-muted">
                  <?php echo htmlspecialchars($f['gr_no']); ?> | Roll <?php echo htmlspecialchars($f['roll_no']); ?>
                </small>
              </td>
              <td><?php echo htmlspecialchars($f['class']); ?></td>
              <td><?php echo htmlspecialchars($f['month']); ?></td>
              <td>Rs <?php echo $f['amount']; ?></td>
              <td>
                <?php if ($f['status'] == 'Paid') { ?>
                  <span class="badge bg-success">Paid</span>
                <?php } else { ?>
                  <span class="badge bg-danger">Unpaid</span>
                <?php } ?>
              </td>
              <td>
                <?php if ($f['status'] == 'Unpaid') { ?>
                  <a href="fees.php?paid=<?php echo $f['id']; ?>"
                     class="btn btn-success btn-sm">Mark Paid</a>
                <?php } else { ?>
                  <a href="receipt.php?id=<?php echo $f['id']; ?>"
                     class="btn btn-info btn-sm" target="_blank">Receipt</a>
                <?php } ?>

                <a href="edit_fee.php?id=<?php echo $f['id']; ?>"
                   class="btn btn-warning btn-sm">Edit</a>

                <a href="fees.php?delete=<?php echo $f['id']; ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Delete this fee?')">Delete</a>
              </td>
            </tr>
          <?php } ?>

        </tbody>
      </table>
    </div>
  </div>

</div>

<?php include 'includes/footer.php'; ?>