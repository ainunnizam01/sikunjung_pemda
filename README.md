# SI Kunjung Pemda

Sistem Informasi Layanan Kunjungan Instansi Pemerintahan berbasis **Laravel 13**, **MySQL/MariaDB**, **Bootstrap 5**, dan **DataTables** dengan integrasi REST API v1.

## Fitur Utama
* **Autentikasi & Role-Based Access Control (RBAC):** Pembagian hak akses untuk 3 peran (`admin`, `karyawan`, dan `pemohon`).
* **Panel Admin:** Dashboard ringkasan, CRUD Data Karyawan, verifikasi Pengajuan Kunjungan, CRUD Setting Kunjungan, dan CRUD Daftar Kegiatan.
* **Panel Karyawan:** Dashboard ringkasan, verifikasi Kunjungan Masuk, CRUD Kegiatan Saya, dan CRUD Setting Kunjungan Saya.
* **Panel Pemohon:** Dashboard ringkasan, pengajuan/ubah/hapus Kunjungan Saya (dilengkapi validasi hari aktif, jam layanan, dan kuota), serta Histori Kunjungan.
* **Halaman Publik:** Jadwal Kunjungan Aktif dan Struktur Karyawan.
* **REST API Documentation:** Koleksi Postman tersedia di `docs/SI_Kunjung_Pemda_API.postman_collection.json`.

## Instalasi & Menjalankan Proyek
1. Clone repositori dan install dependency:
   ```bash
   composer install