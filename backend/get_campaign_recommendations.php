<?php
require_once __DIR__ . "/db.php";

header('Content-Type: application/json; charset=utf-8');

// Fetch the latest campaign recommendations from the database
$query = "SELECT * FROM campaign_recommendations ORDER BY created_at DESC LIMIT 1";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    $recommendation = $result->fetch_assoc();
    
    // Parse top_products and product_recommendations into structured JSON
    $products = parse_products($recommendation['top_products'], $recommendation['product_recommendations']);
    
    // Build response with both original fields (for backward compatibility) and new structured data
    $response = [
        'id' => (int)$recommendation['id'],
        'best_day' => $recommendation['best_day'],
        'best_hour' => (int)$recommendation['best_hour'],
        'best_day_hour' => $recommendation['best_day_hour'],
        'day_revenue' => (float)$recommendation['day_revenue'],
        'hour_revenue' => (float)$recommendation['hour_revenue'],
        'combo_revenue' => (float)$recommendation['combo_revenue'],
        'ml_predicted_best_day' => $recommendation['ml_predicted_best_day'],
        'ml_predicted_best_hour' => (int)$recommendation['ml_predicted_best_hour'],
        'ml_predicted_revenue' => (float)$recommendation['ml_predicted_revenue'],
        // Original fields (backward compatibility)
        'top_products' => $recommendation['top_products'],
        'product_recommendations' => $recommendation['product_recommendations'],
        // NEW: Structured products array
        'products' => $products,
        'created_at' => $recommendation['created_at']
    ];
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
} else {
    // Return default values if no recommendations exist
    echo json_encode([
        'ml_predicted_best_day' => '-',
        'ml_predicted_best_hour' => '-',
        'ml_predicted_revenue' => 0,
        'top_products' => 'Aucune recommandation disponible. Exécutez l\'ETL pour générer les recommandations.',
        'product_recommendations' => 'Données d\'analyse des produits non disponibles.',
        'products' => []
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
?>

<?php
/**
 * Parse the text-based products and recommendations into structured JSON
 */
function parse_products($top_products_text, $product_recommendations_text) {
    $products = [];
    
    // Split top_products by newline
    $product_lines = array_filter(explode("\n", $top_products_text));
    $recommendation_lines = array_filter(explode("\n", $product_recommendations_text));
    
    // Create a map of product names to recommendations
    $recommendations_map = [];
    foreach ($recommendation_lines as $rec_line) {
        // Extract: ✓ Product Name: Reason
        if (preg_match('/^✓\s+(.+?):\s+(.+)$/', trim($rec_line), $matches)) {
            $product_name = trim($matches[1]);
            $reason = trim($matches[2]);
            $recommendations_map[$product_name] = $reason;
        }
    }
    
    // Parse each product line
    foreach ($product_lines as $line) {
        $product_data = parse_product_line($line);
        if ($product_data) {
            // Find the matching recommendation
            $product_data['reason'] = $recommendations_map[$product_data['name']] ?? 'À surveiller';
            $products[] = $product_data;
        }
    }
    
    return $products;
}

/**
 * Parse a single product line
 * Format: "1. Product Name (Reference) | Revenu: 3684.60€ | Qty: 66 | Commandes: 63 | Tendance: stable"
 */
function parse_product_line($line) {
    // Remove numbering at the beginning
    $line = preg_replace('/^\d+\.\s+/', '', $line);
    
    // Extract: Name (Reference) and other fields
    // Pattern: Name (Reference) | Revenu: ... | Qty: ... | Commandes: ... | Tendance: ...
    if (!preg_match('/^(.+?)\s*\(([^)]+)\)\s*\|\s*Revenu:\s*([\d.,]+)€\s*\|\s*Qty:\s*(\d+)\s*\|\s*Commandes:\s*(\d+)\s*\|\s*Tendance:\s*(\w+)/', $line, $matches)) {
        return null;
    }
    
    $name = trim($matches[1]);
    $reference = trim($matches[2]);
    $revenue = (float)str_replace(',', '.', $matches[3]);
    $quantity = (int)$matches[4];
    $order_count = (int)$matches[5];
    $trend = trim($matches[6]);
    
    // Calculate rank from the original position
    static $rank = 0;
    $rank++;
    
    return [
        'rank' => $rank,
        'name' => $name,
        'reference' => $reference,
        'revenue' => $revenue,
        'quantity' => $quantity,
        'order_count' => $order_count,
        'trend' => $trend
    ];
}
?>

