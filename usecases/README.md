# 📋 SMART ECOTOURISM PLATFORM - USE CASE DOCUMENTATION

**Versi:** 1.0  
**Tanggal:** Desember 2025  
**Bahasa:** Indonesia

---

## 📁 Struktur Folder Usecases

```
usecases/
├── README.md                      ← File ini
├── usecase-diagram.puml           ← Diagram visual (LENGKAP - 3 aktor)
├── usecase-wisatawan.puml         ← Diagram untuk WISATAWAN
├── usecase-admin.puml             ← Diagram untuk ADMIN
├── usecase-stakeholder.puml       ← Diagram untuk STAKEHOLDER
├── DOKUMENTASI_USECASE.md         ← Dokumentasi lengkap
├── usecase-summary-table.md       ← Tabel ringkasan UC
└── GLOSSARY.md                    ← Kamus istilah & terminologi
```

---

## 🎯 Pengenalan

**Smart Ecotourism Platform** adalah sistem informasi web yang memfasilitasi pengelolaan destinasi wisata, tur virtual 3D, event wisata, aktivitas konservasi, konten edukatif, dan laporan monitoring lingkungan.

**Use Case Diagram** dalam folder ini menggambarkan:
- **3 Aktor utama** (Wisatawan, Admin, Stakeholder)
- **52 Use Cases** yang dibagi dalam 9 packages
- **13 Relationships** (include & extend)
- Interaksi pengguna dengan sistem

---

## 📊 Statistik

| Metrik | Nilai |
|--------|-------|
| **Total Use Cases** | 52 |
| **Total Packages** | 9 |
| **Total Actors** | 3 |
| **Total Relationships** | 13 |
| **Destination** | Bali, Lombok, Komodo, dll |
| **Primary Language** | Indonesia |

---

## 📖 File-File Dokumentasi

### **1. usecase-diagram.puml** 🎨
**Format:** PlantUML  
**Ukuran:** ~400 lines

**Isi:**
- Diagram visual use case LENGKAP
- 3 aktor (Wisatawan, Admin, Stakeholder)
- 52 use cases dalam 9 packages
- Semua relationships (include, extend)
- Color-coded untuk mudah dibaca

**Cara Membuka:**
- Gunakan PlantUML viewer online: https://www.plantuml.com/plantuml/uml/
- Atau install PlantUML plugin di IDE

---

### **1a. usecase-wisatawan.puml** 👤
**Format:** PlantUML  
**Ukuran:** ~200 lines

**Isi:**
- Diagram HANYA untuk aktor Wisatawan
- 28 use cases yang bisa diakses Wisatawan
- 8 packages yang relevan
- Relationships untuk Wisatawan
- Lebih mudah dibaca & dipahami

**Warna:** Biru (Wisatawan)

---

### **1b. usecase-admin.puml** 🔐
**Format:** PlantUML  
**Ukuran:** ~220 lines

**Isi:**
- Diagram HANYA untuk aktor Admin
- 32 use cases yang bisa diakses Admin
- 8 packages dengan fitur management
- Relationships untuk Admin
- Fokus pada kontrol & monitoring

**Warna:** Merah (Admin)

---

### **1c. usecase-stakeholder.puml** 🌍
**Format:** PlantUML  
**Ukuran:** ~210 lines

**Isi:**
- Diagram HANYA untuk aktor Stakeholder
- 31 use cases yang bisa diakses Stakeholder
- 8 packages untuk event & konservasi
- Relationships untuk Stakeholder
- Fokus pada event & aktivitas

**Warna:** Hijau (Stakeholder)

---

### **2. DOKUMENTASI_USECASE.md** 📚
**Format:** Markdown  
**Ukuran:** ~1500 lines

**Isi Lengkap:**
1. Pengenalan Use Case
2. Deskripsi 3 Aktor
3. Detailed explanation untuk setiap package (9 packages)
4. 12 Use Case detail lengkap dengan:
   - Deskripsi
   - Main flow
   - Alternative flow
   - Validasi
   - Postcondition
