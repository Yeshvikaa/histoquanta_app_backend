<?php
include 'db.php';

header('Content-Type: application/json');

// Validate input
if (!isset($_GET['patient_id'])) {
    echo json_encode(["status" => false, "message" => "Missing patient_id"]);
    exit;
}

$patient_id = intval($_GET['patient_id']);

// Validate patient
$check = $conn->prepare("SELECT patient_id FROM Patient WHERE patient_id = ?");
$check->bind_param("i", $patient_id);
$check->execute();
$patientResult = $check->get_result();

if ($patientResult->num_rows === 0) {
    echo json_encode(["status" => false, "message" => "Patient not found"]);
    exit;
}

// Fetch latest report
$stmt = $conn->prepare("
    SELECT doctor_id, report
    FROM Disease
    WHERE patient_id = ?
    ORDER BY disease_id DESC
    LIMIT 1
");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["status" => false, "message" => "No reports found"]);
    exit;
}

$row = $result->fetch_assoc();

// Return clean JSON
echo json_encode([
    "status" => true,
    "patient_id" => $patient_id,
    "doctor_id" => $row["doctor_id"],
    "report" => $row["report"]
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
