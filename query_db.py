import psycopg2
conn = psycopg2.connect('dbname=stock_db user=postgres password=justin host=127.0.0.1')
cur = conn.cursor()
cur.execute("SELECT COUNT(*) FROM stocks WHERE warehouse='CONCENTRATOR' AND stock_on_hand <= 0 AND (ai_predicted_demand > 0 OR calculated_reorder_point > 0)")
print('Ruptures count:', cur.fetchone()[0])
cur.execute("SELECT ai_predicted_demand, calculated_reorder_point, COUNT(*) FROM stocks WHERE warehouse='CONCENTRATOR' AND stock_on_hand <= 0 GROUP BY ai_predicted_demand, calculated_reorder_point LIMIT 20")
print('Sample distributions:')
for row in cur.fetchall():
    print(row)