5. 5 Skenario real-world:
   - Wisatawan menjelajahi tur virtual
   - Stakeholder menyelenggarakan event
   - Wisatawan menjadi relawan
   - Admin kelola konten edukatif
   - Laporan lingkungan & follow-up

**Bacaan Wajib untuk:**
- Developers (implementasi)
- QA (testing)
- Project Manager
- Stakeholders

---

### **3. usecase-summary-table.md** 📋
**Format:** Markdown dengan Tabel  
**Ukuran:** ~800 lines

**Isi:**
- Tabel ringkasan 52 use cases dengan kolom:
  - No, UC ID, Nama, Deskripsi, Aktor, Precondition, Outcome
- Ringkasan 9 packages
- Relationships matrix (include & extend)
- Actor interaction matrix
- Triggering events untuk notifikasi
- Validation rules untuk setiap entity

**Gunakan untuk:**
- Quick reference & lookup
- Impact analysis saat ada perubahan
- Sprint planning & task estimation
- Testing checklist

---

### **4. GLOSSARY.md** 📚
**Format:** Markdown  
**Ukuran:** ~600 lines

**Isi:**
- Penjelasan terminologi use case (15 terms)
- Istilah domain bisnis (12 terms)
- Status & enum values untuk semua entity
- Akronim & singkatan (30+ items)
- Definisi penting (Happy path, Validation, etc)
- Security terms
- Best practices dalam use case

**Gunakan untuk:**
- Standarisasi vocabulary tim
- Onboarding anggota tim baru
- Dokumentasi API
- Communication dengan stakeholder

---

## 🚀 Cara Menggunakan Dokumentasi

### **Untuk Product Owner / BA:**
1. Baca **DOKUMENTASI_USECASE.md** - Gambaran lengkap sistem
2. Referensi ke **usecase-summary-table.md** untuk sprint planning
3. Gunakan **GLOSSARY.md** untuk komunikasi dengan stakeholder

### **Untuk Developers:**
1. Lihat **usecase-diagram.puml** untuk overview
2. Baca **DOKUMENTASI_USECASE.md** untuk UC yang ingin diimplementasikan
3. Gunakan **usecase-summary-table.md** untuk acceptance criteria
4. Referensi **GLOSSARY.md** untuk naming convention

### **Untuk QA / Tester:**
1. Buat test cases dari **usecase-summary-table.md**
2. Test happy path & alternative flow dari **DOKUMENTASI_USECASE.md**
3. Gunakan skenario dari **DOKUMENTASI_USECASE.md** untuk integration test
4. Referensi **GLOSSARY.md** untuk test data preparation

### **Untuk DevOps / Infrastructure:**
1. Pahami aktor dari diagram
2. Estimasi traffic dari jumlah UC
3. Plan database, API, storage dari entity yang digunakan

---

## 📦 9 Packages

### **1. Manajemen Destinasi** (11 UC)
Hub utama untuk destinasi wisata dengan assets & analytics.

**Key UC:** UC_ListDest, UC_DetailDest, UC_UploadAsset, UC_ManageGallery

---

### **2. Tur Virtual 3D** (12 UC)
Pengalaman immersive 3D dengan hotspot interaktif.

**Key UC:** UC_OpenTour, UC_NavHotspot, UC_ProgressTour, UC_CertificateTour

---

### **3. Manajemen Acara Wisata** (11 UC)
Event wisata yang diselenggarakan stakeholder.

**Key UC:** UC_CreateEvent, UC_RegisterEvent, UC_VerifyAttendance

---

### **4. Aktivitas Konservasi** (12 UC)
Program konservasi dengan partisipasi relawan.

**Key UC:** UC_CreateActivity, UC_RegisterVolunteer, UC_ManageVolunteer

---

