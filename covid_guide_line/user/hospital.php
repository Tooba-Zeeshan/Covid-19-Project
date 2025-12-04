<?php 
include("header.php"); 

?>

<style>
.hospital-card {
  position: relative;
  border-radius: 10px;
  overflow: hidden;
  transition: transform 0.3s ease;
  height: 320px; /* rectangle height */
}
.hospital-card:hover {
  transform: scale(1.03);
}
.hospital-card img {
  height: 100%; /* image full card height */
  width: 100%;
  object-fit: cover;
}
.hospital-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(34, 58, 102, 0.85); /* #223a66 with opacity */
  opacity: 0;
  transition: opacity 0.4s ease;
}
.hospital-card:hover .hospital-overlay {
  opacity: 1;
}
</style>


<!-- Page Title -->
<section class="page-title bg-1">
  <div class="overlay"></div>
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="block text-center">
          <span class="text-white">All Hospitals</span>
          <h1 class="text-capitalize mb-5 text-lg">Vaccination Hospitals</h1>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Hospitals Section -->
<section class="section hospitals">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-7 text-center">
        <div class="section-title">
          <h2>Our Vaccination Hospitals</h2>
          <div class="divider mx-auto my-4"></div>
          <p>We have partnered with leading hospitals nationwide to provide safe and reliable vaccination services for everyone.</p>
        </div>
      </div>
    </div>

<div class="row">
  <?php
  // Fetch hospitals from users table
  $query = "SELECT * FROM users WHERE role='hospital' AND status='Approved'";
  $result = mysqli_query($conn, $query);

  if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
  ?>
<div class="col-lg-3 col-md-6 col-sm-6 mb-4">
  <div class="hospital-card position-relative shadow-sm rounded overflow-hidden" style="cursor:pointer;">
    
    <!-- Hospital Image -->
    <?php if(!empty($row['image'])): ?>
      <img src="../admin/images/userimages/<?php echo $row['image']; ?>" 
           alt="<?php echo $row['name']; ?>" 
           class="img-fluid w-100">
    <?php else: ?>
      <img src="images/default-hospital.jpg" 
           alt="Default Hospital" 
           class="img-fluid w-100">
    <?php endif; ?>

    <!-- Overlay Info on Hover -->
    <div class="hospital-overlay d-flex flex-column justify-content-center align-items-center text-white text-center p-3">
      <h5 class="mb-1 text-white"><?php echo $row['name']; ?></h5>
      <p class="mb-1"><?php echo $row['email']; ?></p>
      <p class="mb-0">Contact: <?php echo !empty($row['Contact_no']) ? $row['Contact_no'] : 'N/A'; ?></p>
      <a href="./appoinment.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-light mt-2">Book Appointment</a>
    </div>
  </div>
</div>

  <?php 
    } 
  } else {
    echo "<p class='text-center'>No hospitals available right now.</p>";
  }
  ?>
</div>

  </div>
</section>

<!-- Call to Action -->
<section class="section cta-page">
  <div class="container">
    <div class="row">
      <div class="col-lg-7">
        <div class="cta-content">
          <div class="divider mb-4"></div>
          <h2 class="mb-5 text-lg">We are working with <span class="title-color">trusted hospitals</span> across Pakistan</h2>
          <a href="appointment.php" class="btn btn-main-2 btn-round-full">
            Book Appointment <i class="icofont-simple-right ml-2"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include("footer.php"); ?>
