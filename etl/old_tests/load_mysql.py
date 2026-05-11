import pymysql
from config import DB_CONFIG
from extract_prestashop import df
from transform_data import transform_products

clean_df = transform_products(df)

print("1) Cleaned data ready:")
print(clean_df)

try:
    print("\n2) Début connexion...")
    conn = pymysql.connect(
        host=DB_CONFIG["host"],
        user=DB_CONFIG["user"],
        password=DB_CONFIG["password"],
        database=DB_CONFIG["database"],
        port=DB_CONFIG["port"],
        connect_timeout=5
    )

    print("3) Connexion MySQL réussie")

    with conn.cursor() as cursor:
        cursor.execute("""
            CREATE TABLE IF NOT EXISTS etl_products (
                id INT AUTO_INCREMENT PRIMARY KEY,
                site_id INT,
                product_name VARCHAR(255),
                price DECIMAL(10,2),
                stock INT
            )
        """)

        cursor.execute("TRUNCATE TABLE etl_products")

        for _, row in clean_df.iterrows():
            cursor.execute("""
                INSERT INTO etl_products (site_id, product_name, price, stock)
                VALUES (%s, %s, %s, %s)
            """, (
                int(row["site_id"]),
                row["product_name"],
                float(row["price"]),
                int(row["stock"])
            ))

    conn.commit()
    conn.close()

    print("4) Data loaded successfully into etl_products")

except Exception as e:
    print("ERREUR :", e)