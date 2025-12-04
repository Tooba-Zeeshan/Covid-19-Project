<?php
include('../admin/connection.php');

// Sirf available vaccines dikhayein
$sql = "SELECT v.name as vaccine, h.name as hospital 
        FROM hospital_vaccines hv
        JOIN vaccines v ON hv.vaccine_id=v.id
        JOIN users h ON hv.hospital_id=h.id
        WHERE hv.availability='available'";
$result = mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Available Vaccines</title>
</head>
<body>
    <h2>Available Vaccines in Hospitals</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>Vaccine</th>
            <th>Hospital</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['vaccine']; ?></td>
                <td><?php echo $row['hospital']; ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
