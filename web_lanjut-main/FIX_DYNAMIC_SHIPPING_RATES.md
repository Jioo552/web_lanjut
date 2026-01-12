# ✅ FIX: Dynamic Shipping Rates dari Database

## 🔧 Masalah yang Diperbaiki

**Sebelumnya:** Harga pengiriman di checkout **hardcoded** di JavaScript, jadi perubahan di database tidak ter-reflect.

**Sekarang:** Harga pengiriman di-fetch dari database secara **dinamis**, jadi setiap perubahan di database langsung tampil di checkout.

---

## 📝 Perubahan Yang Dilakukan

### 1. **CheckoutController.php** - Index Method
```php
// BEFORE: Tidak ada $shippingRates
return view('checkout.index', compact('cartItems', 'total'));

// AFTER: Fetch dari database
$shippingRates = ShippingRate::all()->groupBy('type')->map(function($rates) {
    return $rates->pluck('base_price', 'distance_km')->toArray();
})->toArray();

return view('checkout.index', compact('cartItems', 'total', 'shippingRates'));
```

**Result:** Data shipping rates dari database dipass ke view sebagai JSON.

### 2. **CheckoutController.php** - Process Method
```php
// BEFORE: Hardcoded rates di-embed dalam controller
$rates = [
    'in_city' => [...],
    'out_city' => [...]
];

// AFTER: Fetch dari database setiap kali ada order
$rates = [];
$dbRates = ShippingRate::all();
foreach ($dbRates as $rate) {
    if (!isset($rates[$rate->type])) {
        $rates[$rate->type] = [];
    }
    $rates[$rate->type][$rate->distance_km] = (int)$rate->base_price;
}
```

**Result:** Backend juga menggunakan data real-time dari database.

### 3. **checkout/index.blade.php** - JavaScript
```javascript
// BEFORE: Hardcoded rates
const shippingRates = {
    in_city: {
        5: 20000,
        10: 40000,
        ...
    },
    out_city: {
        10: 50000,
        ...
    }
};

// AFTER: Dari database (JSON encode)
const shippingRates = {!! json_encode($shippingRates) !!};
```

**Result:** Frontend menggunakan data real-time dari database, bukan hardcoded.

### 4. **ShippingRateSeeder.php**
```php
// BEFORE: Tidak ada truncate
ShippingRate::create([...]);

// AFTER: Dengan truncate untuk avoid duplicate
public function run(): void
{
    ShippingRate::truncate();
    ShippingRate::create([...]);
}
```

**Result:** Seeder bisa dijalankan berkali-kali tanpa error.

### 5. **DatabaseSeeder.php**
```php
// BEFORE: ShippingRateSeeder tidak di-register
$this->call(\Database\Seeders\ProdukIndonesiaSeeder::class);

// AFTER: ShippingRateSeeder di-register
$this->call(\Database\Seeders\ShippingRateSeeder::class);
```

**Result:** Seeder otomatis jalan saat `php artisan migrate:seed`.

### 6. **CheckoutController.php** - Import
```php
// ADDED: Import ShippingRate model
use App\Models\ShippingRate;
```

**Result:** Controller bisa akses ShippingRate model.

---

## 🎯 Bagaimana Sekarang Bekerja

### Alur Frontend:
```
1. User buka /checkout
   ↓
2. CheckoutController@index jalankan
   ↓
3. Fetch $shippingRates dari database
   ↓
4. Pass ke view sebagai JSON: {!! json_encode($shippingRates) !!}
   ↓
5. JavaScript pakai JSON tersebut
   ↓
6. User input jarak → harga otomatis update dari data database
```

### Alur Backend (Saat Submit):
```
1. User submit form checkout
   ↓
2. CheckoutController@process jalankan
   ↓
3. Fetch $shippingRates dari database lagi
   ↓
4. Hitung harga berdasarkan database (bukan hardcoded)
   ↓
5. Save ke database order dengan shipping_cost yang benar
```

---

## 📊 Testing

### Langkah Testing:

1. **Update harga di database:**
```sql
UPDATE shipping_rates SET base_price = 300000 WHERE type = 'out_city' AND distance_km = 100;
```

2. **Buka halaman checkout**
```
http://localhost/checkout
```

3. **Pilih "Dikirim Luar Kota"**
   - Input jarak: 100 km
   - Pilih ukuran: Sedang (1.2x multiplier)
   - Expected harga: 300.000 × 1.2 = **Rp360.000** ✓

4. **Ubah ukuran ke Besar (1.5x)**
   - Expected harga: 300.000 × 1.5 = **Rp450.000** ✓

5. **Ubah harga di database lagi:**
```sql
UPDATE shipping_rates SET base_price = 250000 WHERE type = 'out_city' AND distance_km = 100;
```

6. **Refresh halaman checkout**
   - Harga otomatis update ke Rp250.000 × 1.2 = **Rp300.000** ✓

---

## ✨ Keuntungan Sekarang

✅ **Dynamic Pricing** - Update harga langsung di database tanpa ubah code
✅ **Real-time** - Perubahan langsung ter-reflect di frontend
✅ **Consistent** - Frontend dan backend sama-sama dari database
✅ **Maintainable** - Tidak perlu edit code untuk ubah harga
✅ **Scalable** - Bisa tambahin harga baru tanpa ubah code

---

## 🔄 Update Database

**Cara mengubah harga:**

### Option 1: Via Database (Direct SQL)
```sql
UPDATE shipping_rates 
SET base_price = 250000 
WHERE type = 'out_city' AND distance_km = 100;
```

### Option 2: Via Admin Panel (Future)
```php
// Route + Controller untuk manage rates
Route::resource('admin/shipping-rates', ShippingRateController::class);
```

### Option 3: Langsung di Seeder
Edit `ShippingRateSeeder.php` kemudian:
```bash
php artisan db:seed ShippingRateSeeder
```

---

## 📋 Verification Checklist

- ✅ ShippingRate model di-import di controller
- ✅ Data di-fetch di index method
- ✅ Data di-pass ke view
- ✅ JavaScript menggunakan json_encode($shippingRates)
- ✅ Backend juga fetch dari database saat submit
- ✅ Seeder dengan truncate untuk avoid duplicate
- ✅ Seeder di-register di DatabaseSeeder
- ✅ Syntax error checked - no errors

---

**Status: ✅ FIXED & READY**

Harga pengiriman sekarang **100% DYNAMIC** dari database!
