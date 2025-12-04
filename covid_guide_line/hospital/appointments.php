<?php
include('../admin/connection.php');
session_start();
include("../admin/connection.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require './PHPMailer/PHPMailer/src/Exception.php';
require './PHPMailer/PHPMailer/src/PHPMailer.php';    
require './PHPMailer/PHPMailer/src/SMTP.php';



if (!isset($_SESSION['user']) || $_SESSION['role'] !== "hospital") {
    header("Location: login.php");
    exit;
}

$hospital_id = $_SESSION['id'] ?? null;

if (!$hospital_id) {
    echo "<div class='alert alert-danger'>Invalid session. Please login again.</div>";
    include("./footer.php");
    exit;
}

if (isset($_POST['update_status'])) {
    $appointment_id = $_POST['appointment_id'];
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);

    $update_sql = "UPDATE appointments SET Status='$new_status' WHERE id=$appointment_id AND hospital_id=$hospital_id";
    if (mysqli_query($conn, $update_sql)) {
       
        // 1. Fetch appointment details including patient email
        $get_email_sql = "SELECT a.*, v.name AS vaccine_name, h.name AS hospital_name 
                          FROM appointments a
                          JOIN vaccines v ON a.vaccine_id = v.id
                          JOIN users h ON a.hospital_id = h.id
                          WHERE a.id = $appointment_id AND a.hospital_id = $hospital_id
                          LIMIT 1";
        $email_result = mysqli_query($conn, $get_email_sql);

        if ($email_row = mysqli_fetch_assoc($email_result)) {
            $to_email = $email_row['email'];
            $patient_name = $email_row['patient_name'];
            $date = $email_row['date'];
            $time = $email_row['time'];
            $vaccine = $email_row['vaccine_name'];
            $hospital_name = $email_row['hospital_name'];

            // 2. Send the email using PHPMailer
            $mail = new PHPMailer(true);

            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'toobazeeshan9@gmail.com';
                $mail->Password   = 'jfvu dvvd coqc hknh'; // App password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Port       = 465;

                $mail->setFrom('toobazeeshan9@gmail.com', 'Vaccine Management');
                $mail->addAddress($to_email, $patient_name); // Send to patient, not hospital
                $mail->addReplyTo('info@example.com', 'Information');

                $mail->isHTML(true);
                $mail->Subject = 'COVID-19 Vaccine Appointment Update';
                $mail->Body = "
                    <p>Dear {$patient_name},</p>
                    <p>We would like to inform you that your COVID-19 vaccination appointment has been <strong>{$new_status}</strong>.</p>

                    <h4>Appointment Details:</h4>
                    <ul>
                        <li><strong>Date:</strong> {$date}</li>
                        <li><strong>Time:</strong> {$time}</li>
                        <li><strong>Hospital:</strong> {$hospital_name}</li>
                        <li><strong>Vaccine:</strong> {$vaccine}</li>
                    </ul>

                    <p>Please arrive 10 minutes before your appointment time and bring your CNIC for verification.</p>

                    <p>Thank you,<br>
                    <strong>{$hospital_name}</strong></p>
                ";
                $mail->AltBody = "Your appointment has been {$new_status} on {$date} at {$time}. Hospital: {$hospital_name}";

                $mail->send();
                // You can optionally log this email sent in DB
            } catch (Exception $e) {
                // Save this message in a log if needed
                error_log("Mailer Error: " . $mail->ErrorInfo);
            }
        }

        $_SESSION['msg'] = "Appointment status updated.";
    } else {
        $_SESSION['msg'] = "Failed to update appointment status.";
    }

    header("Location: appointments.php");
    exit;
}


// Delete appointment
if (isset($_GET['delete'])) {
    $id_to_delete = intval($_GET['delete']);
    $delete_sql = "DELETE FROM appointments WHERE id=$id_to_delete AND hospital_id=$hospital_id";
    if (mysqli_query($conn, $delete_sql)) {
        $_SESSION['msg'] = "Appointment deleted successfully.";
    } else {
        $_SESSION['msg'] = "Failed to delete appointment.";
    }
    header("Location: manage_appointments.php");
    exit;
}

// Fetch hospital appointments with vaccine name
$query = "
    SELECT a.*, v.name AS vaccine_name 
    FROM appointments a
    JOIN vaccines v ON a.vaccine_id = v.id
    WHERE a.hospital_id = $hospital_id
    ORDER BY a.date DESC, a.time DESC
";
$result = mysqli_query($conn, $query);

// Fetch unique status options from appointments table for this hospital
$status_query = "SELECT DISTINCT Status FROM appointments WHERE hospital_id = $hospital_id ORDER BY Status ASC";
$status_result = mysqli_query($conn, $status_query);

$status_options = [];
while ($row_status = mysqli_fetch_assoc($status_result)) {
    $status_options[] = $row_status['Status'];
}

include("./header.php");

?>

<style>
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

    .btn-action {
        padding: 5px 10px;
        font-size: 13px;
        border-radius: 4px;
        margin: 0 2px;
    }
    .btn-edit {
        background-color: #ffc107;
        color: black;
    }
    .btn-delete {
        background-color: #dc3545;
        color: white;
    }
    .btn-edit:hover, .btn-delete:hover {
        opacity: 0.85;
    }

    .status-approved {
        color: #28a745;
        font-weight: bold;
    }
    .status-not-approved {
        color: #dc3545;
        font-weight: bold;
    }
    .status-pending {
        color: #ffc107;
        font-weight: bold;
    }
</style>

<div class="container-fluid px-4">
    <h1 class="mt-4 fw-bold brand-text">Manage Appointments</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none brand-text">Dashboard</a></li>
        <li class="breadcrumb-item active">Appointments</li>
    </ol>

    <?php if (isset($_SESSION['msg'])): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (mysqli_num_rows($result) > 0) { ?>
        <div class="table-responsive">
            <table id="myTable" class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Vaccine</th>
                        <th>Patient Name</th>
                        <th>CNIC</th>
                        <th>Email</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Address</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)) { 
                        // Set CSS class for status badge
                        $statusClass = 'status-pending';
                        if ($row['Status'] === 'Approved') $statusClass = 'status-approved';
                        elseif ($row['Status'] === 'Not Approved') $statusClass = 'status-not-approved';
                    ?>
                        <tr class="hover-row">
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['vaccine_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['patient_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['cnic']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['date']); ?></td>
                            <td><?php echo htmlspecialchars($row['time']); ?></td>
                            <td><?php echo htmlspecialchars($row['address']); ?></td>

                            <!-- Dynamic Status Dropdown -->
                            <td>
                                 <form method="POST" class="d-inline">
                                            <input type="hidden" name="appointment_id" value="<?php echo $row['id']; ?>">
                                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                <option value="Approved" <?php if ($row['Status'] == 'Approved') echo "selected"; ?>>Approved</option>
                                                <option value="Not Approved" <?php if ($row['Status'] == 'Not Approved') echo "selected"; ?>>Not Approved</option>
                                            </select>
                                            <input type="hidden" name="update_status" value="1">
                                        </form>
                            </td>

                            <td>
                                <a href="edit_appointment.php?id=<?php echo $row['id']; ?>" class="btn btn-edit btn-sm me-1">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-delete btn-sm" onclick="return confirm('Are you sure you want to delete this appointment?')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } else { ?>
        <div class="alert alert-warning text-center">No appointments found.</div>
    <?php } ?>
</div>

<?php include("./footer.php"); ?>
