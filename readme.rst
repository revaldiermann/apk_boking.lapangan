
# Booking Lapangan CI3

Aplikasi booking lapangan berbasis PHP menggunakan CodeIgniter 3 (CI3). Project ini dibuat untuk mempelajari implementasi framework CodeIgniter 3 dengan konsep MVC (Model View Controller), autentikasi, pengelolaan data booking, dan manajemen dashboard.

---

# Teknologi yang Digunakan

* PHP
* CodeIgniter 3
* MySQL / MariaDB
* Bootstrap
* HTML, CSS, JavaScript
* XAMPP / Laragon / MAMP

---

# Tentang CodeIgniter 3

CodeIgniter 3 adalah framework PHP ringan yang menggunakan pola MVC (Model View Controller).

Keunggulan CI3:

* Ringan dan cepat
* Mudah dipelajari
* Struktur sederhana
* Cocok untuk CRUD dan sistem informasi
* Stabil untuk project skala kecil hingga menengah
* Mudah dijalankan di shared hosting

---

# Konsep MVC di CI3

## 1. Model

Model digunakan untuk mengelola data dan query database.

Contoh:

```php
class Booking_model extends CI_Model {

    public function getData() {
        return $this->db->get('booking')->result();
    }
}
```

---

## 2. View

View digunakan untuk menampilkan tampilan ke user.

Contoh:

```php
<h1>Data Booking</h1>
```

---

## 3. Controller

Controller menjadi penghubung antara Model dan View.

Contoh:

```php
class Booking extends CI_Controller {

    public function index() {

        $this->load->model('Booking_model');

        $data['booking'] = $this->Booking_model->getData();

        $this->load->view('booking_view', $data);
    }
}
```

---

# Struktur Folder Project

```bash
application/
│
├── controllers/     # Logic controller
├── models/          # Query database
├── views/           # Tampilan
├── config/          # Konfigurasi aplikasi
├── libraries/       # Library tambahan
├── helpers/         # Helper custom
│
system/              # Core CodeIgniter
assets/              # CSS, JS, gambar
index.php            # Entry point aplikasi
```

---

# Fitur Project

* Login dan Logout
* Dashboard admin
* Booking lapangan
* Riwayat booking
* Manajemen data
* Session login
* Validasi form
* CRUD data

---

# Cara Menjalankan Project

## 1. Clone Repository

```bash
git clone https://github.com/USERNAME/NAMA-REPO.git
```

---

## 2. Pindahkan Project

Pindahkan folder project ke:

### XAMPP

```bash
htdocs/
```

### Laragon

```bash
www/
```

---

## 3. Buat Database

Buka:

```text
http://localhost/phpmyadmin
```

Lalu:

* Buat database baru
* Import file SQL jika tersedia

---

## 4. Atur Koneksi Database

Buka file:

```bash
application/config/database.php
```

Ubah konfigurasi:

```php
$db['default'] = array(
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'nama_database',
    'dbdriver' => 'mysqli',
);
```

---

## 5. Atur Base URL

Buka file:

```bash
application/config/config.php
```

Ubah:

```php
$config['base_url'] = 'http://localhost/apk_boking.lapangan/';
```

---

## 6. Jalankan Project

Aktifkan:

* Apache
* MySQL

Lalu buka browser:

```text
http://localhost/apk_boking.lapangan/
```

---

# Cara Menjalankan Menggunakan PHP Built-in Server

Alternatif tanpa XAMPP:

```bash
php -S localhost:8000
```

Lalu buka:

```text
http://localhost:8000
```

---

# Perintah Git Dasar

## Menambahkan perubahan

```bash
git add .
```

## Commit perubahan

```bash
git commit -m "update project"
```

## Push ke GitHub

```bash
git push
```

---

# Struktur Branch Git

```bash
main
```

Gunakan branch terpisah jika ingin mengembangkan fitur baru.

Contoh:

```bash
git checkout -b fitur-login
```

---

# Screenshot

Tambahkan screenshot project di sini.

Contoh:

```md
![Dashboard](assets/img/dashboard.png)
```

---

# Catatan

Project ini dibuat untuk pembelajaran dan pengembangan aplikasi booking menggunakan framework CodeIgniter 3.

---

# Author

Developer: bg ipal
