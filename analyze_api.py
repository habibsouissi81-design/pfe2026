import pymysql
import json

DB_CONFIG = {
    "host": "127.0.0.1",
    "user": "root",
    "password": "",
    "database": "helios_db",
    "port": 3307
}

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
    
    print("="*100)
    print("RÉPONSE ACTUELLE DE L'API (JSON) - Ce que l'API retourne aujourd'hui")
    print("="*100)
    
    if result:
        # Convert to JSON like PHP does
        api_response = {}
        for key, value in result.items():
            if isinstance(value, (int, float)):
                api_response[key] = value
            else:
                api_response[key] = value if value else None
        
        json_output = json.dumps(api_response, indent=2, ensure_ascii=False, default=str)
        print(json_output)
        
        print("\n" + "="*100)
        print("PROBLÈME IDENTIFIÉ")
        print("="*100)
        print("Les champs 'top_products' et 'product_recommendations' contiennent du TEXTE BRUT multi-lignes")
        print("C'est difficile à parser et traiter dans le dashboard.")
        print("\nExemple de ce qui est stocké:")
        print(f"\ntop_products ({len(result['top_products'])} caractères):")
        print(result['top_products'][:200] + "...")
        
        print("\n" + "="*100)
        print("PROPOSITION DE SOLUTION")
        print("="*100)
        print("""
L'API pourrait retourner 2 approches:

OPTION 1 - Garder le format actuel (texte brut)
✓ Pas besoin de modifier l'API
✗ Difficile à afficher avec formatting dans le dashboard
✗ Pas de possibilité de tri/filtre par produit

OPTION 2 - Parser les produits en JSON structuré (RECOMMANDÉ)
L'API pourrait créer une structure JSON pour chaque produit:

{
  "ml_predicted_best_day": "Monday",
  "ml_predicted_best_hour": 3,
  "ml_predicted_revenue": 333.09,
  "products": [
    {
      "rank": 1,
      "name": "خطواتي في الأنشطة اللغوية 5-6 سنوات",
      "reference": "9789938943429",
      "revenue": 3684.60,
      "quantity": 66,
      "order_count": 63,
      "trend": "stable",
      "reason": "BON POTENTIEL - Produit stable avec fort chiffre d'affaires (3684.60€)"
    },
    ...
  ]
}
""")
        
    conn.close()
    
except Exception as e:
    print(f"Erreur: {e}")
    import traceback
    traceback.print_exc()
