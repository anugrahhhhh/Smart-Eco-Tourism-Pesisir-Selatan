# 📋 SMART ECOTOURISM PLATFORM - USECASE SUMMARY TABLE

**Versi:** 1.0  
**Tanggal:** Desember 2025

---

## 📊 Tabel Ringkasan Semua Use Case

### **PACKAGE 1: MANAJEMEN DESTINASI (11 Use Cases)**

| No | Use Case ID | Nama Use Case | Deskripsi | Aktor | Precondition | Outcome |
|----|----|-----------|-----------|-------|--------------|---------|
| 1 | UC_ListDest | Lihat Daftar Destinasi | Menampilkan list semua destinasi wisata | Wisatawan, Admin, Stakeholder | Sudah login | List destinasi tampil dengan info dasar |
| 2 | UC_DetailDest | Lihat Detail Destinasi | Tampilkan detail lengkap 1 destinasi | Wisatawan, Admin, Stakeholder | Pilih destinasi dari list | Detail destinasi (deskripsi, lokasi, galeri, dll) |
| 3 | UC_GaleriDest | Lihat Galeri Destinasi | Tampilkan galeri foto destinasi | Wisatawan, Admin, Stakeholder | Di halaman detail destinasi | Foto-foto destinasi ter-display |
| 4 | UC_MapDest | Lihat Koordinat Peta | Tampilkan peta interaktif dengan koordinat | Wisatawan, Admin, Stakeholder | Di halaman detail destinasi | Peta dengan marker destinasi |
| 5 | UC_AddDest | Tambah Destinasi | Admin membuat destinasi baru | Admin | Login sebagai admin | Destinasi baru tersimpan di database |
| 6 | UC_EditDest | Edit Destinasi | Edit info destinasi yang sudah ada | Admin, Stakeholder | Pilih destinasi & punya akses | Perubahan destinasi tersimpan |
| 7 | UC_DeleteDest | Hapus Destinasi | Hapus destinasi dari sistem | Admin | Pilih destinasi & login admin | Destinasi terhapus dari database |
| 8 | UC_StatusDest | Kelola Status Destinasi | Ubah status aktif/tidak aktif | Admin | Pilih destinasi | Status destinasi berubah |
| 9 | UC_AnalyticsDestI | Analitik Destinasi | Lihat statistik destinasi (views, rating, dll) | Admin | Login admin | Grafik & statistik destinasi ditampilkan |
| 10 | UC_UploadAsset | Upload Aset Digital | Upload 3D model, panorama, audio untuk destinasi | Admin, Stakeholder | Edit destinasi | File aset tersimpan di storage |
| 11 | UC_ManageGallery | Kelola Galeri | Tambah/hapus/edit foto di galeri destinasi | Admin, Stakeholder | Edit destinasi | Galeri terupdate |

---

### **PACKAGE 2: TUR VIRTUAL 3D (12 Use Cases)**

| No | Use Case ID | Nama Use Case | Deskripsi | Aktor | Precondition | Outcome |
|----|----|-----------|-----------|-------|--------------|---------|
| 1 | UC_ListTour | Lihat Daftar Tur | Tampilkan list semua tur virtual | Wisatawan, Admin, Stakeholder | Sudah login | List tur dengan thumbnail & info |
| 2 | UC_OpenTour | Buka Tur Virtual | Buka & jalankan tur 3D interaktif | Wisatawan, Admin, Stakeholder | Pilih tur dari list | Tur virtual terbuka & interaktif |
| 3 | UC_NavHotspot | Navigasi Hotspot | Navigate antar hotspot dalam tur | Wisatawan, Admin, Stakeholder | Tur virtual terbuka | User navigate ke hotspot berikutnya |
| 4 | UC_AudioGuide | Dengarkan Audio Guide | Play panduan audio untuk hotspot | Wisatawan, Admin, Stakeholder | Di dalam tur virtual | Audio dimainkan |
| 5 | UC_InfoHotspot | Lihat Info Hotspot | Tampilkan informasi detail hotspot | Wisatawan, Admin, Stakeholder | Di dalam tur virtual | Info hotspot ditampilkan |
| 6 | UC_ProgressTour | Riwayat Progres Tur | Lihat progress menyelesaikan tur | Wisatawan, Admin, Stakeholder | Sudah membuka tur | Progres tur ditampilkan (%) |
| 7 | UC_CertificateTour | Dapatkan Sertifikat | Download sertifikat setelah 100% selesai | Wisatawan, Admin, Stakeholder | Selesai 100% tur | Sertifikat dapat didownload |
| 8 | UC_CreateTour | Buat Tur Virtual | Admin/Stakeholder buat tur baru | Admin, Stakeholder | Login | Tur baru tersimpan dengan status draft |
| 9 | UC_EditTour | Edit Tur Virtual | Edit informasi & setting tur | Admin, Stakeholder | Pilih tur & punya akses | Perubahan tur tersimpan |
| 10 | UC_AddHotspot | Tambah Hotspot | Tambah hotspot baru dalam tur | Admin, Stakeholder | Edit tur | Hotspot baru ditambahkan |
| 11 | UC_UploadPanorama | Upload Panorama 360° | Upload gambar panorama untuk hotspot | Admin, Stakeholder | Edit hotspot | Panorama tersimpan di storage |
| 12 | UC_SetAudio | Set Audio Guide | Upload/set audio panduan untuk hotspot | Admin, Stakeholder | Edit hotspot | Audio tersimpan & linked ke hotspot |

