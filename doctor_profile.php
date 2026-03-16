<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $license_no = trim($_POST['license_no']);
    $stmt = $conn->prepare("SELECT * FROM Doctor WHERE license_no = ?");
    $stmt->bind_param("s", $license_no);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
        $doctor = $result->fetch_assoc();
            $_SESSION['doctor_id'] = $doctor['doctor_id'];
            $_SESSION['doctor_name'] = $doctor['name'];
            echo json_encode(["status" => true, "name" => "$doctor[name]", "doctor_id" => $doctor['doctor_id'], "license_no" => $doctor['license_no']]);
      
    } else {
        echo json_encode(["status" => false, "message" => "Doctor not found"]);
    }
}
?>      