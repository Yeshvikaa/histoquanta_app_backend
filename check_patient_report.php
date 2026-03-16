<?php
include 'db.php';
header('Content-Type: application/json');

if (!isset($_GET['patient_id'])) {
    echo json_encode(["status" => false, "message" => "Missing patient_id"]);
    exit;
}

$patient_id = intval($_GET['patient_id']);

// Check patient exists
$stmt = $conn->prepare("SELECT patient_id FROM patient WHERE patient_id = ?");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo json_encode(["status" => false, "message" => "Patient not found"]);
    exit;
}

// Get latest report
$stmt = $conn->prepare("
    SELECT report
    FROM disease
    WHERE patient_id = ?
    ORDER BY disease_id DESC
    LIMIT 1
");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        "status" => true,
        "has_report" => false,
        "message" => "No reports found"
    ]);
    exit;
}

$row = $result->fetch_assoc();
$reportHtml = strtolower($row["report"]);

// Determine tissue
$tissue = null;
if (strpos($reportHtml, 'breast') !== false) $tissue = 'BREAST';
elseif (strpos($reportHtml, 'head') !== false || strpos($reportHtml, 'neck') !== false) $tissue = 'HEAD_NECK';
elseif (strpos($reportHtml, 'thyroid') !== false) $tissue = 'THYROID';
elseif (strpos($reportHtml, 'lung') !== false) $tissue = 'LUNGS';
elseif (strpos($reportHtml, 'soft tissue') !== false) $tissue = 'SOFT_TISSUE';
elseif (strpos($reportHtml, 'git') !== false || strpos($reportHtml, 'gastro') !== false) $tissue = 'GIT';

echo json_encode([
    "status" => true,
    "has_report" => true,
    "report_tissue" => $tissue
]);
