<?php
include('./connection.php');
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] !== "admin") {
    header("Location: login.php");
   
}

$id = $_GET['id'];
$query = "SELECT * FROM vaccines WHERE id=$id";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];


    $update = "UPDATE vaccines SET name='$name', description='$description' WHERE id=$id";
    mysqli_query($conn, $update);

    header("Location: manage_vaccines.php");
}
include("header.php");
?>

<div class="container mt-4">
    <div class="card shadow-lg border-0">
        <div class="card-header text-white" style="background-color:#223a66;">
            <h4 class="mb-0">✏️ Edit Vaccine</h4>
        </div>
        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label fw-bold">Vaccine Name</label>
                    <input type="text" name="name" class="form-control" 
                           value="<?= $row['name']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="3"><?= $row['description']; ?></textarea>
                </div>
         
                <button type="submit" name="update" 
                        class="btn text-white px-4" 
                        style="background-color:#223a66;">
                    Update Vaccine
                </button>
            </form>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
