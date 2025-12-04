<?php
session_start();
include('./header.php');
include('../admin/connection.php'); 

$username = $_SESSION['user'];

$query = "SELECT * FROM users WHERE name='$username' AND role='hospital'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

$hospital_id = $row['id'];

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $contact_no = $_POST['contact_no'];
    $city = $_POST['city'];
    $area = $_POST['area'];
    $address = $_POST['address'];
    $status = $_POST['status'];

    if(!empty($_FILES['image']['name'])){
        $image = time() . "_" . $_FILES['image']['name'];
        $target = "../admin/images/userimages/" . $image;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    } else {
        $image = $row['image']; 
    }

    $update = "UPDATE users SET 
                name='$name',
                email='$email',
                Contact_no='$contact_no',
                City='$city',
                Area='$area',
                Address='$address',
                status='$status',
                image='$image'
               WHERE id='$hospital_id'";

    if(mysqli_query($conn, $update)){
     $_SESSION['msg'] = "Profile updated successfully";
        $result = mysqli_query($conn, $query);
        $row = mysqli_fetch_assoc($result);
      
    } else {
        $_SESSION['msg'] = "Error updating profile";
    }
}
?>

<style>
    .profile-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        padding: 30px;
        border-top: 6px solid #223a66;
    }
    .profile-card h2 {
        color: #223a66;
        font-weight: bold;
        margin-bottom: 25px;
        border-bottom: 2px solid #223a66;
        display: inline-block;
        padding-bottom: 5px;
    }
    .form-label {
        font-weight: 600;
        color: #223a66;
    }
    .form-control {
        border-radius: 8px;
        border: 1px solid #ced4da;
    }
    .btn-primary {
        background-color: #223a66;
        border-color: #223a66;
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 600;
    }
    .btn-primary:hover {
        background-color: #1a2f55;
        border-color: #1a2f55;
    }
</style>

<div class="container p-5">
    <div class="profile-card">
        <h2>Hospital Profile</h2>
        <form method="post" enctype="multipart/form-data">
            <div class="row">

               <?php
          
            if (isset($_SESSION['msg'])) {
            ?>
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['msg'];
                unset($_SESSION['msg']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
            <?php } ?>
                <!-- Name -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" 
                           value="<?php echo $row['name']; ?>" required>
                </div>
                <!-- Email -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" 
                           value="<?php echo $row['email']; ?>" required>
                </div>
                <!-- Contact -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Contact No</label>
                    <input type="text" name="contact_no" class="form-control" 
                           value="<?php echo $row['Contact_no']; ?>">
                </div>
                <!-- City -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">City</label>
                    <input type="text" name="city" class="form-control" 
                           value="<?php echo $row['City']; ?>">
                </div>
                <!-- Area -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Area</label>
                    <input type="text" name="area" class="form-control" 
                           value="<?php echo $row['Area']; ?>">
                </div>
                <!-- Address -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Address</label>
                    <input type="text" name="address" class="form-control" 
                           value="<?php echo $row['Address']; ?>">
                </div>
                <!-- Status -->
                 <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <input type="text" name="status" class="form-control" 
                           value="<?php echo $row['status']; ?>" readonly >
                </div>
                <!-- Image -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Profile Image</label>
                    <input type="file" name="image" class="form-control">
                    <?php if(!empty($row['image'])): ?>
                        <img src="../admin/images/userimages/<?php echo $row['image']; ?>" 
                             alt="Profile" class="img-fluid mt-2 rounded" style="max-height:100px;">
                    <?php endif; ?>
                </div>
            </div>

            <button type="submit" name="update" class="btn btn-primary mt-3">
                Update Profile
            </button>
        </form>
    </div>
</div>

<?php include('./footer.php'); ?>
