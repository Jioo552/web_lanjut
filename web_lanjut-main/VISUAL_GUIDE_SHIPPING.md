# 🎨 Visual Guide - Sistem Pengiriman Checkout

## Alur Kerja UI/UX

### Skenario 1: Memilih "Ambil Sendiri"
```
┌─────────────────────────────────────────┐
│ METODE PENGIRIMAN                       │
├─────────────────────────────────────────┤
│ ✓ Ambil Sendiri                    GRATIS │
│   Ambil langsung di toko kami           │
│                                         │
│ ☐ Dikirim Dalam Kota                  - │
│   Pengiriman ke alamat Anda             │
│                                         │
│ ☐ Dikirim Luar Kota                   - │
│   Pengiriman ke luar kota               │
└─────────────────────────────────────────┘

HASIL:
- Bagian "Jarak Pengiriman" → HIDDEN
- Bagian "Alamat Pengiriman" → HIDDEN
- Field "Alamat Lengkap" → NOT REQUIRED
- Ongkos Kirim → Rp0 (Gratis)
```

### Skenario 2: Memilih "Dikirim Dalam Kota"
```
┌─────────────────────────────────────────┐
│ METODE PENGIRIMAN                       │
├─────────────────────────────────────────┤
│ ☐ Ambil Sendiri                   GRATIS │
│   Ambil langsung di toko kami           │
│                                         │
│ ✓ Dikirim Dalam Kota              Rp40k │
│   Pengiriman ke alamat Anda             │
│                                         │
│ ☐ Dikirim Luar Kota                  - │
│   Pengiriman ke luar kota               │
└─────────────────────────────────────────┘

┌─────────────────────────────────────────┐
│ JARAK PENGIRIMAN                        │
├─────────────────────────────────────────┤
│ Masukkan Jarak (km) *                   │
│ ┌─────────────────┐                    │
│ │ 10.5            │                    │
│ └─────────────────┘                    │
│ Jarak: 10.5km | Pengiriman akan        │
│ dihitung berdasarkan ukuran barang      │
│                                         │
│ Ukuran Barang *                         │
│ ☐ Kecil (Gawai)              Rp40.000  │
│ ✓ Sedang (TV, Monitor)       Rp48.000  │
│ ☐ Besar (Kulkas)             Rp60.000  │
└─────────────────────────────────────────┘

┌─────────────────────────────────────────┐
│ ALAMAT PENGIRIMAN                       │
├─────────────────────────────────────────┤
│ Alamat Lengkap *                        │
│ ┌─────────────────────────────────────┐ │
│ │ Jl. Merdeka No. 123, Apt 4B         │ │
│ └─────────────────────────────────────┘ │
│                                         │
│ Kota *          │ Kode Pos *            │
│ ┌──────────┐    │ ┌──────────┐         │
│ │ Jakarta  │    │ │ 12345    │         │
│ └──────────┘    │ └──────────┘         │
└─────────────────────────────────────────┘

HASIL:
- Bagian "Jarak Pengiriman" → VISIBLE
- Bagian "Alamat Pengiriman" → VISIBLE
- Semua field → REQUIRED
- Ongkos Kirim → Dihitung dari jarak + ukuran
```

### Skenario 3: Memilih "Dikirim Luar Kota"
```
Sama dengan Skenario 2, tapi:
- Harga minimum lebih tinggi (Rp50k untuk 10km)
- Tarif progresif lebih cepat naik
```

---

## Form Validation Rules

### Untuk Semua Metode
```
- Nama Penerima: REQUIRED, max 255 char
- No. Telepon: REQUIRED, max 20 char
- Metode Pengiriman: REQUIRED
```

### Hanya Untuk Pengiriman (Dalam Kota / Luar Kota)
```
- Jarak (km): REQUIRED, numeric, min 0.5
- Ukuran Barang: REQUIRED (small/medium/large)
- Alamat Lengkap: REQUIRED, max 2000 char
- Kota: REQUIRED, max 255 char
- Kode Pos: REQUIRED, max 10 char
```

