<?php $allowed = ['admin', 'teacher']; include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<?php
// Students
$r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM students"));
$total_students = $r['total'];

// Teachers
$r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM teachers"));
$total_teachers = $r['total'];

// Present today
$r = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM attendance
     WHERE attendance_date = CURDATE() AND status = 'Present'"));
$present_today = $r['total'];

// Absent today
$r = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM attendance
     WHERE attendance_date = CURDATE() AND status = 'Absent'"));
$absent_today = $r['total'];

// Fees collected and pending (amounts)
$r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) AS total FROM fees WHERE status='Paid'"));
$collected = $r['total'] ? $r['total'] : 0;

$r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) AS total FROM fees WHERE status='Unpaid'"));
$pending = $r['total'] ? $r['total'] : 0;

// Students per class (for the bar chart)
$class_labels = [];
$class_counts = [];
$res = mysqli_query($conn, "SELECT class, COUNT(*) AS total FROM students GROUP BY class ORDER BY class");
while ($row = mysqli_fetch_assoc($res)) {
    $class_labels[] = $row['class'];
    $class_counts[] = (int) $row['total'];
}

// Latest notices
$latest_notices = mysqli_query($conn, "SELECT * FROM notices ORDER BY id DESC LIMIT 4");
?>

<div class="content">

  <div class="topbar d-flex justify-content-between align-items-center">
    <h5 class="m-0">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> 👋</h5>
    <span class="badge bg-primary"><?php echo ucfirst($_SESSION['role']); ?></span>
  </div>

  <!-- Stat cards -->
  <div class="row g-4 mb-4">

    <div class="col-md-3">
      <div class="stat-card d-flex justify-content-between align-items-center">
        <div>
          <p class="text-muted mb-1">Students</p>
          <h2><?php echo $total_students; ?></h2>
        </div>
        <i class="bi bi-people text-primary"></i>
      </div>
    </div>

    <div class="col-md-3">
      <div class="stat-card card-green d-flex justify-content-between align-items-center">
        <div>
          <p class="text-muted mb-1">Teachers</p>
          <h2><?php echo $total_teachers; ?></h2>
        </div>
        <i class="bi bi-person-badge text-success"></i>
      </div>
    </div>

    <div class="col-md-3">
      <div class="stat-card card-orange d-flex justify-content-between align-items-center">
        <div>
          <p class="text-muted mb-1">Present Today</p>
          <h2><?php echo $present_today; ?></h2>
        </div>
        <i class="bi bi-check-circle text-warning"></i>
      </div>
    </div>

    <div class="col-md-3">
      <div class="stat-card card-pink d-flex justify-content-between align-items-center">
        <div>
          <p class="text-muted mb-1">Absent Today</p>
          <h2><?php echo $absent_today; ?></h2>
        </div>
        <i class="bi bi-x-circle text-danger"></i>
      </div>
    </div>

  </div>

  <!-- Charts -->
  <div class="row g-4 mb-4">

    <div class="col-md-7">
      <div class="card shadow-sm border-0 p-3">
        <h6 class="fw-bold mb-3"><i class="bi bi-bar-chart"></i> Students per Class</h6>
        <div style="height:260px;">
          <canvas id="classChart"></canvas>
        </div>
      </div>
    </div>

    <div class="col-md-5">
      <div class="card shadow-sm border-0 p-3">
        <h6 class="fw-bold mb-3"><i class="bi bi-pie-chart"></i> Fees: Paid vs Unpaid</h6>
        <div style="height:260px;">
          <canvas id="feesChart"></canvas>
        </div>
      </div>
    </div>

  </div>

  <!-- Fees and notices -->
  <div class="row g-4">

    <div class="col-md-3">
      <div class="stat-card card-green d-flex justify-content-between align-items-center">
        <div>
          <p class="text-muted mb-1">Fees Collected</p>
          <h2>Rs <?php echo $collected; ?></h2>
        </div>
        <i class="bi bi-wallet2 text-success"></i>
      </div>
    </div>

    <div class="col-md-3">
      <div class="stat-card card-pink d-flex justify-content-between align-items-center">
        <div>
          <p class="text-muted mb-1">Fees Pending</p>
          <h2>Rs <?php echo $pending; ?></h2>
        </div>
        <i class="bi bi-cash-coin text-danger"></i>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card shadow-sm border-0 p-3">
        <h6 class="fw-bold mb-3"><i class="bi bi-megaphone"></i> Latest Notices</h6>

        <?php if (mysqli_num_rows($latest_notices) == 0) { ?>
          <p class="text-muted m-0">No notices yet.</p>
        <?php } ?>

        <?php while ($n = mysqli_fetch_assoc($latest_notices)) { ?>
          <div class="border-bottom pb-2 mb-2">
            <strong><?php echo htmlspecialchars($n['title']); ?></strong>
            <small class="text-muted float-end"><?php echo date('d M', strtotime($n['created_at'])); ?></small>
            <div class="small"><?php echo htmlspecialchars($n['message']); ?></div>
          </div>
        <?php } ?>
      </div>
    </div>

  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
  // Text colour that works in both light and dark mode
  var isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
  Chart.defaults.color = isDark ? '#e5e7eb' : '#374151';

  // Bar chart: students per class
  new Chart(document.getElementById('classChart'), {
    type: 'bar',
    data: {
      labels: <?php echo json_encode($class_labels); ?>,
      datasets: [{
        label: 'Students',
        data: <?php echo json_encode($class_counts); ?>,
        backgroundColor: '#4f46e5',
        borderRadius: 6
      }]
    },
    options: {
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    }
  });

  // Doughnut chart: fees paid vs unpaid
  new Chart(document.getElementById('feesChart'), {
    type: 'doughnut',
    data: {
      labels: ['Paid', 'Unpaid'],
      datasets: [{
        data: [<?php echo (int) $collected; ?>, <?php echo (int) $pending; ?>],
        backgroundColor: ['#16a34a', '#ec4899']
      }]
    },
    options: { maintainAspectRatio: false }
  });
</script>

<?php include 'includes/footer.php'; ?>