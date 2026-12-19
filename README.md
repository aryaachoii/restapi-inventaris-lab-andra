# REST API Inventaris Laboratorium (Laravel Sanctum)

Proyek implementasi REST API dan autentikasi berbasis token menggunakan **Laravel Sanctum** untuk manajemen data **Inventaris Laboratorium**.

## Identitas Mahasiswa
* **Nama:** Andra Aryo Tomo
* **NIM:** 011250016
* **Mata Kuliah:** Pemrograman Web Lanjutan (Pertemuan 10–11)
* **Studi Kasus:** Inventaris Laboratorium (`inventories`)

---

## Instalasi & Menjalankan Proyek

1. **Clone repository**
   ```bash
   git clone <url-repository-anda>
   cd <nama-folder-project>
   ```
2. **Install dependency Composer**
   ```bash
   composer install
   ```
3. **Salin konfigurasi environment & generate key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. **Konfigurasi database di `.env`, lalu jalankan migrasi & seeder**
   ```bash
   php artisan migrate --seed
   ```
5. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```

---

## Spesifikasi Endpoint API

**Base URL:** `http://127.0.0.1:8000`  
**Header Wajib:** `Accept: application/json` (dan `Content-Type: application/json` untuk request dengan body JSON).

### 1. Autentikasi (Sanctum)

| Method | Endpoint | Akses | Keterangan |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/register` | Public | Registrasi akun pengguna baru |
| `POST` | `/api/login` | Public | Login dan mendapatkan Bearer Token |
| `GET` | `/api/profile` | Protected | Melihat profil pengguna terautentikasi |
| `POST` | `/api/logout` | Protected | Mencabut (revoke) token aktif saat ini |

### 2. Inventaris Laboratorium (`/api/inventories`)

| Method | Endpoint | Akses | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/inventories` | Public | Mengambil seluruh daftar inventaris |
| `GET` | `/api/inventories/{id}` | Public | Mengambil detail inventaris berdasarkan ID |
| `POST` | `/api/inventories` | Protected | Menambahkan data inventaris baru |
| `PUT` | `/api/inventories/{id}` | Protected | Memperbarui seluruh atribut inventaris |
| `PATCH` | `/api/inventories/{id}` | Protected | Memperbarui sebagian atribut inventaris |
| `DELETE` | `/api/inventories/{id}` | Protected | Menghapus data inventaris berdasarkan ID |

---

## Kontrak Data & Aturan Validasi

| Field | Tipe Data | Aturan Validasi | Contoh Nilai |
| :--- | :--- | :--- | :--- |
| `name` | `string` | Wajib (`required`), maksimal 100 karakter | `"Mikroskop Binokuler"` |
| `condition` | `string` | Wajib (`required`), nilai valid: `Baik`, `Rusak Ringan`, `Rusak Berat` | `"Baik"` |
| `quantity` | `integer` | Wajib (`required`), bilangan bulat minimal `0` | `10` |

> Pada endpoint `PATCH /api/inventories/{id}`, field bersifat opsional (`sometimes|required`) sehingga client dapat mengirim hanya atribut yang diubah.

---

## Contoh Request & Response

### POST `/api/register` (201 Created)
**Request Body:**
```json
{
  "name": "Andra Aryo Tomo",
  "email": "andra@example.com",
  "password": "password_dummy_123"
}
```
**Response:**
```json
{
  "message": "Registrasi berhasil",
  "data": {
    "id": 1,
    "name": "Andra Aryo Tomo",
    "email": "andra@example.com"
  }
}
```

### POST `/api/login` (200 OK)
**Request Body:**
```json
{
  "email": "andra@example.com",
  "password": "password_dummy_123"
}
```
**Response:**
```json
{
  "message": "Login berhasil",
  "token_type": "Bearer",
  "access_token": "<REDACTED_TOKEN>"
}
```

### POST `/api/inventories` (201 Created)
**Header:** `Authorization: Bearer <REDACTED_TOKEN>`  
**Request Body:**
```json
{
  "name": "Spektrofotometer UV-Vis",
  "condition": "Baik",
  "quantity": 3
}
```
**Response:**
```json
{
  "data": {
    "id": 6,
    "name": "Spektrofotometer UV-Vis",
    "condition": "Baik",
    "quantity": 3,
    "created_at": "2026-12-14T08:00:00.000000Z",
    "updated_at": "2026-12-14T08:00:00.000000Z"
  }
}
```

### Respons Galat (Error Handling)
* **`401 Unauthenticated`:** Token tidak dikirim, salah, atau sudah di-revoke setelah logout.
* **`404 Not Found`:** ID inventaris tidak ditemukan di database.
* **`422 Unprocessable Content`:** Input tidak lolos aturan validasi (contoh: `condition` di luar pilihan yang diizinkan atau `quantity` bernilai negatif).

---

## Matriks Skenario Pengujian Postman (18 Skenario Wajib)

| No | Skenario Pengujian | Method & Endpoint | Expected Status |
| :--- | :--- | :--- | :---: |
| 1 | Registrasi berhasil | `POST /api/register` | `201` |
| 2 | Registrasi email duplikat | `POST /api/register` | `422` |
| 3 | Login berhasil | `POST /api/login` | `200` |
| 4 | Login dengan password salah | `POST /api/login` | `401` |
| 5 | Menampilkan seluruh data | `GET /api/inventories` | `200` |
| 6 | Menampilkan detail data | `GET /api/inventories/1` | `200` |
| 7 | Menambahkan data tanpa token | `POST /api/inventories` | `401` |
| 8 | Menambahkan data dengan token | `POST /api/inventories` | `201` |
| 9 | Menambahkan data tidak valid dengan token | `POST /api/inventories` | `422` |
| 10 | Memperbarui seluruh data dengan token | `PUT /api/inventories/6` | `200` |
| 11 | Memperbarui sebagian data dengan token | `PATCH /api/inventories/6` | `200` |
| 12 | Mengakses ID yang tidak tersedia | `GET /api/inventories/999` | `404` |
| 13 | Menghapus data dengan token | `DELETE /api/inventories/6` | `204` |
| 14 | Mengakses data yang telah dihapus | `GET /api/inventories/6` | `404` |
| 15 | Mengakses profile dengan token valid | `GET /api/profile` | `200` |
| 16 | Mengakses profile dengan token palsu | `GET /api/profile` | `401` |
| 17 | Logout | `POST /api/logout` | `200` |
| 18 | Mengakses profile menggunakan token setelah logout | `GET /api/profile` | `401` |

---

## Struktur Lampiran Repository
* `postman/Inventaris_Laboratorium_API.postman_collection.json` — Hasil export Postman Collection v2.1.
* `screenshots/` — Bukti tangkapan layar seluruh 18 skenario pengujian Postman.