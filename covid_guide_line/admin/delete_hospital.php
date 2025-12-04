<?php
include("./connection.php");

$id = $_GET['id'];
$query = "DELETE FROM users WHERE id=$id AND role='hospital'";
mysqli_query($conn, $query);

header("Location: manage_hospitals.php");
