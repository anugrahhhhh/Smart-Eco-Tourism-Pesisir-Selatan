# 📋 SMART ECOTOURISM PLATFORM - DOKUMENTASI USE CASE

**Versi:** 1.0  
**Tanggal:** Desember 2025  
**Bahasa:** Indonesia

---

## 📑 Daftar Isi

1. [Pengenalan Use Case](#pengenalan-use-case)
2. [Aktor (Actors)](#aktor-actors)
3. [Use Case per Package](#use-case-per-package)
4. [Use Case Detail](#use-case-detail)
5. [Skenario Use Case](#skenario-use-case)

---

## 🎯 Pengenalan Use Case

**Use Case Diagram** menggambarkan:
- **Siapa yang menggunakan sistem** (Aktor)
- **Apa yang bisa dilakukan** (Use Case)
- **Bagaimana interaksi** (Relationships)

**Diagram:**
- File: `usecase-diagram.puml`
- Visualisasi lengkap semua interaksi

---

## 👥 Aktor (Actors)

### **1. Wisatawan (Tourist)**
- Pengguna biasa yang mengunjungi destinasi wisata
- Dapat menjelajahi tur virtual, bergabung event, menjadi relawan
- Tidak memiliki akses admin

**Akses:**
- Browse destinasi, tur virtual, event, konten edukatif
- Registrasi dan login
- Kelola profil pribadi
- Bergabung event & volunteer
- Buat laporan lingkungan

---

### **2. Admin (Administrator)**
- Pengelola sistem keseluruhan
- Memiliki akses penuh ke semua fitur
- Bertanggung jawab untuk validasi dan maintenance

**Akses:**
- Kelola destinasi, tur virtual, event, aktivitas
- Validasi konten edukatif
- Kelola pengguna & role
- Monitoring & analytics
- Dashboard admin

---

### **3. Pemangku Kepentingan (Stakeholder)**
- Organisasi/komunitas yang menyelenggarakan event/aktivitas konservasi
- Mitra wisata yang membuat konten
- Dapat membuat dan mengelola program mereka sendiri

**Akses:**
- Buat & kelola event wisata
- Buat & kelola aktivitas konservasi
- Upload konten edukatif
- Kelola peserta & relawan
- Lihat laporan aktivitas

---

## 📦 Use Case per Package

### **PACKAGE 1: Manajemen Destinasi**

#### Use Cases:
1. **UC_ListDest** - Lihat Daftar Destinasi
2. **UC_DetailDest** - Lihat Detail Destinasi
3. **UC_GaleriDest** - Lihat Galeri Destinasi
4. **UC_MapDest** - Lihat Koordinat Peta
5. **UC_AddDest** - Tambah Destinasi (Admin)
6. **UC_EditDest** - Edit Destinasi (Admin/Stakeholder)
7. **UC_DeleteDest** - Hapus Destinasi (Admin)
8. **UC_StatusDest** - Kelola Status Destinasi (Admin)
9. **UC_AnalyticsDestI** - Analitik Destinasi (Admin)
10. **UC_UploadAsset** - Upload Aset Digital (Admin/Stakeholder)
11. **UC_ManageGallery** - Kelola Galeri (Admin/Stakeholder)

#### Aktor Terlibat:
- Wisatawan: UC_ListDest, UC_DetailDest, UC_GaleriDest, UC_MapDest
- Admin: Semua UC
- Stakeholder: UC_EditDest, UC_UploadAsset, UC_ManageGallery

---

### **PACKAGE 2: Tur Virtual 3D**

#### Use Cases:
1. **UC_ListTour** - Lihat Daftar Tur
2. **UC_OpenTour** - Buka Tur Virtual (Interactive)
3. **UC_NavHotspot** - Navigasi Hotspot (Include: UC_OpenTour)
4. **UC_AudioGuide** - Dengarkan Panduan Audio
5. **UC_InfoHotspot** - Lihat Informasi Hotspot
6. **UC_ProgressTour** - Riwayat Progres Tur
7. **UC_CertificateTour** - Dapatkan Sertifikat (Extend: UC_ProgressTour)
8. **UC_CreateTour** - Buat Tur Virtual (Admin/Stakeholder)
9. **UC_EditTour** - Edit Tur Virtual
10. **UC_AddHotspot** - Tambah Hotspot
11. **UC_UploadPanorama** - Upload Panorama 360°
12. **UC_SetAudio** - Set Audio Guide

#### Aktor Terlibat:
- Wisatawan: UC_ListTour, UC_OpenTour, UC_NavHotspot, UC_AudioGuide, UC_InfoHotspot, UC_ProgressTour, UC_CertificateTour
- Admin: Semua UC
- Stakeholder: UC_CreateTour, UC_EditTour, UC_AddHotspot, UC_UploadPanorama, UC_SetAudio, UC_ListTour, UC_OpenTour

#### Relationships:
- UC_OpenTour **include** UC_NavHotspot
- UC_NavHotspot **include** UC_InfoHotspot
- UC_ProgressTour **extend** UC_CertificateTour

---

### **PACKAGE 3: Manajemen Acara Wisata**

#### Use Cases:
1. **UC_ListEvent** - Lihat Daftar Event
2. **UC_DetailEvent** - Lihat Detail Event
3. **UC_RegisterEvent** - Daftar Event (Include: UC_ReceiveNotif)
4. **UC_CancelEventReg** - Batalkan Registrasi
5. **UC_VerifyAttendance** - Verifikasi Kehadiran
6. **UC_CreateEvent** - Buat Event Baru
7. **UC_EditEvent** - Edit Event
8. **UC_CancelEvent** - Batalkan Event
9. **UC_EventHistory** - Riwayat Event
10. **UC_EventReport** - Laporan Event
11. **UC_EventNotif** - Kirim Notifikasi Peserta

#### Aktor Terlibat:
- Wisatawan: UC_ListEvent, UC_DetailEvent, UC_RegisterEvent, UC_CancelEventReg, UC_EventHistory
- Admin: Semua UC + UC_VerifyAttendance, UC_EventReport
- Stakeholder: UC_CreateEvent, UC_EditEvent, UC_CancelEvent, UC_ListEvent, UC_EventHistory, UC_EventReport, UC_EventNotif

#### Relationships:
- UC_RegisterEvent **include** UC_ReceiveNotif
- UC_CancelEvent **include** UC_EventNotif

---

### **PACKAGE 4: Aktivitas Konservasi**

#### Use Cases:
1. **UC_ListActivity** - Lihat Program Konservasi
2. **UC_DetailActivity** - Lihat Detail Aktivitas
3. **UC_RegisterVolunteer** - Daftar Menjadi Relawan (Include: UC_ApproveVolunteer, UC_ReceiveNotif)
4. **UC_CancelVolunteer** - Batalkan Volunteer
5. **UC_RecordHours** - Catat Jam Volunteer
6. **UC_ImpactActivity** - Lihat Dampak Konservasi
7. **UC_CertificateVolunteer** - Dapatkan Sertifikat Relawan (Extend: UC_ActivityHistory)
8. **UC_CreateActivity** - Buat Aktivitas Konservasi
9. **UC_EditActivity** - Edit Aktivitas
10. **UC_ManageVolunteer** - Kelola Relawan
11. **UC_ImpactReport** - Laporan Dampak (Extend: UC_AnalyticsReport)
12. **UC_ApproveVolunteer** - Setujui/Tolak Relawan

#### Aktor Terlibat:
- Wisatawan: UC_ListActivity, UC_DetailActivity, UC_RegisterVolunteer, UC_CancelVolunteer, UC_RecordHours, UC_ImpactActivity, UC_CertificateVolunteer
- Admin: UC_ManageVolunteer, UC_ApproveVolunteer, UC_ImpactReport
- Stakeholder: UC_CreateActivity, UC_EditActivity, UC_ListActivity, UC_ManageVolunteer, UC_ApproveVolunteer, UC_ImpactReport

#### Relationships:
- UC_RegisterVolunteer **include** UC_ApproveVolunteer
- UC_RegisterVolunteer **include** UC_ReceiveNotif
- UC_CertificateVolunteer **extend** UC_ActivityHistory

---

### **PACKAGE 5: Konten Edukatif**

#### Use Cases:
1. **UC_ListContent** - Lihat Konten Edukatif
2. **UC_ReadArticle** - Baca Artikel
3. **UC_WatchVideo** - Tonton Video
4. **UC_ReadJournal** - Baca Jurnal
5. **UC_ViewInfographic** - Lihat Infografis
6. **UC_SubmitContent** - Kirim Konten (Include: UC_ValidateContent)
7. **UC_ValidateContent** - Validasi Konten
8. **UC_PublishContent** - Publikasikan Konten
9. **UC_RejectContent** - Tolak Konten
10. **UC_EditContent** - Edit Konten
11. **UC_DeleteContent** - Hapus Konten
12. **UC_ManageValidation** - Kelola Validasi

#### Aktor Terlibat:
- Wisatawan: UC_ListContent, UC_ReadArticle, UC_WatchVideo, UC_ReadJournal, UC_ViewInfographic, UC_SubmitContent
- Admin: UC_ValidateContent, UC_PublishContent, UC_RejectContent, UC_ManageValidation
- Stakeholder: UC_SubmitContent, UC_ListContent, UC_EditContent

#### Relationships:
- UC_SubmitContent **include** UC_ValidateContent

#### Validation Workflow:
```
Submit → Pending Validation → Approved → Published
                          ↘ Rejected
```

---

### **PACKAGE 6: Laporan Monitoring Lingkungan**

#### Use Cases:
1. **UC_ListReport** - Lihat Laporan
2. **UC_DetailReport** - Lihat Detail Laporan
3. **UC_CreateReport** - Buat Laporan Baru (Include: UC_UploadPhoto)
4. **UC_UploadPhoto** - Upload Foto Laporan
5. **UC_SubmitReport** - Kirim Laporan (Include: UC_ReceiveNotif)
6. **UC_ManageReportStatus** - Kelola Status Laporan (Include: UC_RecordAction)
7. **UC_InvestigateReport** - Investigasi Laporan (Include: UC_RecordAction)
8. **UC_RecordAction** - Catat Tindakan
9. **UC_CloseReport** - Tandai Selesai
10. **UC_AnalyticsReport** - Analitik Laporan
11. **UC_MonthlyReport** - Laporan Bulanan

#### Aktor Terlibat:
- Wisatawan: UC_ListReport, UC_DetailReport, UC_CreateReport, UC_UploadPhoto, UC_SubmitReport
- Admin: UC_ManageReportStatus, UC_InvestigateReport, UC_RecordAction, UC_CloseReport, UC_AnalyticsReport, UC_MonthlyReport
- Stakeholder: UC_ListReport, UC_DetailReport, UC_CreateReport, UC_UploadPhoto, UC_SubmitReport, UC_ManageReportStatus, UC_InvestigateReport, UC_RecordAction, UC_CloseReport

#### Relationships:
- UC_CreateReport **include** UC_UploadPhoto
- UC_SubmitReport **include** UC_ReceiveNotif
- UC_ManageReportStatus **include** UC_RecordAction
- UC_InvestigateReport **include** UC_RecordAction

#### Report Status Workflow:
```
Created → Submitted → Reported → Investigating → Action Taken → Resolved
```

---

### **PACKAGE 7: Manajemen Pengguna**

#### Use Cases:
1. **UC_Register** - Registrasi Akun
2. **UC_Login** - Login
3. **UC_Logout** - Logout
4. **UC_EditProfile** - Edit Profil (Include: UC_UploadAvatar)
5. **UC_UploadAvatar** - Upload Avatar
6. **UC_ChangePassword** - Ubah Password
7. **UC_ActivityHistory** - Lihat Riwayat Aktivitas
8. **UC_ManageUsers** - Kelola Pengguna (Admin)
9. **UC_AssignRole** - Assign Role (Admin)
10. **UC_DeleteUser** - Hapus Pengguna (Admin)
11. **UC_ResetPassword** - Reset Password (Admin)
12. **UC_OAuthLogin** - Login OAuth Google (Extend: UC_Register)

#### Aktor Terlibat:
- Wisatawan: UC_Register, UC_Login, UC_Logout, UC_EditProfile, UC_UploadAvatar, UC_ChangePassword, UC_ActivityHistory, UC_OAuthLogin
- Admin: Semua UC
- Stakeholder: UC_Register, UC_Login, UC_Logout, UC_EditProfile, UC_ActivityHistory

#### Relationships:
- UC_Register **extend** UC_OAuthLogin
- UC_EditProfile **include** UC_UploadAvatar

---

### **PACKAGE 8: Analytics & Reporting**

#### Use Cases:
1. **UC_Dashboard** - Dashboard Admin
2. **UC_VisitReport** - Laporan Kunjungan
3. **UC_UserStats** - Statistik Pengguna
4. **UC_EventStats** - Statistik Event
5. **UC_ConservationStats** - Statistik Konservasi
6. **UC_ExportData** - Export Data
7. **UC_AnalyticsChart** - Grafik Analitik (Extend: UC_EventReport)
8. **UC_TourPerformance** - Performa Tur

#### Aktor Terlibat:
- Admin: Semua UC

#### Relationships:
- UC_EventReport **extend** UC_AnalyticsChart

---

### **PACKAGE 9: Sistem Notifikasi**

#### Use Cases:
1. **UC_ReceiveNotif** - Terima Notifikasi
2. **UC_EmailNotif** - Email Notifikasi
3. **UC_NotifSettings** - Kelola Pengaturan Notifikasi
4. **UC_NotifHistory** - Lihat History Notifikasi

#### Aktor Terlibat:
- Wisatawan: UC_ReceiveNotif, UC_NotifSettings, UC_NotifHistory
- Admin: UC_ReceiveNotif, UC_NotifSettings
- Stakeholder: UC_ReceiveNotif, UC_EmailNotif, UC_NotifSettings

#### Notifikasi Events:
- User registrasi event
- Event dimulai
- User approved jadi relawan
- Konten divalidasi
- Laporan lingkungan diterima
- Activity selesai

---

## 📖 Use Case Detail

### **USE CASE: Lihat Daftar Tur Virtual (UC_ListTour)**

| Atribut | Deskripsi |
|---------|-----------|
| **ID** | UC_ListTour |
| **Nama** | Lihat Daftar Tur Virtual |
| **Aktor Utama** | Wisatawan |
| **Aktor Pendukung** | Admin, Stakeholder |
| **Tujuan** | Menampilkan daftar semua tur virtual yang tersedia |
| **Precondition** | User sudah login |
| **Trigger** | User klik menu "Tur Virtual" |

#### Main Flow:
1. User membuka halaman tur virtual
2. Sistem menampilkan daftar tur virtual dari database
3. Setiap tur menampilkan: nama, destinasi, difficulty, durasi
4. User dapat filter berdasarkan destinasi atau difficulty
5. User dapat sort berdasarkan rating atau tanggal buat
6. Use Case selesai

#### Alternative Flow:
- **Alt 1**: Jika tidak ada tur, tampilkan pesan "Tidak ada tur tersedia"

#### Postcondition:
- Daftar tur virtual ditampilkan kepada user

---

### **USE CASE: Buka Tur Virtual (UC_OpenTour)**

| Atribut | Deskripsi |
|---------|-----------|
| **ID** | UC_OpenTour |
| **Nama** | Buka Tur Virtual 3D |
| **Aktor Utama** | Wisatawan |
| **Tujuan** | User dapat menjelajahi tur virtual secara interaktif |
| **Precondition** | User sudah login, sudah pilih tur dari daftar |
| **Trigger** | User klik "Buka Tur" pada detail tur |
| **Include** | UC_NavHotspot |

#### Main Flow:
1. Sistem load tur virtual 3D
2. Tampilkan panorama pertama (hotspot 1)
3. **Include UC_NavHotspot**: Tampilkan daftar hotspot yang bisa dikunjungi
4. User dapat navigate ke hotspot berbeda
5. Sistem catat progress pengguna (persentase selesai, jam digunakan)
6. Jika user selesai semua hotspot (100%), tampilkan option sertifikat
7. Use Case selesai

#### Alternative Flow:
- **Alt 1**: User bisa exit/pause kapan saja, progress disimpan
- **Alt 2**: Audio guide otomatis play atau bisa dicontrol user

#### Postcondition:
- Progress tour disimpan di database (persentase_selesai, jam_digunakan)

---

### **USE CASE: Navigasi Hotspot (UC_NavHotspot)**

| Atribut | Deskripsi |
|---------|-----------|
| **ID** | UC_NavHotspot |
| **Nama** | Navigasi Hotspot dalam Tur Virtual |
| **Aktor Utama** | Wisatawan |
| **Tujuan** | Navigate antar hotspot dalam tur 3D |
| **Precondition** | User sudah membuka tur virtual |
| **Trigger** | User klik hotspot di panorama atau di daftar |
| **Include** | UC_InfoHotspot |

#### Main Flow:
1. Sistem menampilkan panorama dari hotspot yang dipilih
2. **Include UC_InfoHotspot**: Tampilkan informasi hotspot
3. Tampilkan kursor/pointer untuk hotspot berikutnya
4. User dapat:
   - Klik hotspot lain untuk navigate
   - Lihat info hotspot (UC_InfoHotspot)
   - Play audio guide (jika ada)
5. Sistem update posisi user dalam tur
6. Use Case selesai

---

### **USE CASE: Daftar Event Wisata (UC_RegisterEvent)**

| Atribut | Deskripsi |
|---------|-----------|
| **ID** | UC_RegisterEvent |
| **Nama** | Daftar Event Wisata |
| **Aktor Utama** | Wisatawan |
| **Tujuan** | User dapat mendaftar mengikuti event wisata |
| **Precondition** | User sudah login, sudah melihat detail event |
| **Trigger** | User klik tombol "Daftar Event" |
| **Include** | UC_ReceiveNotif |

#### Main Flow:
1. User klik "Daftar Event"
2. Sistem validasi: event masih ada slot? Sudah terdaftar sebelumnya?
3. Jika valid, simpan peserta_event ke database dengan status "menunggu"
4. **Include UC_ReceiveNotif**: Kirim notifikasi ke user
5. **Include UC_ReceiveNotif**: Kirim notifikasi ke penyelenggara event
6. Tampilkan pesan "Registrasi berhasil"
7. Use Case selesai

#### Alternative Flow:
- **Alt 1**: Event penuh → Tampilkan "Maaf, slot event sudah penuh"
- **Alt 2**: User sudah terdaftar → Tampilkan "Anda sudah terdaftar event ini"
- **Alt 3**: Event sudah lewat → Tampilkan "Event sudah dimulai/berakhir"

#### Postcondition:
- Data peserta event disimpan di database
- Notifikasi dikirim

---

### **USE CASE: Daftar Menjadi Relawan (UC_RegisterVolunteer)**

| Atribut | Deskripsi |
|---------|-----------|
| **ID** | UC_RegisterVolunteer |
| **Nama** | Daftar Menjadi Relawan |
| **Aktor Utama** | Wisatawan |
| **Tujuan** | User dapat mendaftar jadi relawan di aktivitas konservasi |
| **Precondition** | User sudah login, sudah melihat detail aktivitas |
| **Trigger** | User klik tombol "Daftar Relawan" |
| **Include** | UC_ApproveVolunteer, UC_ReceiveNotif |

#### Main Flow:
1. User klik "Daftar Relawan"
2. Form muncul: masukkan motivasi, jam yang bisa dikontribusikan
3. User submit form
4. Sistem simpan relawan dengan status "menunggu" ke database
5. **Include UC_ApproveVolunteer**: Penyelenggara review dan approve/reject
6. **Include UC_ReceiveNotif**: Kirim notifikasi ke penyelenggara aktivitas
7. **Include UC_ReceiveNotif**: Kirim notifikasi ke user saat approved/rejected
8. Use Case selesai

#### Validation:
- Motivasi tidak boleh kosong
- Jam kontribusi harus lebih dari 0
- User belum menjadi relawan di aktivitas yang sama

#### Postcondition:
- Data relawan disimpan
- Notifikasi dikirim
- Status relawan: menunggu → disetujui → aktif → selesai

---

### **USE CASE: Kirim Konten Edukatif (UC_SubmitContent)**

| Atribut | Deskripsi |
|---------|-----------|
| **ID** | UC_SubmitContent |
| **Nama** | Kirim Konten Edukatif |
| **Aktor Utama** | Wisatawan, Stakeholder |
| **Tujuan** | User dapat submit konten untuk publikasi |
| **Precondition** | User sudah login |
| **Trigger** | User klik "Buat Konten Baru" atau "Kirim Konten" |
| **Include** | UC_ValidateContent |

#### Main Flow:
1. Form konten muncul dengan field: judul, tipe, konten, thumbnail, dll
2. User isi form
3. User submit
4. Sistem validasi konten (tidak boleh kosong, format benar)
5. Sistem simpan konten dengan status "draft"
6. **Include UC_ValidateContent**: Admin review konten
7. Status berubah: draft → pending → approved/rejected → published
8. Use Case selesai

#### Tipe Konten:
- Article (text)
- Video (YouTube/Vimeo link)
- Journal (scientific journal)
- Infographic (image)

#### Validation Workflow:
```
Draft → Submit → Pending Review → Approved → Published
                              ↘ Rejected
```

---

### **USE CASE: Buat Event Wisata (UC_CreateEvent)**

| Atribut | Deskripsi |
|---------|-----------|
| **ID** | UC_CreateEvent |
| **Nama** | Buat Event Wisata Baru |
| **Aktor Utama** | Stakeholder |
| **Aktor Pendukung** | Admin |
| **Tujuan** | Stakeholder dapat membuat event wisata baru |
| **Precondition** | Stakeholder sudah login |
| **Trigger** | Stakeholder klik "Buat Event Baru" |

#### Main Flow:
1. Form event muncul dengan field: judul, destinasi, tanggal, lokasi, deskripsi, dll
2. Stakeholder isi form
3. Set peserta yang diharapkan, deskripsi, lokasi
4. Upload foto event (opsional)
5. Submit event
6. Sistem validasi event
7. Event tersimpan dengan status "perencanaan"
8. Admin dapat melihat dan approve event
9. Setelah approved, event visible untuk wisatawan
10. Use Case selesai

#### Event Status:
- Perencanaan → Berlangsung → Selesai / Dibatalkan

---

### **USE CASE: Membuat Laporan Lingkungan (UC_CreateReport)**

| Atribut | Deskripsi |
|---------|-----------|
| **ID** | UC_CreateReport |
| **Nama** | Buat Laporan Monitoring Lingkungan |
| **Aktor Utama** | Wisatawan, Stakeholder |
| **Tujuan** | User dapat melaporkan isu lingkungan |
| **Precondition** | User sudah login |
| **Trigger** | User klik "Buat Laporan Baru" |
| **Include** | UC_UploadPhoto |

#### Main Flow:
1. Form laporan muncul: tipe laporan, deskripsi, dampak, tingkat keparahan
2. User pilih destinasi yang terkena masalah
3. User isi deskripsi detail tentang masalah
4. User pilih tingkat keparahan (rendah/sedang/tinggi/kritis)
5. **Include UC_UploadPhoto**: Upload foto bukti
6. User submit laporan
7. Laporan tersimpan dengan status "dilaporkan"
8. Notifikasi dikirim ke admin & stakeholder
9. Use Case selesai

#### Tipe Laporan:
- Kerusakan (damage)
- Sampah (trash)
- Polusi (pollution)
- Masalah satwa liar (wildlife issue)
- Titik wisatawan berlebihan (visitor hotspot)
- Lainnya

#### Report Workflow:
```
Created → Submitted → Reported → Investigating → Action Taken → Resolved
```

---

### **USE CASE: Dashboard Admin (UC_Dashboard)**

| Atribut | Deskripsi |
|---------|-----------|
| **ID** | UC_Dashboard |
| **Nama** | Dashboard Admin |
| **Aktor Utama** | Admin |
| **Tujuan** | Admin dapat melihat overview sistem |
| **Precondition** | Admin sudah login |
| **Trigger** | Admin masuk ke halaman dashboard |

#### Main Flow:
1. Sistem load dashboard dengan berbagai widget:
   - Total pengguna (tourist, stakeholder, admin)
   - Total destinasi aktif
   - Total tur virtual
   - Total event (upcoming, ongoing, completed)
   - Total aktivitas konservasi
   - Total relawan
   - Konten pending validasi
   - Laporan lingkungan pending
2. Setiap widget clickable untuk detail lebih lanjut
3. Admin dapat lihat grafik statistik (UC_AnalyticsChart)
4. Admin dapat export data (UC_ExportData)
5. Use Case selesai

---

## 🔄 Skenario Use Case

### **Skenario 1: Wisatawan Menjelajahi Tur Virtual**

**Aktor:** Wisatawan (Budi)  
**Precondition:** Budi sudah registrasi & login

**Skenario:**
1. Budi masuk ke aplikasi
2. Budi browse destinasi → Lihat "Bali"
3. Budi lihat tur virtual di Bali → Ada "Virtual Ubud Palace"
4. Budi klik "Buka Tur"
5. Tur 3D terbuka, Budi melihat panorama entrance
6. Budi navigate ke hotspot berikutnya → Hall
7. Budi baca informasi hall & dengarkan audio guide
8. Budi terus navigate hingga selesai semua hotspot
9. Sistem menampilkan "Tur 100% selesai" → Budi dapat sertifikat
10. Sertifikat dapat didownload & di-share

**Outcome:** Budi menyelesaikan 1 tur virtual, mendapat sertifikat

---

### **Skenario 2: Stakeholder Menyelenggarakan Event Wisata**

**Aktor:** Stakeholder (PT Wisata Bali)  
**Precondition:** PT Wisata Bali sudah registrasi sebagai stakeholder & login

**Skenario:**
1. PT Wisata Bali membuat event baru "Diving di Bali"
2. Isi detail: tanggal (15-17 Januari), destinasi Bali, peserta diharapkan 20 orang
3. Upload foto event
4. Submit event
5. Admin mendapat notifikasi & approve event
6. Event visible untuk wisatawan
7. Wisatawan mulai registrasi (Rina, Doni, Eka)
8. PT Wisata Bali lihat daftar peserta
9. Event dimulai, PT catat kehadiran (verifikasi)
10. Event selesai, PT buat laporan hasil event
11. Admin & wisatawan dapat lihat result

**Outcome:** Event berhasil diselenggarakan, data tersimpan untuk analytics

---

### **Skenario 3: Wisatawan Menjadi Relawan Konservasi**

**Aktor:** Wisatawan (Gani)  
**Precondition:** Gani sudah login

**Skenario:**
1. Gani browse aktivitas konservasi
2. Gani lihat "Program Reboisasi di Gunung Agung"
3. Gani klik "Daftar Relawan"
4. Form muncul: Gani isi motivasi & jam yang bisa (30 jam)
5. Gani submit
6. Notifikasi ke penyelenggara (WWF)
7. WWF review & approve Gani
8. Gani terima notifikasi "Approved"
9. Gani mulai volunteer, bekerja 30 jam
10. Gani record jam di aplikasi
11. Aktivitas selesai, Gani dapat sertifikat volunteer

**Outcome:** Gani berkontribusi 30 jam, mendapat sertifikat

---

### **Skenario 4: Admin Kelola Konten Edukatif**

**Aktor:** Admin  
**Precondition:** Admin sudah login

**Skenario:**
1. Admin lihat dashboard → widget "Konten Pending" (3 pending)
2. Admin klik untuk lihat detail konten
3. Konten 1: "Artikel Pelestarian Hutan" dari Rina
   - Admin review artikel
   - Admin approve dengan catatan "Bagus, tambah referensi"
4. Konten 2: "Video Diving di Bali" dari Stakeholder
   - Link video sudah ada (YouTube)
   - Admin approve
5. Konten 3: "Infografis Polusi Plastik" dari Doni
   - Admin tolak dengan reason "Sumber data tidak jelas"
   - Doni dapat notifikasi rejection
6. Konten yang approved published & visible untuk wisatawan

**Outcome:** 2 konten published, 1 ditolak & diperbaiki

---

### **Skenario 5: Laporan Lingkungan & Follow-up**

**Aktor:** Wisatawan (Citra), Admin, Stakeholder  
**Precondition:** Citra sudah login

**Skenario:**
1. Citra lihat sampah berserakan di Pantai Bali
2. Citra buat laporan lingkungan:
   - Tipe: Sampah (trash)
   - Tingkat keparahan: Tinggi
   - Upload 3 foto bukti
3. Laporan submitted, notifikasi ke admin & stakeholder
4. Admin & stakeholder lihat laporan
5. Stakeholder (PT Kebersihan Pantai) mulai investigasi
6. Stakeholder catat tindakan:
   - "Pembersihan pantai dimulai hari Sabtu"
   - Upload foto progress
7. 1 minggu kemudian, laporan ditutup
8. Citra dapat notifikasi "Laporan Anda sudah ditangani"
9. Admin generate laporan bulanan: "Total sampah dibersihkan 200 kg"

**Outcome:** Masalah lingkungan tertangani, data tersimpan untuk monitoring

---

## 📊 Statistik Use Case

| Kategori | Jumlah |
|----------|--------|
| **Total Use Cases** | 52 |
| **Package** | 9 |
| **Aktor** | 3 |
| **Relationships** | |
| - Include | 8 |
| - Extend | 5 |

---

## 🔑 Key Points

1. **Wisatawan** memiliki akses read-only ke sebagian besar fitur
2. **Stakeholder** dapat membuat & mengelola event, aktivitas, konten
3. **Admin** memiliki kontrol penuh & tanggung jawab validasi/approval
4. **Notification System** terintegrasi di banyak use case
5. **Validation Workflow** ada untuk konten & relawan
6. **Analytics** terintegrasi di dashboard admin

---

**Dokumentasi Use Case Selesai ✅**
