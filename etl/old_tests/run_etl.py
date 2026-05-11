from extract_prestashop import df
from transform_data import transform_products

print("1) Raw data:")
print(df)

clean_df = transform_products(df)

print("\n2) Cleaned data:")
print(clean_df)