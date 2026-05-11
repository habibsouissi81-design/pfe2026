"""
Automated Campaign Recommendations Module

This module uses machine learning to provide automated recommendations for campaign optimizations:
1. Best timing for campaigns (day and hour) based on historical revenue data.
2. Top products to promote with predicted performance.

Features:
- Statistical analysis as baseline.
- ML predictions using Linear Regression for timing and product trends.
- Saves recommendations to database for dashboard integration.
"""

import warnings
warnings.filterwarnings('ignore')

import pymysql
import pandas as pd
from sklearn.linear_model import LinearRegression
from sklearn.model_selection import train_test_split, cross_val_score
from sklearn.metrics import mean_squared_error, r2_score
import numpy as np
from datetime import datetime
import sys

# Fix encoding for Windows console
if sys.platform == 'win32':
    sys.stdout.reconfigure(encoding='utf-8')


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


def read_query(query: str) -> pd.DataFrame:
    conn = get_connection()
    df = pd.read_sql(query, conn)
    conn.close()
    return df


def save_recommendations_to_db(best_day, best_hour, best_day_hour, day_revenue, hour_revenue, combo_revenue,
                               ml_predicted_best_day, ml_predicted_best_hour, ml_predicted_revenue,
                               top_products, product_recommendations):
    conn = get_connection()
    cursor = conn.cursor()

    cursor.execute("DROP TABLE IF EXISTS campaign_recommendations")
    cursor.execute("""
        CREATE TABLE campaign_recommendations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            best_day VARCHAR(20),
            best_hour INT,
            best_day_hour VARCHAR(50),
            day_revenue DECIMAL(20,6),
            hour_revenue DECIMAL(20,6),
            combo_revenue DECIMAL(20,6),
            ml_predicted_best_day VARCHAR(20),
            ml_predicted_best_hour INT,
            ml_predicted_revenue DECIMAL(20,6),
            top_products TEXT,
            product_recommendations TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    """)

    insert_sql = """
        INSERT INTO campaign_recommendations
        (best_day, best_hour, best_day_hour, day_revenue, hour_revenue, combo_revenue,
         ml_predicted_best_day, ml_predicted_best_hour, ml_predicted_revenue,
         top_products, product_recommendations)
        VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)
    """

    cursor.execute(insert_sql, (
        best_day,
        int(best_hour),
        best_day_hour,
        float(day_revenue),
        float(hour_revenue),
        float(combo_revenue),
        ml_predicted_best_day,
        int(ml_predicted_best_hour),
        float(ml_predicted_revenue),
        top_products,
        product_recommendations
    ))

    conn.commit()
    conn.close()


def predict_best_campaign_time(orders_df):
    """
    Use ML to predict the best day and hour for campaigns based on historical revenue.
    Enhanced with seasonal features and cross-validation.
    """
    if len(orders_df) < 50:  # Need minimum data for ML
        print("[ML] Insufficient data for ML prediction, using statistical approach")
        return None, None, None

    # Prepare features: day of week, hour, month for seasonality
    orders_df['day_of_week'] = orders_df['date_add'].dt.dayofweek  # 0=Monday
    orders_df['hour'] = orders_df['date_add'].dt.hour
    orders_df['month'] = orders_df['date_add'].dt.month  # Add month for seasonality

    # Create dummy variables
    day_dummies = pd.get_dummies(orders_df['day_of_week'], prefix='day')
    hour_dummies = pd.get_dummies(orders_df['hour'], prefix='hour')
    month_dummies = pd.get_dummies(orders_df['month'], prefix='month')

    # Combine features
    X = pd.concat([day_dummies, hour_dummies, month_dummies], axis=1)
    y = orders_df['total_paid']

    # Split data
    X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)

    # Train model
    model = LinearRegression()
    model.fit(X_train, y_train)

    # Cross-validation for robustness
    cv_scores = cross_val_score(model, X_train, y_train, cv=5, scoring='r2')
    print(f"[ML] Cross-validation R² scores: {cv_scores.mean():.3f} (+/- {cv_scores.std() * 2:.3f})")

    # Predict for all possible combinations
    days = list(range(7))  # 0-6
    hours = list(range(24))  # 0-23
    months = list(range(1, 13))  # 1-12, use current month or average

    predictions = []
    current_month = datetime.now().month  # Use current month for prediction
    for day in days:
        for hour in hours:
            day_features = [1 if d == day else 0 for d in days]
            hour_features = [1 if h == hour else 0 for h in hours]
            month_features = [1 if m == current_month else 0 for m in months]
            features = day_features + hour_features + month_features
            pred_revenue = model.predict([features])[0]
            predictions.append((day, hour, pred_revenue))

    # Find best prediction
    best_pred = max(predictions, key=lambda x: x[2])
    day_names = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday']
    ml_best_day = day_names[best_pred[0]]
    ml_best_hour = best_pred[1]
    ml_predicted_revenue = best_pred[2]

    # Evaluate on test set
    y_pred = model.predict(X_test)
    mse = mean_squared_error(y_test, y_pred)
    r2 = r2_score(y_test, y_pred)
    print(f"[ML] Test set MSE: {mse:.2f}, R²: {r2:.3f}")
    return ml_best_day, ml_best_hour, ml_predicted_revenue