**Relationships:**
- UC_OpenTour **include** UC_NavHotspot
- UC_NavHotspot **include** UC_InfoHotspot
- UC_ProgressTour **extend** UC_CertificateTour

---

### **PACKAGE 3: MANAJEMEN ACARA WISATA (11 Use Cases)**

| No | Use Case ID | Nama Use Case | Deskripsi | Aktor | Precondition | Outcome |
|----|----|-----------|-----------|-------|--------------|---------|
| 1 | UC_ListEvent | Lihat Daftar Event | Tampilkan list semua event wisata | Wisatawan, Admin, Stakeholder | Sudah login | List event dengan info dasar |
| 2 | UC_DetailEvent | Lihat Detail Event | Tampilkan detail lengkap 1 event | Wisatawan, Admin, Stakeholder | Pilih event dari list | Detail event (tanggal, lokasi, peserta, dll) |
| 3 | UC_RegisterEvent | Daftar Event | User registrasi ikut event | Wisatawan | Lihat detail event | User tersimpan sebagai peserta (status: menunggu) |
| 4 | UC_CancelEventReg | Batalkan Registrasi | User membatalkan registrasi event | Wisatawan | User sudah registrasi | Registrasi dibatalkan, status peserta diubah |
| 5 | UC_VerifyAttendance | Verifikasi Kehadiran | Admin/Stakeholder verifikasi peserta hadir | Admin, Stakeholder | Event berlangsung | Kehadiran peserta dicatat |
| 6 | UC_CreateEvent | Buat Event Baru | Stakeholder membuat event baru | Stakeholder | Login sebagai stakeholder | Event baru tersimpan (status: perencanaan) |
| 7 | UC_EditEvent | Edit Event | Edit informasi event | Stakeholder, Admin | Pilih event & punya akses | Perubahan event tersimpan |
| 8 | UC_CancelEvent | Batalkan Event | Batalkan event yang berlangsung | Stakeholder, Admin | Event status tidak "selesai" | Status event berubah jadi "dibatalkan" |
| 9 | UC_EventHistory | Riwayat Event | Lihat event yang pernah/akan diikuti | Wisatawan, Stakeholder | Sudah login | Daftar event history ditampilkan |
| 10 | UC_EventReport | Laporan Event | Generate laporan hasil event | Stakeholder, Admin | Event sudah selesai | Laporan event ditampilkan |
| 11 | UC_EventNotif | Kirim Notifikasi Peserta | Kirim notifikasi ke peserta event | Stakeholder, Admin | Event ada perubahan | Notifikasi terkirim ke peserta |

**Relationships:**
- UC_RegisterEvent **include** UC_ReceiveNotif
- UC_CancelEvent **include** UC_EventNotif

---

### **PACKAGE 4: AKTIVITAS KONSERVASI (12 Use Cases)**

