<?php
include 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["status" => false, "message" => "Invalid request method"]);
    exit;
}

// Retrieve and sanitize input
$patient_name = trim($_POST['name'] ?? '');
$Age = trim($_POST['age'] ?? '');
$gender = trim($_POST['gender'] ?? '');
$doctor_id = trim($_POST['doctor_id'] ?? '');

// Validate required fields
if (empty($patient_name)) {
    echo json_encode(["status" => false, "message" => "Patient name is required"]);
    exit;
}

if (empty($Age) || !is_numeric($Age)) {
    echo json_encode(["status" => false, "message" => "Valid age is required"]);
    exit;
}

if (empty($gender)) {
    echo json_encode(["status" => false, "message" => "Gender is required"]);
    exit;
}

// Corrected SQL: added missing comma between 'gender' and 'doctor_id'
$stmt = $conn->prepare("INSERT INTO Patient (name, Age, gender, doctor_id) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sisi", $patient_name, $Age, $gender, $doctor_id);

if ($stmt->execute()) {
    echo json_encode(["status" => true, "message" => "Patient added truefully", "patient_id" => $stmt->insert_id]);
} else {
    echo json_encode(["status" => false, "message" => "Failed to add patient: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>