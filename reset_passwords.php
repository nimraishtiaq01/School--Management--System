<?php
include 'config/db.php';

$users = [
    'admin@school.com'   => 'admin123',
    'teacher@school.com' => 'teacher123',
    'student@school.com' => 'student123',
];

foreach ($users as $email => $pass) {
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    mysqli_query($conn, "UPDATE users SET password='$hash' WHERE email='$email'");
    echo $email . " : " . mysqli_affected_rows($conn) . " row(s) updated<br>";
}
?>