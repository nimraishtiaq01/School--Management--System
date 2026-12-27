<?php $allowed = ['student']; include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>
<?php include 'includes/student.php'; ?>

<?php
$fees = mysqli_query($conn, "SELECT * FROM fees WHERE student_id = $sid ORDER BY id DESC");
?>

<div class="content">

  <div class="topbar"><h5 class="m-0">My Fees</h5></div>

  <div class="card shadow-sm border-0">
    <div class="table-responsive">
      <table class="table table-hover m-0 align-middle">
        <thead class="table-light">
          <tr>
            <th>Month</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Receipt</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($fees) == 0) { ?>
            <tr><td colspan="4" class="text-muted">No fee records yet.</td></tr>
          <?php } ?>

          <?php while ($f = mysqli_fetch_assoc($fees)) { ?>
            <tr>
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
                <?php if ($f['status'] == 'Paid') { ?>
                  <a href="receipt.php?id=<?php echo $f['id']; ?>" target="_blank" class="btn btn-info btn-sm">Receipt</a>
                <?php } else { echo "-"; } ?>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<?php include 'includes/footer.php'; ?>