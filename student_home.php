<?php $allowed = ['student']; include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>
<?php include 'includes/student.php'; ?>

<?php
// Attendance counts
$present = 0; $absent = 0; $leave = 0;
$res = mysqli_query($conn, "SELECT status, COUNT(*) AS total FROM attendance
                            WHERE student_id = $sid GROUP BY status");
while ($r = mysqli_fetch_assoc($res)) {
    if ($r['status'] == 'Present') $present = $r['total'];
    if ($r['status'] == 'Absent')  $absent  = $r['total'];
    if ($r['status'] == 'Leave')   $leave   = $r['total'];
}
$days = $present + $absent + $leave;
$percent = ($days > 0) ? round(($present / $days) * 100) : 0;

// Unpaid fees
$res = mysqli_query($conn, "SELECT COUNT(*) AS cnt, SUM(amount) AS amt FROM fees
                            WHERE student_id = $sid AND status = 'Unpaid'");
$f = mysqli_fetch_assoc($res);
$unpaid_amount = $f['amt'] ? $f['amt'] : 0;

// Latest notices
$notices = mysqli_query($conn, "SELECT * FROM notices ORDER BY id DESC LIMIT 3");
?>

<div class="content">

  <div class="topbar d-flex justify-content-between align-items-center">
    <h5 class="m-0">Welcome, <?php echo htmlspecialchars($student['name']); ?> 👋</h5>
    <span class="badge bg-primary">
      <?php echo htmlspecialchars($student['class']); ?> | Roll <?php echo htmlspecialchars($student['roll_no']); ?>
    </span>
  </div>

  <div class="row g-4 mb-4">

    <div class="col-md-3">
      <div class="stat-card d-flex justify-content-between align-items-center">
        <div>
          <p class="text-muted mb-1">Attendance</p>
          <h2><?php echo $percent; ?>%</h2>
        </div>
        <i class="bi bi-calendar-check text-primary"></i>
      </div>
    </div>

    <div class="col-md-3">
      <div class="stat-card card-green d-flex justify-content-between align-items-center">
        <div>
          <p class="text-muted mb-1">Days Present</p>
          <h2><?php echo $present; ?></h2>
        </div>
        <i class="bi bi-check-circle text-success"></i>
      </div>
    </div>

    <div class="col-md-3">
      <div class="stat-card card-orange d-flex justify-content-between align-items-center">
        <div>
          <p class="text-muted mb-1">Days Absent</p>
          <h2><?php echo $absent; ?></h2>
        </div>
        <i class="bi bi-x-circle text-warning"></i>
      </div>
    </div>

    <div class="col-md-3">
      <div class="stat-card card-pink d-flex justify-content-between align-items-center">
        <div>
          <p class="text-muted mb-1">Fees Due</p>
          <h2>Rs <?php echo $unpaid_amount; ?></h2>
        </div>
        <i class="bi bi-cash-coin text-danger"></i>
      </div>
    </div>

  </div>

  <div class="row g-4">

    <div class="col-md-8">
      <div class="card shadow-sm border-0 p-3">
        <h6 class="fw-bold mb-3"><i class="bi bi-megaphone"></i> Latest Notices</h6>

        <?php if (mysqli_num_rows($notices) == 0) { ?>
          <p class="text-muted m-0">No notices yet.</p>
        <?php } ?>

        <?php while ($n = mysqli_fetch_assoc($notices)) { ?>
          <div class="border-bottom pb-2 mb-2">
            <strong><?php echo htmlspecialchars($n['title']); ?></strong>
            <small class="text-muted float-end"><?php echo date('d M', strtotime($n['created_at'])); ?></small>
            <div class="small"><?php echo htmlspecialchars($n['message']); ?></div>
          </div>
        <?php } ?>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm border-0 p-3 text-center">
        <i class="bi bi-file-earmark-text" style="font-size:40px; color:#4f46e5;"></i>
        <h6 class="fw-bold mt-2">My Report Card</h6>
        <a href="report_card.php?id=<?php echo $sid; ?>" target="_blank" class="btn btn-primary btn-sm">
          View / Print
        </a>
      </div>
    </div>

  </div>

</div>

<?php include 'includes/footer.php'; ?>