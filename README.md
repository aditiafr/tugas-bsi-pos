# Tugas POS (Point of Sale)

Sistem Point of Sale berbasis web menggunakan Laravel 10 untuk mengelola penjualan, produk, dan user.

## Requirements

- PHP ^8.1
- Composer
- MySQL/MariaDB
- Node.js & NPM

## Installation

1. Clone repository

```bash
git clone <repository-url>
cd tugas_pos
```

2. Install dependencies

```bash
composer install
npm install
```

3. Setup environment

```bash
cp .env.example .env
php artisan key:generate
```

4. Configure database di `.env`

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tugas_pos
DB_USERNAME=root
DB_PASSWORD=
```

5. Import database

```bash
mysql -u root -p tugas_pos < tugas_pos.sql
```

Atau jalankan migrations:

```bash
php artisan migrate
```

6. Storage link

```bash
php artisan storage:link
```

7. Run development server

```bash
php artisan serve
npm run dev
```

8. Akses aplikasi di `http://localhost:8000`

## Features

### User Management
- Login/Logout
- CRUD User
- Authentication middleware

### Produk Management
- CRUD Produk
- Upload gambar produk
- Barcode support
- Stock management
- Harga beli & harga jual
- Stock minimum alert

### Penjualan (POS)
- Interface kasir real-time
- Cart system (session-based)
- Pencarian produk by barcode/nama
- Auto-generate nomor nota (PJ0001, PJ0002, ...)
- Perhitungan otomatis total & kembalian
- Stock auto-deduct saat transaksi
- Daftar riwayat penjualan
- Detail transaksi

## Tech Stack

- **Backend**: Laravel 10
- **Frontend**: Blade Templates
- **Database**: MySQL
- **CSS Framework**: Bootstrap (via AdminLTE/backend templates)
- **JavaScript**: Vanilla JS + Axios
- **Rich Text Editor**: CKEditor
- **Alert**: SweetAlert

## Database Structure

### tbl_produk
- id_produk (PK)
- barcode
- nama_produk
- harga_beli
- harga_jual
- stock
- satuan
- stock_min
- gambar

### tbl_jual_head
- no_jual (PK)
- tgl_jual
- id_user (FK)
- total
- jml_bayar
- kembali
- keterangan

### tbl_jual_detail
- id (PK)
- no_jual (FK)
- id_produk
- nama_produk
- qty
- harga_jual
- jml_harga

### user
- userid (PK)
- namalengkap
- email
- password
- aktif

## Routes

### Auth
- `GET /backend/login` - Login page
- `POST /backend/login` - Authenticate
- `POST /backend/logout` - Logout

### User
- `GET /backend/user` - List users
- `GET /backend/user/create` - Create form
- `POST /backend/user` - Store user
- `GET /backend/user/{id}/edit` - Edit form
- `PUT /backend/user/{id}` - Update user
- `DELETE /backend/user/{id}` - Delete user

### Produk
- `GET /backend/produk` - List produk
- `GET /backend/produk/create` - Create form
- `POST /backend/produk` - Store produk
- `GET /backend/produk/{id}/edit` - Edit form
- `PUT /backend/produk/{id}` - Update produk
- `DELETE /backend/produk/{id}` - Delete produk

### Penjualan
- `GET /backend/penjualan` - POS interface
- `POST /backend/penjualan/get-produk` - Search produk by barcode
- `POST /backend/penjualan/add-to-cart` - Add to cart
- `GET /backend/penjualan/remove-from-cart/{index}` - Remove from cart
- `GET /backend/penjualan/clear-cart` - Clear cart
- `POST /backend/penjualan` - Process transaction
- `GET /backend/penjualan/list` - Transaction history
- `GET /backend/penjualan/{id}` - Transaction detail

## Directory Structure

```
tugas_pos/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── BerandaController.php
│   │   │   ├── LoginController.php
│   │   │   ├── UserController.php
│   │   │   ├── ProdukController.php
│   │   │   └── PenjualanController.php
│   │   └── Middleware/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Produk.php
│   │   ├── FotoProduk.php
│   │   ├── JualHead.php
│   │   └── JualDetail.php
│   └── Helpers/
│       └── ImageHelper.php
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
│   ├── backend/
│   ├── image/
│   ├── storage/
│   ├── ckeditor/
│   └── sweetalert/
├── resources/
│   └── views/
│       └── backend/
│           ├── v_user/
│           ├── v_produk/
│           └── v_penjualan/
├── routes/
│   └── web.php
└── storage/
    └── app/

```

## License

MIT
