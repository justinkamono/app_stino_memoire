import psycopg2
conn = psycopg2.connect('dbname=stock_db user=postgres password=justin host=127.0.0.1')
cur = conn.cursor()

# Articles avec stock = 0, classés comme "Ruptures"
cur.execute("SELECT ai_predicted_demand, avg_monthly_consumption, COUNT(*) FROM stocks WHERE warehouse='CONCENTRATOR' AND stock_on_hand <= 0 GROUP BY ai_predicted_demand, avg_monthly_consumption ORDER BY ai_predicted_demand ASC LIMIT 20")
print('Samples of 0-stock items:')
for row in cur.fetchall():
    print(row)

# Let's count how many had 0 avg_monthly_consumption but AI predicted > 0
cur.execute("SELECT COUNT(*) FROM stocks WHERE warehouse='CONCENTRATOR' AND stock_on_hand <= 0 AND avg_monthly_consumption = 0 AND ai_predicted_demand > 0")
print('0 historical demand but AI > 0:', cur.fetchone()[0])
