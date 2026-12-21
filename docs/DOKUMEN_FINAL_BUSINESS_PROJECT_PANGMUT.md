# DOKUMEN FINAL BUSINESS PROJECT
## PANGMUT (Pangsit Imut) — Sistem Pemesanan QR & Antrean Digital
**Mata Kuliah:** Teknologi Informasi dan Kewirausahaan  
**Program Studi:** Sistem Informasi, Fakultas Teknik, Universitas Malikussaleh  
**Dosen Pengampu:** Fidyatun Nisa, S.T., M.T.  

---

## BAB I — PENDAHULUAN

### 1.1 Latar Belakang
PANGMUT (Pangsit Imut) merupakan usaha kuliner mahasiswa yang dirintis dengan **modal sendiri** dengan dua produk utama, yaitu **Pangmut Rebus** dan **Pangmut Goreng** seharga **Rp10.000/porsi**. Pada uji coba penjualan awal di bazar sebelumnya, produk PANGMUT mendapat respons pasar yang baik. Namun, proses penjualan yang masih dilakukan secara manual menimbulkan beberapa kendala operasional yang menghambat kecepatan layanan dan kenyamanan pelanggan.

Melalui proyek *Digital Business Expo* ini, tim mengintegrasikan Teknologi Informasi secara nyata ke dalam operasional PANGMUT untuk mengubah proses jualan konvensional menjadi bisnis kuliner digital yang lebih cepat, akurat, dan terukur.

### 1.2 Rumusan Masalah Bisnis (Dari Pengalaman Uji Coba Bazar)
1. **Penumpukan Antrean:** Saat jam ramai bazar, pencatatan pesanan dan level pedas secara manual menyebabkan antrean menumpuk dan rawan terjadi salah catat.
2. **Hambatan Pembayaran:** Proses pembayaran menjadi lambat karena penjual harus menyebutkan nominal transfer secara berulang-ulang dan kesulitan mencari uang kembalian untuk transaksi tunai.
3. **Pencatatan Omzet & Stok Terlambat:** Rekap jumlah porsi terjual (Rebus vs Goreng) serta sisa stok masih dilakukan secara manual setelah acara selesai.

### 1.3 Tujuan Proyek
1. Mengurangi antrean fisik di booth melalui sistem **QR Ordering & Nomor Antrean Digital**.
2. Mempercepat transaksi dengan pembayaran **QRIS nominal pas otomatis** tanpa repot kembalian.
3. Menyediakan **Dashboard Kasir, Dapur, dan Analitik Real-Time** untuk memantau pesanan, stok, dan omzet.

### 1.4 Target Customer
* Mahasiswa/i Universitas Malikussaleh dan pelajar usia 17–24 tahun.
* Pengunjung bazar/expo kampus dan masyarakat umum pecinta jajanan gurih-pedas dengan harga terjangkau (Rp10.000).

---

## BAB II — CUSTOMER & PROBLEM DISCOVERY

### 2.1 Customer Persona
* **Nama Persona:** Rina (Mahasiswi, 20 tahun)
* **Kebiasaan:** Sering jajan di bazar kampus saat jam istirahat kuliah, terbiasa menggunakan QRIS/e-wallet, dan tidak suka menunggu antrean lama tanpa kepastian.
* **Kebutuhan:** Ingin memesan makanan enak seharga Rp10.000 dengan cepat, bebas pilih level pedas, bayar praktis via QRIS, dan tahu kapan pesanannya siap diambil.

### 2.2 Pain Points Pelanggan & Penjual
| Pihak | Pain Points (Masalah yang Dirasakan) |
| :--- | :--- |
| **Pelanggan** | Antre lama di depan booth saat ramai; bingung menunggu pesanan jadi; tidak bawa uang pas untuk bayar tunai. |
| **Penjual (Tim PANGMUT)** | Kewalahan mencatat varian (Rebus/Goreng) & level pedas; repot menyebutkan angka transfer berulang kali; kehabisan uang receh kembalian; susah rekap omzet real-time. |

### 2.3 Problem Statement
> *"Mahasiswa dan pengunjung bazar membutuhkan cara memesan dan membayar PANGMUT yang cepat, akurat, dan bebas antre tanpa harus menunggu kasir mencatat manual atau mencari uang kembalian."*

### 2.4 Bukti Validasi Pelanggan
*(Lampirkan hasil observasi bazar sebelumnya + hasil kuesioner Google Form minimal 15–30 responden mahasiswa/pembeli PANGMUT di bagian Lampiran. Pastikan nama lengkap/nomor HP responden disamarkan untuk menjaga privasi).*

