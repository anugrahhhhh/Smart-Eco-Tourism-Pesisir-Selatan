# Dokumentasi Database Schema - Smart Ecotourism Platform

**Versi:** 1.0  
**Tanggal:** Desember 2025  
**Database:** smart_ecotourism  
**Encoding:** UTF8MB4  

---

## 📋 Daftar Isi

1. [Gambaran Umum](#gambaran-umum)
2. [Struktur Database](#struktur-database)
3. [Penjelasan Setiap Table](#penjelasan-setiap-table)
4. [Jenis-Jenis Relasi](#jenis-jenis-relasi)
5. [Diagram Relasi](#diagram-relasi)
6. [Query Contoh](#query-contoh)

---

## 🎯 Gambaran Umum

Smart Ecotourism Platform adalah sistem informasi berbasis web yang mengelola:
- **Destinasi wisata** dengan tur virtual 3D
- **Event wisata** yang diorganisir stakeholder
- **Aktivitas konservasi lingkungan** dengan program relawan
- **Konten edukatif** dengan workflow validasi
- **Laporan monitoring lingkungan**

Database ini dirancang untuk mendukung 3 role utama:
- 👤 **Tourist** (Wisatawan)
- 👨‍💼 **Admin** (Administrator)
- 🤝 **Stakeholder** (Pemangku Kepentingan)

---

## 🗄️ Struktur Database

### Jumlah Tabel: 12 Core Tables

| No | Nama Table | Deskripsi |
|----|-----------|-----------|
| 1 | `users` | Manajemen akun pengguna dengan RBAC |
| 2 | `destinations` | Destinasi wisata utama |
| 3 | `assets` | File digital (3D models, panorama, audio) |
| 4 | `virtual_tours` | Tur virtual 3D interaktif |
| 5 | `tour_spots` | Hotspot interaktif dalam tur |
| 6 | `user_virtual_tour` | Pivot table (M:N) - Penyelesaian tur |
| 7 | `educational_contents` | Konten edukatif dengan validasi |
| 8 | `tourism_events` | Event wisata dari stakeholder |
| 9 | `event_participants` | Peserta event (M:N) |
| 10 | `conservation_activities` | Program konservasi lingkungan |
| 11 | `volunteers` | Relawan dalam aktivitas (M:N) |
| 12 | `environmental_reports` | Laporan monitoring lingkungan |

---

## 📚 Penjelasan Setiap Table

### 1. TABLE: users
**Fungsi:** Manajemen akun pengguna dengan sistem Role-Based Access Control (RBAC)

```sql
CREATE TABLE users (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,           -- ID unik
  name VARCHAR(255) NOT NULL,                     -- Nama lengkap
  email VARCHAR(255) NOT NULL UNIQUE,             -- Email (unik)
  roles JSON,                                     -- ["tourist", "admin", "stakeholder"]
  email_verified_at TIMESTAMP NULL,               -- Verifikasi email
  password VARCHAR(255) NOT NULL,                 -- Password terenkripsi
  remember_token VARCHAR(100),                    -- Token remember-me
  phone VARCHAR(20),                              -- Nomor telepon
  address TEXT,                                   -- Alamat
  avatar VARCHAR(255),                            -- Foto profil
  google_id VARCHAR(255),                         -- OAuth Google
  created_at TIMESTAMP,                           -- Waktu dibuat
  updated_at TIMESTAMP                            -- Waktu diupdate
);
```

**Field Penting:**
- `roles` = JSON array untuk mendukung multiple roles: `["tourist", "stakeholder", "admin"]`
- Satu user bisa memiliki lebih dari 1 role

---

### 2. TABLE: destinations
**Fungsi:** Hub utama untuk semua informasi destinasi wisata

```sql
CREATE TABLE destinations (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,           -- ID unik
  name VARCHAR(255) NOT NULL,                     -- Nama destinasi
  slug VARCHAR(255) NOT NULL UNIQUE,              -- URL slug
  description LONGTEXT NOT NULL,                  -- Deskripsi singkat
  full_description LONGTEXT,                      -- Deskripsi lengkap
  location VARCHAR(255),                          -- Lokasi/alamat
  latitude DECIMAL(10, 8) NOT NULL,               -- Koordinat lintang
  longitude DECIMAL(11, 8) NOT NULL,              -- Koordinat bujur
  thumbnail VARCHAR(255),                         -- Gambar utama
  gallery JSON,                                   -- Array galeri gambar
  status VARCHAR(50) DEFAULT 'active',            -- Status (active/inactive)
  view_count INT DEFAULT 0,                       -- Jumlah kunjungan
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

**Field Penting:**
- `latitude, longitude` = Untuk peta interaktif
- `gallery` = JSON array untuk multiple images
- `view_count` = Tracking untuk analytics

---

### 3. TABLE: assets
**Fungsi:** Penyimpanan file digital (3D models, panorama 360°, texture, audio)

```sql
CREATE TABLE assets (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,           -- ID unik
  destination_id BIGINT NOT NULL,                 -- FK ke destinations
  name VARCHAR(255) NOT NULL,                     -- Nama file/aset
  type VARCHAR(100) NOT NULL,                     -- Tipe: model_3d, panorama_360, texture, audio
  file_path VARCHAR(255) NOT NULL,                -- Path penyimpanan
  file_type VARCHAR(100),                         -- MIME type
  file_size INT,                                  -- Ukuran dalam bytes
  description LONGTEXT,                           -- Deskripsi
  metadata JSON,                                  -- Data tambahan
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (destination_id) REFERENCES destinations(id)
);
```

**Relasi:** N:1 dengan `destinations`
- Banyak asset bisa dimiliki 1 destination

---

### 4. TABLE: virtual_tours
**Fungsi:** Tur virtual 3D interaktif untuk setiap destinasi

```sql
CREATE TABLE virtual_tours (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,           -- ID unik
  destination_id BIGINT NOT NULL,                 -- FK ke destinations
  name VARCHAR(255) NOT NULL,                     -- Nama tur
  slug VARCHAR(255) NOT NULL UNIQUE,              -- URL slug
  description LONGTEXT NOT NULL,                  -- Deskripsi tur
  thumbnail VARCHAR(255),                         -- Gambar tur
  duration INT DEFAULT 0,                         -- Durasi (menit)
  difficulty VARCHAR(50) DEFAULT 'easy',          -- Level: easy, moderate, hard
  status VARCHAR(50) DEFAULT 'active',            -- Status (active/inactive)
  completion_count INT DEFAULT 0,                 -- Jumlah penyelesai
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (destination_id) REFERENCES destinations(id)
);
```

**Relasi:** 
- N:1 dengan `destinations`
- 1:N dengan `tour_spots`
- M:N dengan `users` (via `user_virtual_tour`)

---

### 5. TABLE: tour_spots
**Fungsi:** Hotspot interaktif dan waypoint dalam virtual tour

```sql
CREATE TABLE tour_spots (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,           -- ID unik
  virtual_tour_id BIGINT NOT NULL,                -- FK ke virtual_tours
  name VARCHAR(255) NOT NULL,                     -- Nama hotspot
  order_number INT DEFAULT 0,                     -- Urutan dalam tur
  description LONGTEXT NOT NULL,                  -- Deskripsi hotspot
  panorama_image VARCHAR(255) NOT NULL,           -- Gambar panorama 360°
  position_x DECIMAL(10, 2),                      -- Koordinat 3D X
  position_y DECIMAL(10, 2),                      -- Koordinat 3D Y
  position_z DECIMAL(10, 2),                      -- Koordinat 3D Z
  hotspots JSON,                                  -- Array hotspot interaktif
  audio_guide LONGTEXT,                           -- Audio guide
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (virtual_tour_id) REFERENCES virtual_tours(id)
);
```

**Relasi:** N:1 dengan `virtual_tours`
- Banyak tour_spots bisa dimiliki 1 virtual_tour

---

### 6. TABLE: user_virtual_tour (Pivot - M:N)
**Fungsi:** Mencatat tur virtual mana saja yang sudah diselesaikan oleh user

```sql
CREATE TABLE user_virtual_tour (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,           -- ID unik
  user_id BIGINT NOT NULL,                        -- FK ke users
  virtual_tour_id BIGINT NOT NULL,                -- FK ke virtual_tours
  created_at TIMESTAMP,                           -- Waktu penyelesaian
  updated_at TIMESTAMP,
  UNIQUE KEY unique_user_tour (user_id, virtual_tour_id),  -- Prevent duplikat
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (virtual_tour_id) REFERENCES virtual_tours(id)
);
```

**Relasi:** M:N (Many-to-Many)
- 1 user bisa menyelesaikan banyak virtual_tour
- 1 virtual_tour bisa diselesaikan banyak user

---

### 7. TABLE: educational_contents
**Fungsi:** Konten edukatif (artikel, video) dengan workflow validasi

```sql
CREATE TABLE educational_contents (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,           -- ID unik
  destination_id BIGINT,                          -- FK ke destinations (opsional)
  title VARCHAR(255) NOT NULL,                    -- Judul konten
  slug VARCHAR(255) NOT NULL UNIQUE,              -- URL slug
  type VARCHAR(100),                              -- Tipe: article, video
  content LONGTEXT,                               -- Isi artikel
  video_url VARCHAR(500),                         -- URL video (YouTube/Vimeo)
  journal_url VARCHAR(500),                       -- URL jurnal/PDF
  thumbnail VARCHAR(255),                         -- Gambar cover
  media JSON,                                     -- Array media tambahan
  status VARCHAR(50) DEFAULT 'draft',             -- Status: published, draft
  view_count INT DEFAULT 0,                       -- Jumlah views
  submitted_by_id BIGINT,                         -- FK ke users (pembuat)
  validated_by_id BIGINT,                         -- FK ke users (validator/admin)
  validation_status VARCHAR(50) DEFAULT 'pending',-- Status validasi: pending, approved, rejected
  validation_notes LONGTEXT,                      -- Catatan validasi
  validated_at TIMESTAMP NULL,                    -- Waktu validasi
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (destination_id) REFERENCES destinations(id),
  FOREIGN KEY (submitted_by_id) REFERENCES users(id),
  FOREIGN KEY (validated_by_id) REFERENCES users(id)
);
```

**Relasi:**
- N:1 dengan `destinations`
- N:1 dengan `users` (submitted_by)
- N:1 dengan `users` (validated_by)

**Workflow Validasi:**
```
Submitted → validation_status = 'pending'
   ↓
Reviewed by Admin → validation_status = 'approved' OR 'rejected'
   ↓
If approved → status = 'published'
If rejected → validation_notes filled
```

---

### 8. TABLE: tourism_events
**Fungsi:** Event wisata yang diorganisir oleh stakeholder

```sql
CREATE TABLE tourism_events (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,           -- ID unik
  destination_id BIGINT NOT NULL,                 -- FK ke destinations
  stakeholder_id BIGINT NOT NULL,                 -- FK ke users (organizer)
  title VARCHAR(255) NOT NULL,                    -- Nama event
  description LONGTEXT NOT NULL,                  -- Deskripsi event
  start_date DATETIME NOT NULL,                   -- Tanggal mulai
  end_date DATETIME NOT NULL,                     -- Tanggal berakhir
  location VARCHAR(255),                          -- Lokasi event
  status VARCHAR(100) DEFAULT 'planning',         -- Status: planning, ongoing, completed, cancelled
  expected_participants INT,                      -- Peserta yang diharapkan
  actual_participants INT DEFAULT 0,              -- Peserta yang actual
  outcomes LONGTEXT,                              -- Hasil event
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (destination_id) REFERENCES destinations(id),
  FOREIGN KEY (stakeholder_id) REFERENCES users(id)
);
```

**Relasi:**
- N:1 dengan `destinations`
- N:1 dengan `users` (stakeholder_id = organizer)
- 1:N dengan `event_participants`

---

### 9. TABLE: event_participants (Pivot - M:N)
**Fungsi:** Mencatat wisatawan yang mendaftar di event

```sql
CREATE TABLE event_participants (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,           -- ID unik
  user_id BIGINT NOT NULL,                        -- FK ke users
  tourism_event_id BIGINT NOT NULL,               -- FK ke tourism_events
  status VARCHAR(100) DEFAULT 'pending',          -- Status: pending, confirmed, cancelled
  registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- Waktu registrasi
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  UNIQUE KEY unique_participant (user_id, tourism_event_id),  -- Prevent duplikat
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (tourism_event_id) REFERENCES tourism_events(id)
);
```

**Relasi:** M:N (Many-to-Many)
- 1 user bisa mendaftar di banyak event
- 1 event bisa memiliki banyak peserta

---

### 10. TABLE: conservation_activities
**Fungsi:** Program konservasi lingkungan dengan sistem relawan

```sql
CREATE TABLE conservation_activities (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,           -- ID unik
  destination_id BIGINT NOT NULL,                 -- FK ke destinations
  stakeholder_id BIGINT NOT NULL,                 -- FK ke users (organizer)
  title VARCHAR(255) NOT NULL,                    -- Nama aktivitas
  description LONGTEXT NOT NULL,                  -- Deskripsi aktivitas
  category VARCHAR(100) DEFAULT 'other',          -- Kategori: wildlife, marine, forest, coastal, other
  status VARCHAR(100) DEFAULT 'planned',          -- Status: planned, in_progress, completed
  start_date DATETIME NOT NULL,                   -- Tanggal mulai
  end_date DATETIME NULL,                         -- Tanggal berakhir (opsional)
  volunteers_count INT DEFAULT 0,                 -- Jumlah relawan
  results LONGTEXT,                               -- Hasil aktivitas
  image VARCHAR(255),                             -- Gambar aktivitas
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (destination_id) REFERENCES destinations(id),
  FOREIGN KEY (stakeholder_id) REFERENCES users(id)
);
```

**Relasi:**
- N:1 dengan `destinations`
- N:1 dengan `users` (stakeholder_id = organizer)
- 1:N dengan `volunteers`

**Kategori Aktivitas:**
- 🦁 **wildlife** = Perlindungan satwa liar
- 🌊 **marine** = Konservasi laut
- 🌳 **forest** = Reboisasi hutan
- 🏖️ **coastal** = Pembersihan pantai
- ❓ **other** = Lainnya

---

### 11. TABLE: volunteers (Pivot - M:N)
**Fungsi:** Mencatat wisatawan yang menjadi relawan dalam aktivitas

```sql
CREATE TABLE volunteers (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,           -- ID unik
  user_id BIGINT NOT NULL,                        -- FK ke users
  conservation_activity_id BIGINT NOT NULL,       -- FK ke conservation_activities
  status VARCHAR(100) DEFAULT 'pending',          -- Status: pending, active, completed, cancelled
  motivation LONGTEXT,                            -- Motivasi relawan
  hours_contributed INT DEFAULT 0,                -- Jam yang berkontribusi
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  UNIQUE KEY unique_volunteer (user_id, conservation_activity_id),  -- Prevent duplikat
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (conservation_activity_id) REFERENCES conservation_activities(id)
);
```

**Relasi:** M:N (Many-to-Many)
- 1 user bisa relawan di banyak aktivitas
- 1 aktivitas bisa memiliki banyak relawan

---

### 12. TABLE: environmental_reports
**Fungsi:** Laporan monitoring dan insiden lingkungan

```sql
CREATE TABLE environmental_reports (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,           -- ID unik
  destination_id BIGINT NOT NULL,                 -- FK ke destinations
  stakeholder_id BIGINT NOT NULL,                 -- FK ke users (reporter)
  report_type VARCHAR(100) DEFAULT 'other',       -- Tipe: damage, trash, pollution, wildlife, visitor_hotspot, other
  description LONGTEXT NOT NULL,                  -- Deskripsi masalah
  impact LONGTEXT,                                -- Dampak lingkungan
  severity VARCHAR(100) DEFAULT 'medium',         -- Tingkat keparahan: low, medium, high, critical
  status VARCHAR(100) DEFAULT 'reported',         -- Status: reported, investigating, resolved
  image VARCHAR(255),                             -- Foto bukti
  reported_at DATETIME DEFAULT CURRENT_TIMESTAMP, -- Waktu laporan
  resolved_at DATETIME NULL,                      -- Waktu resolusi
  action_taken LONGTEXT,                          -- Tindakan yang diambil
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (destination_id) REFERENCES destinations(id),
  FOREIGN KEY (stakeholder_id) REFERENCES users(id)
);
```

**Relasi:**
- N:1 dengan `destinations`
- N:1 dengan `users` (stakeholder_id = reporter)

**Workflow Laporan:**
```
Laporan Masuk → status = 'reported'
    ↓
Sedang Diteliti → status = 'investigating'
    ↓
Selesai Ditangani → status = 'resolved' + action_taken filled
```

---

## 🔗 Jenis-Jenis Relasi

### 1. Relasi 1:N (One-to-Many)

**Definisi:** Satu record di table A bisa berhubungan dengan BANYAK record di table B, tapi satu record di table B hanya berhubungan dengan SATU record di table A.

#### Contoh 1: Destinations → Assets
```
1 Destination (Raja Ampat) 
    ↓ (1:N)
    ├─ Asset 1 (3D Model Building.gltf)
    ├─ Asset 2 (Panorama 360°.jpg)
    ├─ Asset 3 (Audio Guide.mp3)
    └─ Asset 4 (Texture Map.png)
```

**SQL:**
```sql
SELECT d.name, COUNT(a.id) as jumlah_asset
FROM destinations d
LEFT JOIN assets a ON d.id = a.destination_id
GROUP BY d.id;
```

#### Contoh 2: Virtual Tours → Tour Spots
```
1 Virtual Tour (Raja Ampat 3D)
    ↓ (1:N)
    ├─ Tour Spot 1 (Pulau Wai)
    ├─ Tour Spot 2 (Terumbu Karang)
    └─ Tour Spot 3 (Biodiversity Area)
```

#### Contoh 3: Destinations → Virtual Tours
```
1 Destination
    ↓ (1:N)
    ├─ Virtual Tour 1
    ├─ Virtual Tour 2
    └─ Virtual Tour 3
```

#### Contoh 4: Tourism Events → Event Participants
```
1 Event (Diving Expedition)
    ↓ (1:N)
    ├─ Participant 1 (John)
    ├─ Participant 2 (Sarah)
    └─ Participant 3 (Ahmed)
```

#### Contoh 5: Conservation Activity → Volunteers
```
1 Conservation Activity (Beach Cleanup)
    ↓ (1:N)
    ├─ Volunteer 1 (Ali - 5 jam)
    ├─ Volunteer 2 (Budi - 8 jam)
    └─ Volunteer 3 (Citra - 6 jam)
```

#### Daftar Relasi 1:N dalam Database:

| Parent (1) | Child (N) | Foreign Key |
|-----------|----------|------------|
| `users` | `tourism_events` | `stakeholder_id` |
| `users` | `conservation_activities` | `stakeholder_id` |
| `users` | `environmental_reports` | `stakeholder_id` |
| `users` | `educational_contents` | `submitted_by_id` |
| `users` | `educational_contents` | `validated_by_id` |
| `destinations` | `assets` | `destination_id` |
| `destinations` | `virtual_tours` | `destination_id` |
| `destinations` | `tourism_events` | `destination_id` |
| `destinations` | `conservation_activities` | `destination_id` |
| `destinations` | `educational_contents` | `destination_id` |
| `destinations` | `environmental_reports` | `destination_id` |
| `virtual_tours` | `tour_spots` | `virtual_tour_id` |
| `tourism_events` | `event_participants` | `tourism_event_id` |
| `conservation_activities` | `volunteers` | `conservation_activity_id` |

---

### 2. Relasi N:1 (Many-to-One)

**Definisi:** Kebalikan dari 1:N. Banyak record di table A berhubungan dengan SATU record di table B.

**Catatan:** Sebenarnya N:1 dan 1:N adalah relasi yang sama, hanya dilihat dari sudut pandang yang berbeda.

#### Contoh: Assets → Destination (dilihat dari Assets)
```
Asset 1 (Model 3D) ─┐
Asset 2 (Panorama) ─┼─→ 1 Destination (Raja Ampat)
Asset 3 (Audio)    ─┘
Asset 4 (Texture)  ─┘
```

#### Visualisasi N:1:
```sql
-- Query N:1: Banyak asset untuk satu destinasi
SELECT a.name as asset_name, d.name as destination_name
FROM assets a
JOIN destinations d ON a.destination_id = d.id
WHERE d.name = 'Raja Ampat Islands';

-- Hasil:
-- 3D Model Building.gltf      | Raja Ampat Islands
-- Panorama 360°.jpg            | Raja Ampat Islands
-- Audio Guide.mp3              | Raja Ampat Islands
```

---

### 3. Relasi M:N (Many-to-Many)

**Definisi:** Banyak record di table A bisa berhubungan dengan BANYAK record di table B. Memerlukan tabel pivot/junction untuk menghubungkan.

#### Contoh 1: Users ↔ Virtual Tours (via user_virtual_tour)

```
Users                           Virtual Tours
┌─────────────┐                ┌──────────────┐
│ User 1 (John) ────┐          │ Tour 1       │
│ User 2 (Sarah)────┼────────→ │ Tour 2       │
│ User 3 (Ahmed) ───┘          │ Tour 3       │
└─────────────┘     (M:N)      └──────────────┘
```

**Tabel Pivot:**
```
user_virtual_tour:
┌──────────┬────────────────┐
│ user_id  │ virtual_tour_id│
├──────────┼────────────────┤
│ 1        │ 1              │  ← John completed Tour 1
│ 1        │ 2              │  ← John completed Tour 2
│ 2        │ 1              │  ← Sarah completed Tour 1
│ 3        │ 3              │  ← Ahmed completed Tour 3
└──────────┴────────────────┘
```

**Interpretasi:**
- User 1 (John) sudah menyelesaikan 2 tour (Tour 1, Tour 2)
- User 2 (Sarah) sudah menyelesaikan 1 tour (Tour 1)
- User 3 (Ahmed) sudah menyelesaikan 1 tour (Tour 3)
- Tour 1 sudah diselesaikan oleh 2 user (John, Sarah)
- Tour 2 sudah diselesaikan oleh 1 user (John)
- Tour 3 sudah diselesaikan oleh 1 user (Ahmed)

**SQL Query:**
```sql
-- Berapa banyak tur yang sudah diselesaikan John?
SELECT COUNT(*) as tours_completed
FROM user_virtual_tour uvt
WHERE uvt.user_id = 1;
-- Result: 2

-- Berapa banyak user yang sudah menyelesaikan Tour 1?
SELECT COUNT(*) as completed_by_users
FROM user_virtual_tour uvt
WHERE uvt.virtual_tour_id = 1;
-- Result: 2

-- Dapatkan semua tur yang sudah diselesaikan John
SELECT vt.name, vt.slug
FROM virtual_tours vt
JOIN user_virtual_tour uvt ON vt.id = uvt.virtual_tour_id
WHERE uvt.user_id = 1;
```

#### Contoh 2: Users ↔ Events (via event_participants)

```
Users                    Tourism Events
┌──────────────┐        ┌────────────────────┐
│ User 1 (John) ────┐   │ Event 1 (Diving)   │
│ User 2 (Sarah)─┐  ├──→│ Event 2 (Hiking)   │
│ User 3 (Ahmed) ┤  │   │ Event 3 (Kayaking) │
└──────────────┘│  │   └────────────────────┘
               └┬──┘    (M:N)
```

**Tabel Pivot:**
```
event_participants:
┌──────────┬─────────────────┬────────┐
│ user_id  │ tourism_event_id│ status │
├──────────┼─────────────────┼────────┤
│ 1        │ 1               │ confirmed │
│ 1        │ 2               │ pending   │
│ 2        │ 1               │ confirmed │
│ 3        │ 3               │ confirmed │
└──────────┴─────────────────┴────────┘
```

#### Contoh 3: Users ↔ Conservation Activities (via volunteers)

```
Users                        Conservation Activities
┌──────────────┐            ┌──────────────────────┐
│ User 1 (Ali)  ────┐       │ Activity 1 (Beach    │
│ User 2 (Budi) ──┐ ├──────→│ Cleanup)             │
│ User 3 (Citra) ─┤ │       │ Activity 2 (Coral    │
└──────────────┘  │ │       │ Restoration)         │
                  └─┘       └──────────────────────┘
                  (M:N)
```

**Tabel Pivot:**
```
volunteers:
┌──────────┬────────────────────────┬─────────────────────┐
│ user_id  │ conservation_activity_id│ hours_contributed   │
├──────────┼────────────────────────┼─────────────────────┤
│ 1        │ 1                      │ 5 jam               │
│ 2        │ 1                      │ 8 jam               │
│ 3        │ 2                      │ 6 jam               │
└──────────┴────────────────────────┴─────────────────────┘
```

**Interpretasi:**
- Beach Cleanup Activity memiliki 2 relawan (Ali 5 jam, Budi 8 jam)
- Total relawan hours untuk Beach Cleanup = 13 jam
- Ali sudah relawan di 1 aktivitas (5 jam)
- Budi sudah relawan di 1 aktivitas (8 jam)

**SQL Query:**
```sql
-- Jumlah relawan per aktivitas
SELECT ca.title, COUNT(v.id) as jumlah_relawan, SUM(v.hours_contributed) as total_hours
FROM conservation_activities ca
LEFT JOIN volunteers v ON ca.id = v.conservation_activity_id
GROUP BY ca.id;
```

#### Daftar Relasi M:N dalam Database:

| Table A | Pivot Table | Table B |
|---------|------------|---------|
| `users` | `user_virtual_tour` | `virtual_tours` |
| `users` | `event_participants` | `tourism_events` |
| `users` | `volunteers` | `conservation_activities` |

---

## 📊 Diagram Relasi

### Diagram ER (Entity-Relationship)

```
                          ┌─────────────────┐
                          │     USERS       │
                          │                 │
                          │ - id (PK)       │
                          │ - name          │
                          │ - email         │
                          │ - roles (JSON)  │
                          │ - phone         │
                          │ - address       │
                          │ - avatar        │
                          │ - google_id     │
                          └────────┬────────┘
                                   │
                    ┌──────────────┼──────────────┬──────────────┬──────────────┐
                    │              │              │              │              │
                    │ (1:N)        │ (1:N)        │ (1:N)        │ (1:N)        │
                    ↓              ↓              ↓              ↓              ↓
      ┌─────────────────────┐  ┌──────────────────────┐  ┌──────────────────────┐
      │  TOURISM_EVENTS     │  │ CONSERVATION_        │  │ ENVIRONMENTAL_       │
      │                     │  │ ACTIVITIES           │  │ REPORTS              │
      │ - id (PK)          │  │                      │  │                      │
      │ - destination_id   │  │ - id (PK)            │  │ - id (PK)            │
      │ - stakeholder_id   │  │ - destination_id     │  │ - destination_id     │
      │ - title           │  │ - stakeholder_id     │  │ - stakeholder_id     │
      │ - start_date      │  │ - title              │  │ - report_type        │
      │ - end_date        │  │ - start_date         │  │ - severity           │
      │ - status          │  │ - status             │  │ - status             │
      └───────┬───────────┘  └────────┬─────────────┘  └──────────────────────┘
              │                       │
              │ (1:N)                 │ (1:N)
              ↓                       ↓
      ┌──────────────────┐   ┌─────────────────┐
      │ EVENT_           │   │ VOLUNTEERS      │
      │ PARTICIPANTS     │   │                 │
      │                  │   │ - user_id (PK)  │
      │ - user_id (PK)   │   │ - conservation_ │
      │ - tourism_event_ │   │   activity_id   │
      │   id (PK)        │   │ - hours_        │
      │ - status         │   │   contributed   │
      └──────────────────┘   └─────────────────┘

                    ┌─────────────────┐
                    │  DESTINATIONS   │
                    │                 │
                    │ - id (PK)       │
                    │ - name          │
                    │ - slug          │
                    │ - location      │
                    │ - latitude      │
                    │ - longitude     │
                    │ - status        │
                    │ - view_count    │
                    └────────┬────────┘
                             │
        ┌────────────────────┼────────────────────┬──────────────┐
        │                    │                    │              │
        │ (1:N)              │ (1:N)              │ (1:N)        │ (1:N)
        ↓                    ↓                    ↓              ↓
   ┌─────────┐    ┌──────────────────┐   ┌──────────────┐  ┌──────────────────┐
   │ ASSETS  │    │ VIRTUAL_TOURS    │   │ TOURISM_     │  │ EDUCATIONAL_     │
   │         │    │                  │   │ EVENTS       │  │ CONTENTS         │
   │ - id    │    │ - id (PK)        │   │ (see above)  │  │                  │
   │ - type  │    │ - destination_id │   │              │  │ - destination_id │
   │ - file_ │    │ - slug           │   └──────────────┘  │ - submitted_by_id│
   │  path   │    │ - difficulty     │                    │ - validated_by_id│
   │ - size  │    │ - duration       │                    │ - validation_    │
   └─────────┘    │ - status         │                    │   status         │
                  └────────┬─────────┘                    └──────────────────┘
                           │
                           │ (1:N)
                           ↓
                    ┌──────────────────┐
                    │ TOUR_SPOTS       │
                    │                  │
                    │ - id (PK)        │
                    │ - virtual_tour_id│
                    │ - name           │
                    │ - order_number   │
                    │ - position_x/y/z │
                    │ - hotspots (JSON)│
                    │ - audio_guide    │
                    └──────────────────┘

                         (M:N Relationships)
                    
   USERS ←─user_virtual_tour─→ VIRTUAL_TOURS
   
   USERS ←─event_participants─→ TOURISM_EVENTS
   
   USERS ←─volunteers─→ CONSERVATION_ACTIVITIES
```

---

## 💻 Query Contoh

### Query 1: Dapatkan semua destinasi dengan statistik lengkap

```sql
SELECT 
    d.id,
    d.name,
    d.location,
    d.view_count,
    COUNT(DISTINCT vt.id) as total_virtual_tours,
    COUNT(DISTINCT ts.id) as total_tour_spots,
    COUNT(DISTINCT te.id) as total_events,
    COUNT(DISTINCT ca.id) as total_activities,
    COUNT(DISTINCT ec.id) as total_contents,
    COUNT(DISTINCT er.id) as total_reports,
    COUNT(DISTINCT a.id) as total_assets
FROM destinations d
LEFT JOIN virtual_tours vt ON d.id = vt.destination_id
LEFT JOIN tour_spots ts ON vt.id = ts.virtual_tour_id
LEFT JOIN tourism_events te ON d.id = te.destination_id
LEFT JOIN conservation_activities ca ON d.id = ca.destination_id
LEFT JOIN educational_contents ec ON d.id = ec.destination_id
LEFT JOIN environmental_reports er ON d.id = er.destination_id
LEFT JOIN assets a ON d.id = a.destination_id
GROUP BY d.id
ORDER BY d.view_count DESC;
```

### Query 2: Dapatkan aktivitas konservasi dengan detail relawan

```sql
SELECT 
    ca.id,
    ca.title,
    ca.category,
    ca.status,
    COUNT(v.id) as total_volunteers,
    SUM(v.hours_contributed) as total_hours,
    GROUP_CONCAT(u.name SEPARATOR ', ') as volunteer_names
FROM conservation_activities ca
LEFT JOIN volunteers v ON ca.id = v.conservation_activity_id
LEFT JOIN users u ON v.user_id = u.id
WHERE ca.destination_id = 1
GROUP BY ca.id
ORDER BY ca.start_date DESC;
```

### Query 3: Dapatkan event dengan peserta terkonfirmasi

```sql
SELECT 
    te.id,
    te.title,
    te.start_date,
    te.end_date,
    te.expected_participants,
    COUNT(CASE WHEN ep.status = 'confirmed' THEN 1 END) as confirmed_count,
    COUNT(CASE WHEN ep.status = 'pending' THEN 1 END) as pending_count,
    COUNT(ep.id) as total_registered
FROM tourism_events te
LEFT JOIN event_participants ep ON te.id = ep.tourism_event_id
WHERE YEAR(te.start_date) = 2025
GROUP BY te.id
ORDER BY te.start_date ASC;
```

### Query 4: Dapatkan konten edukatif dengan status validasi

```sql
SELECT 
    ec.id,
    ec.title,
    ec.type,
    ec.status,
    ec.view_count,
    u1.name as submitted_by,
    u2.name as validated_by,
    ec.validation_status,
    ec.validated_at
FROM educational_contents ec
LEFT JOIN users u1 ON ec.submitted_by_id = u1.id
LEFT JOIN users u2 ON ec.validated_by_id = u2.id
WHERE ec.validation_status = 'pending'
ORDER BY ec.created_at DESC;
```

### Query 5: Dapatkan user dengan aktivitas lengkap

```sql
SELECT 
    u.id,
    u.name,
    u.email,
    COUNT(DISTINCT uvt.virtual_tour_id) as tours_completed,
    COUNT(DISTINCT ep.tourism_event_id) as events_joined,
    COUNT(DISTINCT v.conservation_activity_id) as activities_volunteered,
    SUM(v.hours_contributed) as total_volunteer_hours
FROM users u
LEFT JOIN user_virtual_tour uvt ON u.id = uvt.user_id
LEFT JOIN event_participants ep ON u.id = ep.user_id AND ep.status = 'confirmed'
LEFT JOIN volunteers v ON u.id = v.user_id AND v.status = 'completed'
WHERE JSON_CONTAINS(u.roles, '"tourist"')
GROUP BY u.id
ORDER BY total_volunteer_hours DESC;
```

### Query 6: Dapatkan laporan lingkungan yang belum diresolusi

```sql
SELECT 
    er.id,
    er.report_type,
    er.description,
    er.severity,
    er.status,
    d.name as destination,
    u.name as reported_by,
    DATEDIFF(NOW(), er.reported_at) as days_since_reported
FROM environmental_reports er
JOIN destinations d ON er.destination_id = d.id
JOIN users u ON er.stakeholder_id = u.id
WHERE er.status != 'resolved'
ORDER BY er.severity DESC, er.reported_at ASC;
```

### Query 7: Dapatkan virtual tour dengan user yang sudah menyelesaikan

```sql
SELECT 
    vt.id,
    vt.name,
    vt.difficulty,
    vt.duration,
    COUNT(DISTINCT uvt.user_id) as users_completed,
    GROUP_CONCAT(u.name SEPARATOR ', ') as completed_by_users
FROM virtual_tours vt
LEFT JOIN user_virtual_tour uvt ON vt.id = uvt.virtual_tour_id
LEFT JOIN users u ON uvt.user_id = u.id
WHERE vt.destination_id = 1
GROUP BY vt.id
ORDER BY users_completed DESC;
```

---

## 📝 Kesimpulan

Database Smart Ecotourism Platform didesain dengan:

✅ **Efisiensi Data**: Menggunakan normalisasi untuk menghindari redundansi  
✅ **Integritas Referensial**: Foreign keys dan constraints untuk data consistency  
✅ **Performance**: Indexes pada kolom yang sering diquery  
✅ **Skalabilitas**: Struktur yang mendukung pertumbuhan data  
✅ **Fleksibilitas**: JSON columns untuk data yang dinamis  
✅ **Multi-language**: UTF8MB4 encoding untuk semua bahasa  

Dengan 12 tabel core dan relasi yang jelas (1:N, N:1, M:N), sistem ini siap mendukung operasional Smart Ecotourism Platform yang kompleks dan multi-user.

---

**Dokumentasi ini dibuat pada: Desember 2025**  
**Versi Database: 1.0**  
**Status: Production Ready**
