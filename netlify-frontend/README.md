# SIMON-TM Netlify Frontend Client

Dokumentasi ini menjelaskan langkah-langkah untuk mengunggah halaman frontend ini ke **Netlify** dan menghubungkannya dengan API Server Laravel Anda.

Klien frontend ini terdiri dari 2 file utama:
1. `index.html` — Halaman Beranda (Landing Page) premium dengan pencarian status antrean interaktif dan rangkuman statistik real-time.
2. `monitor.html` — Layar Monitor Antrean utama bengkel untuk menampilkan antrean secara terperinci.

---

## Langkah 1: Pengaturan URL API & Backend
Sebelum mengunggah, Anda perlu menyesuaikan URL API agar mengarah ke Server API Laravel Anda yang aktif.
1. Buka file `index.html` dan `monitor.html`.
2. Cari bagian JavaScript di bagian bawah masing-masing file (bagian Configuration).
3. Ubah nilai variabel `BACKEND_URL` sesuai dengan alamat backend Anda:
   * **Pengujian Lokal**: `const BACKEND_URL = 'http://localhost:8000';` (Backend berjalan di komputer Anda).
   * **Produksi/Hosting Publik**: `const BACKEND_URL = 'https://domain-api-anda.com';` (Setelah backend diunggah ke internet).

---

## Langkah 2: Unggah ke Netlify
Netlify mempermudah penyebaran situs web statis dalam hitungan detik.
1. Masuk/Daftar ke [Netlify Console](https://app.netlify.com).
2. Pergi ke bagian **Sites**.
3. Di bagian paling bawah halaman, cari area **"Drag and drop your site folder here"** (Seret folder situs Anda ke sini).
4. Seret dan taruh **seluruh folder `netlify-frontend`** (yang berisi `index.html` dan `monitor.html`) ke area drop tersebut.
5. Netlify akan secara otomatis memproses dan merilis situs Anda! Anda akan langsung diberikan link gratis (misalnya: `https://simon-tm-bengkel.netlify.app`).

---

## Fitur Halaman Frontend:
* **Halaman Beranda (Landing Page) Interaktif (`index.html`)**:
  * Desain premium dengan dark mode bertema Netlify.
  * Pencarian status antrean menggunakan plat nomor atau nomor tiket secara langsung, lengkap dengan kalkulator jumlah kendaraan di depan antrean.
  * Dashboard statistik real-time (Total Antrean, Menunggu, Sedang Servis, Selesai).
* **Layar Monitor Antrean (`monitor.html`)**:
  * Papan monitor antrean detail yang melakukan auto-refresh setiap 10 detik.
  * Menampilkan kendaraan yang sedang diservis secara mencolok.
  * Pencarian dan pemfilteran antrean instan di tempat.
