## 📦 Sistem Pengiriman Dinamis - Ringkasan Perubahan

### 🎯 Fitur Utama yang Ditambahkan

#### 1. **Tiga Metode Pengiriman**
   - **Ambil Sendiri** (Pickup) - Gratis
   - **Dikirim Dalam Kota** (In-City) - Harga berdasarkan jarak
   - **Dikirim Luar Kota** (Out-City) - Harga berdasarkan jarak

#### 2. **Harga Dinamis Berdasarkan Jarak & Ukuran Barang**
   - Input jarak pengiriman (dalam km)
   - 3 kategori ukuran barang:
     - **Kecil** (Gawai, Aksesoris) - Multiplier 1.0x
     - **Sedang** (TV, Monitor) - Multiplier 1.2x
     - **Besar** (Kulkas, Lemari) - Multiplier 1.5x

#### 3. **Form yang Adaptif**
   - Saat memilih "Ambil Sendiri": Alamat pengiriman **tidak wajib diisi**
   - Saat memilih pengiriman: Semua field alamat **wajib diisi**

---

### 📁 File yang Dibuat

#### Database Migrations
1. **`2026_01_07_000000_create_shipping_rates_table.php`**
   - Membuat tabel `shipping_rates` untuk menyimpan data harga pengiriman
   - Fields: `type`, `distance_km`, `base_price`, `description`

2. **`2026_01_07_000001_update_orders_table_for_shipping.php`**
   - Menambah kolom ke tabel `orders`:
     - `shipping_method` - Tipe pengiriman (pickup/in_city/out_city)
     - `distance_km` - Jarak pengiriman
     - `recipient_name` - Nama penerima
     - `phone` - Nomor telepon
     - `city` - Kota
     - `postal_code` - Kode pos
     - `shipping_cost` - Biaya pengiriman

#### Models
1. **`app/Models/ShippingRate.php`** (BARU)
   - Model untuk manajemen tarif pengiriman
   - Method helper: `getPrice()`, `getAvailableDistances()`

#### Seeders
1. **`database/seeders/ShippingRateSeeder.php`** (BARU)
   - Seeder untuk data awal tarif pengiriman
   - Tarif dalam kota: 5-30 km
   - Tarif luar kota: 10-100 km

---

### 📝 File yang Diubah

#### 1. **`resources/views/checkout/index.blade.php`**
**Perubahan:**
- Redesign UI untuk shipping methods dengan layout yang lebih menarik
- Menambah section "Jarak Pengiriman" dengan:
  - Input jarak (km)
  - Pemilihan ukuran barang
  - Display harga dinamis
- Menambah section "Alamat Pengiriman" yang hidden secara default
- JavaScript yang menangani:
  - Conditional required fields
  - Real-time price calculation
  - Dynamic display update

**Fitur JavaScript:**
```javascript
- updateRequiredFields() - Manage form validation
- recalculateShippingPrice() - Calculate total shipping cost
- updateMethodPrices() - Update display prices based on distance
- updatePackagePrices() - Update package size prices
```

#### 2. **`app/Models/Order.php`**
**Perubahan:**
```php
protected $fillable = [
    // ... existing fields ...
    'shipping_method', 'distance_km', 'recipient_name', 'phone', 
    'city', 'postal_code', 'shipping_cost'
];
```

#### 3. **`app/Http/Controllers/CheckoutController.php`**
**Perubahan:**
- Update method `process()` untuk:
  - Validate shipping method
  - Conditional validation untuk address fields
  - Hitung shipping cost berdasarkan metode, jarak, dan ukuran
  - Save semua shipping data ke database

- Tambah method `getShippingPrice()`:
  - Helper untuk menghitung tarif pengiriman
  - Mencari tarif terdekat berdasarkan jarak

---

### 💰 Struktur Harga Pengiriman (Default)

#### Dalam Kota (In-City)
| Jarak | Harga Dasar | Ukuran Kecil | Ukuran Sedang | Ukuran Besar |
|-------|------------|-------------|--------------|-------------|
| 5 km | Rp20.000 | Rp20.000 | Rp24.000 | Rp30.000 |
| 10 km | Rp40.000 | Rp40.000 | Rp48.000 | Rp60.000 |
| 15 km | Rp60.000 | Rp60.000 | Rp72.000 | Rp90.000 |
| 20 km | Rp80.000 | Rp80.000 | Rp96.000 | Rp120.000 |
| 30 km | Rp120.000 | Rp120.000 | Rp144.000 | Rp180.000 |

#### Luar Kota (Out-City)
| Jarak | Harga Dasar | Ukuran Kecil | Ukuran Sedang | Ukuran Besar |
|-------|------------|-------------|--------------|-------------|
| 10 km | Rp50.000 | Rp50.000 | Rp60.000 | Rp75.000 |
| 20 km | Rp80.000 | Rp80.000 | Rp96.000 | Rp120.000 |
| 30 km | Rp120.000 | Rp120.000 | Rp144.000 | Rp180.000 |
| 100 km | Rp200.000 | Rp200.000 | Rp240.000 | Rp300.000 |

---

### 🚀 Cara Menggunakan

#### Untuk Pelanggan:
1. Di checkout, pilih metode pengiriman:
   - **Ambil Sendiri** → Tidak perlu isi alamat
   - **Dikirim Dalam Kota** → Isi jarak & alamat
   - **Dikirim Luar Kota** → Isi jarak & alamat

2. Jika memilih pengiriman:
   - Input jarak dalam km
   - Pilih ukuran barang
   - Lihat harga terkalkulasi otomatis
   - Isi alamat lengkap

#### Untuk Admin (Manajemen Tarif):
1. Edit tabel `shipping_rates` di database
2. Tambah/ubah tarif dengan kombinasi `type` dan `distance_km`
3. Sistem akan otomatis menggunakan tarif terdekat

---

### 🔧 Migrasi & Seeding

```bash
# Jalankan migrations
php artisan migrate

# Seed data tarif pengiriman
php artisan db:seed ShippingRateSeeder
```

---

### ✅ Fitur yang Sudah Terimplementasi

- ✅ Tiga metode pengiriman (Ambil Sendiri, Dalam Kota, Luar Kota)
- ✅ Input jarak dinamis dengan real-time price calculation
- ✅ Tiga kategori ukuran barang dengan multiplier harga
- ✅ Conditional required fields berdasarkan metode
- ✅ Display harga otomatis di summary
- ✅ Database structure untuk penyimpanan data pengiriman
- ✅ Validasi form lengkap di server-side

---

### 📌 Tips Customization

**Untuk mengubah harga:**
Edit object `shippingRates` di file `resources/views/checkout/index.blade.php` (JavaScript section)

**Untuk menambah jarak baru:**
1. Tambah entry di `shipping_rates` table
2. Update object `shippingRates` di JavaScript

**Untuk mengubah multiplier ukuran:**
Edit object `packageMultipliers` di JavaScript

---

### 🐛 Testing Checklist

- [ ] Pilih "Ambil Sendiri" → Alamat tidak required
- [ ] Pilih "Dalam Kota" → Input 10km → Lihat harga terupdate
- [ ] Ubah ukuran barang → Lihat harga berubah sesuai multiplier
- [ ] Submit form → Verifikasi data di database
- [ ] Refresh halaman → Data tetap tersimpan (old() values)

---

Semua file sudah siap digunakan! 🎉
