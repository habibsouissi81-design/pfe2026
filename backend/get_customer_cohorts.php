<?php
require_once __DIR__ . "/db.php";

header('Content-Type: application/json');

$sql = "
SELECT
    cohort_month,
    cohort_index,
    customer_count
FROM customer_cohorts
ORDER BY cohort_month ASC, cohort_index ASC
";

$result = $conn->query($sql);

$cohorts = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $cohorts[] = $row;
    }
}

echo json_encode($cohorts);
?>