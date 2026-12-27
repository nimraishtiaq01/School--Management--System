<div class="sidebar">
  <h4><i class="bi bi-mortarboard-fill"></i> My School</h4>

  <?php if ($role == 'student') { ?>

    <a href="student_home.php"><i class="bi bi-house"></i> My Home</a>
    <a href="my_attendance.php"><i class="bi bi-calendar-check"></i> My Attendance</a>
    <a href="my_results.php"><i class="bi bi-journal-text"></i> My Results</a>
    <a href="my_fees.php"><i class="bi bi-cash-coin"></i> My Fees</a>
    <a href="view_notices.php"><i class="bi bi-megaphone"></i> Notices</a>

  <?php } else { ?>

    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="students.php"><i class="bi bi-people"></i> Students</a>
    <a href="attendance.php"><i class="bi bi-calendar-check"></i> Attendance</a>
    <a href="results.php"><i class="bi bi-journal-text"></i> Results</a>

    <?php if ($role == 'admin') { ?>
      <a href="teachers.php"><i class="bi bi-person-badge"></i> Teachers</a>
      <a href="fees.php"><i class="bi bi-cash-coin"></i> Fees</a>
      <a href="notices.php"><i class="bi bi-megaphone"></i> Notices</a>
      <a href="manage_users.php"><i class="bi bi-person-gear"></i> Users / Logins</a>
    <?php } else { ?>
      <a href="view_notices.php"><i class="bi bi-megaphone"></i> Notices</a>
    <?php } ?>

  <?php } ?>
    <a href="change_password.php"><i class="bi bi-key"></i> Change Password</a>
    <a href="#" id="themeBtn"><i class="bi bi-moon-stars"></i> Dark Mode</a>

  <a href="logout.php"><i class="bi bi-box-arrow-left"></i> Logout</a>
</div>