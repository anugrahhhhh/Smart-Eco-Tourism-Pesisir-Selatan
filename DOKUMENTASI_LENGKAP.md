# 📚 SMART ECOTOURISM PLATFORM - DOKUMENTASI LENGKAP

**Versi:** 1.0  
**Tanggal:** Desember 2025  
**Bahasa:** Indonesia

---

## 📑 Daftar Isi

1. [Perbedaan Class Diagram vs Database Schema](#perbedaan-class-diagram-vs-database-schema)
2. [Struktur File](#struktur-file)
3. [Class Diagram - Model Eloquent](#class-diagram--model-eloquent)
4. [Database Schema - Struktur Tabel SQL](#database-schema--struktur-tabel-sql)
5. [Jenis-Jenis Relasi](#jenis-jenis-relasi)
6. [Diagram Relasi Visual](#diagram-relasi-visual)
7. [Contoh Query](#contoh-query)

---

## 🔀 Perbedaan Class Diagram vs Database Schema

### **CLASS DIAGRAM (Model Eloquent Laravel)**
📁 File: `diagrams/class-diagram-indonesia.puml`

**Tujuan:**
- Menggambarkan struktur **aplikasi** (Object-Oriented Programming)
- Menunjukkan **behavior/method** yang bisa dilakukan
- Menampilkan **relationships** dalam konteks OOP
- Digunakan untuk **development** aplikasi

**Konten:**
- Properties/fields model
- **Methods bisnis logic** (contoh: `hasRole()`, `submitForValidation()`, `markAsResolved()`)
- Relationships: `hasMany()`, `belongsTo()`, `belongsToMany()`
- Notes & dokumentasi fitur

**Analogi:**
Resep masak - menunjukkan **instruksi apa yang bisa dilakukan** dengan bahan

---

### **DATABASE SCHEMA (Struktur Tabel SQL)**
📁 File: `database/SCHEMA_DATABASE_INDONESIA.sql`

**Tujuan:**
- Menggambarkan struktur **database** (Relational Database)
- Menunjukkan **bagaimana data disimpan**
- Menampilkan **foreign keys & constraints**
- Digunakan untuk **setup database**

**Konten:**
- Table definitions
- Kolom dengan tipe data (VARCHAR, INT, JSON, TIMESTAMP, dll)
- Foreign Keys dengan ON DELETE/UPDATE rules
- Indexes & performance optimization
- SQL comments & dokumentasi

**Analogi:**
Lemari - menunjukkan **bagaimana & di mana bahan disimpan**

---

## 📂 Struktur File

```
smart-ecotourism/
├── diagrams/
│   ├── class-diagram-indonesia.puml          ✅ CLASS DIAGRAM (Model)
│   ├── class-diagram-proper.puml             (English version)
│   └── 19-class-diagram-sql.puml             (Old version)
│
├── database/
│   ├── SCHEMA_DATABASE_INDONESIA.sql         ✅ DATABASE SCHEMA (SQL) - GUNAKAN INI
│   ├── schema_dengan_relasi.sql              (SQL with detailed relasi)
│   ├── database_schema_drawsql.sql           (DrawSQL format)
│   ├── install_schema.sql                    (Production install script)
│   ├── DOKUMENTASI_DATABASE.md               (Dokumentasi lama)
│   └── ER_DIAGRAM.sql                        (ER diagram)
│
└── DOKUMENTASI_LENGKAP.md                    ✅ FILE INI

```

### **File Yang Harus Digunakan:**

| Kebutuhan | File | Bahasa |
|-----------|------|--------|
| Model/Class Diagram | `diagrams/class-diagram-indonesia.puml` | 🇮🇩 Indonesia |
| Database Schema | `database/SCHEMA_DATABASE_INDONESIA.sql` | 🇮🇩 Indonesia |
| ER Diagram | Generate dari schema SQL | Visual |

---

## 🎯 Class Diagram – Model Eloquent

### **Daftar Kelas (12 Model)**

#### 1. **Pengguna** (User)
```php
class Pengguna {
    - id: int
    - nama: string
    - email: string (unique)
    - peran: array ["wisatawan", "admin", "pemangkuKepentingan"]
    - telepon: string
    - alamat: string
    - avatar: string
    
    + hasRole(role): bool
    + isAdmin(): bool
    + isTourist(): bool
    + isStakeholder(): bool
    
    ~ hasMany turVirtual (M:N via pivot)
    ~ hasMany eventWisata (as organizer)
    ~ hasMany aktivitasKonservasi (as organizer)
}
```

**Methods Penting:**
- `memilikiPeran()` - Cek apakah user punya peran tertentu
- `adalahAdmin()` / `adalahWisatawan()` - Shortcut methods

---

#### 2. **Destinasi**
```php
class Destinasi {
    - id: int
    - nama: string (unique slug)
    - deskripsi: string
    - lokasi: string
    - lintang/bujur: decimal (untuk peta)
    - galeri: array (multiple images)
    - status: active/inactive
    
    + incrementViewCount(): void
    + getStats(): array
    + ambilKoordinat(): array
    
    ~ hasMany aset, turVirtual, eventWisata
    ~ hasMany aktivitasKonservasi
}
```

**Relasi Keluar:**
- 1 destinasi → banyak tur virtual
- 1 destinasi → banyak event wisata
- 1 destinasi → banyak aktivitas konservasi

---

#### 3. **TurVirtual** (Virtual Tour 3D)
```php
class TurVirtual {
    - id: int
    - nama: string
    - durasi: int (minutes)
    - tingkat_kesulitan: easy/moderate/hard
    - status: active/inactive
    - jumlah_penyelesai: int (untuk tracking)
    
    + incrementCompletionCount(): void
    + getCompletionPercentage(user): float
    + isCompleted(user): bool
    
    ~ belongsTo destinasi
    ~ hasMany hotspotTur
    ~ belongsToMany pengguna (M:N)
}
```

**Fitur Khusus:**
- Multiple hotspots (interactive points)
- Difficulty levels
- User completion tracking

---

#### 4. **HotspotTur** (Interactive Points dalam Tur)
```php
class HotspotTur {
    - id: int
    - nama: string
    - nomor_urutan: int
    - panorama_image: string (360° photo)
    - posisi_x, posisi_y, posisi_z: decimal (3D coords)
    - hotspot: array (JSON interactive points)
    - panduan_audio: string (URL or path)
    
    + getPosition(): array
    + getHotspots(): array
    + getNextSpot(): HotspotTur
    
    ~ belongsTo turVirtual
}
```

---

#### 5. **PengganaHotspotTur** (Pivot - M:N)
```php
class PengganaHotspotTur {
    - user_id: int
    - tur_virtual_id: int
    - persentase_selesai: int (0-100)
    - jam_digunakan: int
    
    Unique constraint: (user_id, tur_virtual_id)
}
```

**Relasi M:N:**
- 1 pengguna bisa menyelesaikan banyak tur
- 1 tur bisa diselesaikan banyak pengguna

---

#### 6. **KontenEdukasi** (Educational Content)
```php
class KontenEdukasi {
    - id: int
    - judul: string
    - tipe: article/video/journal/infographic
    - konten: LONGTEXT
    - status: draft/published
    - jumlah_tampilan: int
    
    -- Workflow Validasi
    - dikirim_oleh_id: user (submitter)
    - divalidasi_oleh_id: user (validator - admin)
    - status_validasi: pending/approved/rejected
    - catatan_validasi: string
    
    + submitForValidation(): void
    + approve(notes): void
    + reject(notes): void
    + publish(): void
    
    ~ belongsTo destinasi (optional)
    ~ belongsTo pengguna (submitted_by)
    ~ belongsTo pengguna (validated_by)
}
```

**Workflow Validasi:**
```
User submit → Status: menunggu → 
Admin review → Approve/Reject → 
Status: disetujui/ditolak
```

---

#### 7. **EventWisata** (Tourism Event)
```php
class EventWisata {
    - id: int
    - judul: string
    - deskripsi: string
    - tanggal_mulai, tanggal_selesai: datetime
    - lokasi: string
    - status: planning/ongoing/completed/cancelled
    - peserta_diharapkan, peserta_sebenarnya: int
    - hasil_akhir: LONGTEXT
    
    + getParticipantCount(): int
    + updateParticipantCount(): void
    + isUpcoming(), isOngoing(), isCompleted(): bool
    
    ~ belongsTo destinasi
    ~ belongsTo pengguna (organizer)
    ~ hasMany pesertaEvent
    ~ belongsToMany pengguna (M:N)
}
```

---

#### 8. **PesertaEvent** (Pivot - M:N)
```php
class PesertaEvent {
    - user_id: int
    - event_wisata_id: int
    - status: pending/registered/attended/cancelled
    - terdaftar_pada: timestamp
    - verifikasi_kehadiran: timestamp
    
    Unique constraint: (user_id, event_wisata_id)
}
```

**Relasi M:N:**
- 1 pengguna bisa join banyak event
- 1 event bisa diikuti banyak pengguna

---

#### 9. **AktivitasKonservasi** (Conservation Activity)
```php
class AktivitasKonservasi {
    - id: int
    - judul: string
    - deskripsi: string
    - kategori: reforestation/cleanup/research/other
    - status: planned/in_progress/completed
    - tanggal_mulai, tanggal_selesai: datetime
    - jumlah_relawan: int (tracking)
    - hasil_akhir: LONGTEXT
    - gambar: string
    
    + getVolunteerCount(): int
    + updateVolunteerCount(): void
    + calculateImpact(): array
    
    ~ belongsTo destinasi
    ~ belongsTo pengguna (organizer)
    ~ hasMany relawan
    ~ belongsToMany pengguna (M:N)
}
```

---

#### 10. **Relawan** (Pivot - M:N)
```php
class Relawan {
    - user_id: int
    - aktivitas_konservasi_id: int
    - status: pending/approved/active/completed
    - motivasi: LONGTEXT
    - jam_dikontribusikan: int
    - catatan_dampak: LONGTEXT
    
    Unique constraint: (user_id, aktivitas_konservasi_id)
}
```

**Relasi M:N:**
- 1 pengguna bisa volunteer di banyak aktivitas
- 1 aktivitas bisa punya banyak volunteer

---

#### 11. **LaporanLingkungan** (Environmental Report)
```php
class LaporanLingkungan {
    - id: int
    - tipe_laporan: damage/trash/pollution/wildlife/visitor_hotspot/other
    - deskripsi: LONGTEXT
    - dampak: LONGTEXT
    - tingkat_keparahan: low/medium/high/critical
    - status: reported/investigating/action_taken/resolved
    - gambar: string
    - dilaporkan_pada: datetime
    - diselesaikan_pada: datetime (nullable)
    - tindakan_dilakukan: LONGTEXT
    
    + markAsInvestigating(): void
    + markAsResolved(action): void
    + getSeverity(): string
    + isResolved(): bool
    
    ~ belongsTo destinasi
    ~ belongsTo pengguna (stakeholder/reporter)
}
```

---

#### 12. **Aset** (Digital Assets)
```php
class Aset {
    - id: int
    - tipe: model_3d/panorama_360/texture/audio
    - path_file: string
    - ukuran_file: int (bytes)
    - tipe_file: string (MIME type)
    - metadata: JSON
    
    + getDownloadUrl(): string
    + getFileSize(): string
    + isModel3D(), isPanorama(): bool
    
    ~ belongsTo destinasi
}
```

---

## 🗄️ Database Schema – Struktur Tabel SQL

### **12 Tabel Inti**

| # | Nama Tabel | Relasi | Deskripsi |
|---|-----------|--------|-----------|
| 1 | `pengguna` | Hub central | Akun pengguna dengan RBAC |
| 2 | `destinasi` | Hub central | Destinasi wisata utama |
| 3 | `aset` | N:1 ke destinasi | File digital (3D, panorama, audio) |
| 4 | `tur_virtual` | N:1 ke destinasi, 1:N ke hotspot | Tur virtual 3D |
| 5 | `hotspot_tur` | N:1 ke tur_virtual | Hotspot interaktif dalam tur |
| 6 | `user_tur_virtual` | **PIVOT M:N** | User menyelesaikan tur |
| 7 | `konten_edukasi` | N:1 ke destinasi & pengguna | Konten dengan workflow validasi |
| 8 | `event_wisata` | N:1 ke destinasi & pengguna | Event wisata |
| 9 | `peserta_event` | **PIVOT M:N** | User join event |
| 10 | `aktivitas_konservasi` | N:1 ke destinasi & pengguna | Program konservasi |
| 11 | `relawan` | **PIVOT M:N** | User volunteer di aktivitas |
| 12 | `laporan_lingkungan` | N:1 ke destinasi & pengguna | Laporan monitoring |

---

## 🔗 Jenis-Jenis Relasi

### **1. RELASI 1:N (Satu ke Banyak) - 9 relasi**

**Pola:** 1 Record di tabel A → Banyak records di tabel B

#### Contoh 1: destinasi --1:N--> tur_virtual
```sql
Destinasi "Bali"
├── Tur Virtual "Virtual Ubud"
├── Tur Virtual "Virtual Pantai Kuta"
└── Tur Virtual "Virtual Gunung Agung"

-- Implementation di SQL:
-- Tabel tur_virtual punya FK: destinasi_id
```

#### Contoh 2: tur_virtual --1:N--> hotspot_tur
```sql
Tur Virtual "Virtual Ubud"
├── Hotspot 1: "Entrance Ubud Palace"
├── Hotspot 2: "Main Hall"
├── Hotspot 3: "Garden Area"
└── Hotspot 4: "Exit"

-- Implementation di SQL:
-- Tabel hotspot_tur punya FK: tur_virtual_id
```

#### Semua Relasi 1:N:
1. destinasi → aset
2. destinasi → tur_virtual
3. destinasi → event_wisata
4. destinasi → aktivitas_konservasi
5. destinasi → konten_edukasi
6. destinasi → laporan_lingkungan
7. tur_virtual → hotspot_tur
8. event_wisata → peserta_event
9. aktivitas_konservasi → relawan

---

### **2. RELASI N:1 (Banyak ke Satu) - 15 relasi**

**Pola:** Inverse dari 1:N (sama tapi viewed from many side)

#### Contoh:
```sql
aset --N:1--> destinasi
-- Banyak aset milik satu destinasi

tur_virtual --N:1--> destinasi
-- Banyak tur virtual dimiliki satu destinasi
```

---

### **3. RELASI M:N (Banyak ke Banyak) - 3 relasi via PIVOT TABLE**

**Pola:** Banyak records di A ↔ Banyak records di B (via junction table)

#### **Relasi M:N #1: pengguna ↔ tur_virtual**

**Via Pivot Table:** `user_tur_virtual`

```sql
Pengguna (Users)            Tur Virtual
┌──────────────┐            ┌──────────────┐
│ ID 1: Budi   │            │ ID 1: Ubud   │
│ ID 2: Ani    │ ─────────→ │ ID 2: Pantai │
│ ID 3: Citra  │            │ ID 3: Gunung │
└──────────────┘            └──────────────┘

Pivot Table: user_tur_virtual
┌─────────────┬────────────────┬──────────────┐
│ user_id     │ tur_virtual_id │ persentase   │
├─────────────┼────────────────┼──────────────┤
│ 1 (Budi)    │ 1 (Ubud)       │ 70%          │
│ 1 (Budi)    │ 2 (Pantai)     │ 100%         │
│ 1 (Budi)    │ 3 (Gunung)     │ 30%          │
│ 2 (Ani)     │ 1 (Ubud)       │ 100%         │
│ 2 (Ani)     │ 3 (Gunung)     │ 50%          │
│ 3 (Citra)   │ 2 (Pantai)     │ 80%          │
└─────────────┴────────────────┴──────────────┘

Penjelasan:
- Budi menyelesaikan 3 tur (Ubud 70%, Pantai 100%, Gunung 30%)
- Tur Ubud diselesaikan oleh 2 orang (Budi, Ani)
- Tur Pantai diselesaikan oleh 2 orang (Budi, Citra)
```

---

#### **Relasi M:N #2: pengguna ↔ event_wisata**

**Via Pivot Table:** `peserta_event`

```sql
Pengguna               Event Wisata
┌──────────────┐       ┌──────────────────┐
│ ID 1: Rina   │       │ ID 1: Diving     │
│ ID 2: Doni   │ ────→ │ ID 2: Trekking   │
│ ID 3: Eka    │       │ ID 3: Snorkeling │
└──────────────┘       └──────────────────┘

Pivot Table: peserta_event
┌─────────┬─────────────┬────────┐
│ user_id │ event_id    │ status │
├─────────┼─────────────┼────────┤
│ 1 (R)   │ 1 (Diving)  │ hadir  │
│ 1 (R)   │ 2 (Trekking)│ hadir  │
│ 1 (R)   │ 3 (Snorkel) │ menunggu│
│ 2 (D)   │ 1 (Diving)  │ hadir  │
│ 2 (D)   │ 3 (Snorkel) │ hadir  │
│ 3 (E)   │ 2 (Trekking)│ hadir  │
└─────────┴─────────────┴────────┘

Penjelasan:
- Rina join 3 event (Diving hadir, Trekking hadir, Snorkeling menunggu)
- Event Diving diikuti 2 orang (Rina, Doni)
- Event Trekking diikuti 2 orang (Rina, Eka)
```

---

#### **Relasi M:N #3: pengguna ↔ aktivitas_konservasi**

**Via Pivot Table:** `relawan`

```sql
Pengguna               Aktivitas Konservasi
┌──────────────┐       ┌──────────────────────┐
│ ID 1: Gani   │       │ ID 1: Reboisasi      │
│ ID 2: Hani   │ ────→ │ ID 2: Pembersihan L. │
│ ID 3: Ika    │       │ ID 3: Penelitian     │
└──────────────┘       └──────────────────────┘

Pivot Table: relawan
┌─────────┬──────────────┬────────┬──────────┐
│ user_id │ aktivitas_id │ status │ jam_jam  │
├─────────┼──────────────┼────────┼──────────┤
│ 1 (G)   │ 1 (Reboisasi)│ selesai│ 30       │
│ 1 (G)   │ 2 (Pembersih)│ aktif  │ 20       │
│ 2 (H)   │ 1 (Reboisasi)│ selesai│ 25       │
│ 2 (H)   │ 3 (Penelitian│ aktif  │ 15       │
│ 3 (I)   │ 2 (Pembersih)│ selesai│ 40       │
└─────────┴──────────────┴────────┴──────────┘

Penjelasan:
- Gani volunteer di 2 aktivitas (Reboisasi 30 jam, Pembersihan 20 jam)
- Aktivitas Reboisasi punya 2 volunteer (Gani, Hani)
- Aktivitas Pembersihan punya 2 volunteer (Gani, Ika)
```

---

## 📊 Diagram Relasi Visual

```
                    ┌─────────────────┐
                    │   PENGGUNA      │
                    │   (Hub Central) │
                    └────────┬────────┘
                             │
         ┌───────────────────┼───────────────────┐
         │                   │                   │
         ▼                   ▼                   ▼
    ┌────────────┐  ┌──────────────┐  ┌──────────────────┐
    │ DESTINASI  │  │ EVENT WISATA │  │ AKTIVITAS        │
    │(1:N pivot) │  │(1:N pivot)   │  │ KONSERVASI(1:N)  │
    └─┬──────────┘  └──────┬───────┘  └────────┬─────────┘
      │                    │                   │
   ┌──┴──┬──────┬──────┬───┴──┐             ┌──┴──┐
   ▼     ▼      ▼      ▼      ▼             ▼     ▼
 ASET  TUR   KONTEN  LAPORAN PESERTA   RELAWAN HOTSPOT
 (N:1) VIRTUAL (N:1)  (N:1)  EVENT    (PIVOT)   (N:1)
       (N:1)           (N:1)  (PIVOT)

LEGENDA:
─► = 1:N (Satu ke Banyak)
◄─ = N:1 (Banyak ke Satu)
◄─► = M:N (Banyak ke Banyak via Pivot)

PIVOT TABLES (M:N):
1. user_tur_virtual ◄─► pengguna ↔ tur_virtual
2. peserta_event ◄─► pengguna ↔ event_wisata
3. relawan ◄─► pengguna ↔ aktivitas_konservasi
```

---

## 📝 Contoh Query

### **Query 1: Relasi 1:N**
```sql
-- Ambil semua tur virtual dari destinasi "Bali"
SELECT vt.nama, vt.durasi, vt.tingkat_kesulitan
FROM tur_virtual vt
JOIN destinasi d ON vt.destinasi_id = d.id
WHERE d.nama = 'Bali';
```

### **Query 2: Relasi N:1**
```sql
-- Ambil konten edukasi dengan info pengirim dan validator
SELECT 
    ke.judul,
    p1.nama AS 'Dikirim Oleh',
    p2.nama AS 'Divalidasi Oleh',
    ke.status_validasi
FROM konten_edukasi ke
LEFT JOIN pengguna p1 ON ke.dikirim_oleh_id = p1.id
LEFT JOIN pengguna p2 ON ke.divalidasi_oleh_id = p2.id;
```

### **Query 3: Relasi M:N**
```sql
-- Ambil semua tur yang sudah diselesaikan user dengan persentase
SELECT 
    vt.nama,
    d.nama AS 'Destinasi',
    utv.persentase_selesai AS 'Selesai (%)',
    utv.jam_digunakan AS 'Jam'
FROM user_tur_virtual utv
JOIN tur_virtual vt ON utv.tur_virtual_id = vt.id
JOIN destinasi d ON vt.destinasi_id = d.id
WHERE utv.pengguna_id = 1
ORDER BY utv.persentase_selesai DESC;
```

### **Query 4: Agregasi M:N**
```sql
-- Relawan paling aktif (total jam kontribusi)
SELECT 
    p.nama,
    COUNT(r.id) AS 'Jumlah Aktivitas',
    SUM(r.jam_dikontribusikan) AS 'Total Jam'
FROM relawan r
JOIN pengguna p ON r.pengguna_id = p.id
WHERE r.status = 'selesai'
GROUP BY r.pengguna_id
ORDER BY SUM(r.jam_dikontribusikan) DESC
LIMIT 10;
```

### **Query 5: Statistik Event**
```sql
-- Event dengan jumlah peserta
SELECT 
    e.judul,
    d.nama AS 'Destinasi',
    e.tanggal_mulai,
    COUNT(ep.id) AS 'Peserta',
    e.status
FROM event_wisata e
JOIN destinasi d ON e.destinasi_id = d.id
LEFT JOIN peserta_event ep ON e.id = ep.event_wisata_id
GROUP BY e.id
ORDER BY COUNT(ep.id) DESC;
```

---

## 🎯 Kesimpulan

| Aspek | Class Diagram | Database Schema |
|-------|---------------|-----------------|
| **File** | `class-diagram-indonesia.puml` | `SCHEMA_DATABASE_INDONESIA.sql` |
| **Tujuan** | Model aplikasi OOP | Struktur database relasional |
| **Fokus** | Methods & behavior | Tabel & kolom |
| **Bahasa** | Object-Oriented | SQL |
| **Digunakan untuk** | Development | Setup database |
| **Tools** | PlantUML | MySQL/SQL |

**Keduanya saling melengkapi dan harus digunakan bersamaan untuk aplikasi yang lengkap!**

---

**Dibuat dengan ❤️ untuk Smart Ecotourism Platform**
