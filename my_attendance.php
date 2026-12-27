<?php $allowed = ['student']; include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>
<?php include 'includes/student.php'; ?>

<?php
$records = mysqli_query($conn, "SELECT * FROM attendance
                                WHERE student_id = $sid
                                ORDER BY attendance_date DESC LIMIT 60");
?>

<div class="content">

  <div class="topbar"><h5 class="m-0">My Attendance</h5></div>

  <div class="card shadow-sm border-0">
    <div class="table-responsive">
      <table class="table table-hover m-0">
        <thead class="table-light">
          <tr>
            <th>Date</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($records) == 0) { ?>
            <tr><td colspan="2" class="text-muted">No attendance recorded yet.</td></tr>
          <?php } ?>

          <?php while ($a = mysqli_fetch_assoc($records)) {
            if ($a['status'] == 'Present')     $badge = 'bg-success';
            elseif ($a['status'] == 'Absent')  $badge = 'bg-danger';
            else                               $badge = 'bg-warning text-dark';
          ?>
            <tr>
              <td><?php echo date('d M Y', strtotime($a['attendance_date'])); ?></td>
              <td><span class="badge <?php echo $badge; ?>"><?php echo $a['status']; ?></span></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<?php include 'includes/footer.php'; ?>