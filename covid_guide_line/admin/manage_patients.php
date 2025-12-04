<?php

session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] !== "admin") {
    header("Location: login.php");
   
}

include("header.php");

// Sirf patient ka data nikalne ke liye
$query = "SELECT * FROM users WHERE role = 'patient'";
$result = mysqli_query($conn, $query);
?>



<style>
    /* Brand color theme */
    .brand-bg {
        background-color: #223a66 !important;
    }
    .brand-text {
        color: #223a66 !important;
    }
    .hover-row:hover {
        background-color: #f8f9fa !important;
        transform: scale(1.01);
        transition: 0.2s ease-in-out;
    }
    .table thead {
        background-color: #223a66;
        color: #fff;
    }
    .btn-brand {
        background-color: #223a66;
        color: #fff;
    }
    .btn-brand:hover {
        background-color: #1b2e52;
        color: #fff;
    }
</style>

<div class="container-fluid px-4">
    <h1 class="mt-4 fw-bold brand-text">Manage Patients</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none brand-text">Dashboard</a></li>
        <li class="breadcrumb-item active">Patients</li>
    </ol>

    <!-- Add New Button -->
    <div class="mb-3">
        <a href="add_patient.php" class="btn btn-brand shadow-sm">
            <i class="fas fa-plus"></i> Add New Patient
        </a>
    </div>

    <div class="card mb-4 shadow-lg border-0">
        <div class="card-header brand-bg text-white fw-bold d-flex align-items-center">
            <i class="fas fa-user-injured me-2"></i>
            <span>Patients List</span>
        </div>
        <div class="card-body">
            <?php if (mysqli_num_rows($result) > 0) { ?>
                <div class="table-responsive">
                    <table id="myTable" class="table table-bordered table-hover align-middle text-center">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Patient Name</th>
                                <th>Email</th>
                                <th>Image</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                                <tr class="hover-row">
                                    <td><?php echo $row['id']; ?></td>
                                    <td class="fw-medium"><?php echo $row['name']; ?></td>
                                    <td><?php echo $row['email']; ?></td>
                                    <td>
                                        <img src="./images/userimages/<?php echo $row['image']; ?>" width="70" height="70" class="rounded-circle shadow-sm border">
                                    </td>
                                    <td><?php echo date("d M Y, h:i A", strtotime($row['created_at'])); ?></td>
                                    <td>
                                        <a href="edit_patient.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary me-1">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="delete_patient.php?id=<?php echo $row['id']; ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Are you sure you want to delete this patient?');">
                                           <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } else { ?>
                <div class="alert alert-warning text-center">No patients found.</div>
            <?php } ?>
        </div>
    </div>
</div>


<?php
include("footer.php");
?>
