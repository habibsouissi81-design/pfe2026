import pandas as pd

def transform_products(df):
    df = df.copy()

    df["product_name"] = df["product_name"].str.strip()
    df["price"] = pd.to_numeric(df["price"], errors="coerce")
    df["stock"] = pd.to_numeric(df["stock"], errors="coerce")
    df["site_id"] = pd.to_numeric(df["site_id"], errors="coerce")

    df = df.dropna(subset=["product_name", "price", "stock", "site_id"])
    df = df.drop_duplicates()

    return df