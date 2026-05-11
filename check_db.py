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
    
    # Get the latest recommendation
    cursor.execute("SELECT * FROM campaign_recommendations ORDER BY id DESC LIMIT 1")
    result = cursor.fetchone()
    
    if result:
        print("="*100)
        print("CONTENU DE LA TABLE campaign_recommendations (Dernière entrée)")
        print("="*100)
        
        for key, value in result.items():
            if key in ['top_products', 'product_recommendations']:
                print(f"\n[{key}]:")
                print("-" * 100)
                print(value)
                print("-" * 100)
            else:
                print(f"{key}: {value}")
    else:
        print("Aucune donnée trouvée dans campaign_recommendations")
    
    conn.close()
    
except Exception as e:
    print(f"Erreur: {e}")
    import traceback
    traceback.print_exc()
