<?php
require_once __DIR__ . "/db.php";

header('Content-Type: application/json');

$sql = "
SELECT 
    product_name AS name,
    SUM(product_quantity) AS total_sold
FROM order_items
GROUP BY product_name
ORDER BY total_sold DESC
LIMIT 5
";

$result = $conn->query($sql);

$data = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode($data, JSON_UNESCAPED_UNICODE);
?>