---

## BAB III — IDE DAN SOLUSI BISNIS

### 3.1 Value Proposition Statement
**PANGMUT** menghadirkan pangsit imut isi ayam yang gurih dan terjangkau (Rp10.000) dengan **pengalaman pemesanan digital tanpa antre**: cukup *scan QR* di booth, dapatkan rekomendasi rasa dari *Pangmut Taste Assistant*, bayar pas via QRIS, dan pantau status masakan langsung dari HP atau layar antrean.

### 3.2 Produk dan Layanan
1. **Pangmut Rebus (Rp10.000):** Pangsit imut rebus lembut isi ayam gurih (tanpa kuah), disajikan dengan chili oil dalam kemasan terpisah.
2. **Pangmut Goreng (Rp10.000):** Pangsit imut goreng renyah di luar dan *juicy* di dalam, disajikan dengan chili oil dalam kemasan terpisah agar pembeli bebas memilih untuk memakainya atau tidak.
3. **Layanan Pemesanan Digital:** QR Ordering (`index.php`), Monitor Antrean (`display.php`), dan Kasir Real-Time (`admin.php`).

### 3.3 Keunggulan Kompetitif
* **Harga Mahasiswa (Rp10.000)** dengan porsi dan cita rasa yang sudah teruji di bazar awal.
* **Proses Layanan Cepat & Modern:** Mengatasi masalah klasik UMKM kuliner (antre & kembalian) menggunakan sistem informasi buatan sendiri.

---

## BAB IV — BUSINESS MODEL

### 4.1 Business Model Canvas (BMC)
| Elemen BMC | Isi untuk PANGMUT |
| :--- | :--- |
| **1. Customer Segments** | Mahasiswa/i, pelajar, pengunjung bazar/expo kampus, penikmat jajanan pedas terjangkau. |
| **2. Value Propositions** | Pangsit imut enak & murah (Rp10.000); pesan cepat via QR tanpa antre; bayar QRIS pas tanpa kembalian; pantau antrean real-time. |
| **3. Channels** | Booth Bazar/Expo, QR Code Ordering, Instagram (`@pangmut...`), WhatsApp Business. |
| **4. Customer Relationships** | *Self-service ordering* via web, *Pangmut Taste Assistant*, form rating & ulasan digital, promo konten sosmed. |
| **5. Revenue Streams** | Penjualan langsung Pangmut Rebus (Rp10.000) dan Pangmut Goreng (Rp10.000) — pembayaran QRIS & Tunai. |
| **6. Key Activities** | Produksi pangsit (persiapan bahan, pengisian, perebusan/penggorengan), pengelolaan web order & dashboard, pemasaran digital. |
| **7. Key Resources** | Resep & bahan baku, modal sendiri tim, peralatan masak, tim 10 orang, aplikasi web PHP+MySQL & perangkat laptop/HP. |
| **8. Key Partnerships** | Supplier bahan baku (kulit pangsit, ayam, bumbu), penyelenggara bazar/expo kampus, penyedia pembayaran QRIS. |
| **9. Cost Structure** | Biaya bahan baku & kemasan (HPP), gas/minyak, biaya cetak materi booth/QR, operasional harian. |

---

## BAB V — TEKNOLOGI

### 5.1 Komponen Teknologi Informasi yang Digunakan
Proyek ini menggunakan **4 komponen TI** (melebihi syarat minimal 2 komponen):
1. **Web / Landing Page & Online Ordering (`index.php`):** Antarmuka mobile-first bagi pembeli untuk memilih menu, level pedas, dan checkout.
2. **Database & Dashboard Real-Time (`MySQL` + `admin.php` + `display.php`):** Menyimpan data menu, stok, pesanan, dan menampilkan antrean serta analitik omzet secara otomatis.
3. **Digital Payment / QRIS & QR Code:** QR Code akses menu dan tampilan pembayaran QRIS nominal pas untuk menghilangkan kendala menyebut angka transfer dan mencari kembalian.
4. **Smart Feature & Analytics (*Pangmut Taste Assistant* + Grafik Penjualan):** Asisten interaktif rekomendasi menu berdasarkan preferensi tekstur & pedas pembeli, serta analitik varian terlaris di dashboard.

