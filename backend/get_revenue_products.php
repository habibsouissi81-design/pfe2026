<?php
require_once __DIR__ . "/db.php";

header('Content-Type: application/json');

$sql = "
SELECT 
    product_name AS name,
    ROUND(SUM(total_price_tax_incl), 3) AS total_revenue
FROM order_items
GROUP BY product_name
ORDER BY total_revenue DESC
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