def analyze_top_products():
    """
    Analyze top-selling products with ML-based scoring for recommendations.
    Creates a combined score based on:
    - Revenue trend (ML prediction)
    - Total revenue
    - Quantity sold
    - Number of orders
    - Recency (days since last sale)
    """
    try:
        # Check if order_items table exists
        conn = get_connection()
        cursor = conn.cursor()
        cursor.execute("SHOW TABLES LIKE 'order_items'")
        if not cursor.fetchone():
            print("[PRODUCTS] order_items table not found, skipping product analysis")
            conn.close()
            return "Table order_items non trouvée", "Analyser les produits après création de la table"

        conn.close()

        # Query with time-based data for ML prediction
        query = """
            SELECT
                oi.product_name,
                oi.product_reference,
                o.date_add,
                oi.product_quantity,
                oi.total_price_tax_incl,
                oi.id_order
            FROM order_items oi
            JOIN orders o ON oi.id_order = o.id_order
            WHERE o.date_add IS NOT NULL
            ORDER BY o.date_add
        """
        sales_df = read_query(query)

        if sales_df.empty:
            return "Aucun produit trouvé", "Pas de recommandations disponibles"

        # Prepare data
        sales_df['date_add'] = pd.to_datetime(sales_df['date_add'])
        sales_df['date'] = sales_df['date_add'].dt.date
        
        # Group by product and date for time series analysis
        product_time_series = sales_df.groupby(['product_reference', 'product_name', 'date']).agg({
            'product_quantity': 'sum',
            'total_price_tax_incl': 'sum',
            'id_order': 'nunique'
        }).reset_index()
        product_time_series.rename(columns={'id_order': 'order_count'}, inplace=True)
        
        # Aggregate by product for overall stats
        product_stats = sales_df.groupby(['product_reference', 'product_name']).agg({
            'product_quantity': 'sum',
            'total_price_tax_incl': 'sum',
            'id_order': 'nunique',
            'date_add': ['min', 'max']
        }).reset_index()
        product_stats.columns = ['product_reference', 'product_name', 'total_qty', 'total_revenue', 
                                  'order_count', 'first_sale', 'last_sale']
        
        # Calculate recency (days since last sale)
        today = datetime.now()
        product_stats['days_since_last_sale'] = (today - product_stats['last_sale']).dt.days

        # Calculate ML trends and combined scores
        products_with_scores = []
        
        for _, product_row in product_stats.iterrows():
            ref = product_row['product_reference']
            name = product_row['product_name']
            
            # Get time series for this product
            prod_ts = product_time_series[product_time_series['product_reference'] == ref].copy()
            prod_ts = prod_ts.sort_values('date')
            
            # ML trend analysis
            if len(prod_ts) >= 3:
                prod_ts['date'] = pd.to_datetime(prod_ts['date'])
                prod_ts['days_since_start'] = (prod_ts['date'] - prod_ts['date'].min()).dt.days
                
                X = prod_ts[['days_since_start']].values
                y = prod_ts['total_price_tax_incl'].values
                
                if len(X) > 1 and len(set(X.flatten())) > 1:
                    try:
                        model = LinearRegression()
                        model.fit(X, y)
                        trend_coefficient = model.coef_[0]
                        # Predict next 30 days
                        next_day = X.max() + 30
                        predicted_revenue = model.predict([[next_day]])[0]
                    except:
                        trend_coefficient = 0
                        predicted_revenue = product_row['total_revenue']
                else:
                    trend_coefficient = 0
                    predicted_revenue = product_row['total_revenue']
            else:
                trend_coefficient = 0
                predicted_revenue = product_row['total_revenue']
            
            # Determine trend label
            if trend_coefficient > 100:
                trend_label = "croissant"
            elif trend_coefficient < -100:
                trend_label = "décroissant"
            else:
                trend_label = "stable"
            
            # Calculate combined recommendation score (0-100)
            # Components: revenue (30%), quantity (20%), order count (20%), trend (20%), recency (10%)
            max_revenue = product_stats['total_revenue'].max() or 1
            max_qty = product_stats['total_qty'].max() or 1
            max_orders = product_stats['order_count'].max() or 1
            
            revenue_score = (product_row['total_revenue'] / max_revenue) * 30 if max_revenue > 0 else 0
            qty_score = (product_row['total_qty'] / max_qty) * 20 if max_qty > 0 else 0
            order_score = (product_row['order_count'] / max_orders) * 20 if max_orders > 0 else 0
            
            # Trend score (higher for positive trends, lower for negative)
            if trend_coefficient > 0:
                trend_score = min(20, (trend_coefficient / 200) * 20)
            elif trend_coefficient < 0:
                trend_score = max(0, 20 + (trend_coefficient / 200) * 20)
            else:
                trend_score = 10
            
            # Recency score (prefer recent products, but don't penalize old ones too harshly)
            recency_score = max(0, 10 - (product_row['days_since_last_sale'] / 365) * 10)
            
            combined_score = revenue_score + qty_score + order_score + trend_score + recency_score
            
            products_with_scores.append({
                'name': name,
                'reference': ref,
                'total_revenue': product_row['total_revenue'],
                'total_qty': product_row['total_qty'],
                'order_count': product_row['order_count'],
                'predicted_revenue_30d': predicted_revenue,
                'trend_coefficient': trend_coefficient,
                'trend_label': trend_label,
                'days_since_last_sale': product_row['days_since_last_sale'],
                'combined_score': combined_score,
                'revenue_score': revenue_score,
                'qty_score': qty_score,
                'order_score': order_score,
                'trend_score': trend_score,
                'recency_score': recency_score
            })
        
        # Sort by combined score and get top 5
        products_with_scores = sorted(products_with_scores, key=lambda x: x['combined_score'], reverse=True)
        top_5 = products_with_scores[:5]
        
        # Generate product list and recommendations
        top_products_list = []
        recommendations_list = []
        
        for idx, product in enumerate(top_5, 1):
            # Product info line
            product_line = (f"{idx}. {product['name']} ({product['reference']}) "
                          f"| Revenu: {product['total_revenue']:.2f}€ "
                          f"| Qty: {int(product['total_qty'])} "
                          f"| Commandes: {int(product['order_count'])} "
                          f"| Tendance: {product['trend_label']}")
            top_products_list.append(product_line)
            
            # Generate recommendation with reason
            reason = generate_recommendation_reason(product)
            recommendations_list.append(f"✓ {product['name']}: {reason}")
        
        if not top_products_list:
            return "Analyse limitée", "Données insuffisantes pour recommandations"
        
        return "\n".join(top_products_list), "\n".join(recommendations_list)

    except Exception as e:
        print(f"[PRODUCTS] Error analyzing products: {type(e).__name__}: {str(e)}")
        import traceback
        traceback.print_exc()
        return "Erreur d'analyse produits", f"Détail: {str(e)}"


