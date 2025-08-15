from flask import Flask, request, jsonify
from datetime import datetime
import psycopg2

app = Flask(__name__)

@app.route('/rfid-scan', methods=['POST'])
def scan_barcode():
    data = request.get_json()  # Use get_json() to handle JSON requests
    if not data:
        return jsonify({"error": "Invalid JSON data"}), 400

    try:
        conn = psycopg2.connect(dbname="warehouse", user="postgres", password="pass", host="localhost")
        cur = conn.cursor()
        cur.execute("""
            INSERT INTO inventory (sku, product_name, quantity, last_scanned, status)
            VALUES (%s, %s, %s, %s, %s)
        """, (data['sku'], data['product_name'], data['quantity'], datetime.now(), data['status']))
        conn.commit()
        cur.close()
        conn.close()
        return jsonify({"message": "Scanned successfully"})
    except Exception as e:
        print(f"Database error: {e}")
        return jsonify({"error": str(e)}), 500

if __name__ == '__main__':
    app.run(debug=True, port=5001)