### **5. Konten Edukatif** (12 UC)
Learning resources dengan workflow validasi.

**Key UC:** UC_SubmitContent, UC_ValidateContent, UC_PublishContent

---

### **6. Laporan Monitoring Lingkungan** (11 UC)
Sistem pelaporan & tracking masalah lingkungan.

**Key UC:** UC_CreateReport, UC_InvestigateReport, UC_RecordAction

---

### **7. Manajemen Pengguna** (12 UC)
User management dengan RBAC (Role-Based Access Control).

**Key UC:** UC_Register, UC_Login, UC_AssignRole, UC_ManageUsers

---

### **8. Analytics & Reporting** (8 UC)
Dashboard admin & reporting untuk insights.

**Key UC:** UC_Dashboard, UC_ExportData, UC_AnalyticsChart

---

### **9. Sistem Notifikasi** (4 UC)
In-app dan email notification system.

**Key UC:** UC_ReceiveNotif, UC_EmailNotif, UC_NotifSettings

---

## 👥 3 Aktor

### **1. Wisatawan (Tourist)** 🎫
- Pengguna regular yang menjelajahi destinasi
- Bisa join event, volunteer, submit content, buat laporan
- Akses limited, mostly read-only + create own content
- **40 UC** tersedia

### **2. Admin (Administrator)** 🔐
- Pengelola sistem keseluruhan
- Full access ke semua fitur
- Bertanggung jawab: validasi, monitoring, maintenance
- **80 UC** tersedia

### **3. Pemangku Kepentingan (Stakeholder)** 🤝
- Mitra/organisasi yang menyelenggarakan event/aktivitas
- Bisa membuat & kelola program sendiri
- Upload konten edukatif
- Kelola peserta & relawan
- **39 UC** tersedia

---

## 🔗 Relationships

### **Include (8 relationships)**
Use case A **selalu memanggil** use case B.

```
UC_SubmitContent -.-> UC_ValidateContent : include
UC_RegisterEvent -.-> UC_ReceiveNotif : include
UC_CreateReport -.-> UC_UploadPhoto : include
```

### **Extend (5 relationships)**
Use case A **bisa extend** use case B (optional).

```
UC_Register -.-> UC_OAuthLogin : extend
UC_ProgressTour -.-> UC_CertificateTour : extend
UC_EventReport -.-> UC_AnalyticsChart : extend
```

---

## ⚡ Key Features

### **Instant Features**
- [x] 52 well-defined use cases
- [x] 9 organized packages
- [x] Complete documentation
- [x] 5 real-world scenarios
- [x] Comprehensive glossary
- [x] Actor interaction matrix
- [x] Validation rules
- [x] Triggering events

### **Advanced Features**
- [x] Use case relationships (include/extend)
- [x] Workflow status definitions
- [x] Pre/post conditions
- [x] Alternative flows
- [x] Test case references
- [x] Security considerations
- [x] Best practices guide

---

## 🎓 Skenario Pembelajaran

### **Skenario 1: Wisatawan Baru**
1. Register akun → UC_Register
2. Login → UC_Login
3. Browse destinasi → UC_ListDest, UC_DetailDest
4. Lihat galeri → UC_GaleriDest
5. Lihat peta → UC_MapDest
6. Buka tur virtual → UC_OpenTour
7. Navigate hotspot → UC_NavHotspot
8. Selesaikan tur 100% → UC_ProgressTour, UC_CertificateTour

---

### **Skenario 2: Stakeholder Organizer**
1. Register sebagai stakeholder → UC_Register
2. Login → UC_Login
3. Buat event wisata → UC_CreateEvent
4. Tunggu approval admin
5. Event visible untuk wisatawan
6. Kelola peserta → UC_ManageVolunteer, UC_VerifyAttendance
7. Generate laporan → UC_EventReport

---