def generate_recommendation_reason(product):
    """
    Generate an actionable recommendation reason based on product metrics.
    """
    score = product['combined_score']
    trend = product['trend_label']
    revenue = product['total_revenue']
    predicted = product['predicted_revenue_30d']
    
    # Decision matrix based on score and trend
    if score >= 60 and trend == "croissant":
        return f"PRIORITAIRE - Tendance positive confirmée, revenu prédit +{predicted:.2f}€ dans 30j"
    elif score >= 50 and trend == "croissant":
        return f"À PROMOUVOIR - Bonne performance avec tendance positive"
    elif score >= 60 and trend == "stable":
        return f"BON POTENTIEL - Produit stable avec fort chiffre d'affaires ({revenue:.2f}€)"
    elif score >= 50 and trend == "stable":
        return f"À METTRE EN AVANT - Produit fiable avec bonne traction client"
    elif score >= 50 and trend == "décroissant":
        return f"PROMOTION DE RELANCE - Produit avec antécédents forts (revenu: {revenue:.2f}€), renouveler attention"
    elif score >= 40 and trend == "décroissant":
        return f"ACTION SPÉCIALE - Offre spéciale recommandée pour relancer les ventes"
    elif trend == "stable":
        return f"À SURVEILLER - Produit stable, bon pour cross-selling"
    else:
        return f"À SURVEILLER - Produit avec potentiel de revitalisation via offres ciblées"


