import urllib.request
import json

# Test the API endpoint
url = "http://localhost/backend/get_campaign_recommendations.php"

try:
    response = urllib.request.urlopen(url)
    data = response.read().decode('utf-8')
    
    print("="*100)
    print("RÉPONSE BRUTE DE L'API")
    print("="*100)
    print(data)
    print("\n" + "="*100)
    print("RÉPONSE PARSÉE EN JSON")
    print("="*100)
    
    json_data = json.loads(data)
    
    print(json.dumps(json_data, indent=2, ensure_ascii=False))
    
except Exception as e:
    print(f"Erreur: {e}")
