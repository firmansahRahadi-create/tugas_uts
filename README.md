# Sistem Manajemen Data Mahasiswa (CRUD)

Aplikasi berbasis web sederhana untuk mengelola data mahasiswa (Tambah, Tampil, Edit, Hapus) menggunakan PHP, MySQL, dan Bootstrap 5. Aplikasi ini mendukung pengunggahan foto profil mahasiswa.

## Fitur Utama
- **Create**: Menambah data mahasiswa beserta foto.
- **Read**: Menampilkan daftar mahasiswa dalam tabel yang rapi.
- **Update**: Mengubah data mahasiswa dan memperbarui foto.
- **Delete**: Menghapus data mahasiswa serta file foto dari server.
- **Responsive Design**: Tampilan modern menggunakan Bootstrap 5.

## Persyaratan Sistem
- Laragon atau XAMPP (PHP 7.4 ke atas)
- Web Browser (Chrome/Edge)
- MySQL Database

## Cara Instalasi

1. **Siapkan Database**
   - Buka `phpMyAdmin`.
   - Buat database baru dengan nama `db_kampus`.
   - Jalankan query SQL berikut:
     ```sql
     CREATE TABLE mahasiswa (
         id INT AUTO_INCREMENT PRIMARY KEY,
         nim VARCHAR(20) NOT NULL,
         nama VARCHAR(100) NOT NULL,
         jurusan VARCHAR(50) NOT NULL,
         foto VARCHAR(255) NOT NULL
     );
     ```

2. **Siapkan Folder Proyek**
   - Letakkan folder proyek `UTS` di dalam direktori `C:\laragon\www\` atau `C:\xampp\htdocs\`.
   - **PENTING**: Pastikan di dalam folder proyek terdapat folder bernama `uploads`. Jika belum ada, buatlah secara manual untuk menampung file foto.

3. **Konfigurasi Koneksi**
   - Buka file `koneksi.php` dan sesuaikan username/password database jika perlu (Default: user `root`, password kosong).

4. **Jalankan Aplikasi**
   - Buka browser dan akses: `http://localhost/UTS/index.php` atau `http://uts.test/` jika menggunakan Laragon.

## Struktur File
- `index.php` - Halaman utama (Daftar Mahasiswa).
- `form.php` - Halaman input/edit data.
- `proses.php` - Logika pengolahan data ke database.
- `hapus.php` - Logika penghapusan data.
- `koneksi.php` - Pengaturan koneksi database.
- `uploads/` - Folder penyimpanan file foto.

## Penulis
- **Nama**: Firmansah Rahadi
- **Kampus**: Universitas Muhammadiyah Sukabumi