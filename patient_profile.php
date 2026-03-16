<?php
include 'db.php';
session_start();
if (!isset($_SESSION['doctor_id'])) {
    echo json_encode(["status" => false, "message" => "Unauthorized"]);
    exit;
}
$doctor_id = $_SESSION['doctor_id'];
if (!isset($_GET['patient_id'])) {
    echo json_encode(["status" => false, "message" => "Missing patient_id"]);
    exit;
}
$patient_id = intval($_GET['patient_id']);
$check = $conn->prepare("SELECT * FROM Patient WHERE patient_id = ? AND doctor_id = ?");
$check->bind_param("ii", $patient_id, $doctor_id);
$check->execute();
$patientResult = $check->get_result();
if ($patientResult->num_rows === 0) {
    echo json_encode(["status" => false, "message" => "Patient not found or not assigned to this doctor"]);
    exit;
}
$patient = $patientResult->fetch_assoc();
$stmt = $conn->prepare("SELECT disease_id, disease_type, report FROM Disease WHERE patient_id = ?");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();
$reports = [];
while ($row = $result->fetch_assoc()) {
    $reports[] = $row;
}
echo json_encode(["status" => true, "patient" => ["id" => $patient['patient_id'], "name" => $patient['name']], "reports" => $reports]);
?>