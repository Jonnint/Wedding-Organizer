# Auralite - Wedding Organizer Website 💍✨

Halo! Ini adalah project website **Auralite Wedding Organizer** yang dibuat menggunakan **Laravel** dan **Tailwind CSS**. Website ini berfungsi untuk memudahkan pelanggan melihat pricelist, memesan paket pernikahan, dan juga memiliki dashboard khusus untuk admin mengelola pesanan.

---

## 🌟 Fitur Website

### 👤 Bagian Pengguna (Customer)
1. **Beranda & Tentang Kami** - Melihat info singkat tentang Auralite dan galeri pernikahan.
2. **Pricelist (Layanan)** - Melihat daftar paket pernikahan (Sundanese Amethyst, Balinese Onyx, Javanese Emerald) lengkap dengan harga dan detailnya.
3. **Pemesanan Paket** - Melakukan pemesanan paket dan mengupload bukti pembayaran.
4. **Pesanan Saya** - Mengecek status pesanan (apakah masih pending, disetujui, atau ditolak).

### 👑 Bagian Admin (Dashboard)
1. **Data Pesanan** - Melihat semua pesanan masuk dari pelanggan dan mengubah statusnya (Terima/Tolak).
2. **Pembayaran** - Mengecek bukti transfer yang diupload pelanggan.
3. **Data Customer** - Melihat daftar akun pelanggan yang sudah mendaftar di website.

---

## 🛠️ Persiapan Sebelum Menjalankan Project

Pastikan di laptop / komputermu sudah ter-install aplikasi berikut:
- **XAMPP** (Untuk menjalankan PHP dan database MySQL).
- **Composer** (Untuk mendownload library bawaan Laravel).
- **Node.js** (Untuk mengurus tampilan CSS/JS dari Tailwind & Vite).

---

## 🚀 Cara Menjalankan Website (Instalasi)

Ikuti langkah-langkah simpel di bawah ini secara berurutan:

1. **Taruh Folder Project**
   Pastikan folder project ini (`aurelitev1`) berada di dalam folder `C:\xampp\htdocs\`.

2. **Buka Terminal / CMD**
   Buka terminal di dalam folder project ini. (Kalau pakai VS Code, tinggal klik menu `Terminal -> New Terminal`).

3. **Install Library PHP**
   Ketik perintah ini di terminal dan tekan Enter:
   ```bash
   composer install
   ```

4. **Siapkan File Konfigurasi (.env)**
   - Cari file bernama `.env.example` lalu copy-paste dan ubah namanya jadi `.env`.
   - Buka file `.env` tersebut, cari tulisan `DB_DATABASE=`, lalu ubah namanya terserah kamu (contoh: `DB_DATABASE=aurelite_db`).
   - Ketik perintah ini di terminal:
     ```bash
     php artisan key:generate
     ```

5. **Buat Database**
   - Buka aplikasi XAMPP, klik **Start** pada Apache dan MySQL.
   - Buka browser, ketik `http://localhost/phpmyadmin/`.
   - Bikin database baru sesuai nama yang kamu tulis di file `.env` tadi (contoh: `aurelite_db`).

6. **Buat Tabel di Database**
   Ketik perintah ini di terminal untuk otomatis membuat tabel:
   ```bash
   php artisan migrate
   ```

7. **Install Library Tampilan (Node.js)**
   Ketik perintah ini di terminal:
   ```bash
   npm install
   ```

8. **Nyalakan Tampilan (Vite)**
   Agar desain CSS-nya muncul dengan rapi, biarkan perintah ini **tetap berjalan** di terminal (jangan ditutup):
   ```bash
   npm run dev
   ```

9. **Jalankan Website**
   Buka terminal *baru* lagi (biarkan terminal sebelumnya tetap jalan), lalu ketik:
   ```bash
   php artisan serve
   ```

🎉 **Selesai!** Sekarang kamu bisa buka browser dan ketik alamat: `http://127.0.0.1:8000`

---

## 💡 Info Tambahan
- Untuk mencoba fitur pemesanan, silakan daftar / register akun baru terlebih dahulu dari menu website.
- Jika ingin login sebagai **Admin**, pastikan pada database (tabel `users`), kolom `role` akun kamu sudah diubah menjadi `admin`.

**Selamat Belajar & Ngoding! 🚀**