| No | Use Case ID | Nama Use Case | Deskripsi | Aktor | Precondition | Outcome |
|----|----|-----------|-----------|-------|--------------|---------|
| 1 | UC_ListActivity | Lihat Program Konservasi | Tampilkan list program konservasi | Wisatawan, Admin, Stakeholder | Sudah login | List aktivitas dengan info dasar |
| 2 | UC_DetailActivity | Lihat Detail Aktivitas | Tampilkan detail lengkap 1 aktivitas | Wisatawan, Admin, Stakeholder | Pilih aktivitas dari list | Detail aktivitas (deskripsi, relawan, hasil) |
| 3 | UC_RegisterVolunteer | Daftar Relawan | Wisatawan registrasi jadi relawan | Wisatawan | Lihat detail aktivitas | User tersimpan sebagai relawan (status: menunggu) |
| 4 | UC_CancelVolunteer | Batalkan Volunteer | Batalkan registrasi relawan | Wisatawan | Sudah registrasi jadi relawan | Registrasi relawan dibatalkan |
| 5 | UC_RecordHours | Catat Jam Volunteer | Catat jam yang dikontribusikan | Wisatawan | Sudah approved relawan | Jam kontribusi tersimpan |
| 6 | UC_ImpactActivity | Lihat Dampak Konservasi | Lihat dampak & hasil aktivitas | Wisatawan, Admin, Stakeholder | Aktivitas selesai | Dampak konservasi ditampilkan |
| 7 | UC_CertificateVolunteer | Dapatkan Sertifikat Relawan | Download sertifikat setelah aktivitas selesai | Wisatawan | Aktivitas selesai & jam tercatat | Sertifikat dapat didownload |
| 8 | UC_CreateActivity | Buat Aktivitas Konservasi | Stakeholder membuat aktivitas baru | Stakeholder | Login sebagai stakeholder | Aktivitas baru tersimpan (status: direncanakan) |
| 9 | UC_EditActivity | Edit Aktivitas | Edit informasi aktivitas | Stakeholder, Admin | Pilih aktivitas & punya akses | Perubahan aktivitas tersimpan |
| 10 | UC_ManageVolunteer | Kelola Relawan | Stakeholder/Admin lihat & kelola relawan | Stakeholder, Admin | Lihat detail aktivitas | Daftar relawan ditampilkan |
| 11 | UC_ImpactReport | Laporan Dampak | Generate laporan dampak aktivitas | Stakeholder, Admin | Aktivitas selesai | Laporan dampak ditampilkan |
| 12 | UC_ApproveVolunteer | Setujui/Tolak Relawan | Approve atau reject calon relawan | Stakeholder, Admin | Ada relawan pending | Status relawan berubah (approved/rejected) |

**Relationships:**
- UC_RegisterVolunteer **include** UC_ApproveVolunteer
- UC_RegisterVolunteer **include** UC_ReceiveNotif
- UC_CertificateVolunteer **extend** UC_ActivityHistory

---

### **PACKAGE 5: KONTEN EDUKATIF (12 Use Cases)**

| No | Use Case ID | Nama Use Case | Deskripsi | Aktor | Precondition | Outcome |
|----|----|-----------|-----------|-------|--------------|---------|
| 1 | UC_ListContent | Lihat Konten Edukatif | Tampilkan list konten edukatif | Wisatawan, Admin, Stakeholder | Sudah login | List konten dengan filter by tipe |
| 2 | UC_ReadArticle | Baca Artikel | Tampilkan & baca artikel lengkap | Wisatawan, Admin, Stakeholder | Pilih artikel dari list | Artikel ditampilkan full view |
| 3 | UC_WatchVideo | Tonton Video | Tampilkan video player & putar video | Wisatawan, Admin, Stakeholder | Pilih video dari list | Video dimainkan |
| 4 | UC_ReadJournal | Baca Jurnal | Tampilkan jurnal ilmiah | Wisatawan, Admin, Stakeholder | Pilih jurnal dari list | Jurnal ditampilkan |
| 5 | UC_ViewInfographic | Lihat Infografis | Tampilkan gambar infografis | Wisatawan, Admin, Stakeholder | Pilih infografis dari list | Infografis ditampilkan |
| 6 | UC_SubmitContent | Kirim Konten | User submit konten baru | Wisatawan, Stakeholder | Login | Konten tersimpan (status: draft) |
| 7 | UC_ValidateContent | Validasi Konten | Admin review & validasi konten | Admin | Ada konten pending | Konten di-approve/reject |
| 8 | UC_PublishContent | Publikasikan Konten | Publikasikan konten yang sudah approved | Admin | Konten sudah approved | Konten berubah status jadi "published" |
| 9 | UC_RejectContent | Tolak Konten | Tolak konten yang tidak sesuai | Admin | Konten pending validasi | Konten ditolak dengan reason |
| 10 | UC_EditContent | Edit Konten | Edit konten yang sudah ada | Wisatawan, Stakeholder | Pilih konten milik sendiri | Perubahan konten tersimpan |
| 11 | UC_DeleteContent | Hapus Konten | Hapus konten dari sistem | Admin, Pembuat Konten | Pilih konten | Konten terhapus |
| 12 | UC_ManageValidation | Kelola Validasi | Admin lihat & manage semua validasi konten | Admin | Login admin | Daftar konten pending validasi ditampilkan |

