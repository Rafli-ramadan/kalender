<?php
$conn = new mysqli("localhost", "root", "", "kalender_sekolah");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>