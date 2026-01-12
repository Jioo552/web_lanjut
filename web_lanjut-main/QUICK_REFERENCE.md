# ⚡ Quick Reference - Sistem Pengiriman Dinamis

## 🚀 TL;DR (Too Long; Didn't Read)

**Apa yang berubah?**
- Checkout page sekarang punya 3 metode pengiriman
- User bisa input jarak & pilih ukuran barang
- Harga otomatis dihitung berdasarkan jarak + ukuran
- Alamat hanya required jika memilih pengiriman

---

## 📱 User Flow

### Flow 1: Ambil Sendiri
```
Pilih "Ambil Sendiri" → Ongkos Kirim: Rp0 → Checkout
(Alamat tidak perlu diisi)
```

### Flow 2: Dikirim Dalam/Luar Kota
```
Pilih "Dikirim Dalam/Luar Kota" → Input jarak (10km) 
→ Pilih ukuran (Sedang) → Lihat harga (Rp48.000) 
→ Isi alamat → Checkout
```

---

## 💡 Key Features

| Feature | Details |
|---------|---------|
| **3 Methods** | Ambil Sendiri, Dalam Kota, Luar Kota |
| **Distance Input** | Min 0.5km, step 0.5 |
| **Package Sizes** | Kecil (1x), Sedang (1.2x), Besar (1.5x) |
| **Dynamic Pricing** | Real-time calculation |
| **Smart Validation** | Address required only for delivery |

---

## 📊 Pricing Tiers

| Tipe | 10km | 20km | 30km |
|------|------|------|------|
| **Dalam Kota** | Rp40k | Rp80k | Rp120k |
| **Luar Kota** | Rp50k | Rp80k | Rp120k |

*Multiply dengan ukuran: Kecil (1x), Sedang (1.2x), Besar (1.5x)*

---

## 🔧 Files Modified

| File | Changes |
|------|---------|
| `checkout/index.blade.php` | UI redesign + JavaScript |
| `CheckoutController.php` | Validation + Calculation |
| `Order.php` | New fields |

## 📁 Files Created

| File | Purpose |
|------|---------|
| `shipping_rates` Migration | Create table |
| `update_orders` Migration | Add columns |
| `ShippingRate.php` Model | ORM Model |
| `ShippingRateSeeder.php` | Initial data |

---

## ⚙️ Configuration

### Change Pricing (Database)
```sql
UPDATE shipping_rates 
SET base_price = 35000 
WHERE type = 'in_city' AND distance_km = 10;
```

### Change Multipliers (View JavaScript)
```javascript
const packageMultipliers = {
    small: 1.0,
    medium: 1.2,
    large: 1.5
};
```

### Add New Rate (Database)
```sql
INSERT INTO shipping_rates (type, distance_km, base_price) 
VALUES ('in_city', 40, 150000);
```

---

## 🧪 Testing Checklist

- [ ] Pick "Ambil Sendiri" → Check address not required
- [ ] Pick "Dalam Kota" → Input 10km → See Rp40k + multiplier
- [ ] Change package size → See price update
- [ ] Submit → Check database for shipping_method, distance_km, shipping_cost
- [ ] Verify total = subtotal + shipping_cost

---

## 🐛 Quick Troubleshoot

**Q: Harga tidak berubah saat input jarak?**
A: Buka F12 Console, check errors, refresh page

**Q: Migrasi gagal?**
A: Run `php artisan migrate` dengan MySQL online

**Q: Alamat masih required di Ambil Sendiri?**
A: Clear browser cache (Ctrl+Shift+Del)

---

## 📚 Full Documentation

1. **CHANGELOG_SHIPPING_SYSTEM.md** - Detailed changes
2. **VISUAL_GUIDE_SHIPPING.md** - UI/UX walkthrough
3. **IMPLEMENTATION_SUMMARY.md** - Technical details

---

## 🎯 Next Steps (Optional)

- [ ] Create admin panel for rate management
- [ ] Add tracking integration
- [ ] Create shipping analytics
- [ ] Add multiple courier support
- [ ] Create rate calculator API

---

**Status:** ✅ Ready to Use
**Last Updated:** 2026-01-07
