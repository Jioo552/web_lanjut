# 🛠️ Command Reference - Shipping System

## Database Commands

### View Shipping Rates
```bash
# Via MySQL
mysql> SELECT * FROM shipping_rates;

# Via PHP Artisan
php artisan tinker
>>> \App\Models\ShippingRate::all();
>>> \App\Models\ShippingRate::where('type', 'in_city')->get();
```

### Add New Shipping Rate
```bash
# Via MySQL
INSERT INTO shipping_rates (type, distance_km, base_price, description) 
VALUES ('in_city', 35, 135000, 'Pengiriman dalam kota 35km');

# Via PHP Artisan
php artisan tinker
>>> \App\Models\ShippingRate::create(['type' => 'in_city', 'distance_km' => 35, 'base_price' => 135000]);
```

### Update Shipping Rate
```bash
# Via MySQL
UPDATE shipping_rates SET base_price = 45000 WHERE type = 'in_city' AND distance_km = 10;

# Via PHP Artisan
php artisan tinker
>>> $rate = \App\Models\ShippingRate::where('type', 'in_city')->where('distance_km', 10)->first();
>>> $rate->update(['base_price' => 45000]);
```

### Delete Shipping Rate
```bash
# Via MySQL
DELETE FROM shipping_rates WHERE type = 'out_city' AND distance_km = 100;

# Via PHP Artisan
php artisan tinker
>>> \App\Models\ShippingRate::where('type', 'out_city')->where('distance_km', 100)->delete();
```

---

## Order Inspection

### View Recent Orders dengan Shipping Info
```bash
php artisan tinker

# Get all orders dengan shipping
>>> \App\Models\Order::select('id', 'total', 'shipping_method', 'distance_km', 'shipping_cost', 'created_at')->latest()->limit(10)->get();

# Get specific order details
>>> $order = \App\Models\Order::find(1);
>>> $order->shipping_method;
>>> $order->distance_km;
>>> $order->shipping_cost;
```

### Filter Orders by Shipping Method
```bash
php artisan tinker

# Pickup orders
>>> \App\Models\Order::where('shipping_method', 'pickup')->count();

# In-city delivery
>>> \App\Models\Order::where('shipping_method', 'in_city')->count();

# Out-city delivery
>>> \App\Models\Order::where('shipping_method', 'out_city')->count();
```

---

## Testing Commands

### Test Shipping Calculation
```bash
php artisan tinker

# In-city 10km, medium
>>> $price = \App\Models\ShippingRate::getPrice('in_city', 10); // 40000
>>> $multiplier = 1.2; // medium
>>> $final = ceil($price * $multiplier); // 48000

# Out-city 25km, large
>>> $price = \App\Models\ShippingRate::getPrice('out_city', 25); // 150000
>>> $multiplier = 1.5; // large
>>> $final = ceil($price * $multiplier); // 225000
```

---

## Migration & Seeding

### Run All Migrations
```bash
php artisan migrate
```

### Rollback Migrations
```bash
php artisan migrate:rollback
```

### Reset Database (Caution!)
```bash
php artisan migrate:reset
```

### Refresh Database (Reset + Migrate)
```bash
php artisan migrate:refresh
```

### Seed Shipping Rates
```bash
php artisan db:seed ShippingRateSeeder
```

### Seed All
```bash
php artisan db:seed
```

---

## Cache & Config

### Clear Application Cache
```bash
php artisan cache:clear
```

### Clear Config Cache
```bash
php artisan config:cache
```

### Clear View Cache
```bash
php artisan view:clear
```

### Clear All
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
```

---

## Debugging

### Enable Query Logging
```php
// In tinker or code
\DB::listen(function($query) {
    echo $query->sql . "\n";
});
```

### Check Database Connection
```bash
php artisan tinker
>>> \DB::connection()->getPdo();
// Should show PDO object if connected
```

### Verify Migrations
```bash
# Check migration status
php artisan migrate:status
```

---

## Common SQL Queries

### Reset All Shipping Rates
```sql
TRUNCATE TABLE shipping_rates;
```

### Re-seed Shipping Rates
```bash
# In terminal
php artisan migrate:refresh --seed
```

### Get Order Summary Statistics
```sql
SELECT 
  shipping_method,
  COUNT(*) as total,
  AVG(shipping_cost) as avg_cost,
  SUM(shipping_cost) as total_revenue
FROM orders
GROUP BY shipping_method;
```

### Find Orders with Highest Shipping Cost
```sql
SELECT * FROM orders 
WHERE shipping_method != 'pickup'
ORDER BY shipping_cost DESC 
LIMIT 10;
```

---

## File Locations

### Configuration Files
```
config/
├─ app.php
├─ database.php
└─ ...
```

### Migration Files
```
database/migrations/
├─ 2026_01_07_000000_create_shipping_rates_table.php
└─ 2026_01_07_000001_update_orders_table_for_shipping.php
```

### Model Files
```
app/Models/
├─ ShippingRate.php
├─ Order.php
└─ ...
```

### View Files
```
resources/views/
└─ checkout/
  └─ index.blade.php
```

### Controller Files
```
app/Http/Controllers/
└─ CheckoutController.php
```

---

## Useful Git Commands

### Check Changes
```bash
git status
git diff resources/views/checkout/index.blade.php
```

### Stage Files
```bash
git add database/migrations/2026*
git add app/Models/ShippingRate.php
git add app/Http/Controllers/CheckoutController.php
```

### Commit Changes
```bash
git commit -m "feat: Add dynamic shipping system with distance-based pricing"
```

### Push Changes
```bash
git push origin main
```

---

## Environment Variables (if needed)

Add ke `.env` jika ingin externalize config:
```env
# Shipping Configuration
SHIPPING_MULTIPLIER_SMALL=1.0
SHIPPING_MULTIPLIER_MEDIUM=1.2
SHIPPING_MULTIPLIER_LARGE=1.5

# Feature Flags
ENABLE_SHIPPING_CALCULATION=true
```

---

## Troubleshooting Commands

### Check PHP Version
```bash
php -v
```

### Check Laravel Version
```bash
php artisan --version
```

### Check Composer Dependencies
```bash
composer check-platform-reqs
```

### Run Tests (if exist)
```bash
php artisan test
php artisan test tests/Feature/CheckoutTest.php
```

### Check Artisan Commands
```bash
php artisan list
php artisan list make
```

---

## Monitoring

### Check Database Size
```sql
SELECT 
  table_name,
  ROUND(((data_length + index_length) / 1024 / 1024), 2) AS 'Size in MB'
FROM information_schema.TABLES
WHERE table_schema = 'aplikasi_web_toko';
```

### Check Slow Queries (MySQL)
```sql
SET GLOBAL slow_query_log = 'ON';
SET GLOBAL long_query_time = 2;
SELECT * FROM mysql.slow_log;
```

---

## Performance Optimization

### Index Shipping Rates (if many records)
```sql
ALTER TABLE shipping_rates 
ADD INDEX idx_type_distance (type, distance_km);
```

### Index Orders (if many records)
```sql
ALTER TABLE orders 
ADD INDEX idx_shipping_method (shipping_method),
ADD INDEX idx_distance_km (distance_km);
```

---

**Last Updated: 2026-01-07**
**Version: 1.0.0**
