<?php
session_start();
include('../admin/connection.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta name="description" content="COVID-19 Vaccination Center - Book your vaccination, check availability, and get protected.">
  <meta name="author" content="COVIDCare Center">

  <title>COVIDCare - Vaccination & Health Center</title>

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="./theme/images/vaccine icon.png" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

  <!-- bootstrap.min css -->
  <link rel="stylesheet" href="./theme/plugins/bootstrap/css/bootstrap.min.css">
  <!-- Icon Font Css -->
  <link rel="stylesheet" href="./theme/plugins/icofont/icofont.min.css">
  <!-- Slick Slider  CSS -->
  <link rel="stylesheet" href="./theme/plugins/slick-carousel/slick/slick.css">
  <link rel="stylesheet" href="./theme/plugins/slick-carousel/slick/slick-theme.css">

  <!-- Main Stylesheet -->
  <link rel="stylesheet" href="./theme/css/style.css">

</head>

<body id="top">

<header>
	<div class="header-top-bar">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6">
					<ul class="top-bar-info list-inline-item pl-0 mb-0">
						<li class="list-inline-item"><a href="mailto:support@covidcare.com"><i class="icofont-support-faq mr-2"></i>support@covidcare.com</a></li>
						<li class="list-inline-item"><i class="icofont-location-pin mr-2"></i>Vaccination Center, Block A, Main Street, NY, USA</li>
					</ul>
				</div>
				<div class="col-lg-6">
					<div class="text-lg-right top-right-bar mt-2 mt-lg-0">
						<a href="tel:+1-800-123-4567">
							<span>Call for Appointment: </span>
							<span class="h4">+1-800-123-4567</span>
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>

	<nav class="navbar navbar-expand-lg navigation" id="navbar">
		<div class="container">
		 	 <a class="navbar-brand" href="index.php">
			  	<img src="./theme/images/logos.png" width="212" height="60" alt="COVIDCare Logo" class="img-fluid">
			  </a>

		  	<button class="navbar-toggler collapsed" type="button" data-toggle="collapse" data-target="#navbarmain" aria-controls="navbarmain" aria-expanded="false" aria-label="Toggle navigation">
				<span class="icofont-navigation-menu"></span>
		  	</button>
	  
		  	<div class="collapse navbar-collapse" id="navbarmain">
				<ul class="navbar-nav ml-auto">
				  <li class="nav-item active">
					<a class="nav-link" href="index.php">Home</a>
				  </li>
				  <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
				  <li class="nav-item"><a class="nav-link" href="service.php">Services</a></li>

				  <li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" href="vaccine.php">Vaccines</a>
				  </li>

				  <li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" href="hospital.php">Hospitals</a>
				  </li>

				  <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>

				  <?php
				  if(isset($_SESSION['user'])){
				  ?>
				  					<li class="nav-item"><a href="./confirmation.php" class="nav-link">My Appointments</a></li>

					<li class="nav-item"><a href="../admin/login.php" class="nav-link">Logout</a></li>
					<li class="nav-item"><a href="#" class="nav-link">Hi <?php echo $_SESSION['user'] ?></a></li>
				  <?php
				  } else {
				  ?>
					<li class="nav-item"><a href="../admin/login.php" class="nav-link">Login</a></li>
				  <?php
				  }
				  ?>
				</ul>
		  	</div>
		</div>
	</nav>
</header>
