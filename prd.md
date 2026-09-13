# PRODUCT REQUIREMENTS DOCUMENT (PRD)
## Sistem Inventori Berbasis Web dengan Metode Reorder Point (ROP)
### PT. Vika Putri

---

## 3. Ruang Lingkup Sistem
Sistem mencakup:
- Pengelolaan data bahan baku dan supplier  
- Transaksi stok masuk dan keluar  
- Perhitungan ROP otomatis  
- Dashboard monitoring berbasis grafik  
- Notifikasi stok minimum melalui Email & WhatsApp  

---

## 4. Stakeholder
- **Admin** → Pengelola dan pengguna utama sistem  

---

## 5. Fitur Utama Sistem

### 5.1 Dashboard Interaktif (Fitur Unggulan)
Dashboard menyajikan data inventori dalam bentuk grafik real-time yang informatif.

**Komponen:**
- Grafik jumlah stok barang  
- Grafik stok masuk vs keluar  
- Status kondisi stok (Aman, Warning, Kritis)  
- Ringkasan data (total stok, transaksi)  
- Top penggunaan bahan baku  

**Manfaat:**
- Monitoring cepat dan visual  
- Mendukung pengambilan keputusan  

---

### 5.2 Notifikasi Stok Minimum Otomatis (Fitur Unggulan)
Sistem mengirim notifikasi otomatis ketika stok mencapai batas minimum (ROP).

**Media Notifikasi:**
- Email  
- WhatsApp (API/Gateway)

**Penerima:**
- Admin  

**Isi Notifikasi:**
- Nama barang  
- Sisa stok  
- Nilai ROP  
- Rekomendasi reorder  

---

### 5.3 Manajemen Data Master
- Data bahan baku (CRUD)  
- Data supplier (CRUD)  

---

### 5.4 Transaksi Stok
- Stok masuk  
- Stok keluar  
- Update stok otomatis  

---

### 5.5 Laporan
- Laporan stok  
- Laporan transaksi  
- Riwayat aktivitas  

---

## 6. Metode Perhitungan Sistem (ROP)

**Rumus:**
ROP = (d × L) + SS

Keterangan:
- d = rata-rata pemakaian  
- L = lead time  
- SS = safety stock  

---

## 7. Alur Kerja Sistem
1. Admin login ke sistem  
2. Mengelola data bahan baku dan supplier  
3. Menginput transaksi stok masuk dan keluar  
4. Sistem memperbarui stok secara otomatis  
5. Sistem menghitung nilai ROP  
6. Jika stok ≤ ROP → sistem mengirim notifikasi ke admin  
7. Dashboard menampilkan kondisi stok secara real-time  
8. Admin melakukan keputusan pemesanan ulang  

---

## 8. Hak Akses Sistem
Sistem hanya memiliki satu jenis pengguna yaitu **Admin**, dengan hak akses penuh terhadap seluruh fitur sistem.

**Hak Akses Admin:**
- Mengelola data bahan baku dan supplier (CRUD)  
- Mengelola transaksi stok masuk dan keluar  
- Mengakses dashboard  
- Melihat laporan  
- Mengatur parameter ROP  
- Menerima notifikasi stok minimum  
- Melihat histori aktivitas  

---

## 9. Kebutuhan Fungsional

| No | Fitur | Deskripsi |
|----|------|----------|
| 1 | Login | Autentikasi admin |
| 2 | Kelola Bahan Baku | CRUD data barang |
| 3 | Kelola Supplier | CRUD supplier |
| 4 | Stok Masuk | Input barang masuk |
| 5 | Stok Keluar | Input barang keluar |
| 6 | Dashboard | Grafik interaktif |
| 7 | Perhitungan ROP | Otomatis |
| 8 | Notifikasi | Email & WhatsApp |
| 9 | Laporan | Generate laporan |
| 10 | Activity Log | Histori aktivitas |

---

## 10. Kebutuhan Non-Fungsional

### Performance
- Sistem real-time  
- Respon < 3 detik  

### Security
- Authentication login  
- Proteksi akses sistem  

### Usability
- UI sederhana (AdminLTE)  
- User-friendly  

### Reliability
- Data tersimpan aman  
- Backup berkala  

---

## 11. Teknologi yang Digunakan
- **Backend**: PHP  
- **Framework**: CodeIgniter 4  
- **Frontend Template**: AdminLTE  
- **Database**: MySQL  
- **Integrasi**: Email SMTP & WhatsApp API  
- **Metode Pengembangan**: Waterfall  

---

## 12. Indikator Keberhasilan
- Tidak terjadi stockout  
- Akurasi data meningkat  
- Monitoring real-time berjalan  
- Notifikasi otomatis berfungsi  
- Sistem mudah digunakan oleh admin  

---

## 13. Risiko dan Mitigasi

| Risiko | Mitigasi |
|--------|----------|
| Kesalahan input | Validasi sistem |
| Notifikasi gagal | Gunakan API stabil |
| Sistem down | Backup & maintenance |

---

## Kesimpulan
Sistem ini dirancang dengan keunggulan utama:
1. Dashboard interaktif berbasis grafik untuk monitoring real-time  
2. Notifikasi otomatis (Email & WhatsApp) berbasis ROP  

Dengan penggunaan CodeIgniter 4 dan AdminLTE, sistem diharapkan mampu meningkatkan efisiensi dan akurasi dalam pengelolaan inventori secara terpusat oleh satu pengguna (Admin).