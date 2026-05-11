import pymysql
import pandas as pd
from sklearn.cluster import KMeans
from sklearn.preprocessing import StandardScaler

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


def save_segments_to_db(df):
    conn = get_connection()
    cursor = conn.cursor()

    cursor.execute("DROP TABLE IF EXISTS customer_segments")
    cursor.execute("""
        CREATE TABLE customer_segments (
            id_customer INT PRIMARY KEY,
            recency INT,
            frequency INT,
            monetary DECIMAL(20,6),
            cluster INT,
            segment_label VARCHAR(100)
        )
    """)

    insert_sql = """
        INSERT INTO customer_segments
        (id_customer, recency, frequency, monetary, cluster, segment_label)
        VALUES (%s, %s, %s, %s, %s, %s)
    """

    for row in df.itertuples(index=False, name=None):
        cursor.execute(insert_sql, row)

    conn.commit()
    conn.close()


def main():
    print("[RFM] Extracting customer metrics from helios_db...")

    query = """
        SELECT
            id_customer,
            MAX(date_add) AS last_order_date,
            COUNT(id_order) AS frequency,
            SUM(total_paid) AS monetary
        FROM orders
        GROUP BY id_customer
    """

    rfm_df = read_query(query)

    rfm_df["last_order_date"] = pd.to_datetime(rfm_df["last_order_date"])
    reference_date = rfm_df["last_order_date"].max() + pd.Timedelta(days=1)
    rfm_df["recency"] = (reference_date - rfm_df["last_order_date"]).dt.days

    rfm_df = rfm_df[["id_customer", "recency", "frequency", "monetary"]]

    print("[RFM] RFM table created successfully.")
    print(rfm_df.head())
    print(f"[RFM] Total customers in RFM table: {len(rfm_df)}")

    features = rfm_df[["recency", "frequency", "monetary"]]

    scaler = StandardScaler()
    scaled_features = scaler.fit_transform(features)

    kmeans = KMeans(n_clusters=4, random_state=42, n_init=10)
    rfm_df["cluster"] = kmeans.fit_predict(scaled_features)

    print("\n[ML] KMeans clustering completed successfully.")
    print(rfm_df.head())

    print("\n[ML] Number of customers per cluster:")
    print(rfm_df["cluster"].value_counts())

    print("\n[ML] Cluster profile summary:")
    cluster_summary = rfm_df.groupby("cluster")[["recency", "frequency", "monetary"]].mean().round(2)
    print(cluster_summary)

    segment_map = {
        0: "Dormant",
        1: "Low Value",
        2: "VIP Inactive",
        3: "Mid Value"
    }

    rfm_df["segment_label"] = rfm_df["cluster"].map(segment_map)

    final_df = rfm_df[["id_customer", "recency", "frequency", "monetary", "cluster", "segment_label"]]

    save_segments_to_db(final_df)

    print("\n[DB] customer_segments table created and filled successfully.")
    print(final_df.head())


if __name__ == "__main__":
    main()