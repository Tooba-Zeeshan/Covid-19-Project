<?php
include("../admin/connection.php");
include('./header.php');

// INSERT logic
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hospital_id = $_POST['hospital_id'];
    $vaccine_id = $_POST['vaccine_id'];
    $patient_name = $_POST['name'];
    $cnic = $_POST['cnic'];
    $email = $_POST['email'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $address = $_POST['address'];

    $sql = "INSERT INTO appointments 
            (hospital_id, vaccine_id, patient_name, cnic, email, date, time, address) 
            VALUES 
            ('$hospital_id', '$vaccine_id', '$patient_name', '$cnic', '$email', '$date', '$time', '$address')";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['msg'] = "Appointment booked successfully";
    } else {
        $_SESSION['msg'] = "Appointment not booked";
    }
}

// DELETE logic
if (isset($_GET['delete'])) {
    $id_to_delete = $_GET['delete'];
    $delete_sql = "DELETE FROM appointments WHERE id = $id_to_delete";
    if (mysqli_query($conn, $delete_sql)) {
        $_SESSION['msg'] = "Appointment deleted successfully";
    } else {
        $_SESSION['msg'] = "Appointment not deleted";
    }
}
$username = $_SESSION['user'];

// FETCH with JOIN
$query = "
 SELECT 
        a.*, 
        u.name AS hospital_name, 
        v.name AS vaccine_name,
        a.test_result 
    FROM appointments a
    JOIN users u ON a.hospital_id = u.id
    JOIN vaccines v ON a.vaccine_id = v.id
    WHERE a.`patient_name` = '$username'
";
$result = mysqli_query($conn, $query);
?>

<!-- Styling -->
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #f9f9f9;
    }
    h2 {
        color: #223a66;
        margin-bottom: 20px;
    }
    .alert {
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        font-size: 15px;
    }
    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border-left: 5px solid #28a745;
    }
    .alert-danger {
        background-color: #f8d7da;
        color: #721c24;
        border-left: 5px solid #dc3545;
    }
    table {
        background: #fff;
        border-collapse: collapse;
        width: 100%;
        box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }
    th, td {
        padding: 12px 15px;
        border: 1px solid #ddd;
        text-align: center;
        font-size: 14px;
    }
    th {
        background-color: #223a66;
        color: white;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    tr:hover {
        background-color: #f1f1f1;
    }
    .btn-action {
        padding: 5px 12px;
        border: none;
        border-radius: 4px;
        text-decoration: none;
        font-size: 13px;
        margin: 2px;
        display: inline-block;
    }
    .btn-edit {
        background-color: #ffc107;
        color: #000;
    }
    .btn-delete {
        background-color: #dc3545;
        color: white;
    }
    .btn-pdf {
        background-color: #223a66;
        color: white;
    }
    .btn-edit:hover, .btn-delete:hover, .btn-pdf:hover {
        opacity: 0.9;
    }
</style>

<!-- Page Title -->
<section class="page-title bg-1">
  <div class="overlay"></div>
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="block text-center">
          <span class="text-white">Appointments</span>
          <h1 class="text-capitalize mb-5 text-lg">My Appointments</h1>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Main Content -->
<div class="container p-5">
    <h2 class="text-center">My Appointments</h2>

    <?php if (isset($_SESSION['msg'])): ?>
        <div class="alert alert-success">
            <?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table>
     <thead>
  <tr>
    <th>ID</th>
    <th>Hospital</th>
    <th>Vaccine</th>
    <th>Patient</th>
    <th>Date</th>
    <th>Time</th>
    <th>Result</th> <!-- new column -->
    <th>Actions</th>
  </tr>
</thead>
<tbody>
  <?php if(mysqli_num_rows($result) > 0): ?>
      <?php while($row = mysqli_fetch_assoc($result)): ?>
          <tr>
              <td><?php echo $row['id']; ?></td>
              <td><?php echo $row['hospital_name']; ?></td>
              <td><?php echo $row['vaccine_name']; ?></td>
              <td><?php echo $row['patient_name']; ?></td>
              <td><?php echo $row['date']; ?></td>
              <td><?php echo $row['time']; ?></td>
              <td>
                <?php
                    if (!empty($row['test_result'])) {
                        echo $row['test_result']."<br>";
                        ?>
                     
                         <a href="../hospital/uploads/<?php  echo htmlspecialchars($row['test_report']);?>">Show file</a> 
                            <?php
                        
                    } else {
                        echo "<em>Pending</em>";
                    }
                ?>
              </td>
              <td>
                  <a href="edit_appointment.php?id=<?php echo $row['id']; ?>" class="btn-action btn-edit">Edit</a>
                  <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to cancel this appointment?');" class="btn-action btn-delete">Cancel</a>
              </td>
          </tr>
      <?php endwhile; ?>
  <?php else: ?>
      <tr>
          <td colspan="8">No appointments found.</td>
      </tr>
  <?php endif; ?>
</tbody>

        </table>
    </div>
</div>

<?php include('./footer.php'); ?>
