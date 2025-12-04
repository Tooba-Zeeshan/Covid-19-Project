<?php
include('./connection.php');
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] !== "admin") {
    header("Location: login.php");
   
}

if (isset($_POST['submit'])) {
    // sanitize
    $name  =  $_POST['name'];
    $email =  $_POST['email'];

    // secure password
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // image upload (optional + validate)
    $image = $_FILES['image']['name'] ?? '';
    $finalName = '';
    if (!empty($image)) {
        $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];
        if (in_array($ext, $allowed)) {
            $finalName = uniqid('hos_', true).'.'.$ext;
            $target = "./images/".$finalName;
            move_uploaded_file($_FILES['image']['tmp_name'], $target);
        }
    }

    $query = "INSERT INTO users (name, email, password, role, image, status, created_at)
              VALUES ('$name', '$email', '$password', 'hospital', '$finalName', 'Approved', NOW())";
    $result = mysqli_query($conn, $query);

    if ($result) {
        header("Location: manage_hospitals.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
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

    .form-help { font-size: 0.9rem; color: #6c757d; }
</style>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-lg border-0">
                <div class="card-header brand-bg text-white fw-bold">
                    <i class="fas fa-hospital me-2"></i> Add Hospital
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label fw-semibold brand-text">Hospital Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter hospital name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold brand-text">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter email address" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold brand-text">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Create a password" required>
                            <div class="form-help">Password will be stored securely.</div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold brand-text">Hospital Image (optional)</label>
                            <input type="file" name="image" class="form-control">
                            <div class="form-help">Allowed: JPG, JPEG, PNG, GIF</div>
                        </div>
                        <button type="submit" name="submit" class="btn btn-brand w-100">
                            <i class="fas fa-save me-1"></i> Save Hospital
                        </button>
                    </form>
                </div>
            </div>

          
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
