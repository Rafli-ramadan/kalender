<?php
include 'config.php';

$title = $_POST['title'];
$date = $_POST['date'];
$type = $_POST['type'];
$desc = $_POST['description'];

$conn->query("INSERT INTO events (title, date, type, description)
VALUES ('$title', '$date', '$type', '$desc')");

echo "sukses";
?>