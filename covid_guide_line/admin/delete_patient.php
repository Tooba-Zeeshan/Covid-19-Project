<?php
include("./connection.php");

$id = $_GET['id'];
$query = "DELETE FROM users WHERE id='$id' AND role='patient'";
$result = mysqli_query($conn, $query);

if ($result) {
    header("Location: manage_patients.php");
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
