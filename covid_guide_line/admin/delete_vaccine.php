<?php
include("./connection.php");

$id = $_GET['id'];
$query = "DELETE FROM vaccines WHERE id=$id";
mysqli_query($conn, $query);

header("Location: manage_vaccines.php");
