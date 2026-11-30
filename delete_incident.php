
<?php
require_once "db.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Invalid request"]);
    exit;
}

$id = (int)($_POST["id"] ?? 0);

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid incident ID."]);
    exit;
}

$stmt = $conn->prepare("DELETE FROM incidents WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo json_encode([
        "success" => true,
        "message" => "Incident deleted successfully!"
    ]);
} else {
    http_response_code(404);
    echo json_encode([
        "success" => false,
        "message" => "Incident not found or already deleted."
    ]);
}

$stmt->close();
$conn->close();
?>
