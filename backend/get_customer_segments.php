<?php
require_once __DIR__ . "/db.php";


header('Content-Type: application/json');

$sql = "
SELECT
    cs.id_customer,
    CONCAT(c.firstname, ' ', c.lastname) AS customer_name,
    cs.recency,
    cs.frequency,
    cs.monetary,
    cs.cluster,
    cs.segment_label
FROM customer_segments cs
JOIN customers c ON cs.id_customer = c.id_customer
ORDER BY cs.cluster ASC, cs.monetary DESC
";

$result = $conn->query($sql);

$segments = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $segments[] = $row;
    }
}

echo json_encode($segments);
?>