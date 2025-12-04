<?php
include('./connection.php');
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] !== "admin") {
    header("Location: login.php");
   
}


$id = $_GET['id'];
$query = "SELECT * FROM users WHERE id=$id AND role='hospital'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $name  =  $_POST['name'];
    $email = $_POST['email'];

    // image update
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = "./images/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    } else {
        $image = $row['image'];
    }

    $update = "UPDATE users SET name='$name', email='$email', image='$image' WHERE id=$id";
    mysqli_query($conn, $update);

    header("Location: manage_hospitals.php");
    exit();
}
include("header.php");
?>

<style>
    /* Brand: #223a66 */
    .brand-bg   { background-color: #223a66 !important; }
    .brand-text { color: #223a66 !important; }

    .card { border-radius: 14px; }
    .btn-brand {
        background-color: #223a66;
        color: #fff;
        border: none;
        border-radius: 8px;
    }
    .btn-brand:hover { background-color: #1b2e52; color:#fff; }
</style>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-lg border-0">
                <div class="card-header brand-bg text-white fw-bold">
                    <i class="fas fa-edit me-2"></i> Edit Hospital
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label fw-semibold brand-text">Hospital Name</label>
                            <input type="text" name="name" class="form-control" value="<?= $row['name']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold brand-text">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= $row['email']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold brand-text">Hospital Image</label><br>
                            <?php if ($row['image']) { ?>
                                <img src="./images/userimages/<?= $row['image']; ?>" width="120" class="rounded shadow mb-2"><br>
                            <?php } ?>
                            <input type="file" name="image" class="form-control">
                        </div>
                        <button type="submit" name="update" class="btn btn-brand w-100">
                            <i class="fas fa-save me-1"></i> Update Hospital
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
