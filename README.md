Aku rapikan README kamu supaya lebih lengkap, tidak ada langkah yang berulang, dan sesuai dengan proyek Sistem Pengelolaan Parkir Mobil yang ditampilkan dalam video. Bagian database juga aku sesuaikan: dibuat langsung melalui phpMyAdmin, bukan mengimpor `database.sql`.

Berikut README.md yang bisa langsung kamu salin ke Visual Studio Code.

# SISTEM PENGELOLAAN PARKIR MOBIL

Aplikasi Sistem Pengelolaan Parkir Mobil merupakan aplikasi berbasis web yang dibuat untuk membantu proses pencatatan dan pengelolaan kendaraan yang masuk dan keluar dari area parkir. Aplikasi ini dirancang agar pengelolaan data kendaraan, perhitungan biaya parkir, serta pencatatan pendapatan dapat dilakukan dengan lebih mudah dan teratur.

## Teknologi yang Digunakan

Aplikasi ini dikembangkan menggunakan beberapa teknologi berikut:

- **PHP** – Bahasa pemrograman untuk mengelola proses aplikasi.
- **MySQL** – Database untuk menyimpan data kendaraan.
- **HTML** – Membuat struktur halaman web.
- **CSS** – Mengatur tampilan aplikasi.
- **Bootstrap** – Membantu membuat tampilan lebih rapi dan responsif.
- **XAMPP** – Menjalankan server lokal.
- **Visual Studio Code** – Editor untuk menulis dan mengelola kode program.
- **phpMyAdmin** – Mengelola database MySQL.
- **Git dan GitHub** – Mengelola versi kode dan menyimpan project secara online.

## Fitur Aplikasi

Aplikasi Sistem Pengelolaan Parkir Mobil memiliki beberapa fitur utama, yaitu:

1. **Dashboard Parkir**
   Menampilkan informasi dan ringkasan data parkir.

2. **Input Kendaraan Masuk**
   Digunakan untuk memasukkan data kendaraan yang akan parkir.

3. **Proses Kendaraan Keluar**
   Digunakan untuk memproses kendaraan yang selesai parkir.

4. **Perhitungan Biaya Parkir**
   Menghitung biaya parkir berdasarkan proses kendaraan keluar.

5. **Riwayat Kendaraan**
   Menampilkan catatan kendaraan yang telah melakukan proses parkir.

6. **Total Pendapatan**
   Menampilkan jumlah pendapatan dari biaya parkir kendaraan.

## Database

Aplikasi ini menggunakan database MySQL yang dikelola melalui phpMyAdmin.

- Nama database: `db_parkir`
- Nama tabel: `parkir`

Database dibuat secara langsung melalui phpMyAdmin dengan menjalankan perintah SQL sesuai struktur data yang dibutuhkan oleh aplikasi.

Database berfungsi untuk menyimpan dan mengelola informasi kendaraan yang masuk maupun keluar dari area parkir.

## Struktur Project

Project disimpan dalam folder `uas-parkir` di dalam direktori `htdocs` XAMPP.

Beberapa file dan folder yang digunakan dalam project meliputi:

- `assets/` – Menyimpan file pendukung tampilan aplikasi.
- `classes/` – Menyimpan class dan fungsi pengelolaan parkir.
- `config/` – Menyimpan konfigurasi aplikasi dan koneksi database.
- `index.php` – Halaman utama aplikasi.
- `README.md` – Dokumentasi project.

## Cara Menjalankan Aplikasi

Berikut langkah-langkah untuk menjalankan aplikasi:

1. Pastikan XAMPP sudah terinstal di komputer.
2. Buka XAMPP Control Panel.
3. Aktifkan Apache dan MySQL.
4. Simpan folder project `uas-parkir` ke dalam folder `htdocs`.
5. Buka browser dan akses `http://localhost/phpmyadmin`.
6. Buat database dengan nama `db_parkir`.
7. Buat tabel `parkir` melalui perintah SQL sesuai struktur aplikasi.
8. Pastikan konfigurasi koneksi database sudah sesuai.
9. Buka browser dan masukkan alamat `http://localhost/uas-parkir`.

Setelah semua langkah dilakukan, aplikasi dapat dijalankan melalui browser.

## Pengelolaan Project dengan Git dan GitHub

Dalam proses pengembangan aplikasi, Git digunakan untuk mencatat perubahan kode program, sedangkan GitHub digunakan sebagai tempat penyimpanan repository secara online.

Project ini dikelola menggunakan beberapa perintah Git, seperti:

- `git init` – Membuat repository Git.
- `git add .` – Menambahkan perubahan file.
- `git commit -m "pesan"` – Menyimpan perubahan ke dalam riwayat commit.
- `git branch -M main` – Mengatur nama branch utama.
- `git remote add origin` – Menghubungkan project dengan repository GitHub.
- `git push -u origin main` – Mengunggah project ke GitHub.

## Kesimpulan

Sistem Pengelolaan Parkir Mobil merupakan aplikasi berbasis web yang dibuat untuk mempermudah proses pengelolaan kendaraan di area parkir. Dengan menggunakan PHP, MySQL, dan teknologi pendukung lainnya, aplikasi ini dapat membantu pencatatan kendaraan masuk dan keluar, perhitungan biaya parkir, penyimpanan riwayat kendaraan, serta pemantauan pendapatan parkir.

Selain itu, penggunaan Git dan GitHub membantu proses pengelolaan serta dokumentasi project agar lebih terstruktur.
