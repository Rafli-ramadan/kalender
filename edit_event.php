<?php
include 'config.php';

$id = $_POST['id'];
$title = $_POST['title'];
$date = $_POST['date'];
$type = $_POST['type'];
$desc = $_POST['description'];

$conn->query("UPDATE events SET 
title='$title',
date='$date',
type='$type',
description='$desc'
WHERE id=$id");

echo "update";
?>