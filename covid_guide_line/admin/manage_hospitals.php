<?php
include('./connection.php');
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] !== "admin") {
    header("Location: login.php");
   
}
include("header.php");

if (isset($_POST['update_status'])) {
    $hospital_id = $_POST['hospital_id'];
    $new_status = $_POST['status'];

    $update = "UPDATE users SET status = '$new_status' WHERE id = '$hospital_id'";
    mysqli_query($conn, $update);
}

$query = "SELECT * FROM users WHERE role = 'hospital'";
$result = mysqli_query($conn, $query);
?>


<style>
    /* Brand theme */
    .brand-bg { background-color: #223a66 !important; }
    .brand-text { color: #223a66 !important; }
    .btn-brand { background-color: #223a66; color: #fff; border: none; }
    .btn-brand:hover { background-color: #1b2e52; color: #fff; }

    .hover-row:hover {
        background-color: #f8f9fa !important;
        transform: scale(1.01);
        transition: 0.2s ease-in-out;
    }

    table.dataTable thead th {
        background-color: #223a66;
        color: #fff;
        text-align: center;
    }
    table.dataTable tbody td {
        vertical-align: middle;
        text-align: center;
    }
</style>

<div class="container-fluid px-4">
    <h1 class="mt-4 fw-bold brand-text">Manage Hospitals</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none brand-text">Dashboard</a></li>
        <li class="breadcrumb-item active">Hospitals</li>
    </ol>

    <!-- Add Hospital Button -->
    <div class="mb-3">
        <a href="add_hospital.php" class="btn btn-brand shadow-sm">
            <i class="fas fa-plus"></i> Add New Hospital
        </a>
    </div>

    <div class="card mb-4 shadow-lg border-0">
        <div class="card-header brand-bg text-white fw-bold d-flex align-items-center">
            <i class="fas fa-hospital me-2"></i>
            Hospitals List
        </div>
        <div class="card-body">
            <?php if (mysqli_num_rows($result) > 0) { ?>
                <div class="table-responsive">
                    <table id="myTable" class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Hospital Name</th>
                                <th>Email</th>
                                <th>Image</th>
                                <th>Created At</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                                <tr class="hover-row">
                                    <td><?php echo $row['id']; ?></td>
                                    <td class="fw-medium"><?php echo $row['name']; ?></td>
                                    <td><?php echo $row['email']; ?></td>
                                    <td>
                                        <img src="./images/userimages/<?php echo $row['image']; ?>" width="80" height="80" class="rounded-circle shadow-sm border">
                                    </td>
                                    <td><?php echo date("d M Y, h:i A", strtotime($row['created_at'])); ?></td>
                                    <td>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="hospital_id" value="<?php echo $row['id']; ?>">
                                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                <option value="Approved" <?php if ($row['status'] == 'Approved') echo "selected"; ?>>Approved</option>
                                                <option value="Not Approved" <?php if ($row['status'] == 'Not Approved') echo "selected"; ?>>Not Approved</option>
                                            </select>
                                            <input type="hidden" name="update_status" value="1">
                                        </form>
                                    </td>
                                    <td>
                                        <a href="edit_hospital.php?id=<?php echo $row['id']; ?>" 
                                           class="btn btn-sm btn-primary me-1">
                                           <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="delete_hospital.php?id=<?php echo $row['id']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete this hospital?')">
                                           <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } else { ?>
                <div class="alert alert-warning text-center">No hospitals found.</div>
            <?php } ?>
        </div>
    </div>
</div>



<?php
include("footer.php");
?>
