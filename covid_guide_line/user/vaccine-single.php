<?php 
include("header.php"); 
// your DB connection

// Get vaccine ID from URL
if(isset($_GET['id']) && is_numeric($_GET['id'])){
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM vaccines WHERE id = $id LIMIT 1";
    $result = mysqli_query($conn, $sql);
    $vaccine = mysqli_fetch_assoc($result);
} else {
    $vaccine = null;
}
?>

<!-- Page Title -->
<section class="page-title bg-1">
  <div class="overlay"></div>
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="block text-center">
          <?php if($vaccine): ?>
            <span class="text-white">Vaccine Details</span>
            <h1 class="text-capitalize mb-5 text-lg"><?php echo $vaccine['name']; ?></h1>
          <?php else: ?>
            <span class="text-white">Error</span>
            <h1 class="text-capitalize mb-5 text-lg">Vaccine Not Found</h1>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Vaccine Detail Section -->
<section class="section service-2">
  <div class="container">
    <?php if($vaccine): ?>
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="department-block text-center p-5 shadow-sm rounded">
            <i class="fas fa-syringe fa-4x mb-4" style="color:#223a66;"></i>
            <h2 class="title-color mb-3"><?php echo $vaccine['name']; ?></h2>
            <p class="mb-4"><?php echo $vaccine['description']; ?></p>
            <p><strong>Added on:</strong> <?php echo date("F j, Y", strtotime($vaccine['created_at'])); ?></p>

            <a href="vaccine.php" class="btn btn-main-2 btn-round-full mt-3">
              Back to Vaccines <i class="icofont-simple-left ml-2"></i>
            </a>
          </div>
        </div>
      </div>
    <?php else: ?>
      <div class="alert alert-danger text-center">
        Vaccine not found or invalid ID.
      </div>
      <div class="text-center mt-3">
        <a href="vaccine.php" class="btn btn-main-2 btn-round-full">
          Back to Vaccines
        </a>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include("footer.php"); ?>
