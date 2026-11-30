
<?php
require_once "db.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Invalid request"]);
    exit;
}

$date = $_POST["date"] ?? "";
$type = trim($_POST["type"] ?? "");
$location = trim($_POST["location"] ?? "");
$complainant = trim($_POST["complainant"] ?? "");
$severity = $_POST["severity"] ?? "";
$status = $_POST["status"] ?? "";
$description = trim($_POST["description"] ?? "");

if (!$date || !$type || !$location || !$complainant || !$severity || !$description) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Please complete all required fields."]);
    exit;
}

$conn->begin_transaction();

try {
    // Generate the next permanent Incident ID
    $result = $conn->query(
        "SELECT MAX(id) AS last_id FROM incidents FOR UPDATE"
    );

    $last = $result->fetch_assoc();
    $nextNumber = (int)$last["last_id"] + 1;
    $incidentID = "CIRS-" . str_pad($nextNumber, 3, "0", STR_PAD_LEFT);

    $stmt = $conn->prepare(
        "INSERT INTO incidents
        (incident_id, incident_date, crime_type, location, complainant, severity, status, description)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssssssss",
        $incidentID,
        $date,
        $type,
        $location,
        $complainant,
        $severity,
        $status,
        $description
    );

    $stmt->execute();
    $conn->commit();

    echo json_encode([
        "success" => true,
        "message" => "Incident recorded successfully!",
        "incident_id" => $incidentID
    ]);

    $stmt->close();

} catch (Throwable $error) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to save incident."
    ]);
}
?>
