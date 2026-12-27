<?php $allowed = ['student']; include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>
<?php include 'includes/functions.php'; ?>
<?php include 'includes/student.php'; ?>

<?php
$results = mysqli_query($conn, "SELECT * FROM results
                                WHERE student_id = $sid
                                ORDER BY exam_name, subject");
?>

<div class="content">

  <div class="topbar d-flex justify-content-between align-items-center">
    <h5 class="m-0">My Results</h5>
    <a href="report_card.php?id=<?php echo $sid; ?>" target="_blank" class="btn btn-primary btn-sm">
      <i class="bi bi-printer"></i> Report Card
    </a>
  </div>

  <div class="card shadow-sm border-0">
    <div class="table-responsive">
      <table class="table table-hover m-0">
        <thead class="table-light">
          <tr>
            <th>Exam</th>
            <th>Subject</th>
            <th>Marks</th>
            <th>%</th>
            <th>Grade</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($results) == 0) { ?>
            <tr><td colspan="5" class="text-muted">No results added yet.</td></tr>
          <?php } ?>

          <?php while ($r = mysqli_fetch_assoc($results)) {
            $pct = round(($r['marks'] / $r['total_marks']) * 100, 1);
            $grade = getGrade($pct);
            $badge = ($grade == "F") ? "bg-danger" : "bg-success";
          ?>
            <tr>
              <td><?php echo htmlspecialchars($r['exam_name']); ?></td>
              <td><?php echo htmlspecialchars($r['subject']); ?></td>
              <td><?php echo $r['marks']; ?> / <?php echo $r['total_marks']; ?></td>
              <td><?php echo $pct; ?>%</td>
              <td><span class="badge <?php echo $badge; ?>"><?php echo $grade; ?></span></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<?php include 'includes/footer.php'; ?>