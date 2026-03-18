# Smart Ecotourism - Role-Separated Documentation Index

**Versi**: 1.0.0  
**Status**: Lengkap  
**Tanggal**: Desember 10, 2025

---

## 📌 Pengantar

Dokumentasi sistem Smart Ecotourism telah **dipisahkan per role** untuk kemudahan membaca dan pemahaman. Setiap dokumen fokus pada fitur dan use case spesifik untuk peran tersebut.

### Tiga Role Utama:
1. **Wisatawan (Tourist)** - Pengunjung & penjelajah destinasi
2. **Administrator (Admin)** - Pengelola sistem & konten
3. **Pemangku Kepentingan (Stakeholder)** - NGO, Operator Wisata, Organisasi Konservasi

### Fitur Bersama:
- Semua role mengakses fitur bersama seperti search, filter, notifikasi

---

## 📚 Dokumentasi Terpisah Per Role

### 1️⃣ **Wisatawan (Tourist)**

**File Dokumentasi:**
- `USE_CASES_TOURIST.md` - Lengkap use case wisatawan (UC-3.1 hingga UC-3.10)
- `diagrams/04a-tourist-features-complete.puml` - Diagram lengkap fitur wisatawan

**Isi Dokumen:**
- ✅ Autentikasi & Akses (5 use case)
- ✅ Penjelajahan & Discovery (7 use case)
- ✅ Tur Virtual 3D (2 use case)
- ✅ Konten Edukatif (1 use case)
- ✅ Acara & Aktivitas (2 use case)
- ✅ Laporan Lingkungan (1 use case)
- ✅ Dasbor Personal (3 use case)
- ✅ Peta Interaktif (1 use case)

**Total:** 22 use case untuk wisatawan

**Fitur Utama:**
```
Jelajahi Destinasi → Lihat Detail → Alami Tur Virtual 3D
        ↓
Daftar Acara / Menjadi Relawan
        ↓
Lihat Laporan Lingkungan
        ↓
Kelola Profil Personal & Badges
```

**Lihat:** 
- [USE_CASES_TOURIST.md](./USE_CASES_TOURIST.md)
- [Diagram Wisatawan](./diagrams/04a-tourist-features-complete.puml)

---

### 2️⃣ **Administrator (Admin)**

**File Dokumentasi:**
- `USE_CASES_ADMIN.md` - Lengkap use case administrator (UC-2.1 hingga UC-2.9)
- `diagrams/03a-admin-features-complete.puml` - Diagram lengkap fitur admin

**Isi Dokumen:**
- ✅ Autentikasi & Akses Admin (5 use case)
- ✅ Dasbor Administrator (1 use case)
- ✅ Manajemen Destinasi (5 use case)
- ✅ Manajemen Tur Virtual 3D (1 use case)
- ✅ Manajemen Konten Edukatif (1 use case)
- ✅ Manajemen Pengguna (1 use case)
- ✅ Validasi Konten (1 use case)

**Total:** 15 use case untuk administrator

**Fitur Utama:**
```
Dashboard Admin → Statistik Sistem → Pending Validations
        ↓
Manajemen Destinasi (CRUD)
        ↓
Manajemen Tur Virtual 3D
        ↓
Manajemen Konten Edukatif
        ↓
Manajemen User & Roles
        ↓
Validasi Konten dari Stakeholder
```

**Lihat:** 
- [USE_CASES_ADMIN.md](./USE_CASES_ADMIN.md)
- [Diagram Admin](./diagrams/03a-admin-features-complete.puml)

---

### 3️⃣ **Pemangku Kepentingan (Stakeholder)**

**File Dokumentasi:**
- `USE_CASES_STAKEHOLDER.md` - Lengkap use case stakeholder (UC-4.1 hingga UC-4.15)
- `diagrams/05a-stakeholder-features-complete.puml` - Diagram lengkap fitur stakeholder

**Isi Dokumen:**
- ✅ Autentikasi & Akses Stakeholder (5 use case)
- ✅ Dasbor Pemangku Kepentingan (1 use case)
- ✅ Manajemen Acara Wisata (5 use case)
- ✅ Manajemen Aktivitas Konservasi (3 use case)
- ✅ Laporan Lingkungan (3 use case)
- ✅ Manajemen Destinasi (1 use case)
- ✅ Validasi Konten (Validator) (2 use case)
- ✅ Analytics & Reporting (2 use case)

