<?php
$conn = new mysqli("localhost","root","","lordshield");

// 🗑 DELETE BOTH TABLES DATA
$conn->query("DELETE FROM scans");
$conn->query("DELETE FROM transactions");

// optional reset ID auto increment
$conn->query("ALTER TABLE scans AUTO_INCREMENT = 1");
$conn->query("ALTER TABLE transactions AUTO_INCREMENT = 1");

header("Location: index.php");
exit();
?>