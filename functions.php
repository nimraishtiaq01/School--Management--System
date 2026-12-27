<?php
// Percentage se grade nikalna
function getGrade($percentage) {
    if ($percentage >= 80) return "A+";
    if ($percentage >= 70) return "A";
    if ($percentage >= 60) return "B";
    if ($percentage >= 50) return "C";
    if ($percentage >= 40) return "D";
    return "F";
}
?>