**Relationships:**
- UC_SubmitContent **include** UC_ValidateContent

**Status Workflow:**
- Draft → Submitted → Pending Validation → Approved → Published
- Atau: Pending Validation → Rejected → (revise) → Resubmitted

---

### **PACKAGE 6: LAPORAN MONITORING LINGKUNGAN (11 Use Cases)**

| No | Use Case ID | Nama Use Case | Deskripsi | Aktor | Precondition | Outcome |
|----|----|-----------|-----------|-------|--------------|---------|
| 1 | UC_ListReport | Lihat Laporan | Tampilkan list laporan lingkungan | Wisatawan, Admin, Stakeholder | Sudah login | List laporan dengan filter by status |
| 2 | UC_DetailReport | Lihat Detail Laporan | Tampilkan detail lengkap 1 laporan | Wisatawan, Admin, Stakeholder | Pilih laporan dari list | Detail laporan (deskripsi, foto, tindakan) |
| 3 | UC_CreateReport | Buat Laporan Baru | User membuat laporan lingkungan baru | Wisatawan, Stakeholder | Lihat page "Buat Laporan" | Laporan tersimpan (status: dibuat) |
| 4 | UC_UploadPhoto | Upload Foto Laporan | Upload foto bukti untuk laporan | Wisatawan, Stakeholder | Buat laporan | Foto tersimpan di storage |
| 5 | UC_SubmitReport | Kirim Laporan | User submit laporan ke sistem | Wisatawan, Stakeholder | Laporan dalam draft | Laporan berubah status jadi "dilaporkan" |
| 6 | UC_ManageReportStatus | Kelola Status Laporan | Admin/Stakeholder update status laporan | Admin, Stakeholder | Ada laporan baru | Status laporan diupdate (dilaporkan → diselidiki) |
| 7 | UC_InvestigateReport | Investigasi Laporan | Admin/Stakeholder investigasi masalah | Admin, Stakeholder | Status laporan "dilaporkan" | Status berubah "diselidiki" |
| 8 | UC_RecordAction | Catat Tindakan | Catat tindakan yang dilakukan | Admin, Stakeholder | Investigasi laporan | Tindakan tersimpan dengan foto/dokumen |
| 9 | UC_CloseReport | Tandai Selesai | Tandai laporan sebagai selesai | Admin, Stakeholder | Tindakan sudah selesai | Status laporan berubah "diselesaikan" |
| 10 | UC_AnalyticsReport | Analitik Laporan | Lihat statistik laporan | Admin | Login admin | Grafik & statistik laporan ditampilkan |
| 11 | UC_MonthlyReport | Laporan Bulanan | Generate laporan bulanan lingkungan | Admin | End of month | Laporan bulanan ditampilkan |

**Relationships:**
- UC_CreateReport **include** UC_UploadPhoto
- UC_SubmitReport **include** UC_ReceiveNotif
- UC_ManageReportStatus **include** UC_RecordAction
- UC_InvestigateReport **include** UC_RecordAction

**Status Workflow:**
```
Created → Submitted → Reported → Investigating → Action Taken → Resolved
```

---

### **PACKAGE 7: MANAJEMEN PENGGUNA (12 Use Cases)**

