<?php
session_start();
include 'config/db.php';

// If not logged in, go to the login page
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$role = $_SESSION['role'];

// If the page set $allowed and this role is not in it, send the user back home
if (isset($allowed) && !in_array($role, $allowed)) {
    if ($role == 'student') {
        header("Location: student_home.php");
    } else {
        header("Location: dashboard.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>School Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
    <script>
    // Apply the saved theme before the page is drawn
    if (localStorage.getItem('theme') === 'dark') {
      document.documentElement.setAttribute('data-bs-theme', 'dark');
    }
  </script>
</head>
<body>
    <button class="menu-btn" onclick="document.querySelector('.sidebar').classList.toggle('open')">
  <i class="bi bi-list"></i>
</button>