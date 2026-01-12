# 📋 Dokumentasi Implementasi Sistem Pengiriman Dinamis

## 🎯 Ringkasan Eksekusi

Sistem pengiriman checkout telah **SEPENUHNYA DIIMPLEMENTASIKAN** dengan fitur:

✅ **3 Metode Pengiriman**
- Ambil Sendiri (Gratis)
- Dikirim Dalam Kota (Harga dinamis)
- Dikirim Luar Kota (Harga dinamis)

✅ **Input Jarak & Ukuran Barang**
- Input jarak dalam km dengan step 0.5
- 3 kategori ukuran (Kecil, Sedang, Besar)
- Multiplier harga untuk setiap ukuran

✅ **Form Adaptif**
- Alamat tidak required untuk "Ambil Sendiri"
- Alamat required untuk pengiriman

✅ **Validasi Real-Time**
- Harga otomatis terupdate
- Display dinamis
- Form validation lengkap

---

## 📦 Files Checklist

### ✅ Created (Baru)
```
✓ database/migrations/2026_01_07_000000_create_shipping_rates_table.php
✓ database/migrations/2026_01_07_000001_update_orders_table_for_shipping.php
✓ app/Models/ShippingRate.php
✓ database/seeders/ShippingRateSeeder.php
✓ CHANGELOG_SHIPPING_SYSTEM.md (Documentation)
✓ VISUAL_GUIDE_SHIPPING.md (Visual Reference)
```

### ✅ Modified (Diubah)
```
✓ resources/views/checkout/index.blade.php (Complete redesign)
✓ app/Models/Order.php (Added new fillable & casts)
✓ app/Http/Controllers/CheckoutController.php (Updated process method & added helper)
```

---

## 🔧 Database Changes

### Migration 1: Create shipping_rates Table
```sql
CREATE TABLE shipping_rates (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    type ENUM('in_city', 'out_city'),
    distance_km INT,
    base_price DECIMAL(12,2),
    description TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    UNIQUE KEY (type, distance_km)
);
```

### Migration 2: Update orders Table
```sql
ALTER TABLE orders ADD shipping_method VARCHAR(255) DEFAULT 'pickup';
ALTER TABLE orders ADD distance_km DECIMAL(8,2);
ALTER TABLE orders ADD recipient_name VARCHAR(255);
ALTER TABLE orders ADD phone VARCHAR(20);
ALTER TABLE orders ADD city VARCHAR(255);
ALTER TABLE orders ADD postal_code VARCHAR(10);
ALTER TABLE orders ADD shipping_cost DECIMAL(12,2) DEFAULT 0;
```

### Initial Seeded Data
**11 rows** seeded ke table `shipping_rates`:
- 6 rows untuk in_city (jarak: 5, 10, 15, 20, 25, 30 km)
- 5 rows untuk out_city (jarak: 10, 20, 30, 50, 100 km)

---

## 🎨 UI/UX Components

### Shipping Method Selection
```html
<!-- 3 Radio Button Options dengan display harga real-time -->
- Ambil Sendiri (Gratis - Always FREE)
- Dikirim Dalam Kota (Price: -)
- Dikirim Luar Kota (Price: -)

<!-- Prices update ketika user input jarak -->
```

### Distance Input Section
```html
<!-- Shown only when delivery method selected -->
- Input jarak (number, min 0.5, step 0.5)
- Display: "Jarak: 10km | Pengiriman..."
- Package size selector (radio buttons)
```

### Package Size Selector
```html
<!-- 3 Options dengan multiplier -->
☐ Kecil (1.0x) - Rp[price]
☐ Sedang (1.2x) - Rp[price] (default selected)
☐ Besar (1.5x) - Rp[price]
```

### Delivery Address Section
```html
<!-- Shown only when delivery method selected -->
- Alamat Lengkap (textarea)
- Kota (text input)
- Kode Pos (text input)
```

---

## 💻 Backend Logic

### CheckoutController::process()

**New Validation Rules:**
```php
// Always required
'recipient_name' => 'required|string|max:255'
'phone' => 'required|string|max:20'
'shipping_method' => 'required|in:pickup,in_city,out_city'

// Conditional (only if NOT pickup)
'shipping_address' => 'required|string|max:2000'
'city' => 'required|string|max:255'
'postal_code' => 'required|string|max:10'
'distance_km' => 'required|numeric|min:0.5'
'package_size' => 'required|in:small,medium,large'
```

**Shipping Cost Calculation:**
```php
1. Get base price dari array berdasarkan type & distance
2. Apply multiplier berdasarkan package size
3. Calculate: base_price × multiplier
4. Store di database sebagai shipping_cost
5. Add ke total order
```