def main():
    """
    Main function: Generate automated recommendations using ML.
    """
    print("[RECO] Starting automated campaign recommendations with ML...")
    print("Objectif: Optimiser le timing des campagnes et identifier les produits à promouvoir.")

    query = """
        SELECT
            id_order,
            date_add,
            total_paid
        FROM orders
        WHERE date_add IS NOT NULL
    """

    orders_df = read_query(query)

    if orders_df.empty:
        print("[RECO] No orders found.")
        return

    orders_df["date_add"] = pd.to_datetime(orders_df["date_add"])
    orders_df["day_name"] = orders_df["date_add"].dt.day_name()
    orders_df["hour"] = orders_df["date_add"].dt.hour

    day_order = [
        "Monday", "Tuesday", "Wednesday",
        "Thursday", "Friday", "Saturday", "Sunday"
    ]

    day_stats = (
        orders_df.groupby("day_name", as_index=False)
        .agg(
            orders_count=("id_order", "count"),
            revenue=("total_paid", "sum")
        )
    )
    day_stats["day_name"] = pd.Categorical(day_stats["day_name"], categories=day_order, ordered=True)
    day_stats = day_stats.sort_values("day_name")

    hour_stats = (
        orders_df.groupby("hour", as_index=False)
        .agg(
            orders_count=("id_order", "count"),
            revenue=("total_paid", "sum")
        )
    )

    combo_stats = (
        orders_df.groupby(["day_name", "hour"], as_index=False)
        .agg(
            orders_count=("id_order", "count"),
            revenue=("total_paid", "sum")
        )
    )

    best_day_row = day_stats.sort_values(["revenue", "orders_count"], ascending=[False, False]).iloc[0]
    best_hour_row = hour_stats.sort_values(["revenue", "orders_count"], ascending=[False, False]).iloc[0]
    best_combo_row = combo_stats.sort_values(["revenue", "orders_count"], ascending=[False, False]).iloc[0]

    best_day = str(best_day_row["day_name"])
    best_hour = int(best_hour_row["hour"])
    best_day_hour = f"{best_combo_row['day_name']} {int(best_combo_row['hour']):02d}:00"

    print(f"\n[RECO] Analyse statistique - Meilleur jour: {best_day} (revenu: {best_day_row['revenue']:.2f})")
    print(f"[RECO] Analyse statistique - Meilleure heure: {best_hour:02d}:00 (revenu: {best_hour_row['revenue']:.2f})")
    print(f"[RECO] Analyse statistique - Meilleur combo: {best_day_hour} (revenu: {best_combo_row['revenue']:.2f})")

    # ML Prediction for campaign timing
    print("\n[ML] Calcul des prédictions ML pour le timing des campagnes...")
    ml_best_day, ml_best_hour, ml_predicted_revenue = predict_best_campaign_time(orders_df)
    if ml_best_day:
        print(f"[ML] Prédiction ML - Meilleur jour: {ml_best_day}")
        print(f"[ML] Prédiction ML - Meilleure heure: {ml_best_hour:02d}:00")
        print(f"[ML] Prédiction ML - Revenu estimé: {ml_predicted_revenue:.2f}")
    else:
        ml_best_day = best_day
        ml_best_hour = best_hour
        ml_predicted_revenue = best_combo_row["revenue"]

    # Product Analysis with ML
    print("\n[PRODUCTS] Analyse des produits avec prédictions ML...")
    top_products, product_recommendations = analyze_top_products()
    print(f"\n[PRODUCTS] Top 5 produits à mettre en avant :\n{top_products}")
    print(f"\n[PRODUCTS] Recommandations :\n{product_recommendations}")

    # Save to DB
    save_recommendations_to_db(
        best_day=best_day,
        best_hour=best_hour,
        best_day_hour=best_day_hour,
        day_revenue=best_day_row["revenue"],
        hour_revenue=best_hour_row["revenue"],
        combo_revenue=best_combo_row["revenue"],
        ml_predicted_best_day=ml_best_day,
        ml_predicted_best_hour=ml_best_hour,
        ml_predicted_revenue=ml_predicted_revenue,
        top_products=top_products,
        product_recommendations=product_recommendations
    )

    print("\n[RECO] Recommandations automatisées terminées avec succès.")
    print("\n" + "="*80)
    print("RÉSUMÉ DES RECOMMANDATIONS POUR CAMPAGNE")
    print("="*80)
    print(f"Meilleur moment pour lancer une campagne: {ml_best_day} à {ml_best_hour:02d}:00 (ML)")
    print(f"Revenu estimé pour ce timing: {ml_predicted_revenue:.2f}€")
    print("="*80)


if __name__ == "__main__":
    main()