| No | Use Case ID | Nama Use Case | Deskripsi | Aktor | Precondition | Outcome |
|----|----|-----------|-----------|-------|--------------|---------|
| 1 | UC_Register | Registrasi Akun | User registrasi akun baru | Wisatawan, Stakeholder | Access halaman register | Akun baru tersimpan |
| 2 | UC_Login | Login | User login dengan email & password | Wisatawan, Admin, Stakeholder | Akun sudah ada | User berhasil login, session dimulai |
| 3 | UC_Logout | Logout | User logout dari sistem | Wisatawan, Admin, Stakeholder | Sudah login | Session dihapus, user logged out |
| 4 | UC_EditProfile | Edit Profil | User edit data profil pribadi | Wisatawan, Admin, Stakeholder | Sudah login | Profil user terupdate |
| 5 | UC_UploadAvatar | Upload Avatar | User upload foto profil | Wisatawan, Admin, Stakeholder | Edit profil | Avatar tersimpan di storage |
| 6 | UC_ChangePassword | Ubah Password | User ubah password akun | Wisatawan, Admin, Stakeholder | Sudah login | Password terupdate & ter-encrypt |
| 7 | UC_ActivityHistory | Lihat Riwayat Aktivitas | User lihat history aktivitas mereka | Wisatawan, Admin, Stakeholder | Sudah login | Riwayat aktivitas ditampilkan |
| 8 | UC_ManageUsers | Kelola Pengguna | Admin kelola list pengguna (view/edit/delete) | Admin | Login admin | List pengguna ditampilkan |
| 9 | UC_AssignRole | Assign Role | Admin assign role ke pengguna | Admin | Manage users | Role pengguna berubah |
| 10 | UC_DeleteUser | Hapus Pengguna | Admin hapus user dari sistem | Admin | Manage users | User terhapus (soft delete) |
| 11 | UC_ResetPassword | Reset Password | Admin reset password user | Admin | Manage users | Password di-reset, email notif dikirim |
| 12 | UC_OAuthLogin | Login OAuth Google | Login menggunakan akun Google | Wisatawan, Stakeholder | Access halaman login | User login via Google OAuth |

**Relationships:**
- UC_Register **extend** UC_OAuthLogin
- UC_EditProfile **include** UC_UploadAvatar

---

### **PACKAGE 8: ANALYTICS & REPORTING (8 Use Cases)**

| No | Use Case ID | Nama Use Case | Deskripsi | Aktor | Precondition | Outcome |
|----|----|-----------|-----------|-------|--------------|---------|
| 1 | UC_Dashboard | Dashboard Admin | Admin lihat overview sistem | Admin | Login admin | Dashboard dengan multiple widget ditampilkan |
| 2 | UC_VisitReport | Laporan Kunjungan | Laporan statistik kunjungan destinasi | Admin | Dashboard | Laporan kunjungan per destinasi ditampilkan |
| 3 | UC_UserStats | Statistik Pengguna | Statistik pengguna (tourist, stakeholder, admin) | Admin | Dashboard | Grafik statistik pengguna ditampilkan |
| 4 | UC_EventStats | Statistik Event | Statistik event (upcoming, ongoing, completed) | Admin | Dashboard | Grafik statistik event ditampilkan |
| 5 | UC_ConservationStats | Statistik Konservasi | Statistik aktivitas konservasi & relawan | Admin | Dashboard | Grafik statistik konservasi ditampilkan |
| 6 | UC_ExportData | Export Data | Admin export data ke format Excel/CSV | Admin | Dashboard | File export tersedia untuk download |
| 7 | UC_AnalyticsChart | Grafik Analitik | Tampilkan grafik interaktif analytics | Admin | Dashboard | Grafik berbagai tipe ditampilkan |
| 8 | UC_TourPerformance | Performa Tur | Lihat performa tur virtual (completion rate, dll) | Admin | Dashboard | Grafik performa tur ditampilkan |

**Relationships:**
- UC_EventReport **extend** UC_AnalyticsChart

---

### **PACKAGE 9: SISTEM NOTIFIKASI (4 Use Cases)**

| No | Use Case ID | Nama Use Case | Deskripsi | Aktor | Precondition | Outcome |
|----|----|-----------|-----------|-------|--------------|---------|
| 1 | UC_ReceiveNotif | Terima Notifikasi | User menerima notifikasi in-app | Wisatawan, Admin, Stakeholder | Ada event trigger (registrasi, approval, dll) | Notifikasi ter-display di UI |
| 2 | UC_EmailNotif | Email Notifikasi | User menerima email notifikasi | Admin, Stakeholder | Ada event trigger | Email terkirim ke user |
| 3 | UC_NotifSettings | Kelola Pengaturan Notifikasi | User atur preferensi notifikasi | Wisatawan, Admin, Stakeholder | Sudah login | Preference notifikasi tersimpan |
| 4 | UC_NotifHistory | Lihat History Notifikasi | User lihat history semua notifikasi | Wisatawan, Admin, Stakeholder | Sudah login | History notifikasi ditampilkan |

