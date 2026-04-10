# CLT Toolbox Feature Test  
**Prasetyo Budi Wibowo**

---

## 📌 Deskripsi

Project ini merupakan implementasi backend untuk Feature Test CLT Toolbox menggunakan Laravel.

Fitur yang dikembangkan meliputi:
- CRUD data dengan relasi bertingkat
- Import & Export data
- Conflict resolution saat proses import

Struktur data:
**Supplier → Layups → Layers**

---

## 🚀 Fitur yang Telah Dikerjakan

### ✅ Core Features
- [x] CRUD Suppliers
- [x] CRUD CLT Layups (nested under Supplier)
- [x] CRUD CLT Layers (nested under Layup)

---

### 📦 Import / Export

#### ✅ Export Supplier
- Mengembalikan data:
  - Supplier
  - Semua Layups
  - Semua Layers

#### ✅ Import Supplier
- Mendukung:
  - Create data baru
  - Update data existing
- Format: JSON

---

### ⚠️ Conflict Resolution

Strategi yang digunakan:

#### ✅ Overwrite Existing
Jika terjadi konflik:
- Data lama akan **ditimpa** dengan data baru

#### 🔍 Aturan Deteksi Conflict

**Layup:**
- Berdasarkan `name`
- Jika sama → dianggap data yang sama

**Layer:**
- Berdasarkan `layer_order`
- Jika ada perbedaan (`thickness`, `width`, `angle`) → dianggap conflict

#### 🧠 Penanganan Tambahan
- Jika terdapat duplicate layer dengan `layer_order` sama:
  - Data pertama diupdate
  - Sisanya dihapus (cleanup)

---

## 🏗️ Arsitektur

Project ini menggunakan pendekatan:

- **Service Pattern**
  - Memisahkan business logic dari controller
- Struktur clean & maintainable
- Custom Artisan Command:

Struktur utama:
app/
├── Http/Controllers/
├── Services/
└── Models/

---

## ⚙️ Cara Menjalankan Project

1. Clone repository
2. Install dependency:
3. Copy file env:
4. Generate key:
5. Setup database di `.env`
6. Jalankan migration:
7. Jalankan server:


---

## 🔗 Endpoint API Utama

### Supplier
- GET `/api/suppliers`
- POST `/api/suppliers`
- GET `/api/suppliers/{id}`
- PUT `/api/suppliers/{id}`
- DELETE `/api/suppliers/{id}`

### Layup
- GET `/api/suppliers/{supplier}/layups`
- POST `/api/suppliers/{supplier}/layups`

### Layer
- GET `/api/layups/{layup}/layers`
- POST `/api/layups/{layup}/layers`

### Import / Export
- GET `/api/suppliers/{id}/export`
- POST `/api/suppliers/{id}/import`

---

## 🎥 Demo

Demo menampilkan:
- CRUD Supplier, Layup, Layer
- Export data
- Import data
- Conflict resolution (overwrite)

---

## 📄 Instruksi Asli (Ringkasan)

- Clone / fork repository
- Buat branch `{user}-assignment`
- Kerjakan fitur:
- CRUD Supplier, Layup, Layer
- Import & Export
- Conflict Resolution
- Submit sesuai deadline

---

## 📝 Catatan

Project ini dikembangkan dengan fokus pada:
- Clean code
- Maintainability
- Scalability
- Pemisahan logic (Service Layer)

---