<?php
include('./connection.php');
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] !== "admin") {
    header("Location: login.php");
   
}
include("header.php");

$query = "SELECT * FROM vaccines";
$result = mysqli_query($conn, $query);
?>

<style>
    /* Brand Color Theme */
    .brand-bg   { background-color: #223a66 !important; }
    .brand-text { color: #223a66 !important; }

    .btn-brand {
        background-color: #223a66;
        color: #fff;
        border-radius: 8px;
    }
    .btn-brand:hover { background-color: #1b2e52; color:#fff; }

    .hover-row:hover {
        background-color: #f8f9fa !important;
        transform: scale(1.01);
        transition: 0.2s ease-in-out;
    }
</style>

<div class="container-fluid px-4">
    <h1 class="mt-4 fw-bold brand-text">Manage Vaccines</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="dashboard.php" class="text-decoration-none brand-text">Dashboard</a>
        </li>
        <li class="breadcrumb-item active">Vaccines</li>
    </ol>

    <!-- Add Vaccine Button -->
    <div class="mb-3">
        <a href="add_vaccine.php" class="btn btn-brand shadow-sm">
            <i class="fas fa-plus"></i> Add New Vaccine
        </a>
    </div>

    <div class="card mb-4 shadow-lg border-0">
        <div class="card-header brand-bg text-white fw-bold">
            <i class="fas fa-syringe me-2"></i> Vaccines List
        </div>
        <div class="card-body">
            <?php if (mysqli_num_rows($result) > 0) { ?>
                <div class="table-responsive">
                    <table id="myTable" class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-dark">
                            <tr style="">
                                <th>ID</th>
                                <th>Vaccine Name</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($result)) { ?>
                                <tr class="hover-row">
                                    <td><?php echo $row['id']; ?></td>
                                    <td class="fw-semibold"><?php echo $row['name']; ?></td>
                                    <td class="text-muted"><?php echo $row['description']; ?></td>
                                  
                                    <td>
                                        <a href="edit_vaccine.php?id=<?php echo $row['id']; ?>" 
                                           class="btn btn-sm btn-primary me-1">
                                           <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="delete_vaccine.php?id=<?php echo $row['id']; ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Are you sure you want to delete this vaccine?');">
                                           <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } else { ?>
                <div class="alert alert-warning text-center">No vaccines found.</div>
            <?php } ?>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
