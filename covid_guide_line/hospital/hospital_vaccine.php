<?php
session_start();
include('./header.php');
include('../admin/connection.php');

$hospital_id = $_SESSION['id'];

// Form submit hone par update
if(isset($_POST['update'])){
    foreach($_POST['availability'] as $vaccine_id => $status){
        // Check if record already exists
        $check = mysqli_query($conn,"SELECT * FROM hospital_vaccines WHERE hospital_id='$hospital_id' AND vaccine_id='$vaccine_id'");
        if(mysqli_num_rows($check) > 0){
            mysqli_query($conn,"UPDATE hospital_vaccines SET availability='$status' WHERE hospital_id='$hospital_id' AND vaccine_id='$vaccine_id'");
        }else{
            mysqli_query($conn,"INSERT INTO hospital_vaccines(hospital_id,vaccine_id,availability) VALUES('$hospital_id','$vaccine_id','$status')");
        }
    }
        $_SESSION['msg'] = "Availability Update Succesfully";

}

// Vaccines fetch
$vaccines = mysqli_query($conn,"SELECT * FROM vaccines");
?>

<div class="container mt-5 mb-5">
    <div class="card shadow-lg border-0">
        <div class="card-header text-white" style="background-color:#223a66;">
            <h4 class="mb-0 text-center">Manage Vaccine Availability</h4>
        </div>
        <div class="card-body">
            <form method="post">
                <div class="table-responsive">

                 <?php
          
            if (isset($_SESSION['msg'])) {
            ?>
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['msg'];
                unset($_SESSION['msg']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
            <?php } ?>

                    <table class="table table-bordered table-striped text-center align-middle">
                        <thead style="background-color:#223a66; color:white;">
                            <tr>
                                <th>Vaccine</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($vaccines)): ?>
                                <?php
                                // Current availability
                                $q = mysqli_query($conn,"SELECT availability FROM hospital_vaccines WHERE hospital_id='$hospital_id' AND vaccine_id='".$row['id']."'");
                                $avail = "not available";
                                if($r = mysqli_fetch_assoc($q)){ $avail = $r['availability']; }
                                ?>
                                <tr>
                                    <td><?php echo $row['name']; ?></td>
                                    <td>
                                        <select class="form-select border-2" name="availability[<?php echo $row['id']; ?>]" style="border-color:#223a66;">
                                            <option value="available" <?php if($avail=="available") echo "selected"; ?>>Available</option>
                                            <option value="not available" <?php if($avail=="not available") echo "selected"; ?>>Not Available</option>
                                        </select>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-center mt-4">
                    <button type="submit" name="update" class="btn text-white px-5 py-2 shadow" style="background-color:#223a66; border-radius:30px;">
                        Update Availability
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include('./footer.php'); ?>