**Total:** 22 use case untuk stakeholder

**Fitur Utama:**
```
Register & Verify → Dashboard Stakeholder → Statistik Aktivitas
        ↓
Manajemen Acara Wisata (CRUD + Registrasi)
        ↓
Manajemen Aktivitas Konservasi (CRUD + Progress + Volunteers)
        ↓
Laporan Lingkungan (Create + Update)
        ↓
Validasi Konten (jika role validator)
        ↓
Analytics & Export Data
```

**Lihat:** 
- [USE_CASES_STAKEHOLDER.md](./USE_CASES_STAKEHOLDER.md)
- [Diagram Stakeholder](./diagrams/05a-stakeholder-features-complete.puml)

---

### 4️⃣ **Fitur Bersama (Semua Role)**

**File Dokumentasi:**
- `USE_CASES_SHARED.md` - Fitur shared (UC-5.1 hingga UC-5.5)

**Isi Dokumen:**
- ✅ Search Functionality (1 use case)
- ✅ Filter & Sort (1 use case)
- ✅ Notification System (1 use case)
- ✅ Responsive Design (1 use case)
- ✅ Error Handling & Validation (1 use case)

**Total:** 5 use case bersama

**Lihat:** [USE_CASES_SHARED.md](./USE_CASES_SHARED.md)

---

## 🎯 Ringkasan Use Case per Role

| Role | Authentication | Main Features | Management | Total UC |
|------|----------------|---------------|-----------|---------|
| **Wisatawan** | 5 UC | Exploration, Tours, Content | Profile | 22 UC |
| **Administrator** | 5 UC | Dashboard, Content, Users | Validation | 15 UC |
| **Stakeholder** | 5 UC | Events, Activities, Reports | Analytics | 22 UC |
| **Shared** | - | Search, Filter, Notifications | Error Handling | 5 UC |
| **TOTAL** | | | | **64 UC** |

---

## 📊 Struktur Diagram Terpisah

### Diagram Wisatawan
- **File:** `diagrams/04a-tourist-features-complete.puml`
- **Type:** Use Case Diagram
- **Coverage:** Semua fitur wisatawan (exploration, tours, events, personal)
- **View:** Alt+D di VS Code dengan PlantUML extension

### Diagram Administrator
- **File:** `diagrams/03a-admin-features-complete.puml`
- **Type:** Use Case Diagram
- **Coverage:** Semua fitur admin (dashboard, CRUD, validation)
- **View:** Alt+D di VS Code

### Diagram Stakeholder
- **File:** `diagrams/05a-stakeholder-features-complete.puml`
- **Type:** Use Case Diagram
- **Coverage:** Semua fitur stakeholder (events, activities, reports, analytics)
- **View:** Alt+D di VS Code

---

## 🔍 Cara Navigasi Dokumentasi

### Untuk Wisatawan:
1. Mulai dari **[USE_CASES_TOURIST.md](./USE_CASES_TOURIST.md)**
2. Baca section demi section (Autentikasi → Penjelajahan → Tur Virtual → dll)
3. Lihat diagram di **[04a-tourist-features-complete.puml](./diagrams/04a-tourist-features-complete.puml)**
4. Untuk fitur bersama, lihat **[USE_CASES_SHARED.md](./USE_CASES_SHARED.md)**

### Untuk Administrator:
1. Mulai dari **[USE_CASES_ADMIN.md](./USE_CASES_ADMIN.md)**
2. Baca section demi section (Autentikasi → Dashboard → Manajemen → Validasi)
3. Lihat diagram di **[03a-admin-features-complete.puml](./diagrams/03a-admin-features-complete.puml)**
4. Untuk fitur bersama, lihat **[USE_CASES_SHARED.md](./USE_CASES_SHARED.md)**

### Untuk Stakeholder:
1. Mulai dari **[USE_CASES_STAKEHOLDER.md](./USE_CASES_STAKEHOLDER.md)**
2. Baca section demi section (Autentikasi → Dashboard → Events → Activities → Reports)
3. Lihat diagram di **[05a-stakeholder-features-complete.puml](./diagrams/05a-stakeholder-features-complete.puml)**
4. Untuk fitur bersama, lihat **[USE_CASES_SHARED.md](./USE_CASES_SHARED.md)**

