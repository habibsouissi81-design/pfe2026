# run_real_etl.py
# Moulinette d'importation des donnees Helios
# This script extracts useful data from helios_raw and helios_raw_2,
# transforms them into the central format,
# and loads them into helios_db for dashboard analysis.

import os
import sys
import subprocess

import pymysql
import pandas as pd

SOURCE1_CONFIG = {
    "host": "127.0.0.1",
    "user": "root",
    "password": "",
    "database": "helios_raw",
    "port": 3307
}

SOURCE2_CONFIG = {
    "host": "127.0.0.1",
    "user": "root",
    "password": "",
    "database": "helios_raw_2",
    "port": 3307
}

TARGET_CONFIG = {
    "host": "127.0.0.1",
    "user": "root",
    "password": "",
    "database": "helios_db",
    "port": 3307
}


def read_query(config, query):
    conn = pymysql.connect(
        host=config["host"],
        user=config["user"],
        password=config["password"],
        database=config["database"],
        port=config["port"],
        connect_timeout=5
    )
    df = pd.read_sql(query, conn)
    conn.close()
    return df


def clear_table(conn, table_name):
    with conn.cursor() as cursor:
        cursor.execute(f"DELETE FROM {table_name}")


def load_dataframe(conn, table_name, df):
    if df.empty:
        print(f"[LOAD] {table_name}: no data to load")
        return

    cols = list(df.columns)
    placeholders = ", ".join(["%s"] * len(cols))
    col_names = ", ".join(cols)
    sql = f"INSERT INTO {table_name} ({col_names}) VALUES ({placeholders})"

    with conn.cursor() as cursor:
        for row in df.itertuples(index=False, name=None):
            cursor.execute(sql, row)

    print(f"[LOAD] {table_name}: {len(df)} rows loaded")


# ADDED:
def run_post_etl_scripts():
    """
    Run segmentation and cohorts scripts automatically
    after the central ETL load is committed successfully.
    """
    base_dir = os.path.dirname(os.path.abspath(__file__))

    scripts = [
        "customer_segmentation.py",
        "customer_cohorts.py",
        "campaign_recommendations.py",
    ]

    for script_name in scripts:
        script_path = os.path.join(base_dir, script_name)

        if not os.path.exists(script_path):
            raise FileNotFoundError(f"[POST-ETL] Script not found: {script_path}")

        print(f"[POST-ETL] Running {script_name}...")
        result = subprocess.run(
            [sys.executable, script_path],
            cwd=base_dir,
            check=True
        )
        print(f"[POST-ETL] {script_name} finished with return code {result.returncode}")


# Main import process:
# extract data from source databases,
# then load them into helios_db
def main():
    print("=== Helios data import started ===")

    print("[EXTRACT] customers from helios_raw...")
    customers_df = read_query(SOURCE1_CONFIG, """
        SELECT
            id_customer,
            firstname,
            lastname,
            email,
            NULLIF(birthday, '0000-00-00') AS birthday,
            active,
            date_add,
            date_upd
        FROM li_customer
    """)
    print(f"[EXTRACT] customers: {len(customers_df)} rows")

    print("[EXTRACT] customer addresses from helios_raw...")
    addresses_df = read_query(SOURCE1_CONFIG, """
        SELECT
            id_address,
            id_customer,
            address1,
            address2,
            postcode,
            city,
            phone,
            phone_mobile,
            active,
            deleted
        FROM li_address
    """)
    print(f"[EXTRACT] customer_addresses: {len(addresses_df)} rows")

    print("[EXTRACT] products from helios_raw_2...")
    products_df = read_query(SOURCE2_CONFIG, """
        SELECT
            p.id_product,
            pl.name,
            p.reference,
            p.price,
            p.quantity,
            p.active,
            p.product_type,
            p.date_add,
            p.date_upd
        FROM li_product p
        LEFT JOIN li_product_lang pl
            ON p.id_product = pl.id_product
        WHERE pl.id_lang = 1
    """)
    print(f"[EXTRACT] products: {len(products_df)} rows")

    print("[EXTRACT] orders from helios_raw_2...")
    orders_df = read_query(SOURCE2_CONFIG, """
        SELECT
            id_order,
            reference,
            id_customer,
            id_cart,
            id_address_delivery,
            id_address_invoice,
            current_state,
            payment,
            total_paid,
            total_products,
            total_products_wt,
            valid,
            date_add,
            date_upd
        FROM li_orders
    """)
    print(f"[EXTRACT] orders: {len(orders_df)} rows")

    print("[EXTRACT] order items from helios_raw_2...")
    order_items_df = read_query(SOURCE2_CONFIG, """
        SELECT
            id_order_detail,
            id_order,
            product_id AS id_product,
            product_name,
            product_reference,
            product_quantity,
            product_price,
            unit_price_tax_incl,
            unit_price_tax_excl,
            total_price_tax_incl,
            total_price_tax_excl
        FROM li_order_detail
    """)
    print(f"[EXTRACT] order_items: {len(order_items_df)} rows")

    print("[LOAD] connecting to helios_db...")
    target_conn = pymysql.connect(
        host=TARGET_CONFIG["host"],
        user=TARGET_CONFIG["user"],
        password=TARGET_CONFIG["password"],
        database=TARGET_CONFIG["database"],
        port=TARGET_CONFIG["port"],
        connect_timeout=5
    )

    try:
        with target_conn.cursor() as cursor:
            cursor.execute("SET FOREIGN_KEY_CHECKS = 0")

        print("[CLEAN] clearing target tables...")
        clear_table(target_conn, "order_items")
        clear_table(target_conn, "orders")
        clear_table(target_conn, "products")
        clear_table(target_conn, "customer_addresses")
        clear_table(target_conn, "customers")

        print("[LOAD] loading transformed data into helios_db...")
        load_dataframe(target_conn, "customers", customers_df)
        load_dataframe(target_conn, "customer_addresses", addresses_df)
        load_dataframe(target_conn, "products", products_df)
        load_dataframe(target_conn, "orders", orders_df)
        load_dataframe(target_conn, "order_items", order_items_df)

        with target_conn.cursor() as cursor:
            cursor.execute("SET FOREIGN_KEY_CHECKS = 1")

        target_conn.commit()
        print("=== ETL / import completed successfully ===")

        # ADDED:
        print("[POST-ETL] Starting automatic customer segmentation and cohort generation...")
        run_post_etl_scripts()
        print("[POST-ETL] Segmentation and cohorts completed successfully.")

    except Exception as e:
        target_conn.rollback()
        print("Error during ETL / import:", e)

    finally:
        target_conn.close()
        print("[DONE] Connection to helios_db closed")


if __name__ == "__main__":
    main()