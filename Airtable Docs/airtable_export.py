import requests
import json

token = "pat2DTUZV2UTCbb8F.4d98c4bca0b792369b90caf91b1ca94bc38c5e8af0e5d95e154e3b58206c7095"

bases = {
    "Bright_Vessel_Helm": "appvZbvaTBXiTscty",
    "Trackabi": "appSb1G1Tn5jGlmtz",
    "Bright_Vessel_CRM": "appCiHOFy3uUwoHkl",
    "Bright_Vessel_PM": "appdFb2kcgiuwzxbQ",
    "Freedcamp": "app52eO7UxxoX5lTC"
}

headers = {"Authorization": f"Bearer {token}"}

for name, base_id in bases.items():
    print(f"Fetching {name}...")
    url = f"https://api.airtable.com/v0/meta/bases/{base_id}/tables"
    response = requests.get(url, headers=headers)
    
    if response.status_code == 200:
        data = response.json()
        filename = f"{name}_schema.json"
        with open(filename, "w") as f:
            json.dump(data, f, indent=2)
        print(f"  ✓ {len(data.get('tables', []))} tables → {filename}")
    else:
        print(f"  ✗ Error {response.status_code}: {response.text}")

print("\nDone! Check your folder for the JSON files.")