---

## 📁 File Organization

```
smart-ecotourism/
├── USE_CASES_TOURIST.md              ← Tourist documentation
├── USE_CASES_ADMIN.md                ← Admin documentation
├── USE_CASES_STAKEHOLDER.md          ← Stakeholder documentation
├── USE_CASES_SHARED.md               ← Shared features documentation
├── ROLE_SEPARATED_INDEX.md           ← This file (navigation guide)
│
├── diagrams/
│   ├── 04a-tourist-features-complete.puml      ← Tourist diagram
│   ├── 03a-admin-features-complete.puml        ← Admin diagram
│   ├── 05a-stakeholder-features-complete.puml  ← Stakeholder diagram
│   │
│   ├── 01-overall-system.puml        ← (Original) Overall system
│   ├── 00-main-system.puml           ← (Original) Main system
│   ├── 00-sistem-utama-id.puml       ← (Original) Indonesian version
│   └── ... (other diagrams)
│
├── USE_CASES.md                      ← (Original) Combined documentation
├── DOKUMENTASI_BAHASA_INDONESIA.md   ← (Original) Indonesian full doc
└── ... (other files)
```

---

## 🌐 Viewing PlantUML Diagrams

### Opsi 1: VS Code dengan PlantUML Extension
```bash
1. Install "PlantUML" extension by jebbs
2. Buka file .puml
3. Tekan Alt+D untuk preview
```

### Opsi 2: Online PlantUML Editor
```bash
1. Kunjungi https://www.plantuml.com/plantuml/uml/
2. Copy-paste isi file .puml
3. Diagram akan render otomatis
```

### Opsi 3: Command Line (butuh Java)
```bash
java -jar plantuml.jar diagrams/04a-tourist-features-complete.puml
```

### Opsi 4: GitHub (jika di-commit)
PlantUML diagrams akan render otomatis di GitHub markdown

---

## 📝 Konten Setiap Dokumen

### USE_CASES_TOURIST.md
- **Daftar Isi**: Navigasi cepat ke semua section
- **Use Cases**: 10 major UC dengan detail lengkap
- **Fitur Bersama**: Reference ke shared features
- **Summary Data**: Database relationships untuk tourist
- **Status & Workflow**: Lifecycle diagram
- **Security**: Security considerations untuk tourist
- **Performance**: Performance optimization tips

### USE_CASES_ADMIN.md
- **Daftar Isi**: Navigasi ke semua section
- **Use Cases**: 9 major UC dengan detail lengkap
- **Permission Matrix**: Who can do what
- **Responsibilities**: Daily/weekly/monthly tasks
- **Status & Workflow**: Lifecycle diagram
- **Security**: RBAC, audit logging, strong auth
- **Kontak & Support**: Admin support resources

### USE_CASES_STAKEHOLDER.md
- **Daftar Isi**: Navigasi ke semua section
- **Use Cases**: 15 major UC dengan detail lengkap
- **Stakeholder Types**: NGO, Tour Operator, Conservation Org
- **Analytics & Reporting**: Export & analysis features
- **Responsibilities**: Content management & compliance
- **Benefits**: Why join the platform
- **Status & Workflow**: Lifecycle diagram
- **Security & Compliance**: Data privacy, GDPR, verification

### USE_CASES_SHARED.md
- **Daftar Isi**: Navigasi ke fitur shared
- **Use Cases**: 5 shared UC dengan detail lengkap
- **Cross-Role Table**: Which role can use what
- **Performance Considerations**: Search, notification optimization
- **Accessibility**: WCAG 2.1 Level AA compliance
- **Error Handling**: User-friendly error messages

---

## 🔗 Cross-References

### Authentik yang Shared:
- Semua role menggunakan **UC-1.1 hingga UC-1.5** (Register, Login, OAuth, Reset Password, Logout)
- Detail ada di masing-masing file role

### Search & Filter:
- **UC-5.1 & UC-5.2** di `USE_CASES_SHARED.md`
- Digunakan oleh wisatawan, admin, dan stakeholder

### Notifications:
- **UC-5.3** di `USE_CASES_SHARED.md`
- Setiap role menerima notifikasi berbeda:
  - Tourist: Event reminders, achievement unlocks
  - Admin: Content validations, system alerts
  - Stakeholder: Registrations, validation status

