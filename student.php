<?php
$sid = (int) $_SESSION['student_id'];
$res = mysqli_query($conn, "SELECT * FROM students WHERE id = $sid");
$student = mysqli_fetch_assoc($res);

if (!$student) {
    echo '<div class="content"><div class="alert alert-warning">
          Your login is not linked to a student record. Please contact the admin.
          </div></div>';
    include 'includes/footer.php';
    exit;
}
?>