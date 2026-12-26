# DOKUMENTASI TEKNIS SISTEM INFORMASI REKAPITULASI KEJADIAN BENCANA, GEOPORTAL WEBGIS, DAN PELAPORAN HARIAN BERBASIS WEB PADA BPBD KOTA PEKANBARU

**Bahan Acuan Laporan Kerja Praktik (KP) / Magang**  
**Instansi**: Badan Penanggulangan Bencana Daerah (BPBD) Kota Pekanbaru  
**Unit Kerja**: Pusat Pengendalian Operasi Penanggulangan Bencana (PUSDALOPS-PB)  
**Tautan Aplikasi Daring (*Live Production*)**: [https://bpbd-pekanbaru-app-yb2s.vercel.app](https://bpbd-pekanbaru-app-yb2s.vercel.app)

---

## 1. PENDAHULUAN & LATAR BELAKANG SISTEM

### 1.1 Kondisi Awal (*As-Is*)
Sebelum dibangunnya sistem ini, alur pendataan dan pelaporan kejadian bencana di BPBD Kota Pekanbaru menghadapi beberapa kendala operasional sebagai berikut:
1. **Data Tersebar & Tidak Terstruktur**: Laporan kejadian dari Tim Reaksi Cepat (TRC) di lapangan disampaikan melalui pesan teks bebas dan dokumentasi foto di grup WhatsApp tanpa format baku.
2. **Rekapitulasi Manual & Rawan Redundansi**: Petugas piket Pusdalops harus menyalin laporan satu per satu ke dalam berkas Microsoft Excel terpisah setiap pergantian giliran kerja (*shift*), sehingga berisiko menimbulkan kesalahan hitung atau duplikasi nomor laporan.
3. **Keterlambatan Pelaporan Eksekutif**: Ketika pimpinan (Kepala Pelaksana BPBD, Walikota Pekanbaru, atau BNPB) membutuhkan rekapitulasi cepat (misalnya pada puncak kasus kebakaran hutan dan lahan/Karhutla atau banjir), petugas memerlukan waktu cukup lama untuk menggabungkan dan memverifikasi tabel dampak.
4. **Ketiadaan Visualisasi Geospasial & Portal Informasi Publik**: Pimpinan dan masyarakat belum memiliki peta sebaran titik kejadian interaktif berbasis koordinat untuk melihat tingkat kerawanan di 15 kecamatan Kota Pekanbaru secara *real-time*.

### 1.2 Kondisi yang Diharapkan (*To-Be*)
Aplikasi **Portal Satu Data Bencana & Geoportal BPBD Kota Pekanbaru** menyatukan layanan informasi publik dan manajemen operasional internal dalam satu sistem web terpadu:
- **Portal Publik Terpadu (`/`)**: Menampilkan *running text* peringatan dini BMKG/Karhutla, *hero slider* kesiapsiagaan dinamis, 6 kartu statistik beranimasi (*rolling count-up*), peta Geoportal publik interaktif dengan penanda radar berkedip (*radar pulse marker*), daftar kejadian terkini, serta akses cepat darurat **Call Center 112** dan **WhatsApp Pusdalops (`0811-7651-464`)**.
- **Gerbang Otorisasi Internal Khusus (`/login`)**: Halaman login eksklusif tanpa tombol akses demo dan tanpa pendaftaran publik mandiri (`/register` dinonaktifkan), dilengkapi validasi status akun aktif serta pembatasan percobaan masuk (*rate limiting*) demi menjaga kerahasiaan data dinas.
- **Input Kejadian Cepat & Responsif (Desktop & HP/Smartphone)**: Petugas TRC di lapangan dapat langsung mencatat laporan melalui ponsel pintar maupun komputer, dilengkapi pemilihan titik koordinat pada peta OpenStreetMap & Citra Satelit (klik peta, seret pin oranye, tempel koordinat manual, atau tombol GPS *"Gunakan Lokasi Saya"*).
- **Nomor Registrasi Standar Dinas**: Penomoran otomatis dengan format `BPBD-PKU/YYYY/MM/XXXX` yang terurut rapi setiap bulan.
- **Dashboard Eksekutif & Geoportal WebGIS**: Menyajikan 6 kartu metrik dampak ala DIBI BNPB, peta sebaran multi-*basemap* (Peta Jalan OSM, Citra Satelit Esri, Topografi, & Dark GIS), kurva tren bulanan, diagram donat komposisi bahaya, serta peringkat kerentanan 15 kecamatan.
- **Otomatisasi Dokumen Resmi Siap Tanda Tangan**: Menghasilkan dokumen PDF resmi (A4 Portrait untuk laporan tunggal berlampiran foto & A4 Landscape untuk rekapitulasi berkala) serta ekspor Excel (`.xlsx`) lengkap dengan kop surat Pemko Pekanbaru dan blok tanda tangan Kepala Pelaksana BPBD Kota Pekanbaru.

---

## 2. ARSITEKTUR SISTEM & TEKNOLOGI (*TECH STACK*)

Aplikasi dikembangkan menggunakan arsitektur **MVC (*Model-View-Controller*)** berbasis web modern yang responsif untuk perangkat *desktop* dan *mobile*, serta mendukung tema tampilan **Terang (*Light Mode*)** dan **Gelap (*Dark Mode*)**.

| Lapisan (*Layer*) | Teknologi / Pustaka | Versi | Fungsi Utama dalam Sistem |
| :--- | :--- | :--- | :--- |
| **Backend & Framework** | PHP & Laravel Framework | PHP `8.3`, Laravel `13` (`^13.17`) | Logika bisnis, routing MVC, validasi server, Eloquent ORM, dan keamanan sesi |
| **Autentikasi & RBAC** | Laravel Breeze + Middleware Role Kustom | `^2.4` | Otorisasi berbasis 3 peran (*Admin IT*, *Petugas TRC*, *Pimpinan BPBD*) & proteksi status aktif |
| **Frontend & UI/UX** | Blade, Tailwind CSS, `@tailwindcss/forms` | Tailwind `^3.1` | Antarmuka *Deep Navy Command Center* & Oranye BPBD, desain responsif HP/Laptop, *Dark/Light Mode* |
| **Interaktivitas Klien** | Alpine.js | `^3.4.2` | Modal darurat SOS, *hero slider*, animasi *rolling count-up*, tab filter, *dropdown*, & *toggle* tema |
| **Asset Bundler** | Vite & Laravel Vite Plugin | Vite `^8.0` | Kompilasi dan optimasi aset CSS/JS untuk lingkungan produksi |
| **WebGIS / Pemetaan** | Leaflet.js + OpenStreetMap & Esri ArcGIS Online | Leaflet `^1.9.4` | Pemetaan titik bencana WGS84, *basemap switcher* (OSM, Satelit, Topografi, Dark GIS), & *coordinate picker* |
| **Visualisasi Grafik** | Chart.js | `^4.6.1` | Grafik garis tren 12 bulan, diagram donat komposisi bencana, & grafik batang 15 kecamatan |
| **Cetak Dokumen PDF** | Laravel DomPDF (`barryvdh/laravel-dompdf`) | `^3.1` | Cetak laporan tunggal (A4 Portrait) & rekapitulasi (A4 Landscape) memakai logo JPEG bebas GD + *fail-safe print fallback* |
| **Ekspor Spreadsheet** | Maatwebsite Laravel Excel (*PhpSpreadsheet*) | `^4.0` | Ekspor rekapitulasi kejadian dan matriks silang 15 kecamatan ke berkas `.xlsx` |
| **Basis Data** | SQLite 3 (Eloquent ORM) | SQLite `3` | Penyimpanan relasional ringan & portabel (kompatibel migrasi ke MySQL/PostgreSQL) |
| **Pengujian & VCS** | PHPUnit, Skrip Uji Sistem, Git & GitHub | PHPUnit `^12.5` | Pengujian integrasi otomatis (15 skenario inti) & manajemen versi kode |
| **Cloud Deployment** | Vercel Serverless PHP (`vercel-php@0.7.1`) | Production | Publikasi daring otomatis (*CI/CD* dari GitHub `main`) dengan sinkronisasi basis data `/tmp` berbasis *hash* |

---

## 3. DIAGRAM ENTITY-RELATIONSHIP (ERD)

Berikut adalah rancangan struktur relasi 9 tabel basis data aplikasi:

```mermaid
erDiagram
    USERS ||--o{ KEJADIAN : "mencatat / menginput"
    JENIS_KEJADIAN ||--o{ KEJADIAN : "mengklasifikasikan"
    KECAMATAN ||--o{ KELURAHAN : "membawahi"
    KECAMATAN ||--o{ KEJADIAN : "lokasi kecamatan"
    KELURAHAN ||--o{ KEJADIAN : "lokasi kelurahan"
    KEJADIAN ||--o{ FOTO_KEJADIAN : "memiliki dokumentasi"
    KEJADIAN ||--o{ KEJADIAN_INSTANSI : "melibatkan"
    INSTANSI_PENDUKUNG ||--o{ KEJADIAN_INSTANSI : "terlibat dalam"

    PENGATURAN_INSTANSI {
        int id PK
        string nama_pemda
        string nama_instansi
        string singkatan
        string nama_pimpinan
        string nip_pimpinan
        string jabatan_pimpinan
        text alamat
        string kontak
        string email
        string website
        string logo_path
    }

    USERS {
        int id PK
        string name
        string email "UK"
        string password
        enum role "admin, petugas, pimpinan"
        string jabatan
        string no_hp
        boolean status_aktif
    }

    JENIS_KEJADIAN {
        int id PK
        string nama
        string slug "UK"
        string warna
        string ikon
        text keterangan
    }

    KECAMATAN {
        int id PK
        string nama_kecamatan
        string kode_wilayah
    }

    KELURAHAN {
        int id PK
        int kecamatan_id FK
        string nama_kelurahan
        string kode_pos
    }

    INSTANSI_PENDUKUNG {
        int id PK
        string nama_instansi
        string kontak
    }

    KEJADIAN {
        int id PK
        string nomor_laporan "UK"
        date tanggal_kejadian
        time jam_kejadian
        time jam_selesai
        int jenis_kejadian_id FK
        int kecamatan_id FK
        int kelurahan_id FK
        text lokasi_detail
        decimal latitude
        decimal longitude
        text kronologi
        text tindakan
        int jumlah_personel
        decimal luas_terbakar_ha
        int korban_meninggal
        int korban_luka
        int kk_terdampak
        int jiwa_terdampak
        string detail_hewan
        text kerusakan_fasilitas
        enum status "Dalam Penanganan, Selesai"
        text catatan_status
        string sumber_informasi
        int user_id FK
        datetime deleted_at "Soft Delete"
    }

    FOTO_KEJADIAN {
        int id PK
        int kejadian_id FK
        string file_path
        string caption
    }

    KEJADIAN_INSTANSI {
        int kejadian_id FK
        int instansi_pendukung_id FK
    }
```

---

## 4. ALUR KERJA SISTEM (*WORKFLOW DIAGRAM*)

### 4.1 Alur Informasi Publik & Layanan Darurat
```mermaid
flowchart LR
    A[Masyarakat Kota Pekanbaru] --> B[Buka Portal Publik BPBD '/']
    B --> C1[Pantau Peta Geoportal & Status Penanganan]
    B --> C2[Lihat Statistik & Laporan Kejadian Terkini]
    B --> C3[Klik Tombol SOS Call 112 / WhatsApp 0811-7651-464]
    C3 --> D[Laporan Masuk ke Posko PUSDALOPS-PB 24/7]
```

### 4.2 Alur Otorisasi & Input Kejadian oleh Petugas Lapangan
```mermaid
flowchart TD
    A[Petugas TRC / Admin IT] --> B[Buka Gerbang Login Khusus '/login']
    B --> C{Verifikasi Kredensial & Status Aktif}
    C -->|Gagal / Nonaktif| B
    C -->|Berhasil| D[Masuk Dashboard Geoportal]
    D --> E[Pilih 'Input Kejadian Baru']
    E --> F[Sistem Generate No: BPBD-PKU/YYYY/MM/XXXX]
    F --> G[Pilih Jenis Bencana, Kecamatan, & Kelurahan]
    G --> H[Tentukan Titik TKP: Klik/Seret Pin Peta, Satelit, GPS, atau Koordinat Manual]
    H --> I[Isi Kronologi, Tindakan TRC, Mitra, & Dampak Korban/Luas Ha]
    I --> J[Unggah Multi-Foto Dokumentasi Maks. 5 Foto Ber-caption]
    J --> K{Validasi Sisi Server}
    K -->|Input Belum Lengkap| I
    K -->|Valid| L[Tersimpan di Database & Sinkron ke Peta Publik/Dashboard]
    L --> M[Tampilkan Halaman Sukses: 'Tambah Lagi' atau 'Cetak Laporan PDF']
```

### 4.3 Alur Rekapitulasi & Pelaporan Eksekutif
```mermaid
flowchart LR
    A[Database Pusdalops] --> B[Modul Rekapitulasi '/rekap']
    B --> C{Pilih Periode Analisis}
    C -->|Harian| D1[Rekap Tanggal Terpilih]
    C -->|Bulanan| D2[Matriks Silang 15 Kecamatan x Jenis Bencana]
    C -->|Tahunan| D3[Statistik Akumulatif Tahunan]
    C -->|Kustom| D4[Rentang Tanggal Bebas]
    D1 & D2 & D3 & D4 --> E[Pilihan Keluaran Dokumen]
    E -->|Ekspor Data| F[File Excel Native .xlsx]
    E -->|Cetak Resmi| G[Dokumen PDF A4 Landscape Standar DIBI BNPB]
    F & G --> H[Pengesahan Kepala Pelaksana BPBD Kota Pekanbaru]
    H --> I[Pelaporan ke Walikota Pekanbaru / BNPB]
```

---

## 5. MATRIKS HAK AKSES PENGGUNA (*RBAC MATRIX*)

Sistem menerapkan pemisahan hak akses ketat bagi publik (*guest*) dan 3 peran internal (*Admin IT*, *Petugas TRC*, dan *Pimpinan BPBD*):

| Modul / Fitur Aplikasi | Publik (*Guest*) | Admin IT | Petugas TRC | Pimpinan BPBD |
| :--- | :---: | :---: | :---: | :---: |
| **Portal Publik, Statistik, & Peta Publik (`/`)** | Akses Penuh | Akses Penuh | Akses Penuh | Akses Penuh |
| **Layanan Darurat Call 112 & WA Pusdalops** | Akses Penuh | Akses Penuh | Akses Penuh | Akses Penuh |
| **Pendaftaran Akun Mandiri (`/register`)** | Dinonaktifkan | Dikelola via Admin | Dinonaktifkan | Dinonaktifkan |
| **Dashboard Geoportal & Grafik Eksekutif** | Ditolak (Login) | Lihat | Lihat | Lihat |
| **Daftar & Detail Laporan Kejadian** | Ditolak (Login) | Lihat | Lihat | Lihat |
| **Input Laporan, Pin Peta, & Upload Foto** | Ditolak (Login) | Buat | Buat | Ditolak (403) |
| **Edit Laporan Kejadian** | Ditolak (Login) | Semua Laporan | Milik Sendiri | Ditolak (403) |
| **Hapus Laporan (*Soft Delete*) & Hapus Foto** | Ditolak (Login) | Semua Laporan | Milik Sendiri | Ditolak (403) |
| **Rekapitulasi Berkala & Matriks 15 Kecamatan** | Ditolak (Login) | Akses Penuh | Akses Penuh | Akses Penuh |
| **Ekspor Excel (`.xlsx`) & Cetak PDF Resmi** | Ditolak (Login) | Unduh & Cetak | Unduh & Cetak | Unduh & Cetak |
| **Pengaturan Profil & Ubah Kata Sandi Sendiri** | Ditolak (Login) | Akses Penuh | Akses Penuh | Akses Penuh |
| **Manajemen Pengguna (*Users CRUD & Status*)** | Ditolak (Login) | Akses Penuh | Ditolak (403) | Ditolak (403) |
| **Master Data (Jenis, Mitra Instansi, Wilayah)** | Ditolak (Login) | Akses Penuh | Ditolak (403) | Ditolak (403) |
| **Pengaturan Instansi, Kop Surat & Penandatangan** | Ditolak (Login) | Akses Penuh | Ditolak (403) | Ditolak (403) |

---

## 6. DAFTAR MATRIKS ROUTE APLIKASI (*ROUTING MATRIX*)

| HTTP Method | Alamat URL (*URI*) | Nama Route (*Route Name*) | Controller & Aksi | Middleware Proteksi |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `welcome` | `DashboardController@welcome` | Publik (*Guest / Auth*) |
| `GET` | `/login` | `login` | `AuthenticatedSessionController@create` | `guest` |
| `POST` | `/login` | `login` | `AuthenticatedSessionController@store` | `guest` (Rate Limit 5x) |
| `GET/POST` | `/register` | `register` | Redirect ke `/login` (Pendaftaran Mandiri Dinonaktifkan) | `guest` |
| `POST` | `/logout` | `logout` | `AuthenticatedSessionController@destroy` | `auth` |
| `GET` | `/dashboard` | `dashboard` | `DashboardController@index` | `auth`, `role:admin,petugas,pimpinan` |
| `GET` | `/kejadian` | `kejadian.index` | `KejadianController@index` | `auth`, `role:admin,petugas,pimpinan` |
| `GET` | `/kejadian/detail/{id}` | `kejadian.show` | `KejadianController@show` | `auth`, `role:admin,petugas,pimpinan` |
| `GET` | `/kejadian/sukses/{id}` | `kejadian.success` | `KejadianController@success` | `auth`, `role:admin,petugas,pimpinan` |
| `GET` | `/kejadian/tambah` | `kejadian.create` | `KejadianController@create` | `auth`, `role:admin,petugas` |
| `POST` | `/kejadian` | `kejadian.store` | `KejadianController@store` | `auth`, `role:admin,petugas` |
| `GET` | `/kejadian/edit/{id}` | `kejadian.edit` | `KejadianController@edit` | `auth`, `role:admin,petugas` |
| `PUT` | `/kejadian/{id}` | `kejadian.update` | `KejadianController@update` | `auth`, `role:admin,petugas` |
| `DELETE` | `/kejadian/{id}` | `kejadian.destroy` | `KejadianController@destroy` | `auth`, `role:admin,petugas` |
| `DELETE` | `/kejadian/foto/{id}` | `kejadian.foto.destroy` | `KejadianController@hapusFoto` | `auth`, `role:admin,petugas` |
| `GET` | `/rekap` | `rekap.index` | `RekapController@index` | `auth`, `role:admin,petugas,pimpinan` |
| `GET` | `/rekap/excel` | `rekap.excel` | `RekapController@exportExcel` | `auth`, `role:admin,petugas,pimpinan` |
| `GET` | `/laporan/pdf` | `laporan.pdf-menu` | `LaporanPdfController@menu` | `auth`, `role:admin,petugas,pimpinan` |
| `GET` | `/laporan/pdf/kejadian/{id}` | `laporan.pdf-single` | `LaporanPdfController@singlePdf` | `auth`, `role:admin,petugas,pimpinan` |
| `GET` | `/laporan/pdf/rekap` | `laporan.pdf-rekap` | `LaporanPdfController@rekapPdf` | `auth`, `role:admin,petugas,pimpinan` |
| `GET` | `/profile` | `profile.edit` | `ProfileController@edit` | `auth`, `role:admin,petugas,pimpinan` |
| `PATCH` | `/profile` | `profile.update` | `ProfileController@update` | `auth`, `role:admin,petugas,pimpinan` |
| `DELETE` | `/profile` | `profile.destroy` | `ProfileController@destroy` | `auth`, `role:admin,petugas,pimpinan` |
| `GET` | `/admin/users` | `admin.users.index` | `UserController@index` | `auth`, `role:admin` |
| `POST` | `/admin/users` | `admin.users.store` | `UserController@store` | `auth`, `role:admin` |
| `PUT` | `/admin/users/{id}` | `admin.users.update` | `UserController@update` | `auth`, `role:admin` |
| `DELETE` | `/admin/users/{id}` | `admin.users.destroy` | `UserController@destroy` | `auth`, `role:admin` |
| `POST` | `/admin/users/{id}/toggle-status` | `admin.users.toggle-status` | `UserController@toggleStatus` | `auth`, `role:admin` |
| `GET` | `/admin/master` | `admin.master.index` | `MasterDataController@index` | `auth`, `role:admin` |
| `POST/PUT/DELETE` | `/admin/master/jenis/{id?}` | `admin.master.jenis.*` | `MasterDataController@store/update/destroyJenis` | `auth`, `role:admin` |
| `POST/PUT/DELETE` | `/admin/master/instansi/{id?}` | `admin.master.instansi.*` | `MasterDataController@store/update/destroyInstansi` | `auth`, `role:admin` |
| `POST/DELETE` | `/admin/master/kelurahan/{id?}` | `admin.master.kelurahan.*` | `MasterDataController@store/destroyKelurahan` | `auth`, `role:admin` |
| `GET` | `/admin/pengaturan` | `admin.pengaturan.index` | `PengaturanInstansiController@index` | `auth`, `role:admin` |
| `PUT` | `/admin/pengaturan` | `admin.pengaturan.update` | `PengaturanInstansiController@update` | `auth`, `role:admin` |

---

## 7. DATA WILAYAH RESMI PEMKO PEKANBARU (PERDA NO. 2 TAHUN 2020)

Sebagai landasan validitas data administratif dan geospasial, sistem mengacu pada data resmi **15 Kecamatan Kota Pekanbaru** hasil penataan dan pemekaran wilayah berdasarkan **Peraturan Daerah (Perda) Kota Pekanbaru Nomor 2 Tahun 2020**:

1. **Kecamatan Binawidya** *(Pemekaran Tampan)*
2. **Kecamatan Bukit Raya**
3. **Kecamatan Kulim** *(Pemekaran Tenayan Raya)*
4. **Kecamatan Lima Puluh**
5. **Kecamatan Marpoyan Damai**
6. **Kecamatan Payung Sekaki**
7. **Kecamatan Pekanbaru Kota**
8. **Kecamatan Rumbai**
9. **Kecamatan Rumbai Barat** *(Pemekaran Rumbai Pesisir)*
10. **Kecamatan Rumbai Timur** *(Pemekaran Rumbai Pesisir)*
11. **Kecamatan Sail**
12. **Kecamatan Senapelan**
13. **Kecamatan Sukajadi**
14. **Kecamatan Tenayan Raya**
15. **Kecamatan Tuah Madani** *(Pemekaran Tampan)*

---

## 8. KONFIGURASI IDENTITAS INSTANSI & SERAH TERIMA OPERASIONAL

Seluruh identitas dinas pada kop surat PDF, berkas ekspor Excel, halaman publik, dan saluran kedaruratan telah diselaraskan dengan data resmi **BPBD Kota Pekanbaru** (dan dapat diperbarui sewaktu-waktu melalui menu **Administrasi → Pengaturan Kop & Pimpinan**):

* **Nama Instansi**: Badan Penanggulangan Bencana Daerah (BPBD) Kota Pekanbaru
* **Alamat Kantor / Posko Induk**: Jl. Mustafa Sari No. 1, Tangkerang Selatan, Kec. Bukit Raya, Kota Pekanbaru, Riau 28126
* **Saluran Darurat 24/7**: Call Center **112** & WhatsApp Pusdalops **`0811-7651-464`**
* **Email Dinas**: `bpbd@pekanbaru.go.id`
* **Pejabat Penandatangan Resmi**: **Dr. Yuliarso, S.STP., M.Si** — Kepala Pelaksana BPBD Kota Pekanbaru (`NIP. 19780721 199711 1 001`)
* **Manajemen Kredensial Akun**: Demi keamanan operasional, seluruh kredensial akun resmi (*Admin IT*, *Petugas TRC*, dan *Pimpinan BPBD*) tidak ditampilkan pada antarmuka publik/login dan diserahkan secara tertutup melalui berita acara serah terima kepada pihak BPBD Kota Pekanbaru.

---

## 9. HASIL PENGUJIAN SISTEM (*TEST RESULT*)

Pengujian integrasi dilakukan secara otomatis menggunakan skrip `run_all_tests.php` yang memverifikasi 15 skenario fungsional inti sistem:

```text
=================================================================
               LAPORAN HASIL PENGUJIAN SISTEM BPBD               
=================================================================
KATEGORI             | MODUL PENGUJIAN                  | STATUS      
-----------------------------------------------------------------
Autentikasi & Akun   | Akun Petugas TRC aktif & terveri | LULUS (PASS)
Autentikasi & Akun   | Akun Admin IT aktif & memiliki h | LULUS (PASS)
Autentikasi & Akun   | Akun Pimpinan BPBD aktif & berst | LULUS (PASS)
Kejadian Bencana     | Generator nomor registrasi forma | LULUS (PASS)
Kejadian Bencana     | Simpan laporan kejadian baru den | LULUS (PASS)
Kejadian Bencana     | Halaman Detail Kejadian menampil | LULUS (PASS)
Dashboard Eksekutif  | Agregasi 4 kartu metrik utama    | LULUS (PASS)
Dashboard Eksekutif  | Chart.js data tren bulanan, keca | LULUS (PASS)
Dashboard Eksekutif  | Peta Sebaran Spasial Marker Koor | LULUS (PASS)
Rekapitulasi         | Matriks silang 15 Kecamatan x 8  | LULUS (PASS)
Ekspor Excel (.xlsx) | PhpSpreadsheet generate valid bi | LULUS (PASS)
Cetak PDF Resmi      | Lembar Kejadian Tunggal (A4 Port | LULUS (PASS)
Cetak PDF Resmi      | Rekapitulasi Berkala Lanskap (A4 | LULUS (PASS)
Administrasi Admin   | Pengaturan instansi tersinkron k | LULUS (PASS)
Administrasi Admin   | Proteksi keamanan hapus akun dir | LULUS (PASS)
=================================================================
Total Pengujian: 15 | Lulus: 15 | Gagal: 0
Status Kualitas: SEMUA PENGUJIAN LULUS 100% (STABIL)
=================================================================
```

Selain pengujian integrasi otomatis di atas, telah dilakukan pula verifikasi antarmuka dan kompatibilitas produksi:
1. **Responsivitas Multi-Perangkat**: Tata letak *navbar*, *mobile drawer*, *hero slider*, tabel, dan peta Geoportal telah teruji rapi pada layar *desktop/laptop* (1366px–1920px) maupun *smartphone* (360px+).
2. **Stabilitas WebGIS Tanpa API Key**: Peta interaktif pada Portal Publik, Dashboard Geoportal, serta Formulir Input & Edit Kejadian menggunakan *tile* OpenStreetMap dan Esri ArcGIS Online bebas batas API Key, lengkap dengan pin kustom dan pengalih *basemap*.
3. **Ketahanan Cetak PDF di Lingkungan Cloud Serverless**: Kop surat menggunakan aset JPEG murni tanpa ketergantungan ekstensi PHP GD, disertai *fallback* cetak peramban presisi agar dokumen selalu dapat dicetak dan disimpan sebagai PDF.

Aplikasi telah terverifikasi aman, stabil, responsif, dan siap diserahterimakan kepada pihak **Badan Penanggulangan Bencana Daerah (BPBD) Kota Pekanbaru**.
