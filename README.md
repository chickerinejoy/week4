# 📦 Week 4: Smart Warehouse & Inventory Management

This project demonstrates a **smart warehouse and inventory management system** that tracks inventory movements using simulated barcode scanning.  
It integrates multiple technologies to show how warehouses can handle **real-time data**, **visualizations**, and **business intelligence dashboards**.

---

## 🚀 What the Project Does
- Tracks **loading and unloading activities** (`IN` and `OUT`) of items in a warehouse.  
- Collects data through a **Flask microservice** that simulates barcode scanning.  
- Stores inventory movements in a **PostgreSQL database**.  
- Uses a **Laravel API** to integrate data between services.  
- Displays visualizations with **Next.js + Chart.js** (e.g., Quantity Over Time).  
- Generates advanced analytics dashboards with **Metabase**.  

---

## 🛠️ Tech Stack
- **Backend**: Laravel (API), Flask (scanning microservice)  
- **Database**: PostgreSQL  
- **Frontend**: Next.js + Chart.js  
- **Business Intelligence**: Metabase  
- **Environment**: Node.js, Python, PostgreSQL, Docker  

---

## 🖥️ How to Run Locally

### 1️⃣ Clone the Repository
```bash
git clone https://github.com/your-username/smart-warehouse.git
cd smart-warehouse
```

### 2️⃣ Set Up the Backend
Laravel API
```bash
cd backend-laravel
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate
php artisan serve
```
Flask Microservice
```bash
cd microservice-flask
pip install -r requirements.txt
python app.py
```
### 3️⃣ Set Up the Frontend
```bash
cd frontend-next
npm install
npm run dev
```
### 4️⃣ Set Up Database
- Make sure PostgreSQL is running.
- Create a database and run the migration or use the provided SQL script:
```sql
CREATE TABLE inventory (
    id SERIAL PRIMARY KEY,
    sku VARCHAR(20),
    product_name TEXT,
    quantity INT,
    last_scanned TIMESTAMP,
    status VARCHAR(10) -- IN or OUT
);
```
### 5️⃣ Run Metabase (Optional for Analytics)
```bash
docker run -d -p 3000:3000 --name metabase metabase/metabase
```
- Open Metabase at http://localhost:3000
- Connect it to your PostgreSQL database.
