<?php

session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] !== "admin") {
    header("Location: login.php");
   
}

include("./header.php");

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

<style>
    .hover-card {
    transition: all 0.3s ease;
    border-left: 5px solid transparent;
}

.hover-card:hover {
    transform: translateY(-5px);
    border-left: 5px solid #0d6efd;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
}

</style>

<div class="container-fluid px-4">
    <h1 class="mt-4 mb-4">Admin Dashboard</h1>

    <div class="row g-4 mt-5">
 
<div class="col-12 col-sm-6 col-lg-4 col-xl-3">
    <div class="card shadow-sm border-0 h-100 hover-card">
        <div class="card-body d-flex flex-column align-items-start">
            <div class="d-flex align-items-center mb-3">
                <i class="fas fa-users fa-2x text-primary me-3"></i>
                <div>
                    <h6 class="mb-0">Total Patients</h6>
                    <span class="fs-5 fw-bold">
                        <?php echo $totalPatients; ?>
                    </span>
                </div>
            </div>
            <a href="manage_patients.php" class="mt-auto stretched-link text-decoration-none text-primary fw-medium">View Details</a>
        </div>
    </div>
</div>

<div class="col-12 col-sm-6 col-lg-4 col-xl-3">
    <div class="card shadow-sm border-0 h-100 hover-card">
        <div class="card-body d-flex flex-column align-items-start">
            <div class="d-flex align-items-center mb-3">
                <i class="fas fa-hospital fa-2x text-warning me-3"></i>
                <div>
                    <h6 class="mb-0">Hospitals</h6>
                    <span class="fs-5 fw-bold">
                        <?php echo $totalHospitals; ?>
                    </span>
                </div>
            </div>
            <a href="manage_hospitals.php" class="mt-auto stretched-link text-decoration-none text-warning fw-medium">View Details</a>
        </div>
    </div>
</div>


      
        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
            <div class="card shadow-sm border-0 h-100 hover-card">
                <div class="card-body d-flex flex-column align-items-start">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-calendar-check fa-2x text-success me-3"></i>
                        <div>
                            <h6 class="mb-0">Appointments</h6>
                            <span class="fs-5 fw-bold">85</span>
                        </div>
                    </div>
                    <a href="manage_appointments.php" class="mt-auto stretched-link text-decoration-none text-success fw-medium">View Details</a>
                </div>
            </div>
        </div>

         <!-- Card: Reports -->
        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
            <div class="card shadow-sm border-0 h-100 hover-card">
                <div class="card-body d-flex flex-column align-items-start">
                    <div class="d-flex align-items-center mb-3">
<i class="fas fa-syringe fa-2x text-danger me-3"></i>
                        <div>
                            <h6 class="mb-0">Vaccine</h6>
                            <span class="fs-5 fw-bold"><?php echo $totalvaccine; ?></span>
                        </div>
                    </div>
                                        <a href="manage_vaccines.php" class="mt-auto stretched-link text-decoration-none text-danger fw-medium">View Details</a>

                </div>
            </div>
        </div>

        <!-- Add more cards below with similar layout... -->
    </div>
</div>


<?php include("./footer.php"); ?>
