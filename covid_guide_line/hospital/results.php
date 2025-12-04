<?php
include('../admin/connection.php');
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] !== "hospital") {
    header("Location: login.php");
    exit;
}

$hospital_id = $_SESSION['id'] ?? null;
if (!$hospital_id) {
    echo "<div class='alert alert-danger'>Invalid session. Please login again.</div>";
    exit;
}

$appointment_id = intval($_GET['id'] ?? 0);
if (!$appointment_id) {
    echo "<div class='alert alert-danger'>Invalid appointment ID.</div>";
    exit;
}

// Fetch appointment data to verify hospital ownership
$query = "SELECT * FROM appointments WHERE id = $appointment_id AND hospital_id = $hospital_id LIMIT 1";
$result = mysqli_query($conn, $query);
$appointment = mysqli_fetch_assoc($result);
if (!$appointment) {
    echo "<div class='alert alert-danger'>Appointment not found.</div>";
    exit;
}

$upload_error = '';
$success_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $test_result = mysqli_real_escape_string($conn, $_POST['test_result']);

    if (isset($_FILES['report']) && $_FILES['report']['error'] === 0) {
        $allowed_types = ['application/pdf', 'image/jpeg', 'image/png'];
        $file_type = $_FILES['report']['type'];
        $file_size = $_FILES['report']['size'];
        $file_tmp = $_FILES['report']['tmp_name'];

        if (!in_array($file_type, $allowed_types)) {
            $upload_error = "Only PDF, JPG, and PNG files are allowed.";
        } elseif ($file_size > 2 * 1024 * 1024) {
            $upload_error = "File must be smaller than 2MB.";
        } else {
            $upload_dir = './uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $file_name = time() . '_' . basename($_FILES['report']['name']);
            $attachment_path = $upload_dir . $file_name;

            if (move_uploaded_file($file_tmp, $attachment_path)) {
                // Save test_result and file path in DB
                $update_sql = "UPDATE appointments SET test_result='$test_result', test_report='$file_name' WHERE id=$appointment_id AND hospital_id=$hospital_id";
                if (mysqli_query($conn, $update_sql)) {
                    $success_msg = "Test result and report saved successfully.";
                    // Refresh appointment data to show updated info below
                    $appointment['test_result'] = $test_result;
                    $appointment['test_report'] = $file_name;
                } else {
                    $upload_error = "Failed to update database.";
                    unlink($attachment_path); // Delete uploaded file on failure
                }
            } else {
                $upload_error = "Failed to upload the file.";
            }
        }
    } else {
        $upload_error = "Please upload a test report file.";
    }
}
?>

<?php include("./header.php"); ?>

<div class="container mt-4">
    <h3>Update Test Result for Appointment <?php echo $_SESSION['user']; ?></h3>

    <?php if ($upload_error): ?>
        <div class="alert alert-danger"><?php echo $upload_error; ?></div>
    <?php elseif ($success_msg): ?>
        <div class="alert alert-success"><?php echo $success_msg; ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="test_result" class="form-label">Test Result</label>
            <select name="test_result" id="test_result" class="form-select" required>
                <option value="">-- Select Result --</option>
                <option value="Positive" <?php if (($appointment['test_result'] ?? '') === 'Positive') echo 'selected'; ?>>Positive</option>
                <option value="Negative" <?php if (($appointment['test_result'] ?? '') === 'Negative') echo 'selected'; ?>>Negative</option>
                <option value="Pending" <?php if (($appointment['test_result'] ?? '') === 'Pending') echo 'selected'; ?>>Pending</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="report" class="form-label">Upload Test Report (PDF, JPG, PNG, max 2MB)</label>
            <input type="file" name="report" id="report" class="form-control" accept=".pdf,.jpg,.jpeg,.png" <?php echo isset($appointment['test_report']) ? '' : 'required'; ?>>
            <?php if (!empty($appointment['test_report'])): ?>
                <small>Current report: <a href="./uploads/<?php echo htmlspecialchars($appointment['test_report']); ?>" target="_blank">View File</a></small>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary">Save Test Result</button>
        <a href="appointments.php" class="btn btn-secondary">Back</a>
    </form>

    <?php if (!empty($appointment['test_result'])): ?>
        <hr>
        <h5>Saved Test Result:</h5>
        <p><strong>Status:</strong> <?php echo htmlspecialchars($appointment['test_result']); ?></p>
        <?php if (!empty($appointment['test_report'])): ?>
            <p><strong>Report:</strong> <a href="./uploads/<?php echo htmlspecialchars($appointment['test_report']); ?>" target="_blank">View Uploaded File</a></p>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include("./footer.php"); ?>
