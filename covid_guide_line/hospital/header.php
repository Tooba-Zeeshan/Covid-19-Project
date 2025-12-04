<?php
include('../admin/connection.php');
session_start();

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Dashboard - Hospital</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="./hospital_theme/css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <a class="navbar-brand ps-3" href="index.php">Hospital Dashboard</a>
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
           <!-- Navbar Search-->
            <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
                <div class="input-group text-white">
                   <p>Welcome! <?php echo $_SESSION['user']?></p>
                </div>
            </form>
            <!-- Navbar User Dropdown-->
            <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown">
                       <img class="rounded-circle" src="../admin/images/userimages/<?php echo $_SESSION['image']?>" width="50" height="40">
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                           <li><a class="dropdown-item" href="./profile.php">Profile</a></li>

                        <li><a class="dropdown-item" href="../admin/logout.php">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </nav>

    <div id="layoutSidenav">
        <!-- 🔹 Sidebar -->
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Hospital Menu</div>

                        <a class="nav-link" href="index.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Dashboard
                        </a>

                        <a class="nav-link" href="hospital_vaccine.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-vial"></i></div>
                           Hospital Vaccine
                        </a>

                          <a class="nav-link" href="appointments.php">
            <div class="sb-nav-link-icon"><i class="fas fa-calendar-check"></i></div>
            Appointment Management
        </a>

                        <a class="nav-link" href="test_results.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-vial"></i></div>
                            Update Test Results
                        </a>

                        <a class="nav-link" href="update_vaccine.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-syringe"></i></div>
                            Update Vaccination Status
                        </a>

                         
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Logged in as:</div>
                    Hospital User
                </div>
            </nav>
        </div>
            <div id="layoutSidenav_content">
                <main>