<?php

include("header.php");

$patientsQuery = "SELECT COUNT(*) as total_patients FROM users WHERE role = 'patient'";
$patientsResult = mysqli_query($conn, $patientsQuery);
$patientsData = mysqli_fetch_assoc($patientsResult);
$totalPatients = $patientsData['total_patients'];


$hospitalsQuery = "SELECT COUNT(*) as total_hospitals FROM users WHERE role = 'hospital'";
$hospitalsResult = mysqli_query($conn, $hospitalsQuery);
$hospitalsData = mysqli_fetch_assoc($hospitalsResult);
$totalHospitals = $hospitalsData['total_hospitals'];

$vaccinesQuery = "SELECT COUNT(*) as total_vaccines FROM vaccines";
$vaccinesResult = mysqli_query($conn, $vaccinesQuery);
$vaccinesData = mysqli_fetch_assoc($vaccinesResult);
$totalvaccine = $vaccinesData['total_vaccines'];



?>

<!-- Slider Start -->
<section class="banner">
	<div class="container">
		<div class="row">
			<div class="col-lg-6 col-md-12 col-xl-7">
				<div class="block">
					<div class="divider mb-3"></div>
					<span class="text-uppercase text-sm letter-spacing">COVID-19 Vaccination Portal</span>
					<h1 class="mb-3 mt-3">Your trusted COVID-19 vaccine partner</h1>
					
					<p class="mb-4 pr-5">Book your vaccination, get updated on booster shots, and access verified COVID-19 information. Your health is our priority.</p>
					<div class="btn-container">
						<a href="appointment.html" target="_blank" class="btn btn-main-2 btn-icon btn-round-full">Book Appointment <i class="icofont-simple-right ml-2"></i></a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Features -->
<section class="features">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="feature-block d-lg-flex">
					
					<div class="feature-item mb-5 mb-lg-0">
						<div class="feature-icon mb-4">
							<i class="icofont-injection-syringe"></i>
						</div>
						<span>Vaccine Availability</span>
						<h4 class="mb-3">Online Booking</h4>
						<p class="mb-4">Real-time slot availability for COVID-19 vaccinations. Book easily and securely online.</p>
						<a href="appointment.html" class="btn btn-main btn-round-full">Book Now</a>
					</div>

					<div class="feature-item mb-5 mb-lg-0">
						<div class="feature-icon mb-4">
							<i class="icofont-ui-clock"></i>
						</div>
						<span>Vaccination Timings</span>
						<h4 class="mb-3">Center Hours</h4>
						<ul class="w-hours list-unstyled">
		                    <li class="d-flex justify-content-between">Mon - Fri : <span>8:00 AM - 6:00 PM</span></li>
		                    <li class="d-flex justify-content-between">Saturday : <span>9:00 AM - 4:00 PM</span></li>
		                    <li class="d-flex justify-content-between">Sunday : <span>Closed</span></li>
		                </ul>
					</div>
					
					<div class="feature-item mb-5 mb-lg-0">
						<div class="feature-icon mb-4">
							<i class="icofont-support"></i>
						</div>
						<span>Support Hotline</span>
						<h4 class="mb-3">1-800-123-4567</h4>
						<p>Get support for vaccine bookings, side effect concerns, and COVID-19 queries.</p>
					</div>

				</div>
			</div>
		</div>
	</div>
</section>

<!-- About Section -->
<section class="section about">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-4 col-sm-6">
				<div class="about-img">
					<img src="./theme/images/about/vaccine1.webp" alt="" class="img-fluid">
					<img src="./theme/images/about/vaccine2.jpg" alt="" class="img-fluid mt-4">
				</div>
			</div>
			<div class="col-lg-4 col-sm-6">
				<div class="about-img mt-4 mt-lg-0">
					<img src="./theme/images/about/vaccine3.jpg" alt="" class="img-fluid">
				</div>
			</div>
			<div class="col-lg-4">
				<div class="about-content pl-4 mt-4 mt-lg-0">
					<h2 class="title-color">Protect Yourself & Others</h2>
					<p class="mt-4 mb-5">Vaccination is the most effective way to protect against severe illness from COVID-19. Join millions in getting protected today.</p>
					<a href="service.html" class="btn btn-main-2 btn-round-full btn-icon">Learn More<i class="icofont-simple-right ml-3"></i></a>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Statistics Section -->
<section class="cta-section">
	<div class="container">
		<div class="cta position-relative">
			<div class="row">
				<div class="col-lg-3 col-md-6 col-sm-6">
					<div class="counter-stat">
						<i class="icofont-user-alt-7"></i>
						<span class="h3"><?php echo $totalPatients ?></span>
						<p>Our Users</p>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 col-sm-6">
					<div class="counter-stat">
						<i class="icofont-doctor-alt"></i>
						<span class="h3"><?php echo $totalvaccine ?></span>
						<p>Available Vaccines</p>
					</div>
				</div>
				
				<div class="col-lg-3 col-md-6 col-sm-6">
					<div class="counter-stat">
						<i class="icofont-hospital"></i>
						<span class="h3"><?php echo $totalHospitals ?></span>
						<p>Vaccination Centers</p>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 col-sm-6">
					<div class="counter-stat">
						<i class="icofont-globe-alt"></i>
						<span class="h3">5</span>
						<p>Countries Covered</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Services Section -->
