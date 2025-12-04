<?php 
include("header.php"); 
include("../admin/connection.php"); // make sure this has your DB connection
?>

<!-- Page Title -->
<section class="page-title bg-1">
  <div class="overlay"></div>
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="block text-center">
          <span class="text-white">All Vaccines</span>
          <h1 class="text-capitalize mb-5 text-lg">Available Vaccines</h1>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Vaccines Section -->
<section class="section service-2">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-7 text-center">
        <div class="section-title">
          <h2>Protecting Communities with Vaccination</h2>
          <div class="divider mx-auto my-4"></div>
          <p>Stay safe and healthy with our wide range of life-saving vaccines. Choose your vaccine and learn more about its benefits and availability.</p>
        </div>
      </div>
    </div>

    <div class="row">
      <?php
        $sql = "SELECT * FROM vaccines ORDER BY created_at DESC";
        $result = mysqli_query($conn, $sql);

        if(mysqli_num_rows($result) > 0){
          while($row = mysqli_fetch_assoc($result)){
            ?>
            <div class="col-lg-4 col-md-6">
              <div class="department-block mb-5 text-center p-4 shadow-sm rounded">
                <i class="fas fa-syringe fa-3x mb-3" style="color:#223a66;"></i>
                <h4 class="mt-3 mb-2 title-color"><?php echo $row['name']; ?></h4>
                <a href="vaccine-single.php?id=<?php echo $row['id']; ?>" class="read-more">
                  Learn More <i class="icofont-simple-right ml-2"></i>
                </a>
              </div>
            </div>
            <?php
          }
        } else {
          echo "<p class='text-center'>No vaccines available at the moment.</p>";
        }
      ?>
    </div>
  </div>
</section>

<?php include("footer.php"); ?>
