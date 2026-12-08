# Sistem Informasi Enterprise Resource Planning (ERP) — Toko Komputer & Pusat Servis

Aplikasi **Enterprise Resource Planning (ERP)** terintegrasi berbasis web yang dirancang khusus untuk operasional ritel komputer, perakitan PC (*custom build*), serta pusat layanan perbaikan perangkat keras (*service center*). Sistem ini mengintegrasikan proses bisnis lintas departemen mulai dari pengadaan barang, pelacakan nomor seri (*Serial Number*), kasir penjualan (*Point of Sale*), manajemen perbaikan teknis, hingga pelaporan keuangan, SDM, dan *Executive Information System* (EIS).

---

## Arsitektur Modul Fungsional

Sistem dibangun menggunakan pendekatan modular yang mencerminkan fungsi inti ERP modern:

| Modul ERP | Cakupan Fitur Utama |
| :--- | :--- |
| **Material Management (MM)** | Manajemen kategori & katalog produk (ber-SN maupun Non-SN), pelacakan siklus hidup *Serial Number* (`Available`, `Sold`, `In_Service`), manajemen distributor/supplier, serta siklus *Purchase Order* (PO) dan *Goods Receipt*. |
| **Sales & Distribution (SD)** | Kasir *Point of Sale* (POS) mendukung transaksi ritel & rakit PC, pemilihan SN per unit, cetak struk/invoice otomatis, serta verifikasi status garansi unit berdasarkan nomor seri. |
| **Plant Maintenance / Service (PM)** | Penerbitan Surat Tanda Terima Perbaikan (STTP), pemantauan status pengerjaan teknisi (`Pemeriksaan`, `Menunggu_Part`, `Proses_Perbaikan`, `Selesai`, `Batal`), pencatatan pemakaian suku cadang, serta cetak nota servis. |
| **Customer Relationship Management (CRM)** | Basis data pelanggan terpusat dengan segmentasi (`Retail`, `Corporate`, `Instansi/Sekolah`), riwayat pembelian POS, dan riwayat servis per pelanggan. |
| **Financial Accounting & Controlling (FI-CO)** | Pencatatan beban operasional toko (OPEX), pemantauan utang usaha (*Accounts Payable*) dari PO supplier beserta status pembayaran, serta rekapitulasi pendapatan, HPP (*COGS*), dan laba bersih. |
| **Human Resources (HR)** | Manajemen profil pegawai, pencatatan presensi harian (*Clock-In* / *Clock-Out*), serta kalkulasi kinerja penjualan dan komisi jasa teknisi. |
| **Executive Information System (EIS) & Audit** | Dashboard analitik tren penjualan, peringatan stok kritis otomatis, *Approval* manajerial, pengaturan profil toko, dan *Audit Log* aktivitas sistem. |

---

## Teknologi yang Digunakan

* **Backend Framework:** Laravel 12 (PHP 8.2+)
* **Database:** MySQL / MariaDB
* **Frontend & UI:** Blade Template Engine, Tailwind CSS, Font Awesome, Chart.js
* **Arsitektur Keamanan:** Autentikasi berbasis sesi dengan *Role-Based Access Control* (RBAC) menggunakan custom middleware `CheckRole`.

---

## Hak Akses Pengguna (RBAC)

Sistem membagi wewenang operasional ke dalam 5 peran pengguna:

* **`ADMIN`** — Manajemen pengguna, konfigurasi pengaturan toko, dan pemantauan *Audit Log*.
* **`MANAGER`** — Dashboard EIS, laporan keuangan & laba rugi, pengelolaan OPEX & utang PO, manajemen HR, serta persetujuan (*Approvals*).
* **`KASIR`** — Transaksi penjualan POS, cetak invoice, manajemen data pelanggan (CRM), dan pengecekan garansi.
* **`TEKNISI`** — Penerimaan unit servis (STTP), pembaruan progres perbaikan, penambahan suku cadang, dan cetak nota servis.
* **`GUDANG`** — Manajemen master produk & kategori, data supplier, pembuatan *Purchase Order* (PO), serta penerimaan barang & input *Serial Number*.

---

## Panduan Instalasi Lokal

1. **Clone repositori**
   ```bash
   git clone [https://github.com/adrian12712/erp-tokokomputer.git](https://github.com/adrian12712/erp-tokokomputer.git)
   cd erp-tokokomputer
   ```

2. **Instal dependensi PHP & Frontend**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Konfigurasi file environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan pengaturan koneksi database di dalam file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=erp_toko_komputer_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Jalankan migrasi & seeder data demo**
   ```bash
   php artisan migrate --seed
   ```

5. **Jalankan server pengembangan**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui browser di `http://127.0.0.1:8000`.

---

## Kredensial Akun Demo

Setelah menjalankan `--seed`, gunakan akun berikut untuk menguji masing-masing modul (password default seluruh akun: **`password123`**):

| Role | Username | Nama Staf | Modul Fokus |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin` | I Made Wirawan | User Management, Settings, Audit Log |
| **Manager** | `manager` | Ni Luh Putu Sari Dewi | Dashboard EIS, Finance (OPEX & AP), HR, Reports |
| **Kasir POS** | `kasir1` | Kadek Ayu Lestari | Point of Sale (POS), CRM, Cek Garansi |
| **Teknisi Servis** | `teknisi1` | I Putu Gede Pratama | Service Center (STTP & Suku Cadang) |
| **Staf Gudang** | `gudang1` | Komang Agus Saputra | Master Produk, Supplier, Purchase Order (PO) |