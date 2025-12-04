<?php
session_start();
include('./connection.php');
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Dashboard - Admin</title>
          <link rel="icon" type="image/x-icon" href="../user/theme/images/vaccine icon.png" />
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="./admin_theme/css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
 
    </head>
    <body class="sb-nav-fixed">
        <!-- Top Navbar -->
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3" href="index.php">Admin Dasboard</a>
            <!-- Sidebar Toggle-->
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
                       <img class="rounded-circle" src="./images/userimages/<?php echo $_SESSION['image']?>" width="50" height="40">
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                   
                        <li><a class="dropdown-item" href="./logout.php">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </nav>

        <!-- Side Navbar -->
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">ADMIN MENU</div>

                            <!-- Dashboard -->
                            <a class="nav-link" href="index.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                            <!-- Manage Patients -->
                            <a class="nav-link" href="manage_patients.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                                Manage Patients
                            </a>

                            <!-- Manage Hospitals -->
                            <a class="nav-link" href="manage_hospitals.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-hospital"></i></div>
                                Manage Hospitals
                            </a>
    <!-- Manage Vaccines -->
                            <a class="nav-link" href="manage_vaccines.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-syringe"></i></div>
                                Manage Vaccines
                            </a>
                            <!-- Manage Appointments -->
                            <a class="nav-link" href="manage_appointments.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-calendar-check"></i></div>
                                Manage Appointments
                            </a>

                            <!-- Reports -->
                            <a class="nav-link" href="reports.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-file-alt"></i></div>
                                Reports
                            </a>

                        
                             <!-- Covid Tests -->
                             <a class="nav-link" href="manage_tests.php">
                                 <div class="sb-nav-link-icon"><i class="fas fa-vials"></i></div>
                                 COVID Test Results
                           </a>
                        </div>
                    </div>

                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        Admin
                    </div>
                </nav>
            </div>

            <div id="layoutSidenav_content">
                <main>









 