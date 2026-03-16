<?php
include 'db.php';
session_start();

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["status" => false, "message" => "Invalid request method"]);
    exit;
}

/* Required inputs */
$doctor_id  = intval($_POST['doctor_id'] ?? 0);
$patient_id = intval($_POST['patient_id'] ?? 0);  // ✅ Added intval() here too
$report     = trim($_POST['report'] ?? '');

/* Basic validation */
if ($doctor_id <= 0 || $patient_id <= 0 || empty($report)) {
    echo json_encode([
        "status" => false, 
        "message" => "Missing required fields",
        "debug" => [
            "doctor_id" => $doctor_id,
            "patient_id" => $patient_id,
            "report_length" => strlen($report)
        ]
    ]);
    exit;
}

/* ✅ Check if patient exists */
$check = $conn->prepare(
    "SELECT patient_id, doctor_id FROM patient WHERE patient_id = ?"
);
$check->bind_param("i", $patient_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    // ✅ Patient doesn't exist - provide helpful error
    echo json_encode([
        "status" => false,
        "message" => "Patient ID $patient_id does not exist in database. Please create patient first.",
        "action_required" => "create_patient"
    ]);
    exit;
}

/* ✅ Check if patient belongs to this doctor */
$patient_data = $result->fetch_assoc();
/*if ($patient_data['doctor_id']) {
    echo json_encode([
        "status" => false,
        "message" => "Patient ID $patient_id is assigned to Doctor ID {$patient_data['doctor_id']}, not Doctor ID $doctor_id",
        "action_required" => "reassign_patient"
    ]);
    exit;
}*/

/* ✅ Check if report already exists - UPDATE instead of INSERT */
$existing = $conn->prepare(
    "SELECT disease_id FROM disease WHERE patient_id = ? AND doctor_id = ? ORDER BY disease_id DESC LIMIT 1"
);
$existing->bind_param("ii", $patient_id, $doctor_id);
$existing->execute();
$existing_result = $existing->get_result();

if ($existing_result->num_rows > 0) {
    // ✅ Update existing report
    $row = $existing_result->fetch_assoc();
    $disease_id = $row['disease_id'];
    
    $stmt = $conn->prepare(
        "UPDATE disease SET report = ? WHERE disease_id = ?"
    );
    $stmt->bind_param("si", $report, $disease_id);
    
    if ($stmt->execute()) {
        echo json_encode([
            "status"     => true,
            "message"    => "Disease report updated successfully",
            "disease_id" => $disease_id,
            "action"     => "updated"
        ]);
    } else {
        echo json_encode([
            "status"  => false,
            "message" => "Failed to update report",
            "error"   => $stmt->error
        ]);
    }
} else {
    // ✅ Insert new report
    $stmt = $conn->prepare(
        "INSERT INTO disease (patient_id, doctor_id, report) 
         VALUES (?, ?, ?)"
    );
    $stmt->bind_param("iis", $patient_id, $doctor_id, $report);
    
    if ($stmt->execute()) {
        echo json_encode([
            "status"     => true,
            "message"    => "Disease report added successfully",
            "disease_id" => $stmt->insert_id,
            "action"     => "created"
        ]);
    } else {
        echo json_encode([
            "status"  => false,
            "message" => "Failed to add report",
            "error"   => $stmt->error
        ]);
    }
}

$stmt->close();
$check->close();
$existing->close();
$conn->close();
?>