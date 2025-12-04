<?php
include('./connection.php');
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] !== "admin") {
    header("Location: login.php");
   
}

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    $query = "INSERT INTO vaccines (name, description) 
              VALUES ('$name','$description')";
    mysqli_query($conn, $query);

    header("Location: manage_vaccines.php");
}
include("header.php");
?>

<style>
    .brand-text { color: #223a66 !important; }
    .btn-brand {
        background-color: #223a66;
        color: #fff;
        border-radius: 8px;
    }
    .btn-brand:hover { background-color: #1b2e52; color: #fff; }
</style>

<div class="container mt-4">
    <h2 class="fw-bold brand-text">Add Vaccine</h2>
    <div class="card shadow-lg border-0 mt-3">
        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <label class="fw-semibold">Vaccine Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter vaccine name" required>
                </div>
                <div class="mb-3">
                    <label class="fw-semibold">Description</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Enter short description"></textarea>
                </div>
              
                <button type="submit" name="submit" class="btn btn-brand px-4">
                    <i class="fas fa-save"></i> Save
                </button>
            </form>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
