import pymysql
from config import DB_CONFIG

drop_statements = [
    "DROP TABLE IF EXISTS sites",
    "DROP TABLE IF EXISTS order_items",
    "DROP TABLE IF EXISTS orders",
    "DROP TABLE IF EXISTS products",
    "DROP TABLE IF EXISTS customer_addresses",
    "DROP TABLE IF EXISTS customers"
]

create_statements = [
    """
    CREATE TABLE customers (
        id_customer INT PRIMARY KEY,
        firstname VARCHAR(100),
        lastname VARCHAR(100),
        email VARCHAR(255),
        birthday DATE NULL,
        active TINYINT,
        date_add DATETIME,
        date_upd DATETIME
    )
    """,
    """
    CREATE TABLE customer_addresses (
        id_address INT PRIMARY KEY,
        id_customer INT,
        address1 VARCHAR(255),
        address2 VARCHAR(255),
        postcode VARCHAR(20),
        city VARCHAR(100),
        phone VARCHAR(50),
        phone_mobile VARCHAR(50),
        active TINYINT,
        deleted TINYINT
    )
    """,
    """
    CREATE TABLE products (
        id_product INT PRIMARY KEY,
        name VARCHAR(255),
        reference VARCHAR(100),
        price DECIMAL(20,6),
        quantity INT,
        active TINYINT,
        product_type VARCHAR(50),
        date_add DATETIME,
        date_upd DATETIME
    )
    """,
    """
    CREATE TABLE orders (
        id_order INT PRIMARY KEY,
        reference VARCHAR(100),
        id_customer INT,
        id_cart INT,
        id_address_delivery INT,
        id_address_invoice INT,
        current_state INT,
        payment VARCHAR(100),
        total_paid DECIMAL(20,6),
        total_products DECIMAL(20,6),
        total_products_wt DECIMAL(20,6),
        valid TINYINT,
        date_add DATETIME,
        date_upd DATETIME
    )
    """,
    """
    CREATE TABLE order_items (
        id_order_detail INT PRIMARY KEY,
        id_order INT,
        id_product INT,
        product_name VARCHAR(255),
        product_reference VARCHAR(100),
        product_quantity INT,
        product_price DECIMAL(20,6),
        unit_price_tax_incl DECIMAL(20,6),
        unit_price_tax_excl DECIMAL(20,6),
        total_price_tax_incl DECIMAL(20,6),
        total_price_tax_excl DECIMAL(20,6)
    )
    """
]

try:
    conn = pymysql.connect(
        host=DB_CONFIG["host"],
        user=DB_CONFIG["user"],
        password=DB_CONFIG["password"],
        database=DB_CONFIG["database"],
        port=DB_CONFIG["port"],
        connect_timeout=5
    )

    with conn.cursor() as cursor:
        cursor.execute("SET FOREIGN_KEY_CHECKS = 0")
        for stmt in drop_statements:
            cursor.execute(stmt)
        cursor.execute("SET FOREIGN_KEY_CHECKS = 1")

        for stmt in create_statements:
            cursor.execute(stmt)

    conn.commit()
    conn.close()
    print("Central schema recreated successfully.")

except Exception as e:
    print("Error:", e)