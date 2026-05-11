import pymysql
import pandas as pd

DB_CONFIG = {
    "host": "127.0.0.1",
    "user": "root",
    "password": "",
    "database": "helios_db",
    "port": 3307
}


def get_connection():
    return pymysql.connect(
        host=DB_CONFIG["host"],
        user=DB_CONFIG["user"],
        password=DB_CONFIG["password"],
        database=DB_CONFIG["database"],
        port=DB_CONFIG["port"],
        connect_timeout=5
    )


def read_query(query):
    conn = get_connection()
    df = pd.read_sql(query, conn)
    conn.close()
    return df


def save_cohorts_to_db(df):
    conn = get_connection()
    cursor = conn.cursor()

    cursor.execute("DROP TABLE IF EXISTS customer_cohorts")
    cursor.execute("""
        CREATE TABLE customer_cohorts (
            cohort_month VARCHAR(7),
            cohort_index INT,
            customer_count INT
        )
    """)

    insert_sql = """
        INSERT INTO customer_cohorts (cohort_month, cohort_index, customer_count)
        VALUES (%s, %s, %s)
    """

    for row in df.itertuples(index=False, name=None):
        cursor.execute(insert_sql, row)

    conn.commit()
    conn.close()


def main():
    print("[COHORT] Building final cohort table...")

    first_orders_query = """
        SELECT
            id_customer,
            MIN(date_add) AS first_order_date
        FROM orders
        GROUP BY id_customer
    """

    all_orders_query = """
        SELECT
            id_customer,
            date_add
        FROM orders
    """

    cohort_df = read_query(first_orders_query)
    orders_df = read_query(all_orders_query)

    cohort_df["first_order_date"] = pd.to_datetime(cohort_df["first_order_date"])
    cohort_df["cohort_month"] = cohort_df["first_order_date"].dt.to_period("M")

    orders_df["date_add"] = pd.to_datetime(orders_df["date_add"])
    orders_df["order_month"] = orders_df["date_add"].dt.to_period("M")

    merged_df = pd.merge(
        orders_df[["id_customer", "order_month"]],
        cohort_df[["id_customer", "cohort_month"]],
        on="id_customer"
    )

    merged_df["cohort_index"] = (
        (merged_df["order_month"].dt.year - merged_df["cohort_month"].dt.year) * 12
        + (merged_df["order_month"].dt.month - merged_df["cohort_month"].dt.month)
    )

    cohort_counts = (
        merged_df.groupby(["cohort_month", "cohort_index"])["id_customer"]
        .nunique()
        .reset_index()
        .rename(columns={"id_customer": "customer_count"})
    )

    cohort_counts["cohort_month"] = cohort_counts["cohort_month"].astype(str)

    save_cohorts_to_db(cohort_counts)

    print("[COHORT] customer_cohorts table created and filled successfully.")
    print(cohort_counts.head())


if __name__ == "__main__":
    main()
