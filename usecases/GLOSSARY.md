# 📚 SMART ECOTOURISM PLATFORM - GLOSSARY & TERMINOLOGY

**Versi:** 1.0  
**Tanggal:** Desember 2025  
**Bahasa:** Indonesia

---

## 📑 Daftar Isi

1. [Terminologi Use Case](#terminologi-use-case)
2. [Istilah Domain Bisnis](#istilah-domain-bisnis)
3. [Status & Enum Values](#status--enum-values)
4. [Akronim & Singkatan](#akronim--singkatan)

---

## 📖 Terminologi Use Case

### **Use Case (Kasus Penggunaan)**
Deskripsi lengkap tentang bagaimana aktor berinteraksi dengan sistem untuk mencapai tujuan tertentu.

**Format:** UC_NamaUseCase (contoh: UC_RegisterEvent)

---

### **Actor (Aktor)**
Entitas eksternal (pengguna atau sistem lain) yang berinteraksi dengan sistem.

**Dalam Smart Ecotourism ada 3 aktor:**
1. **Wisatawan** (Tourist) - Pengguna regular
2. **Admin** (Administrator) - Pengelola sistem
3. **PemangkuKepentingan** (Stakeholder) - Mitra/Organizer

---

### **Precondition (Prasyarat)**
Kondisi yang harus dipenuhi sebelum use case dapat dijalankan.

**Contoh:**
- User sudah login
- User memiliki role tertentu
- Data sudah ada di database

---

### **Postcondition (Akibat)**
Kondisi sistem setelah use case selesai dijalankan.

**Contoh:**
- Data tersimpan ke database
- Email notifikasi terkirim
- Status record berubah

---

### **Main Flow (Alur Utama)**
Skenario normal/happy path dari use case.

**Karakteristik:**
- Dimulai dengan trigger dari aktor
- Sistem melakukan serangkaian aksi
- Berakhir dengan outcome sukses

---

### **Alternative Flow (Alur Alternatif)**
Skenario alternatif yang mungkin terjadi.

**Contoh:**
- Validasi gagal
- Data tidak ditemukan
- Kondisi khusus lainnya

---

### **Trigger (Pemicu)**
Aksi atau event yang memulai use case.

**Bentuk:**
- User klik tombol
- Sistem menerima event
- Time-based trigger

---

### **Include Relationship**
Satu use case **selalu** include use case lain (mandatory).

**Notasi:** `UC_A -.-> UC_B : include`

**Contoh:** UC_RegisterEvent **include** UC_ReceiveNotif
- Setiap kali user register event, notifikasi pasti dikirim

---

### **Extend Relationship**
Satu use case **bisa** extend use case lain (optional/conditional).

**Notasi:** `UC_A -.-> UC_B : extend`

**Contoh:** UC_Register **extend** UC_OAuthLogin
- User bisa register normal atau via OAuth Google

---

### **Primary Actor (Aktor Utama)**
Aktor yang memulai use case.

**Contoh:** Wisatawan adalah primary actor untuk UC_RegisterEvent

---

### **Secondary Actor (Aktor Pendukung)**
Aktor yang mungkin terlibat tapi bukan yang memulai.

**Contoh:** Admin adalah secondary actor untuk UC_RegisterEvent (untuk verifikasi)

---

## 💼 Istilah Domain Bisnis

### **Destinasi (Destination)**
Lokasi wisata yang menjadi hub utama dalam sistem. Setiap destinasi bisa punya multiple tours, events, activities, dan educational content.

**Atribut:**
- Nama, slug, deskripsi
- Lokasi (lintang/bujur)
- Gambar & galeri
- Status (aktif/tidak aktif)

**Contoh:** Bali, Lombok, Komodo, dll

---

### **Aset Digital (Digital Asset)**
File media digital yang digunakan dalam sistem (3D model, panorama 360°, audio, texture).

**Tipe Aset:**
- **model_3d** - Model 3D untuk tur virtual
- **panorama_360** - Gambar panorama 360 derajat
- **texture** - Tekstur untuk model 3D
- **audio** - File audio panduan

---

### **Tur Virtual (Virtual Tour)**
Pengalaman imersif 3D interaktif untuk menjelajahi destinasi secara virtual.

**Karakteristik:**
- Terdiri dari multiple hotspot
- Punya difficulty level (mudah/sedang/sulit)
- User dapat track progress
- Bisa mendapat sertifikat jika 100% selesai

---

### **Hotspot**
Titik interaktif dalam tur virtual 3D.

**Fitur:**
- Memiliki panorama 360°
- Koordinat 3D (x, y, z)
- Informasi text/multimedia
- Audio guide (optional)
- Link ke hotspot lain

---

### **Event Wisata (Tourism Event)**
Acara wisata yang diselenggarakan oleh stakeholder untuk wisatawan.

**Karakteristik:**
- Dibuat oleh stakeholder
- Punya tanggal mulai & selesai
- Tracking peserta
- Status: perencanaan → berlangsung → selesai

**Contoh:** Diving di Bali, Trekking Gunung Agung, Snorkeling Komodo

---

### **Aktivitas Konservasi (Conservation Activity)**
Program pelestarian lingkungan yang memerlukan partisipasi relawan.

**Karakteristik:**
- Dibuat oleh stakeholder
- Memerlukan relawan
- Tracking jam kontribusi
- Dokumentasi hasil & dampak

**Kategori:**
- Reboisasi (reforestation)
- Pembersihan (cleanup)
- Penelitian (research)
- Lainnya

---

### **Relawan (Volunteer)**
Wisatawan yang berpartisipasi dalam aktivitas konservasi.

**Status Relawan:**
- **Menunggu** - Baru daftar, menunggu approval
- **Disetujui** - Approved oleh organizer
- **Aktif** - Sedang berkontribusi
- **Selesai** - Sudah menyelesaikan aktivitas

---

### **Konten Edukatif (Educational Content)**
Materi pembelajaran tentang destinasi, konservasi, atau topik relevan.

**Tipe Konten:**
- **Artikel** - Tulisan text
- **Video** - Link YouTube/Vimeo
- **Jurnal** - Scientific journal
- **Infografis** - Gambar infografis

**Workflow:** Draft → Submit → Pending Validation → Approved → Published

---

### **Laporan Lingkungan (Environmental Report)**
Laporan tentang isu lingkungan di destinasi (sampah, polusi, kerusakan, dll).

**Status Laporan:**
- **Dilaporkan** - Baru di-submit
- **Diselidiki** - Under investigation
- **Tindakan Diambil** - Action in progress
- **Diselesaikan** - Resolved

---

### **Sertifikat (Certificate)**
Dokumen yang diberikan kepada user setelah menyelesaikan tur virtual atau aktivitas konservasi.

**Jenis Sertifikat:**
- **Sertifikat Tur** - Setelah menyelesaikan 100% tur virtual
- **Sertifikat Relawan** - Setelah menyelesaikan aktivitas konservasi

---

### **Notifikasi (Notification)**
Pemberitahuan kepada user tentang event atau perubahan status.

**Saluran Notifikasi:**
- **In-app** - Notifikasi di dalam aplikasi
- **Email** - Notifikasi via email
- **Push** - Push notification (optional)

**Trigger Notifikasi:**
- User registrasi event
- Event dimulai
- Relawan di-approve
- Konten di-validasi
- Laporan diterima

---

## 📊 Status & Enum Values

### **Status Destinasi**

| Value | Deskripsi | Admin | Wisatawan |
|-------|-----------|:-----:|:---------:|
| `aktif` | Destinasi aktif & visible | ✓ | Visible |
| `tidak_aktif` | Destinasi tidak aktif | ✓ | Hidden |

---

### **Status Tur Virtual**

| Value | Deskripsi |
|-------|-----------|
| `aktif` | Tur bisa dibuka wisatawan |
| `tidak_aktif` | Tur tidak visible |
| `maintenance` | Tur sedang diperbaiki |

---

### **Tingkat Kesulitan Tur**

| Value | Deskripsi | Target Audience |
|-------|-----------|-----------------|
| `mudah` | Durasi < 30 min, sedikit hotspot | Semua usia |
| `sedang` | Durasi 30-60 min, banyak hotspot | Usia 13+ |
| `sulit` | Durasi > 60 min, interaktif kompleks | Usia 18+ |

---

### **Status Event**

| Value | Deskripsi |
|-------|-----------|
| `perencanaan` | Event masih dalam tahap planning |
| `berlangsung` | Event sedang berlangsung |
| `selesai` | Event sudah selesai |
| `dibatalkan` | Event dibatalkan |

---

### **Status Peserta Event**

| Value | Deskripsi |
|-------|-----------|
| `menunggu` | Registrasi pending verifikasi |
| `terdaftar` | Sudah terverifikasi & terdaftar |
| `hadir` | Kehadiran sudah diverifikasi |
| `dibatalkan` | Registrasi dibatalkan |

---

### **Status Aktivitas Konservasi**

| Value | Deskripsi |
|-------|-----------|
| `direncanakan` | Aktivitas dalam tahap planning |
| `berlangsung` | Aktivitas sedang berlangsung |
| `selesai` | Aktivitas sudah selesai |

---

### **Status Relawan**

| Value | Deskripsi |
|-------|-----------|
| `menunggu` | Menunggu approval organizer |
| `disetujui` | Approved menjadi relawan |
| `aktif` | Sedang berkontribusi jam |
| `selesai` | Sudah menyelesaikan kontribusi |
| `ditolak` | Ditolak menjadi relawan |

---

### **Status Konten Edukatif**

| Value | Deskripsi | Status Validasi |
|-------|-----------|-----------------|
| `draft` | Belum submit | - |
| `submitted` | Sudah submit | `menunggu` |
| `published` | Sudah publish | `disetujui` |
| `archived` | Diarsip | - |

---

### **Status Validasi Konten**

| Value | Deskripsi |
|-------|-----------|
| `menunggu` | Menunggu review admin |
| `disetujui` | Approved oleh admin |
| `ditolak` | Rejected oleh admin |

---

### **Tipe Aset Digital**

| Value | Deskripsi | Format |
|-------|-----------|--------|
| `model_3d` | Model 3D | .gltf, .glb, .obj |
| `panorama_360` | Panorama 360° | .jpg, .png |
| `texture` | Tekstur | .jpg, .png, .webp |
| `audio` | Audio guide | .mp3, .wav, .m4a |

---

### **Tipe Konten Edukatif**

| Value | Deskripsi | Sumber |
|-------|-----------|--------|
| `artikel` | Artikel text | Upload text |
| `video` | Video | YouTube/Vimeo link |
| `jurnal` | Jurnal ilmiah | PDF/link |
| `infografis` | Infografis | Upload image |

---

### **Tipe Laporan Lingkungan**

| Value | Deskripsi |
|-------|-----------|
| `kerusakan` | Kerusakan infrastruktur/alam |
| `sampah` | Masalah sampah |
| `polusi` | Polusi (air, udara, dll) |
| `satwa_liar` | Masalah satwa liar |
| `titik_wisatawan` | Titik wisatawan terlalu banyak |
| `lainnya` | Masalah lainnya |

---

### **Tingkat Keparahan Laporan**

| Value | Deskripsi | Priority |
|-------|-----------|----------|
| `rendah` | Masalah ringan | Low |
| `sedang` | Masalah sedang | Medium |
| `tinggi` | Masalah serius | High |
| `kritis` | Masalah sangat serius | Critical |

---

### **Status Laporan Lingkungan**

| Value | Deskripsi |
|-------|-----------|
| `dilaporkan` | Baru di-submit |
| `diselidiki` | Under investigation |
| `tindakan_diambil` | Action in progress |
| `diselesaikan` | Resolved |

---

### **Peran Pengguna (User Roles)**

| Value | Deskripsi | Akses | Contoh |
|-------|-----------|-------|---------|
| `wisatawan` | Pengguna regular | Read most, Create some | Budi, Rina |
| `admin` | Administrator | Full access | Admin1, Admin2 |
| `pemangkuKepentingan` | Stakeholder/Partner | Create own content | WWF, PT Wisata |

**Catatan:** 1 user bisa punya multiple roles

---

## 🔤 Akronim & Singkatan

| Akronim | Kepanjangan | Deskripsi |
|--------|------------|-----------|
| **UC** | Use Case | Kasus penggunaan |
| **RBAC** | Role-Based Access Control | Kontrol akses berbasis peran |
| **FK** | Foreign Key | Kunci asing (relasi database) |
| **PK** | Primary Key | Kunci utama (ID unik) |
| **M:N** | Many-to-Many | Relasi banyak ke banyak |
| **1:N** | One-to-Many | Relasi satu ke banyak |
| **N:1** | Many-to-One | Relasi banyak ke satu |
| **CRUD** | Create, Read, Update, Delete | Operasi dasar data |
| **JSON** | JavaScript Object Notation | Format data |
| **OAuth** | Open Authorization | Protokol autentikasi |
| **API** | Application Programming Interface | Antarmuka aplikasi |
| **UI** | User Interface | Antarmuka pengguna |
| **UX** | User Experience | Pengalaman pengguna |
| **DB** | Database | Basis data |
| **ER** | Entity Relationship | Diagram relasi entity |
| **MVP** | Minimum Viable Product | Produk minimal yang viable |

---

## 🎯 Definisi Penting

### **Happy Path vs Sad Path**

**Happy Path (Main Flow):**
- Skenario ideal ketika semua berjalan normal
- User berhasil melakukan aksi
- Sistem merespons sesuai ekspektasi

**Sad Path (Alternative Flow):**
- Skenario ketika ada error/exception
- Validasi gagal
- Data tidak ditemukan
- User tidak memiliki akses

---

### **Validation vs Authorization**

**Validation (Validasi):**
- Cek apakah data format & value benar
- Contoh: Email format valid, password minimal 8 karakter

**Authorization (Otorisasi):**
- Cek apakah user memiliki akses/role untuk melakukan aksi
- Contoh: Admin bisa delete user, tapi wisatawan tidak

---

### **Transaction vs Workflow**

**Transaction:**
- Atomic operation (all or nothing)
- Selesai dalam satu waktu
- Contoh: Transfer uang (debit satu akun, kredit akun lain)

**Workflow:**
- Multi-step process dengan state changes
- Bisa memakan waktu lama
- Contoh: Konten submit → Review → Approve → Publish

---

## 📋 Field Types dalam Use Case

### **Mandatory Fields (Wajib Diisi)**
- Nama, email, deskripsi
- Tidak boleh kosong (NOT NULL)

### **Optional Fields (Opsional)**
- Telepon, alamat, avatar
- Bisa kosong (NULLABLE)

### **Calculated Fields (Hitung Otomatis)**
- Persentase selesai = (hotspot visited / total hotspot) * 100
- Tingkat keparahan = assessment dari dampak

### **Audit Fields (Pencatatan Sistem)**
- `dibuat_pada` (created_at)
- `diperbarui_pada` (updated_at)
- `dibuat_oleh` (created_by)
- `diperbarui_oleh` (updated_by)

---

## 🔐 Security Terms

### **Authentication (Autentikasi)**
Verifikasi identitas user (siapa user tersebut)

**Metode:**
- Username + password
- OAuth Google
- Biometric (fingerprint, face)

---

### **Authorization (Otorisasi)**
Verifikasi akses user (apa yang boleh dilakukan user)

**Tipe Akses:**
- Admin: Full access
- Stakeholder: Kelola milik sendiri
- Wisatawan: Browse & create own content

---

### **Encryption (Enkripsi)**
Proses encoding data agar tidak bisa dibaca tanpa kunci

**Digunakan untuk:**
- Password user
- Personal data (email, telepon)
- API tokens

---

## 🎓 Best Practices dalam Use Case

1. **Clarity (Kejelasan)**
   - Gunakan bahasa sederhana
   - Hindari jargon yang membingungkan
   - Setiap UC harus punya tujuan jelas

2. **Completeness (Kelengkapan)**
   - Include happy path & alternative flow
   - Dokumentasi semua validasi
   - Tuliskan semua precondition & postcondition

3. **Consistency (Konsistensi)**
   - Gunakan naming convention yang sama
   - Status/enum values selalu sama
   - Format dokumentasi konsisten

4. **Testability (Dapat Diuji)**
   - Setiap UC harus bisa ditest
   - Success criteria jelas
   - Mock data tersedia

5. **Maintainability (Kemudahan Maintenance)**
   - Document design decision
   - Jelaskan mengapa ada alternative flow
   - Link ke related UC

---

**Glossary & Terminology Selesai ✅**
