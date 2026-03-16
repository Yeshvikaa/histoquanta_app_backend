<?php
include 'db.php';

$search = ($_GET['id'] ?? '');
$stmt = $conn->prepare("SELECT patient_id, name, age, gender FROM Patient WHERE patient_id = ?");
$stmt->bind_param("i", $search);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {

    // Convert DB fields to the names expected by your app
    $data = [
        "id_number" => $row["patient_id"],   // Android expects id_number
        "name"      => $row["name"],
        "Age"       => $row["age"],
        "gender"    => $row["gender"]
    ];

    echo json_encode([
        "status" => true,
        "data"   => $data
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Patient not found"
    ]);
}
?>