<section class="section service gray-bg">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-7 text-center">
				<div class="section-title">
					<h2>COVID-19 Vaccination Services</h2>
					<div class="divider mx-auto my-4"></div>
					<p>From booking your first dose to booster reminders, we provide complete vaccination services.</p>
				</div>
			</div>
		</div>

		<div class="row">
			<!-- You can customize each service -->
			<div class="col-lg-4 col-md-6 col-sm-6">
				<div class="service-item mb-4">
					<div class="icon d-flex align-items-center">
						<i class="icofont-injection-syringe text-lg"></i>
						<h4 class="mt-3 mb-3">Vaccination Booking</h4>
					</div>
					<div class="content">
						<p class="mb-4">Book your COVID-19 vaccine slot easily through our portal.</p>
					</div>
				</div>
			</div>

			<div class="col-lg-4 col-md-6 col-sm-6">
				<div class="service-item mb-4">
					<div class="icon d-flex align-items-center">
						<i class="icofont-vial text-lg"></i>
						<h4 class="mt-3 mb-3">Booster Shots</h4>
					</div>
					<div class="content">
						<p class="mb-4">Schedule and get reminders for your COVID-19 booster doses.</p>
					</div>
				</div>
			</div>

			<div class="col-lg-4 col-md-6 col-sm-6">
				<div class="service-item mb-4">
					<div class="icon d-flex align-items-center">
						<i class="icofont-doctor-alt text-lg"></i>
						<h4 class="mt-3 mb-3">Doctor Consultation</h4>
					</div>
					<div class="content">
						<p class="mb-4">Talk to health professionals regarding vaccine safety and symptoms.</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Appointment Section -->
<!-- <section class="section appoinment">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-6">
				<div class="appoinment-content">
					<img src="./theme/images/about/vaccine3.jpg" alt="" class="img-fluid">
					<div class="emergency">
						<h2 class="text-lg"><i class="icofont-phone-circle text-lg"></i> +23 345 67980</h2>
					</div>
				</div>
			</div>
			<div class="col-lg-6 col-md-10">
				<div class="appoinment-wrap mt-5 mt-lg-0">
					<h2 class="mb-2 title-color">Book Your Vaccination</h2>
					<p class="mb-4">Fill out the form below to schedule your COVID-19 vaccination appointment.</p>

					<form class="appoinment-form" method="post" action="#">
						<div class="row">
							<div class="col-lg-6">
								<div class="form-group">
									<select class="form-control">
										<option>Select Center</option>
										<option>Downtown Health Clinic</option>
										<option>City Hospital</option>
										<option>Community Health Post</option>
									</select>
								</div>
							</div>

							<div class="col-lg-6">
								<div class="form-group">
									<select class="form-control">
										<option>Select Vaccine Type</option>
										<option>Pfizer</option>
										<option>Moderna</option>
										<option>Johnson & Johnson</option>
									</select>
								</div>
							</div>

							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" name="date" class="form-control" placeholder="dd/mm/yyyy">
								</div>
							</div>

							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" name="time" class="form-control" placeholder="Preferred Time">
								</div>
							</div>

							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" name="name" class="form-control" placeholder="Full Name">
								</div>
							</div>

							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" name="phone" class="form-control" placeholder="Phone Number">
								</div>
							</div>
						</div>

						<div class="form-group-2 mb-4">
							<textarea name="message" class="form-control" rows="6" placeholder="Health conditions, allergies, etc."></textarea>
						</div>

						<a class="btn btn-main btn-round-full" href="appointment.html">Book Now <i class="icofont-simple-right ml-2"></i></a>
					</form>
				</div>
			</div>
		</div>
	</div>
</section> -->

<!-- Testimonials Section -->
<section class="section testimonial-2 gray-bg py-5">
  <div class="container">
    <div class="row justify-content-center mb-4">
      <div class="col-lg-8 text-center">
        <h2 class="mb-3">What Our Patients Say</h2>
        <p class="lead text-muted">Hear from people who trusted COVIDCare for their vaccination and health safety.</p>
      </div>
    </div>

    <div class="row">
      <!-- Testimonial 1 -->
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-0 rounded">
          <div class="card-body">
            <p class="mb-4">"The vaccination process was smooth and professional. Staff were very supportive and ensured all safety measures."</p>
            <div class="d-flex align-items-center">
              <img src="./theme/images/testimonial1.jpg" alt="Patient 1" class="rounded-circle mr-3" width="60" height="60" />
              <div>
                <h6 class="mb-0 font-weight-bold">Sarah Williams</h6>
                <small class="text-muted">Vaccinated Patient</small>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Testimonial 2 -->
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-0 rounded">
          <div class="card-body">
            <p class="mb-4">"I felt safe and well-informed throughout the entire vaccination appointment. Highly recommend COVIDCare Center."</p>
            <div class="d-flex align-items-center">
              <img src="./theme/images/testimonial2.jpg" alt="Patient 2" class="rounded-circle mr-3" width="60" height="60" />
              <div>
                <h6 class="mb-0 font-weight-bold">James Patel</h6>
                <small class="text-muted">Healthcare Worker</small>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Testimonial 3 -->
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-0 rounded">
          <div class="card-body">
            <p class="mb-4">"Booking was easy and the center maintained strict hygiene. The staff made sure all my questions were answered."</p>
            <div class="d-flex align-items-center">
              <img src="./theme/images/testimonial3.jpg" alt="Patient 3" class="rounded-circle mr-3" width="60" height="60" />
              <div>
                <h6 class="mb-0 font-weight-bold">Linda Garcia</h6>
                <small class="text-muted">Community Member</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>



<?php
include("footer.php");
?>