### **Skenario 3: Admin Monitoring**
1. Login → UC_Login
2. Lihat dashboard → UC_Dashboard
3. Review konten pending → UC_ValidateContent
4. Approve/reject → UC_PublishContent / UC_RejectContent
5. Cek laporan lingkungan → UC_ManageReportStatus
6. Export data untuk analisis → UC_ExportData

---

## 📊 Metrics & Analytics

### **Use Case Complexity**

| Complexity | Jenis | Contoh |
|-----------|-------|---------|
| **Simple** | Single action, no validation | UC_ListDest, UC_ListTour |
| **Medium** | Multi-step, some validation | UC_OpenTour, UC_RegisterEvent |
| **Complex** | Multi-step, complex workflow | UC_ValidateContent, UC_ManageVolunteer |

### **Effort Estimation (Story Points)**

| Complexity | Effort | UC Count |
|-----------|--------|----------|
| Simple (1-3 SP) | Low | ~15 UC |
| Medium (3-5 SP) | Medium | ~25 UC |
| Complex (5-13 SP) | High | ~12 UC |

---

## 🔒 Security Considerations

### **Authentication (Autentikasi)**
- Login dengan username/password (UC_Login)
- OAuth Google integration (UC_OAuthLogin)
- Session management

### **Authorization (Otorisasi)**
- Role-based access control (RBAC)
- 3 roles: wisatawan, admin, stakeholder
- Resource-level permission (user hanya bisa edit milik sendiri)

### **Data Protection**
- Password encryption
- Email verification
- Rate limiting untuk login attempts

---

## 📝 Conventions & Standards

### **Naming Convention**
- Use Case ID: `UC_NamaUseCase` (PascalCase)
- Status values: `lowercase_dengan_underscore`
- Enum values: `lowercase_dengan_underscore`

### **Documentation Format**
- Setiap UC punya: ID, Nama, Aktor, Tujuan, Precondition, Main Flow, Alternative Flow, Outcome
- Skenario: 5-10 steps dengan clear outcome
- Tabel: sorted by UC ID atau relevance

---

## 🚨 Troubleshooting

### **Q: Diagram tidak bisa dibuka?**
A: Gunakan PlantUML online viewer: https://www.plantuml.com/plantuml/uml/

### **Q: Mana use case yang paling penting untuk dikerjakan duluan?**
A: User Management (UC_Register, UC_Login) → Dashboard → Core business UC

### **Q: Bagaimana jika ada perubahan requirement?**
A: Update di DOKUMENTASI_USECASE.md dan usecase-summary-table.md, kemudian regenerate diagram

### **Q: Bagaimana estimate effort untuk UC yang complex?**
A: Lihat Metrics & Analytics section, atau breakdown menjadi smaller UC

---

## 📞 Contact & Support

Untuk pertanyaan atau clarification tentang use case:
1. Refer ke GLOSSARY.md untuk istilah yang tidak jelas
2. Baca skenario yang relevan di DOKUMENTASI_USECASE.md
3. Lihat tabel di usecase-summary-table.md untuk quick reference
4. Contact Product Owner atau BA team

---

## 📜 Document History

| Versi | Tanggal | Perubahan |
|-------|---------|-----------|
| 1.0 | 14 Dec 2025 | Initial release - 52 UC |

---

## ✅ Checklist Sebelum Development

- [ ] Baca DOKUMENTASI_USECASE.md untuk UC yang akan diimplementasikan
- [ ] Pahami precondition & postcondition
- [ ] Identifikasi alternative flow yang perlu handle
- [ ] Buat test cases dari main & alternative flow
- [ ] Estimasi effort menggunakan story points
- [ ] Update documentation jika ada perubahan
- [ ] Verify dengan stakeholder sebelum development dimulai

---

**Use Case Documentation Complete ✅**

Folder: `usecases/`  
Total Files: 5  
Total Use Cases: 52  
Total Packages: 9  
Total Actors: 3  

Ready for development! 🚀
