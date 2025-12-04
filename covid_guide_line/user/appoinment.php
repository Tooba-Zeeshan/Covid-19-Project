<?php
include("./header.php");

if (!isset($_SESSION['user']) || $_SESSION['role'] !== "patient") {
  header("Location: ../admin/login.php");
  exit;
}

$vaccineid = $_GET['id'];

$sql = "SELECT h.name AS hospital_name, v.name AS vaccine_name, hv.availability,hv.vaccine_id
FROM hospital_vaccines hv
JOIN vaccines v ON hv.vaccine_id = v.id
JOIN users h ON hv.hospital_id = h.id
WHERE hv.hospital_id = $vaccineid;
";
$result = mysqli_query($conn,$sql);

?>

<section class="page-title bg-1">
  <div class="overlay"></div>
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="block text-center">
          <span class="text-white">Book Your Vaccination Slot</span>
          <h1 class="text-capitalize mb-5 text-lg">COVID-19 Vaccination</h1>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="appoinment section">
  <div class="container">
    <div class="row">
      <!-- Left Side Info -->
      <div class="col-lg-4">
        <div class="mt-3">
          <div class="feature-icon mb-3">
            <i class="icofont-medical-sign-alt text-lg text-color"></i>
          </div>
          <span class="h3">Helpline Available 24/7</span>
          <h2 class="text-color mt-3">+92 300 1234567</h2>
          <p class="mt-2">For any emergency related to COVID vaccination, please call us.</p>
        </div>
      </div>

      <!-- Right Side Form -->
      <div class="col-lg-8">
        <div class="appoinment-wrap mt-5 mt-lg-0 pl-lg-5">
          <h2 class="mb-2 title-color">Book Your Slot</h2>
          <p class="mb-4">Fill in the form below to schedule your COVID-19 vaccination appointment.</p>

          <form class="appoinment-form" method="post" action="confirmation.php">
            <div class="row">

              <!-- Vaccine Selection -->
              <div class="col-lg-6">
                <div class="form-group">
                 <select class="form-control" name="vaccine_id" required>
  <option value="">Select Vaccine</option>
  <?php 
  mysqli_data_seek($result, 0); // reset result pointer
  while($row = mysqli_fetch_assoc($result)): 
    if($row['availability'] == "available"): ?>
      <option value="<?php echo $row['vaccine_id']; ?>">
        <?php echo $row['vaccine_name']; ?>
      </option>
  <?php endif; endwhile; ?>
</select>

<input type="hidden" name="hospital_id" value="<?php echo $vaccineid; ?>">

                </div>
              </div>

          
             

            
  

              <!-- Date -->
              <div class="col-lg-6">
                <div class="form-group">
                  <input name="date" type="date" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                </div>
              </div>


              <!-- Time -->
              <div class="col-lg-6">
                <div class="form-group">
                  <input name="time" type="time" class="form-control" required>
                </div>
              </div>

              <!-- Full Name -->
              <div class="col-lg-6">
                <div class="form-group">
                  <input name="name" type="text" class="form-control" placeholder="Full Name" value="<?php echo $_SESSION['user'] ?>" required>
                </div>
              </div>

              <!-- CNIC / ID -->
              <div class="col-lg-6">
                <div class="form-group">
                  <input name="cnic" type="text" class="form-control" placeholder="CNIC / ID Number" required>
                </div>
              </div>

              <!-- Phone -->
              <div class="col-lg-6">
                <div class="form-group">
                  <input name="email" type="text" class="form-control" placeholder="Email Address" value="<?php echo $_SESSION['email'] ?>" required>
                </div>
              </div>

            </div>

            <!-- Address -->
            <div class="form-group-2 mb-4">
              <textarea name="address" class="form-control" rows="4" placeholder="Residential Address" required></textarea>
            </div>

            <button type="submit" class="btn btn-main btn-round-full">Confirm Appointment <i class="icofont-simple-right ml-2"></i></button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>





<?php include("footer.php"); ?>