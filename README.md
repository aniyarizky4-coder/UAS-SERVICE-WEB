# Sistem Peminjaman Buku API

## Deskripsi Singkat
Sistem **Peminjaman Buku** ini adalah aplikasi berbasis API yang memungkinkan pengguna untuk **meminjam** dan **mengembalikan** buku dari perpustakaan. API ini menggunakan **JWT** untuk autentikasi dan menyediakan berbagai endpoint untuk mengelola buku, peminjaman, dan pengembalian buku. Pengguna dapat meminjam buku berdasarkan QR Code yang dihasilkan untuk setiap buku yang tersedia, serta dapat melihat riwayat peminjaman mereka.

### **Tujuan Sistem**
- Menyediakan sistem peminjaman buku yang efisien melalui API.
- Mempermudah pengguna dalam mengakses dan meminjam buku dari perpustakaan menggunakan API berbasis RESTful.
- Mengelola stok buku secara otomatis dengan mengurangi stok buku saat dipinjam dan menambahkannya kembali setelah dikembalikan.
- Menyediakan autentikasi dengan menggunakan **JWT** untuk mengamankan setiap endpoint yang memerlukan login.

---

## **Cara Menjalankan Sistem**

### 1. **Clone Repositori**
Clone repositori proyek ini ke komputer lokal Anda:
```bash
git clone https://github.com/username/nama-repo.git
cd nama-repo

```

### 2. **Install Dependensi**
Instal dependensi menggunakan Composer:
```bash
composer install
```

### 3. **Konfigurasi .env dan Migrasi Database**
Migrasi database menggunakan perintah:
```bash
cp .env.example .env
```

```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=peminjaman_buku
DB_USERNAME=root
DB_PASSWORD=
```
```bash
php artisan key:generate
```

```bash
php artisan migrate
```

### 4. **Jalankan Sistem**
Jalankan sistem menggunakan perintah:
```bash
php artisan serve
```

### 5. **Akses Sistem**
Akses sistem melalui URL: http://localhost:8000

### 6. **Dokumentasi API**
Dokumentasi API dapat ditemukan di: 

---

## **Fitur Sistem**

### **Buku**

- Menampilkan daftar buku yang tersedia.
- Menambahkan buku baru.
- Mengubah informasi buku.
- Menghapus buku.
- Generate QR Code untuk buku.
- Melihat riwayat peminjaman buku.

### **Peminjaman**

- Meminjam buku berdasarkan QR Code.
- Melihat riwayat peminjaman.
- Mengembalikan buku.
- Melihat riwayat pengembalian buku.
- Melihat buku yang sedang dipinjam.
- Melihat buku yang tersedia.
- Melihat buku yang sedang dipinjam oleh pengguna tertentu.
- Melihat buku yang tersedia untuk dipinjam oleh pengguna tertentu.
- Melihat riwayat peminjaman oleh pengguna tertentu.

### **Pengembalian**

- Melakukan pengembalian buku.
- Melihat riwayat pengembalian buku.
- Melihat riwayat peminjaman buku yang sedang dipinjam.
- Melihat riwayat peminjaman buku yang sedang dipinjam oleh pengguna tertentu.

### **Autentikasi**

- Registrasi pengguna baru.
- Login pengguna.
- Logout pengguna.
- Mengambil informasi pengguna saat ini.
- Mengubah informasi pengguna.
- Menghapus akun pengguna.
- Mengubah password pengguna.
- Melihat riwayat peminjaman pengguna.
- Melihat riwayat pengembalian pengguna.
- Melihat riwayat peminjaman buku yang sedang dipinjam oleh pengguna tertentu.

# **Informasi Akun Uji Coba**
# Sistem Peminjaman Buku API

## Deskripsi Singkat
Sistem **Peminjaman Buku** ini adalah aplikasi berbasis API yang memungkinkan pengguna untuk **meminjam** dan **mengembalikan** buku dari perpustakaan. API ini menggunakan **JWT** untuk autentikasi dan menyediakan berbagai endpoint untuk mengelola buku, peminjaman, dan pengembalian buku. Pengguna dapat meminjam buku berdasarkan QR Code yang dihasilkan untuk setiap buku yang tersedia, serta dapat melihat riwayat peminjaman mereka.

### **Tujuan Sistem**
- Menyediakan sistem peminjaman buku yang efisien melalui API.
- Mempermudah pengguna dalam mengakses dan meminjam buku dari perpustakaan menggunakan API berbasis RESTful.
- Mengelola stok buku secara otomatis dengan mengurangi stok buku saat dipinjam dan menambahkannya kembali setelah dikembalikan.
- Menyediakan autentikasi dengan menggunakan **JWT** untuk mengamankan setiap endpoint yang memerlukan login.

---

## **Cara Menjalankan Sistem**

### 1. **Clone Repositori**
Clone repositori proyek ini ke komputer lokal Anda:
```bash
git clone https://github.com/username/nama-repo.git
cd nama-repo

```

### 2. **Install Dependensi**
Instal dependensi menggunakan Composer:
```bash
composer install
```

### 3. **Konfigurasi .env dan Migrasi Database**
Migrasi database menggunakan perintah:
```bash
cp .env.example .env
```

```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=peminjaman_buku
DB_USERNAME=root
DB_PASSWORD=
```
```bash
php artisan key:generate
```

```bash
php artisan migrate:fresh --seed
```

### 4. **Jalankan Sistem**
Jalankan sistem menggunakan perintah:
```bash
php artisan serve
```

### 5. **Akses Sistem**
Akses sistem melalui URL: http://localhost:8000



---

## **Informasi Tambahan**

### **Pengembangan**

- **Framework**: Laravel
- **Database**: mysql
- **Autentikasi**: tymon/jwt-auth
- **QR Code**: simplesoftwareio/simple-qrcode

### **Dokumentasi**
nformasi Akun Uji Coba

Untuk menguji API ini, Anda perlu membuat akun siswa di sistem ini. Berikut adalah langkah-langkah untuk mendapatkan token JWT:

Registrasi Akun Siswa:

Endpoint: POST /api/register

Body (JSON):

``` json
{
  "nama": "Siswa Baru",
  "email": "siswa@example.com",
  "password": "password123",
}
```

Login dan Mendapatkan Token JWT:

Endpoint: POST /api/login

Body (JSON):

``` json
{
  "email": "siswa@example.com",
  "password": "password123"
}
```


Setelah login berhasil, Anda akan menerima token JWT yang digunakan untuk autentikasi.


## **Informasi Tambahan**

### **Pengembangan**

- **Framework**: Laravel
- **Database**: mysql
- **Autentikasi**: tymon/jwt-auth
- **QR Code**: simplesoftwareio/simple-qrcode

### 6. **Dokumentasi API**
Dokumentasi API dapat ditemukan di: http://localhost:8000/api-docs
