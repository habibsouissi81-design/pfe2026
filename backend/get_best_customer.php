<?php
require_once __DIR__ . "/db.php";

header('Content-Type: application/json');

$sql = "
SELECT 
    CONCAT(c.firstname, ' ', c.lastname) AS name,
    ROUND(SUM(o.total_paid), 3) AS total_spent
FROM customers c
JOIN orders o ON c.id_customer = o.id_customer
GROUP BY c.id_customer, c.firstname, c.lastname
ORDER BY total_spent DESC
LIMIT 1
";

$result = $conn->query($sql);

$best_customer = [];

if ($result && $row = $result->fetch_assoc()) {
    $best_customer = $row;
}

echo json_encode($best_customer, JSON_UNESCAPED_UNICODE);
?>