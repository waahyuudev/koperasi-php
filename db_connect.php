<?php
// File: /db_connect.php
$servername = "localhost";
$username = "root";
$password = "wahyudev";
$dbname = "koperasi";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
