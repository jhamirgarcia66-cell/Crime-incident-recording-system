
<?php

require_once "db.php";

header("Content-Type: application/json");

$sql = "SELECT * FROM incidents ORDER BY id DESC";

$result = $conn->query($sql);

$incidents = [];

while ($row = $result->fetch_assoc()) {
    $incidents[] = $row;
}

echo json_encode($incidents);

$conn->close();

?>
