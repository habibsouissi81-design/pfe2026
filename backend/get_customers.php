<?php
require_once __DIR__ . "/db.php";

header('Content-Type: application/json');

$sql = "SELECT * FROM customers";
$result = $conn->query($sql);

$customers = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $customers[] = $row;
    }
}

echo json_encode($customers);
?>