### Error Handling:
- **UC-5.5** di `USE_CASES_SHARED.md`
- Applicable untuk semua role & form submission

---

## 🎓 Useful Tips

### Untuk Developers:
1. Refer **USE_CASES_TOURIST.md** saat implement wisatawan features
2. Refer **USE_CASES_ADMIN.md** saat implement admin panel
3. Refer **USE_CASES_STAKEHOLDER.md** saat implement stakeholder portal
4. Refer **USE_CASES_SHARED.md** untuk features shared
5. Cross-check dengan diagram untuk visualisasi workflow

### Untuk Product Managers:
1. Gunakan diagram untuk explain features ke stakeholders
2. Gunakan use cases untuk spec requirements
3. Track UC implementation status (draft, in-progress, done)
4. Use case numbers untuk reference dalam tickets (e.g., "UC-3.5: Register Event")

### Untuk QA/Testing:
1. Setiap UC punya explicit preconditions & postconditions
2. "Main Flow" adalah test case utama
3. "Alternative Flow" adalah edge cases & error scenarios
4. Gunakan untuk create test cases & test plans

### Untuk Stakeholders:
1. Baca dokumentasi yang relevan dengan role mereka
2. Referensi specific UC number jika ada questions
3. Lihat diagram untuk understand workflow
4. Check FAQ dan support links di akhir dokumen

---

## 📞 Support & Contact

### Untuk Wisatawan:
- **Help**: `/help/faq`
- **Email**: support@ecocotourism.local

### Untuk Administrator:
- **Guide**: `/admin/guide`
- **Docs**: `/admin/docs`
- **Support**: admin-support@ecocotourism.local

### Untuk Stakeholder:
- **Guide**: `/stakeholder/guide`
- **Docs**: `/stakeholder/docs`
- **Support**: stakeholder-support@ecocotourism.local

---

## 📊 Statistics Summary

| Metrik | Nilai |
|--------|-------|
| Total Use Cases | 64 UC |
| Role-Specific Documentation | 3 files |
| Shared Features Documentation | 1 file |
| PlantUML Diagrams (Role-separated) | 3 diagrams |
| Total UC per Tourist Role | 22 |
| Total UC per Admin Role | 15 |
| Total UC per Stakeholder Role | 22 |
| Shared UC | 5 |
| Authentication Flows | 5 per role |

---

## ✅ Checklist Baca Dokumentasi

### Untuk Implementasi Feature Baru:
- [ ] Baca UC detail di file role-specific
- [ ] Lihat diagram untuk visualisasi
- [ ] Check preconditions & postconditions
- [ ] Review data relationships
- [ ] Check shared features (search, filter, notifications)
- [ ] Implement error handling (UC-5.5)
- [ ] Test dengan main flow & alternative flows

### Untuk Product Understanding:
- [ ] Baca daftar isi file role-specific
- [ ] Pahami main actors & goals
- [ ] Lihat diagram untuk understand relationships
- [ ] Review data summary
- [ ] Understand status/workflow
- [ ] Check security & performance considerations

---

## 📄 Version & Changelog

**Current Version**: 1.0.0  
**Status**: Production-Ready  
**Last Updated**: Desember 10, 2025  

### What Changed in 1.0.0:
- ✅ Separated monolithic USE_CASES.md into 4 role-specific files
- ✅ Created 3 new PlantUML diagrams (04a, 03a, 05a) for role-specific views
- ✅ Added ROLE_SEPARATED_INDEX.md for navigation
- ✅ Enhanced with more detailed flows & examples
- ✅ Added tips for developers, PMs, QA, stakeholders

---

## 🎉 Kesimpulan

Dokumentasi Smart Ecotourism sekarang lebih mudah dibaca karena **dipisahkan per role**. Setiap role memiliki:

✅ **Dokumentasi lengkap** dengan semua use cases mereka  
✅ **Diagram dedicated** untuk visualisasi  
✅ **Navigasi jelas** untuk mudah menemukan informasi  
✅ **Cross-references** ke shared features  
✅ **Praktis tips** untuk implementasi  

**Mulai baca sesuai role Anda dan nikmati dokumentasi yang lebih terstruktur!** 🚀

