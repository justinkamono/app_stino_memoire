import csv

file_path = "C:/Users/Stino/Downloads/data/CONCENTRATOR WAREHOUSE CONSUMPTION DASHBOARD.csv"

def clean_number(val):
    if not val:
        return 0.0
    val = val.replace(" ", "").replace(",", ".")
    try:
        return float(val)
    except:
        return 0.0

total = 0
soh_zero = 0
soh_zero_avg_zero = 0
soh_zero_avg_pos = 0
rupture_classique = 0

with open(file_path, "r", encoding="utf-8", errors="ignore") as f:
    reader = csv.DictReader(f, delimiter=";")
    for row in reader:
        total += 1
        soh = clean_number(row.get("SoH Item Balance", "0"))
        avg_cons = clean_number(row.get("Avg Cons Units / Month", "0"))
        min_qty = clean_number(row.get("Min  Qty", "0"))
        
        if soh <= 0:
            soh_zero += 1
            if avg_cons <= 0:
                soh_zero_avg_zero += 1
            else:
                soh_zero_avg_pos += 1
        
        # Rupture classique : stock <= min_qty
        if min_qty > 0 and soh <= min_qty:
            rupture_classique += 1

print(f"Total articles: {total}")
print(f"Articles avec Stock <= 0: {soh_zero}")
print(f"Articles avec Stock <= 0 ET Consommation Moyenne <= 0 (Inactifs évidents): {soh_zero_avg_zero}")
print(f"Articles avec Stock <= 0 ET Consommation Moyenne > 0: {soh_zero_avg_pos}")
print(f"Articles en Rupture Classique (Stock <= Min Qty): {rupture_classique}")
