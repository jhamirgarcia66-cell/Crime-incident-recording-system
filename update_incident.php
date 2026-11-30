
<?php
require_once "db.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Invalid request"]);
    exit;
}

$id = (int)($_POST["id"] ?? 0);
$date = $_POST["date"] ?? "";
$type = trim($_POST["type"] ?? "");
$location = trim($_POST["location"] ?? "");
$complainant = trim($_POST["complainant"] ?? "");
$severity = $_POST["severity"] ?? "";
$status = $_POST["status"] ?? "";
$description = trim($_POST["description"] ?? "");

if (
    $id <= 0 || !$date || !$type || !$location ||
    !$complainant || !$severity || !$description
) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Please complete all required fields."]);
    exit;
}

$stmt = $conn->prepare(
    "UPDATE incidents SET
    incident_date = ?,
    crime_type = ?,
    location = ?,
    complainant = ?,
    severity = ?,
    status = ?,
    description = ?
    WHERE id = ?"
);

$stmt->bind_param(
    "sssssssi",
    $date,
    $type,
    $location,
    $complainant,
    $severity,
    $status,
    $description,
    $id
);

if ($stmt->execute() && $stmt->affected_rows >= 0) {
    echo json_encode([
        "success" => true,
        "message" => "Incident updated successfully!"
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to update incident."
    ]);
}

$stmt->close();
$conn->close();
?>
