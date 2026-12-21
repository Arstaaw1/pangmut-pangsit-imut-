# PANGMUT (Pangsit Imut) — Digital Business Expo

<p align="center">
  <img src="assets/logo-pangmut.jpg" alt="Logo PANGMUT" width="140" />
</p>

<p align="center">
  <strong>Imut Bentuknya, Nagih Rasanya!</strong><br/>
  Web App Pemesanan QR Ordering, Pembayaran QRIS Nominal Pas, Monitor Antrean Real-Time, dan Dashboard Kasir & Analitik.
</p>

---

## Tampilan Produk & Menu Utama

| Pangmut Rebus (Tanpa Kuah) — Rp10.000 | Pangmut Goreng (Renyah Crispy) — Rp10.000 |
| :---: | :---: |
| <img src="assets/pangmut-rebus.jpg" alt="Pangmut Rebus" width="320" /> | <img src="assets/pangmut-goreng.jpg" alt="Pangmut Goreng" width="320" /> |
| Pangsit rebus lembut tanpa kuah dengan **chili oil kemasan terpisah**. | Pangsit goreng renyah crispy dengan **chili oil kemasan terpisah**. |

---

## Fitur Utama
- **Web Pemesanan Pelanggan (`index.php`)**: *Taste Assistant* interaktif, pilihan menu *Pangmut Rebus (tanpa kuah)* & *Pangmut Goreng* (Rp10.000) dengan opsi *Chili Oil Terpisah*, checkout QRIS/Tunai, dan pelacakan nomor antrean digital real-time.
- **Dashboard Kasir & Analitik (`admin.php`)**: Dilindungi autentikasi session Owner/Kasir (`config/auth.php`), notifikasi suara & pop-up pesanan baru, manajemen antrean 1-klik, update stok harian, grafik performa varian, dan generator QR Code Expo otomatis.
- **Layar Monitor Antrean (`display.php`)**: Tampilan antrean *Sedang Diproses* dan *Siap Diambil* untuk layar booth.
- **Backend REST API & Database (`api.php`, `config/db.php`, `schema.sql`)**: PHP 8 + MySQL (Laragon) dengan auto-inisialisasi database `pangmut_db`.

## Dokumentasi UAS
Lihat folder `docs/`:
- [`docs/DOKUMEN_FINAL_BUSINESS_PROJECT_PANGMUT.md`](docs/DOKUMEN_FINAL_BUSINESS_PROJECT_PANGMUT.md)
- [`docs/PANDUAN_PITCH_DAN_EXPO_PANGMUT.md`](docs/PANDUAN_PITCH_DAN_EXPO_PANGMUT.md)