### 5.2 Technology Stack
* **Frontend:** HTML5, CSS3 (Responsive Mobile-First), Vanilla JavaScript (Fetch API & Auto-Polling).
* **Backend:** PHP 8.3 (RESTful JSON API pada `api.php`).
* **Database:** MySQL (`pangmut_db` — tabel `menu_items`, `orders`, `order_items`, `feedbacks`).
* **Server Lokal / Deployment:** Laragon (Apache + MySQL) untuk demo lokal/LAN saat Expo.

### 5.3 Arsitektur Sistem
```mermaid
flowchart LR
    P["Pembeli (HP)"] -->|Scan QR Code| W["Web Order (index.php)"]
    W -->|JSON Request| A["REST API (api.php)"]
    A -->|CRUD| DB[("MySQL: pangmut_db")]
    K["Kasir / Dapur (Laptop)"] -->|Polling 4s| D["Dashboard (admin.php)"]
    D -->|JSON Request| A
    M["Layar Booth"] -->|Polling 3s| Q["Monitor Antrean (display.php)"]
    Q -->|JSON Request| A
```

### 5.4 Keamanan & Privasi
* Menggunakan **PDO Prepared Statements** untuk mencegah *SQL Injection*.
* Validasi input dan transaksi database (`beginTransaction` + `FOR UPDATE`) agar stok tidak minus saat dipesan bersamaan.
* **Pembatasan Hak Akses (Role-Based Access Control):** Pembeli pada `index.php` tidak memiliki akses ke dashboard kasir/laporan omzet. Halaman `admin.php` dan endpoint sensitif API (`dashboard`, `update_status`, `update_stock`) dilindungi autentikasi session khusus Owner/Kasir.

---

## BAB VI — MVP (MINIMUM VIABLE PRODUCT)

### 6.1 Fitur Inti MVP yang Diimplementasikan
1. **Halaman Pelanggan (`index.php`):**
   * *Pangmut Taste Assistant* (rekomendasi Rebus/Goreng & level pedas).
   * Pemesanan *Pangmut Rebus* (tanpa kuah) & *Pangmut Goreng* (Rp10.000) dengan pilihan chili oil terpisah (*Pakai Chili Oil* atau *Tanpa Chili Oil*).
   * Checkout dengan pilihan QRIS (nominal pas) atau Tunai, langsung menghasilkan **Nomor Antrean (`PM-001`, dst.)**.
   * Pelacakan status antrean *live* dan form rating ulasan.
2. **Dashboard Kasir & Analitik (`admin.php`):**
   * Ringkasan KPI: Total Omzet, Sudah Lunas, Antrean Aktif, Rasio QRIS vs Tunai.
   * Aksi cepat 1-klik: *Lunas → Masak → Siap Diambil → Selesai*.
   * Update stok harian & generator QR Code untuk booth Expo.
3. **Layar Monitor Antrean (`display.php`):**
   * Menampilkan daftar antrean *Sedang Dimasak* dan *Siap Diambil* untuk dilihat pengunjung di booth.

### 6.2 Kejujuran Demo (Sesuai Aturan Etika)
* Sistem pemesanan, database MySQL, manajemen stok, dan pelacakan antrean berjalan **secara nyata (*real-time*)**.
* Konfirmasi pembayaran QRIS menggunakan tombol **Simulasi Konfirmasi Bayar QRIS** sebagai *prototype* alur verifikasi sebelum integrasi *payment gateway* berbayar (seperti Midtrans/Xendit).

*(Catatan: Tambahkan screenshot tampilan `index.php`, `admin.php`, dan `display.php` setelah dijalankan di Laragon ke dalam bab ini).*

---

## BAB VII — DIGITAL MARKETING

### 7.1 Identitas Brand
* **Nama Brand:** PANGMUT (Pangsit Imut)
* **Logo:** Sudah tersedia (`assets/logo-pangmut.jpg`).
* **Tagline:** *"Imut Bentuknya, Nagih Rasanya!"*

### 7.2 Strategi Kanal Digital
1. **Instagram (`@pangmut...` — sedang disiapkan):** Konten *behind the scene* masak pangsit, testimoni pembeli bazar, info jadwal bazar/Expo, dan promo.
2. **QR Code Terintegrasi di Booth & Kemasan:** Setiap kemasan/poster memiliki QR Code yang mengarah ke halaman order online agar pembeli mudah *repeat order*.
3. **Social Proof:** Menampilkan rating dan ulasan pengunjung langsung di dashboard/promosi.

---

## BAB VIII — KEUANGAN

*(Catatan: Bisnis ini dijalankan dengan **modal sendiri**. Sesuaikan angka HPP dan Modal Awal di bawah ini dengan catatan belanja riil kalian jika ada perbedaan).*