**Helper Method: getShippingPrice()**
```php
private function getShippingPrice($type, $distance, $rates)
{
    // Find the closest rate for the distance
    // Return appropriate price
}
```

---

## 🎯 JavaScript Functions

### updateRequiredFields()
```javascript
// Toggle required attribute untuk address fields
if (pickup) {
    remove 'required' from address fields
    hide distanceSection & addressSection
} else {
    add 'required' to address fields
    show distanceSection & addressSection
}
```

### recalculateShippingPrice()
```javascript
// Calculate total shipping cost
1. Get current method & distance & package size
2. Calculate: getShippingPrice(method, distance) × multiplier
3. Update summaryShipping & summaryTotal
```

### updateMethodPrices()
```javascript
// Update price display untuk method options
1. Calculate in_city price
2. Calculate out_city price
3. Update DOM elements
```

### updatePackagePrices()
```javascript
// Update price display untuk package size options
1. Calculate setiap size dengan multiplier
2. Update DOM elements
```

### getShippingPrice(type, distance)
```javascript
// Find closest rate berdasarkan distance
// Handling: jika distance < min, use minimum rate
```

---

## 📊 Price Calculation Example

### Scenario: Dalam Kota, 12 km, Ukuran Sedang

**Step 1: Lookup base rate**
- Type: `in_city`
- Distance: 12 km
- Closest match: 10 km → Rp40.000

**Step 2: Apply multiplier**
- Package size: `medium`
- Multiplier: 1.2
- Calculation: 40.000 × 1.2 = 48.000

**Step 3: Display & Store**
- Display: `Rp48.000`
- Store in database: `48000` (decimal)
- Add to total: `subtotal + 48000`

---

## 🚀 Deployment Steps

### 1. Pull Code
```bash
git pull origin main
# or copy files manually
```

### 2. Run Migrations
```bash
php artisan migrate
# Runs both new migrations automatically
```

### 3. Seed Data (if first time)
```bash
php artisan db:seed ShippingRateSeeder
# Adds 11 shipping rate records
```

### 4. Test
- Open `/checkout` page
- Test 3 methods
- Input various distances
- Change package sizes
- Verify calculations

### 5. Monitor
- Check database for `orders` dengan `shipping_method` & `shipping_cost`
- Verify calculations match front-end

---

## 🐛 Common Issues & Solutions

| Issue | Cause | Solution |
|-------|-------|----------|
| Harga tidak update | JavaScript error | Check console F12, refresh page |
| Alamat field masih required | CSS not working properly | Clear browser cache |
| Migrasi error | Database issue | Check MySQL connection |
| Harga tidak sesuai | Rate tidak di-seed | Run seeder atau add manual via MySQL |

---

## 🔄 Maintenance

### Mengubah Tarif
**Option 1: Via Database**
```sql
UPDATE shipping_rates SET base_price = 50000 
WHERE type = 'in_city' AND distance_km = 10;
```

**Option 2: Via Panel (jika ada)**
```php
// Create admin panel later untuk manage rates
Route::resource('admin/shipping-rates', ShippingRateController::class);
```

### Menambah Distance Baru
```sql
INSERT INTO shipping_rates 
(type, distance_km, base_price, description) 
VALUES ('in_city', 35, 135000, 'Dalam kota 35km');
```

### Mengubah Multiplier
Edit di `resources/views/checkout/index.blade.php`:
```javascript
const packageMultipliers = {
    small: 1.0,    // Change di sini
    medium: 1.2,   // Change di sini
    large: 1.5     // Change di sini
};
```

---

## ✅ Quality Checklist

- ✅ Semua file ter-create dengan benar
- ✅ Database migrations berjalan sukses
- ✅ Seeder data ter-insert
- ✅ Model updated dengan fields baru
- ✅ Controller logic implemented
- ✅ View redesigned dengan UI baru
- ✅ JavaScript functions working
- ✅ Form validation lengkap
- ✅ Real-time price calculation working
- ✅ Conditional required fields working
- ✅ No syntax errors
- ✅ Documentation complete

---

## 📞 Support

### Untuk Questions:
1. Cek VISUAL_GUIDE_SHIPPING.md untuk UI reference
2. Cek CHANGELOG_SHIPPING_SYSTEM.md untuk detail fitur
3. Check JavaScript di view untuk logic
4. Check Controller untuk backend logic

### Untuk Customization:
1. Tarif: Edit ShippingRateSeeder atau database
2. UI: Edit resources/views/checkout/index.blade.php
3. Logic: Edit CheckoutController atau ShippingRate model

---

**Status: ✅ READY FOR PRODUCTION**

Last Updated: 2026-01-07
Version: 1.0.0
