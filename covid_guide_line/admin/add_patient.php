<?php

include('./connection.php');
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] !== "admin") {
    header("Location: login.php");
   
}

if (isset($_POST['submit'])) {
    $name =  $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // secure hashing
    $image = $_FILES['image']['name'];

    
    
    $target = "./images/" . basename($image);

    // File upload check
    if (!empty($image)) {
        $fileType = strtolower(pathinfo($target, PATHINFO_EXTENSION));
        $allowedTypes = ["jpg", "jpeg", "png", "gif"];

        if (in_array($fileType, $allowedTypes)) {
            move_uploaded_file($_FILES['image']['tmp_name'], $target);
        } else {
            echo "<script>alert('Only JPG, JPEG, PNG & GIF files are allowed!');</script>";
            $image = ""; // reset image if invalid
        }
    }

    $query = "INSERT INTO users (name, email, password, role, image, status, created_at) 
              VALUES ('$name','$email','$password','patient','$image','Approved',NOW())";
    $result = mysqli_query($conn, $query);

    if ($result) {
        header("Location: manage_patients.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

include("header.php");
?>

<style>
    .brand-bg {
        background-color: #223a66 !important;
    }
    .brand-text {
        color: #223a66 !important;
    }
    .card {
        border-radius: 12px;
    }
    .btn-brand {
        background-color: #223a66;
        color: #fff;
        border-radius: 6px;
    }
    .btn-brand:hover {
        background-color: #1b2e52;
        color: #fff;
    }
</style>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-lg border-0">
                <div class="card-header brand-bg text-white fw-bold">
                    <i class="fas fa-user-plus me-2"></i> Add New Patient
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label fw-bold brand-text">Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold brand-text">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold brand-text">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold brand-text">Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>
                        <button type="submit" name="submit" class="btn btn-brand w-100">
                            <i class="fas fa-save"></i> Save Patient
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