---

## 📈 Statistik Use Case

| Metrik | Jumlah |
|--------|--------|
| **Total Use Cases** | 52 |
| **Total Packages** | 9 |
| **Total Actors** | 3 |
| **Total Relationships** | 13 |
| | - Include | 8 |
| | - Extend | 5 |

---

## 🔗 Relationships Matrix

### **INCLUDE Relationships (8)**

| From | To | Deskripsi |
|------|----|----|
| UC_SubmitContent | UC_ValidateContent | Submit konten harus melalui validasi |
| UC_RegisterEvent | UC_ReceiveNotif | Register event trigger notifikasi |
| UC_RegisterVolunteer | UC_ApproveVolunteer | Register relawan perlu approval |
| UC_RegisterVolunteer | UC_ReceiveNotif | Register relawan trigger notifikasi |
| UC_OpenTour | UC_NavHotspot | Buka tur harus bisa navigasi hotspot |
| UC_NavHotspot | UC_InfoHotspot | Navigate hotspot tampilkan info |
| UC_EditProfile | UC_UploadAvatar | Edit profil include upload avatar |
| UC_CreateReport | UC_UploadPhoto | Buat laporan include upload foto |

### **EXTEND Relationships (5)**

| From | To | Deskripsi |
|------|----|----|
| UC_Register | UC_OAuthLogin | Register bisa extend dengan OAuth login |
| UC_ProgressTour | UC_CertificateTour | Progress tour bisa extend dengan sertifikat |
| UC_CertificateVolunteer | UC_ActivityHistory | Sertifikat volunteer extend activity history |
| UC_ImpactReport | UC_AnalyticsReport | Impact report extend analytics report |
| UC_EventReport | UC_AnalyticsChart | Event report extend analytics chart |

---

## 👥 Actor Interaction Matrix

| Use Case | Wisatawan | Admin | Stakeholder |
|----------|:-:|:-:|:-:|
| Destinasi (11 UC) | 4 | 11 | 3 |
| Tur Virtual (12 UC) | 7 | 12 | 5 |
| Event Wisata (11 UC) | 5 | 11 | 6 |
| Aktivitas Konservasi (12 UC) | 7 | 8 | 7 |
| Konten Edukatif (12 UC) | 5 | 8 | 3 |
| Laporan Lingkungan (11 UC) | 3 | 7 | 7 |
| Manajemen Pengguna (12 UC) | 6 | 12 | 5 |
| Analytics & Reporting (8 UC) | 0 | 8 | 0 |
| Sistem Notifikasi (4 UC) | 3 | 3 | 3 |
| **TOTAL** | **40** | **80** | **39** |

---

## 🎯 Triggering Events

### **Events yang Trigger Notifikasi:**

1. **UC_RegisterEvent** → Notifikasi ke peserta & organizer
2. **UC_RegisterVolunteer** → Notifikasi ke organizer aktivitas
3. **UC_ApproveVolunteer** → Notifikasi ke calon relawan
4. **UC_SubmitContent** → Notifikasi ke admin (ada konten baru)
5. **UC_ValidateContent** → Notifikasi ke pembuat konten (approved/rejected)
6. **UC_SubmitReport** → Notifikasi ke admin & stakeholder (laporan baru)
7. **UC_ManageReportStatus** → Notifikasi ke pembuat laporan
8. **UC_EventNotif** → Notifikasi ke peserta event (update/cancel)
9. **UC_CancelEvent** → Notifikasi ke peserta

---

## ✅ Validation Rules

### **Destinasi:**
- Nama tidak boleh kosong & unique
- Koordinat harus valid (lintang -90 to 90, bujur -180 to 180)
- Minimal 1 foto

### **Tur Virtual:**
- Nama & slug unique
- Minimal 3 hotspot
- Setiap hotspot harus punya panorama

### **Event:**
- Tanggal mulai < tanggal selesai
- Peserta diharapkan > 0
- Min 1 destinasi terpilih

### **Relawan:**
- User belum menjadi relawan di aktivitas sama
- Jam kontribusi > 0
- Motivasi tidak kosong

### **Konten:**
- Tipe: article, video, journal, infographic
- Judul tidak kosong
- Slug unique

### **Laporan:**
- Deskripsi tidak kosong
- Min 1 foto
- Tingkat keparahan valid

---

**Tabel Ringkasan Selesai ✅**
