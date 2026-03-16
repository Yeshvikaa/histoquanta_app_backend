<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $license_no = trim($_POST['license_no']);
    $password = trim($_POST['password']);
    $stmt = $conn->prepare("SELECT * FROM Doctor WHERE license_no = ?");
    $stmt->bind_param("s", $license_no);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
        $doctor = $result->fetch_assoc();
        if (password_verify($password, $doctor['password'])) {
            session_start();
            $_SESSION['doctor_id'] = $doctor['doctor_id'];
            $_SESSION['doctor_name'] = $doctor['name'];
            echo json_encode(["status" => true, "message" => "Login trueful"]);
        } else {
            echo json_encode(["status" => false, "message" => "Invalid password"]);
        }
    } else {
        echo json_encode(["status" => false, "message" => "Doctor not found"]);
    }
}
?>