<?php
$host = 'localhost';
$user = 'root';
$pass = ''; // kosong kalau XAMPP default
$db   = 'hsis_pathfinder';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Sambungan ke database gagal: " . $conn->connect_error);
}
?>
