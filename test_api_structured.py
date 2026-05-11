import pymysql
import json
import re

DB_CONFIG = {
    "host": "127.0.0.1",
    "user": "root",
    "password": "",
    "database": "helios_db",
    "port": 3307
}

def parse_product_line(line):
    """Parse a single product line"""
    # Remove numbering at the beginning
    line = re.sub(r'^\d+\.\s+', '', line)
    
    # Pattern: Name (Reference) | Revenu: ... | Qty: ... | Commandes: ... | Tendance: ...
    pattern = r'^(.+?)\s*\(([^)]+)\)\s*\|\s*Revenu:\s*([\d.,]+)€\s*\|\s*Qty:\s*(\d+)\s*\|\s*Commandes:\s*(\d+)\s*\|\s*Tendance:\s*(\w+)'
    
    match = re.match(pattern, line.strip())
    if not match:
        return None
    
    name = match.group(1).strip()
    reference = match.group(2).strip()
    revenue = float(match.group(3).replace(',', '.'))
    quantity = int(match.group(4))
    order_count = int(match.group(5))
    trend = match.group(6).strip()
    
    return {
        'name': name,
        'reference': reference,
        'revenue': revenue,
        'quantity': quantity,
        'order_count': order_count,
        'trend': trend
    }

def parse_products(top_products_text, product_recommendations_text):
    """Parse the text-based products and recommendations into structured JSON"""
    products = []
    
    # Split by newline
    product_lines = [line.strip() for line in top_products_text.split('\n') if line.strip()]
    recommendation_lines = [line.strip() for line in product_recommendations_text.split('\n') if line.strip()]
    
    # Create a map of product names to recommendations
    recommendations_map = {}
    for rec_line in recommendation_lines:
        # Extract: ✓ Product Name: Reason
        pattern = r'^✓\s+(.+?):\s+(.+)$'
        match = re.match(pattern, rec_line)
        if match:
            product_name = match.group(1).strip()
            reason = match.group(2).strip()
            recommendations_map[product_name] = reason
    
    # Parse each product line
    rank = 1
    for line in product_lines:
        product_data = parse_product_line(line)
        if product_data:
            product_data['rank'] = rank
            # Find the matching recommendation
            product_data['reason'] = recommendations_map.get(product_data['name'], 'À surveiller')
            products.append(product_data)
            rank += 1
    
    return products

try:
    conn = pymysql.connect(
        host=DB_CONFIG["host"],
        user=DB_CONFIG["user"],
        password=DB_CONFIG["password"],
        database=DB_CONFIG["database"],
        port=DB_CONFIG["port"]
    )
    
    cursor = conn.cursor(pymysql.cursors.DictCursor)
    
    # Simulate what the API does
    query = "SELECT * FROM campaign_recommendations ORDER BY created_at DESC LIMIT 1"
    cursor.execute(query)
    result = cursor.fetchone()
    
    if result:
        # Parse products
        products = parse_products(result['top_products'], result['product_recommendations'])
        
        # Build response like the API does
        response = {
            'id': result['id'],
            'best_day': result['best_day'],
            'best_hour': int(result['best_hour']),
            'best_day_hour': result['best_day_hour'],
            'day_revenue': float(result['day_revenue']),
            'hour_revenue': float(result['hour_revenue']),
            'combo_revenue': float(result['combo_revenue']),
            'ml_predicted_best_day': result['ml_predicted_best_day'],
            'ml_predicted_best_hour': int(result['ml_predicted_best_hour']),
            'ml_predicted_revenue': float(result['ml_predicted_revenue']),
            # Original fields for backward compatibility
            'top_products': result['top_products'],
            'product_recommendations': result['product_recommendations'],
            # NEW: Structured products array
            'products': products,
            'created_at': str(result['created_at']) if result['created_at'] else None
        }
        
        print("="*100)
        print("RÉPONSE JSON STRUCTURÉE DE L'API - Exemple réel")
        print("="*100)
        json_output = json.dumps(response, indent=2, ensure_ascii=False)
        print(json_output)
        
    conn.close()
    
except Exception as e:
    print(f"Erreur: {e}")
    import traceback
    traceback.print_exc()
