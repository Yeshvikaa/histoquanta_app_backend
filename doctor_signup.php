<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $license_no = trim($_POST['license_no']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $check = $conn->prepare("SELECT * FROM Doctor WHERE license_no = ?");
    $check->bind_param("s", $license_no);
    $check->execute();
    $result = $check->get_result();
    if ($result->num_rows > 0) {
        echo json_encode(["status" => false, "message" => "Doctor already exists"]);
    } else {
        $stmt = $conn->prepare("INSERT INTO Doctor (name, license_no, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $license_no, $password);
        if ($stmt->execute()) {
            echo json_encode(["status" => true, "message" => "Signup trueful"]);
        } else {
            echo json_encode(["status" => false, "message" => "Database error"]);
        }
    }
}
?>