### 8.1 Asumsi Harga & HPP Per Porsi (Contoh Simulasi Realistis)
* **Harga Jual:** Rp10.000 / porsi (berlaku untuk Rebus & Goreng)
* **Estimasi Biaya Variabel (HPP) per porsi:** ~Rp5.500 (kulit pangsit, daging ayam, bumbu, chili oil, kemasan & sendok)
* **Margin Kotor per porsi:** Rp10.000 - Rp5.500 = **Rp4.500 / porsi (45%)**

### 8.2 Estimasi Biaya Tetap Operasional Expo/Bazar (Fixed Cost)
* Gas, minyak goreng, sewa/dekorasi booth, cetak X-Banner & QR Code: ~**Rp150.000**

### 8.3 Perhitungan Break-Even Point (BEP)
$$\text{BEP (Unit)} = \frac{\text{Fixed Cost}}{\text{Harga Jual} - \text{HPP}} = \frac{150.000}{10.000 - 5.500} = \frac{150.000}{4.500} \approx 34 \text{ porsi}$$

Artinya, dengan menjual **34 porsi** saja selama Expo/bazar, modal operasional sudah balik modal (*break-even*). Jika terjual **100 porsi**, omzet mencapai **Rp1.000.000** dengan estimasi laba bersih sekitar **Rp300.000**.

---

## BAB IX — LEGALITAS, ETIKA, KEAMANAN DAN RISIKO

### 9.1 Risk & Compliance Checklist
| Aspek | Kondisi Saat Ini | Langkah Kepatuhan / Mitigasi |
| :--- | :--- | :--- |
| **Legalitas Usaha** | Skala rintisan mahasiswa (modal sendiri) | Pendaftaran NIB (OSS) secara gratis dan pengurusan sertifikasi Halal/PIRT untuk pengembangan jangka panjang. |
| **Privasi Data** | Mengumpulkan nama & no. HP opsional | Data pelanggan hanya digunakan untuk identifikasi antrean, tidak disebarluaskan, dan disamarkan pada laporan survei. |
| **Keamanan Sistem** | Aplikasi web lokal Laragon | Menggunakan PDO Prepared Statements & autentikasi session khusus Owner/Kasir untuk `admin.php` serta endpoint API kasir. |
| **Etika & HAKI** | Logo & foto milik tim PANGMUT sendiri | Tidak memakai aset/kode pihak lain tanpa izin; menjelaskan secara jujur bagian QRIS yang masih simulasi prototype. |
| **Risiko Operasional** | Kendala Wi-Fi / listrik saat Expo | Menyiapkan hotspot HP cadangan untuk server Laragon lokal dan pencatatan cadangan bila mati lampu. |

---

## BAB X — KESIMPULAN DAN ROADMAP PENGEMBANGAN

### 10.1 Kesimpulan
Integrasi sistem **QR Ordering, QRIS nominal pas, dan Dashboard Antrean Real-Time** berhasil menjawab dua masalah utama PANGMUT saat uji coba bazar sebelumnya, yaitu penumpukan antrean dan kerumitan pembayaran/kembalian.

### 10.2 Roadmap Pengembangan
* **Jangka Pendek (Saat Expo):** Uji coba *live* sistem QR Ordering di booth, pengumpulan ulasan pengunjung, dan peluncuran akun Instagram resmi.
* **Jangka Menengah (1–3 Bulan):** Hosting aplikasi ke cloud/domain publik (`pangmut.id`), integrasi *payment gateway* QRIS otomatis (Midtrans/Xendit), dan layanan pre-order harian kampus.
* **Jangka Panjang (6–12 Bulan):** Penambahan menu/topping baru, sistem poin loyalitas (*membership*), dan kemitraan *reseller*/frozen pangmut.

---

## LAMPIRAN (Checklist Kelengkapan)
1. **Bukti Wawancara / Survei:** Export hasil Google Form & foto wawancara (privasi dijaga).
2. **Dokumentasi Proses:** Foto uji coba bazar sebelumnya, foto rapat kelompok, foto pengerjaan MVP.
3. **Business Model Canvas (BMC):** Gambar/tabel BMC 9 elemen.
4. **Source Code & Link:** Folder proyek `d:\laragon\www\tik` (`index.php`, `admin.php`, `display.php`, `api.php`, `config/db.php`, `schema.sql`).
5. **Tabel Pembagian Tugas & Bukti Kontribusi:** Daftar 10 anggota beserta peran dan bukti kerja masing-masing.
