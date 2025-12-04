<?php
session_start();

include('./connection.php');

if (!isset($_SESSION['user']) || $_SESSION['role'] !== "admin") {
    header("Location: login.php");
   
}



$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = "SELECT * FROM users WHERE id='$id' AND role='patient'";
$result = mysqli_query($conn, $query);
$patient = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $name =  $_POST['name'];
    $email = $_POST['email'];
    $image = $_FILES['image']['name'];

    if (!empty($image)) {
        $target = "./images/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    } else {
        $image = $patient['image'];
    }

    $query = "UPDATE users SET name='$name', email='$email', image='$image' WHERE id='$id'";
    $update = mysqli_query($conn, $query);

    if ($update) {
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
    .profile-img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid #ddd;
        box-shadow: 0px 2px 6px rgba(0,0,0,0.2);
    }
</style>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card shadow-lg border-0">
                <div class="card-header brand-bg text-white fw-bold">
                    <i class="fas fa-user-edit me-2"></i> Edit Patient
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label fw-bold brand-text">Name</label>
                            <input type="text" name="name" value="<?php echo $patient['name']; ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold brand-text">Email</label>
                            <input type="email" name="email" value="<?php echo $patient['email']; ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold brand-text">Current Image</label><br>
                            <?php if (!empty($patient['image'])) { ?>
                                <img src="./images/userimages/<?php echo $patient['image']; ?>" class="profile-img mb-3">
                            <?php } else { ?>
                                <p class="text-muted">No image uploaded.</p>
                            <?php } ?>
                            <input type="file" name="image" class="form-control">
                        </div>
                        <button type="submit" name="update" class="btn btn-brand w-100">
                            <i class="fas fa-save"></i> Update Patient
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