---

## JavaScript Event Handlers

### Event Listeners yang Aktif:
```
1. Radio Button "Metode Pengiriman"
   → updateRequiredFields()
   → recalculateShippingPrice()

2. Input "Jarak (km)"
   → updateMethodPrices()
   → updatePackagePrices()
   → recalculateShippingPrice()

3. Radio Button "Ukuran Barang"
   → updatePackagePrices()
   → recalculateShippingPrice()

4. Form Submit
   → Validasi jarak tidak boleh kosong untuk delivery
```

---

## Real-Time Calculation Example

### Input: Dikirim Dalam Kota, 10km, Sedang
```
Base Price (10km, In-City) = Rp40.000
Package Multiplier (Sedang) = 1.2
Final Price = Rp40.000 × 1.2 = Rp48.000

Display:
- Ringkasan: Ongkos Kirim = Rp48.000
- Total = Subtotal + Rp48.000
```

### Input: Dikirim Luar Kota, 25km, Besar
```
Base Price (25km, Out-City) = Rp150.000 (terdekat dari 50km)
Package Multiplier (Besar) = 1.5
Final Price = Rp150.000 × 1.5 = Rp225.000

Display:
- Ringkasan: Ongkos Kirim = Rp225.000
- Total = Subtotal + Rp225.000
```

---

## Data Struktur di Database

### Tabel: orders (Tambahan Fields)
```sql
ALTER TABLE orders ADD COLUMN shipping_method VARCHAR(255);
-- Values: 'pickup', 'in_city', 'out_city'

ALTER TABLE orders ADD COLUMN distance_km DECIMAL(8,2);
-- Contoh: 10.5 (dalam km)

ALTER TABLE orders ADD COLUMN shipping_cost DECIMAL(12,2);
-- Contoh: 48000 (dalam Rupiah)

ALTER TABLE orders ADD COLUMN recipient_name VARCHAR(255);
ALTER TABLE orders ADD COLUMN phone VARCHAR(20);
ALTER TABLE orders ADD COLUMN city VARCHAR(255);
ALTER TABLE orders ADD COLUMN postal_code VARCHAR(10);
```

### Tabel: shipping_rates
```sql
CREATE TABLE shipping_rates (
    id BIGINT,
    type ENUM('in_city', 'out_city'),
    distance_km INTEGER,
    base_price DECIMAL(12,2),
    description TEXT,
    unique key (type, distance_km)
);

-- Contoh data:
| type     | distance_km | base_price |
|----------|-------------|-----------|
| in_city  | 5           | 20000     |
| in_city  | 10          | 40000     |
| in_city  | 20          | 80000     |
| out_city | 10          | 50000     |
| out_city | 20          | 80000     |
| out_city | 50          | 150000    |
```

---

## Browser Console Testing

Untuk testing di browser DevTools (F12):
```javascript
// Test form elements
console.log(document.querySelector('input[name="shipping_method"]:checked').value);

// Test distance input
console.log(document.getElementById('distanceInput').value);

// Test package size
console.log(document.querySelector('input[name="package_size"]:checked').value);

// Trigger manual calculation
document.getElementById('checkoutForm').dispatchEvent(new Event('change'));
```

---

## Troubleshooting

### Problem: Harga tidak berubah saat input jarak
**Solution:** Pastikan JavaScript tidak error di console, refresh halaman

### Problem: Alamat field masih required di mode Ambil Sendiri
**Solution:** Cek di browser DevTools, field harus tidak ada attribute `required`

### Problem: Tarif tidak cocok dengan expected
**Solution:** 
1. Periksa file seeding `ShippingRateSeeder.php`
2. Periksa tabel `shipping_rates` di database
3. Verifikasi object `shippingRates` di JavaScript checkout view

---

Selesai! 🚀
