<?php
include("../admin/connection.php");

// Fetch data for prefill
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $get_sql = "SELECT * FROM appointments WHERE id = $id";
    $result = mysqli_query($conn, $get_sql);
    $data = mysqli_fetch_assoc($result);
}

// Update logic
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $hospital_id = $_POST['hospital_id'];
    $vaccine_id = $_POST['vaccine_id'];
    $patient_name = $_POST['patient_name'];
    $cnic = $_POST['cnic'];
    $email = $_POST['email'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $address = $_POST['address'];

    $update_sql = "UPDATE appointments SET 
        hospital_id = '$hospital_id',
        vaccine_id = '$vaccine_id',
        patient_name = '$patient_name',
        cnic = '$cnic',
        email = '$email',
        date = '$date',
        time = '$time',
        address = '$address'
        WHERE id = $id";

    if (mysqli_query($conn, $update_sql)) {
        echo "✅ Appointment updated successfully. <a href='your_appointments_page.php'>Go back</a>";
        exit;
    } else {
        echo "❌ Update failed: " . mysqli_error($conn);
    }
}
?>

<h2>Edit Appointment</h2>
<form method="POST" action="">
  <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

  <label>Hospital ID:</label><br>
  <input type="text" name="hospital_id" value="<?php echo $data['hospital_id']; ?>"><br><br>

  <label>Vaccine ID:</label><br>
  <input type="text" name="vaccine_id" value="<?php echo $data['vaccine_id']; ?>"><br><br>

  <label>Patient Name:</label><br>
  <input type="text" name="patient_name" value="<?php echo $data['patient_name']; ?>"><br><br>

  <label>CNIC:</label><br>
  <input type="text" name="cnic" value="<?php echo $data['cnic']; ?>"><br><br>

  <label>Email:</label><br>
  <input type="email" name="email" value="<?php echo $data['email']; ?>"><br><br>

  <label>Date:</label><br>
  <input type="date" name="date" value="<?php echo $data['date']; ?>"><br><br>

  <label>Time:</label><br>
  <input type="time" name="time" value="<?php echo $data['time']; ?>"><br><br>

  <label>Address:</label><br>
  <input type="text" name="address" value="<?php echo $data['address']; ?>"><br><br>

  <input type="submit" value="Update Appointment">
</form>
