<?php
require_once __DIR__ . "/db.php";

header('Content-Type: application/json');

$kpis = [];

// Total products
$result = $conn->query("SELECT COUNT(*) AS total_products FROM products");
$row = $result->fetch_assoc();
$kpis['total_products'] = (int)$row['total_products'];

// Total customers
$result = $conn->query("SELECT COUNT(*) AS total_customers FROM customers");
$row = $result->fetch_assoc();
$kpis['total_customers'] = (int)$row['total_customers'];

// Total orders
$result = $conn->query("SELECT COUNT(*) AS total_orders FROM orders");
$row = $result->fetch_assoc();
$kpis['total_orders'] = (int)$row['total_orders'];

// Total revenue
$result = $conn->query("SELECT SUM(total_paid) AS total_revenue FROM orders");
$row = $result->fetch_assoc();
$kpis['total_revenue'] = (float)$row['total_revenue'];

echo json_encode($kpis);
?>