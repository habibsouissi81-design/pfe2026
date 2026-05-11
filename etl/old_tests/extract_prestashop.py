import pandas as pd

data = {
    "site_id": [1, 1, 2],
    "product_name": ["Nike", "Adidas", "Puma"],
    "price": [150, 120, 100],
    "stock": [10, 8, 12]
}

df = pd.DataFrame(data)

print(df)