<?php
require_once __DIR__ . "/db.php";

header('Content-Type: application/json');

$sql = "
SELECT 
    o.id_order AS order_id,
    c.id_customer,
    CONCAT(c.firstname, ' ', c.lastname) AS customer_name,
    oi.product_name,
    oi.product_quantity AS quantity,
    oi.product_price AS unit_price,
    oi.total_price_tax_incl AS subtotal
FROM orders o
JOIN customers c ON o.id_customer = c.id_customer
JOIN order_items oi ON o.id_order = oi.id_order
ORDER BY o.id_order ASC
";

$result = $conn->query($sql);

$data = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode($data);
?>