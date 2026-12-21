# PANGMUT (Pangsit Imut) — Digital Business Expo

Web app pemesanan QR Ordering, pembayaran QRIS, monitor antrean real-time, serta dashboard kasir & analitik penjualan untuk usaha kuliner **PANGMUT (Pangsit Imut)** — *Imut Bentuknya, Nagih Rasanya!*

## Fitur Utama
- **Web Pemesanan Pelanggan (`index.php`)**: *Pangmut Taste Assistant*, pilihan menu *Pangmut Rebus (tanpa kuah)* & *Pangmut Goreng* (Rp10.000) dengan opsi *Chili Oil Kemasan Terpisah*, checkout QRIS/Tunai, dan pelacakan nomor antrean digital real-time.
- **Dashboard Kasir & Analitik (`admin.php`)**: Dilindungi autentikasi session Owner/Kasir (`config/auth.php`), notifikasi suara & pop-up pesanan baru, manajemen antrean 1-klik, update stok harian, grafik performa varian, dan generator QR Code Expo.
- **Layar Monitor Antrean (`display.php`)**: Tampilan antrean *Sedang Diproses* dan *Siap Diambil* untuk layar booth.
- **Backend REST API & Database (`api.php`, `config/db.php`, `schema.sql`)**: PHP 8 + MySQL (Laragon) dengan auto-inisialisasi database `pangmut_db`.

## Dokumentasi UAS
Lihat folder `docs/`:
- `docs/DOKUMEN_FINAL_BUSINESS_PROJECT_PANGMUT.md`
- `docs/PANDUAN_PITCH_DAN_EXPO_PANGMUT.md`
