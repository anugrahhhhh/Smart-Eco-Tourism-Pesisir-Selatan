# Smart Ecotourism - Fitur Administrator (Admin)

**Versi**: 1.0.0  
**Status**: Lengkap  
**Target User**: Administrator Sistem  
**Tanggal**: Desember 10, 2025

---

## Daftar Isi

1. [Autentikasi & Akses Admin](#1-autentikasi--akses-admin)
2. [Dasbor Administrator](#2-dasbor-administrator)
3. [Manajemen Destinasi](#3-manajemen-destinasi)
4. [Manajemen Tur Virtual 3D](#4-manajemen-tur-virtual-3d)
5. [Manajemen Konten Edukatif](#5-manajemen-konten-edukatif)
6. [Manajemen Pengguna](#6-manajemen-pengguna)
7. [Validasi Konten](#7-validasi-konten)

---

## 1. Autentikasi & Akses Admin

### UC-1.1: Pendaftaran Admin
**Actor**: Calon Admin  
**Goal**: Mendaftar sebagai admin baru

**Note**: Biasanya admin account hanya bisa dibuat oleh admin lain atau melalui proses khusus

**Main Flow**:
1. Admin existing access `/admin/users/create`
2. Admin isi form dengan:
   - Nama lengkap
   - Email
   - Password
   - Konfirmasi password
   - Role: `admin`
3. Admin submit form
4. Sistem validasi email unique
5. Sistem hash password dan simpan ke database dengan role `[admin]`
6. Sistem send welcome email ke admin baru

**Postconditions**: Admin baru berhasil terdaftar

---

### UC-1.2: Login Admin
**Actor**: Admin Terdaftar  
**Goal**: Masuk ke panel admin

**Main Flow**:
1. Admin mengakses halaman `/admin/login`
2. Admin input email dan password
3. Sistem validasi kredensial dengan role `admin`
4. Sistem set session/token autentikasi dengan admin privileges
5. Sistem audit log login attempt
6. Admin diarahkan ke `/admin/dashboard`

**Alternative Flow**:
- **A1**: Kredensial tidak valid
  - Sistem tampilkan error dan audit log failed attempt
- **A2**: Akun bukan role admin
  - Sistem tolak akses dengan error

**Postconditions**: Admin berhasil login ke panel admin

---

### UC-1.3: Google OAuth untuk Admin
**Actor**: Admin  
**Goal**: Login dengan Google Account

**Main Flow**:
1. Admin klik "Login with Google"
2. System redirect ke Google OAuth
3. Admin authorize aplikasi
4. Google redirect ke `/admin/auth/google/callback`
5. Sistem validasi Google token
6. Sistem cek apakah email terdaftar sebagai admin
7. Jika admin: set session dengan admin privileges
8. Admin diarahkan ke `/admin/dashboard`

**Postconditions**: Admin berhasil login dengan Google OAuth

---

### UC-1.4: Logout Admin
**Actor**: Admin yang sudah login  
**Goal**: Keluar dari panel admin

**Main Flow**:
1. Admin klik tombol "Logout"
2. Sistem destroy session/token
3. Sistem audit log logout
4. Admin diarahkan ke `/admin/login`

**Postconditions**: Admin berhasil logout, session clear

---

### UC-1.5: Reset Password Admin
**Actor**: Admin yang lupa password  
**Goal**: Reset password admin

**Main Flow**:
1. Admin klik "Forgot Password" di login page
2. Admin input email
3. Sistem validasi email terdaftar sebagai admin
4. Sistem generate reset token dengan expiration
5. Sistem send reset link ke email
6. Admin klik link di email
7. Admin input password baru
8. Sistem hash dan update password
9. Admin dapat login dengan password baru

**Postconditions**: Password admin berhasil di-reset

---

## 2. Dasbor Administrator

### UC-2.1: Lihat Dashboard Admin
**Actor**: Admin  
**Goal**: Melihat overview sistem dan statistik

**Main Flow**:
1. Admin access `/admin/dashboard`
2. Sistem fetch dan tampilkan:
   - **Total destinations**: Jumlah total destinasi, breakdown by status
   - **Total virtual tours**: Jumlah total tur virtual, completion stats
   - **Total educational content**: Konten edukatif, views/engagement
   - **Total users**: Breakdown per role (tourist, admin, stakeholder)
   - **Statistik aktivitas**: 
     - Events created & registered
     - Activities created & volunteers
     - Environmental reports submitted
   - **Pending validations**: Konten menunggu approval
   - **Recent activities**: Activity log dari last 30 days
   - **System health**: Database, storage, API status

3. Dashboard provide quick access ke management sections

**Postconditions**: Dashboard berhasil ditampilkan dengan data real-time

---

## 3. Manajemen Destinasi

### UC-2.2: Buat Destinasi Baru
**Actor**: Admin  
**Goal**: Menambah destination ecotourism baru

**Main Flow**:
1. Admin access `/admin/destinations/create`
2. Admin isi form:
   - Nama destination (required)
   - Deskripsi singkat (required)
   - Deskripsi lengkap (required)
   - Lokasi/address (required)
   - Latitude & Longitude (required)
   - Kategori destination
   - Thumbnail image (upload)
   - Gallery images (multiple uploads)
   - Related content/tags
3. Admin submit form
4. Sistem validasi required fields
5. Sistem validasi koordinat
6. Sistem process images:
   - Resize thumbnail
   - Generate thumbnails untuk gallery
   - Upload ke storage/CDN
7. Sistem generate slug otomatis dari nama
8. Sistem save destination dengan status `draft`
9. Sistem create audit log

**Postconditions**: Destination berhasil dibuat dalam status draft, ready untuk di-publish

---

### UC-2.3: Edit Destinasi
**Actor**: Admin  
**Goal**: Mengubah informasi destination

**Main Flow**:
1. Admin access `/admin/destinations`
2. Admin lihat list destinasi
3. Admin klik edit pada destinasi yang dipilih
4. Admin access `/admin/destinations/{id}/edit`
5. Sistem pre-fill form dengan data existing
6. Admin ubah data yang diperlukan:
   - Nama, deskripsi, lokasi, koordinat
   - Tambah/hapus gallery images
   - Update tags/categories
7. Admin submit form
8. Sistem validasi data
9. Sistem update database
10. Sistem invalidate cache
11. Sistem create audit log

**Postconditions**: Destination berhasil diupdate

---

### UC-2.4: Hapus Destinasi
**Actor**: Admin  
**Goal**: Menghapus destination dari sistem

**Main Flow**:
1. Admin access destination list
2. Admin klik tombol delete pada destination
3. Sistem tampilkan confirmation dialog dengan warning:
   - "This destination has X related tours, Y events, Z activities"
4. Admin confirm delete
5. Sistem check relasi:
   - Jika ada relasi: soft delete (set deleted_at)
   - Jika tidak ada relasi: hard delete
6. Sistem clean up associated assets dari storage
7. Sistem create audit log

**Postconditions**: Destination berhasil dihapus

---

### UC-2.5: Kelola List Destinasi
**Actor**: Admin  
**Goal**: Manage, filter, dan sort destinasi

**Main Flow**:
1. Admin access `/admin/destinations`
2. Sistem tampilkan table dengan kolom:
   - Thumbnail
   - Nama
   - Lokasi
   - Status (draft, published, archived)
   - Created date
   - View count
   - Actions (view, edit, delete, publish)
3. Admin bisa:
   - **Filter by status**: Draft, Published, Archived
   - **Filter by category**: Conserv area, National park, Beach, etc
   - **Search by name**: Real-time search
   - **Sort**: By name, date created, view count
   - **Pagination**: Handle large dataset
4. Admin bisa **Publish** destination (status: draft → published)
5. Admin bisa **Archive** destination (status: published → archived)
6. Admin bisa **View** destination preview

**Postconditions**: Admin dapat manage destinasi dengan efisien

---

## 4. Manajemen Tur Virtual 3D

### UC-2.6: Manajemen Tur Virtual 3D
**Actor**: Admin  
**Goal**: CRUD virtual tour 3D dan manage tour spots

**Create Flow**:
1. Admin access `/admin/virtual-tours/create`
2. Admin isi form:
   - Nama tour (required)
   - Destination (select dari list)
   - Deskripsi tour
   - 3D model file (upload format: .glb, .gltf, .obj)
   - Thumbnail image
   - Status (draft/published)
3. Admin submit
4. Sistem process 3D model:
   - Validate file format
   - Check file size (limit: 100MB)
   - Convert ke optimized format jika perlu
   - Upload ke storage/CDN
5. Sistem create virtual tour dengan status sesuai input
6. Admin dapat add tour spots (hotspots)
7. Untuk setiap tour spot:
   - Input koordinat di 3D model
   - Add title & description
   - Add audio guide (optional)
   - Add image (optional)
8. Admin save tour
9. Virtual tour tersedia untuk tourist

**Edit Flow**:
1. Admin access `/admin/virtual-tours/{id}/edit`
2. Admin dapat update tour info dan spots
3. Admin dapat replace 3D model
4. Admin can reorder/remove spots
5. Admin save changes

**Delete Flow**:
1. Admin confirm delete tour
2. Sistem soft delete atau hard delete berdasarkan relasi
3. Sistem clean up 3D model dari storage

**Postconditions**: Virtual tour berhasil dikelola

---

## 5. Manajemen Konten Edukatif

### UC-2.7: Manajemen Konten Edukatif
**Actor**: Admin  
**Goal**: CRUD konten edukatif tentang ecotourism dan conservation

**Create Flow**:
1. Admin access `/admin/educational-contents/create`
2. Admin isi form:
   - Judul (required)
   - Kategori (conservation, wildlife, sustainability, ecotourism, etc)
   - Deskripsi singkat
   - Konten lengkap (rich text editor)
   - Content type: Article, Video, Interactive
   - Jika video: upload atau embed dari YouTube
   - Thumbnail image
   - Related destinations (multi-select)
   - Difficulty level (beginner, intermediate, advanced)
   - Tags/keywords
3. Admin submit
4. Sistem validasi required fields
5. Sistem process images & videos
6. Sistem save konten dengan status `draft`
7. Admin dapat publish langsung atau set untuk validasi

**Edit Flow**:
1. Admin access `/admin/educational-contents/{id}/edit`
2. Admin dapat update semua field
3. Sistem update dan track perubahan
4. Jika content sudah published & ada changes:
   - Create version history
   - Notifikasi related users

**Delete Flow**:
1. Admin confirm delete
2. Sistem soft delete konten
3. Content tidak visible untuk tourists lagi

**Publish/Archive Flow**:
1. Admin dapat publish draft content
2. Admin dapat archive published content
3. Content archival dipublikasikan (notif untuk viewers)

**Postconditions**: Educational content berhasil dikelola dan accessible untuk tourists

---

## 6. Manajemen Pengguna

### UC-2.8: Manajemen Pengguna
**Actor**: Admin  
**Goal**: Mengelola user roles dan permissions

**Main Flow**:
1. Admin access `/admin/users`
2. Sistem tampilkan table dengan kolom:
   - Avatar/name
   - Email
   - Roles (multi-select)
   - Status (active, inactive)
   - Created date
   - Last login
   - Actions
3. Admin dapat:
   - **View Detail**: Klik user untuk lihat profil lengkap
   - **Edit Role**: Ubah role user:
     - Toggle `tourist` role
     - Toggle `admin` role (only super admin)
     - Toggle `stakeholder` role
   - **Deactivate User**: Disable user account (status: active → inactive)
   - **Reactivate User**: Enable inactive user
   - **View Activity**: Lihat activity history user
   - **View Profile**: Lihat submitted content, events, etc
4. Admin dapat filter/search:
   - By role
   - By status (active/inactive)
   - By email
   - By join date range
5. Admin dapat bulk actions:
   - Bulk deactivate/activate
   - Bulk assign role

**Detail User Flow**:
1. Admin klik user name
2. Admin access `/admin/users/{id}`
3. Sistem tampilkan:
   - User profile data
   - Role history
   - Account creation/modification date
   - Last login timestamp
   - Content submitted (if stakeholder)
   - Activity log
   - Security: Email verified status, 2FA status
4. Admin dapat edit role & status dari halaman ini

**Postconditions**: User roles berhasil dimanage

---

## 7. Validasi Konten

### UC-2.9: Validasi Konten dari Stakeholders
**Actor**: Admin (dengan role validator)  
**Goal**: Approve atau reject konten dari stakeholders

**Main Flow**:
1. Admin access `/admin/validations` atau `/admin/dashboard` → Pending Validations
2. Sistem tampilkan list pending content:
   - Dari stakeholders yang created events, activities, reports
   - Dengan submission info (who, when, type)
3. Admin klik content untuk review
4. Admin access `/admin/validations/{id}`
5. Sistem tampilkan:
   - Content detail
   - Submission info (stakeholder, submission date)
   - Preview content
   - Related destination info
   - Validation history (jika ada)
6. Admin dapat:
   - **Approve**: Content siap publish
     - Sistem update content status → published
     - Sistem send approval email ke stakeholder
     - Content visible untuk tourists
   - **Reject**: Reject dengan feedback
     - Admin isi rejection reason
     - Sistem send rejection ke stakeholder dengan feedback
     - Content status back to draft
     - Stakeholder dapat revise & resubmit
   - **Request Changes**: Conditional approval
     - Admin specify changes needed
     - Content status → pending changes
     - Stakeholder dapat revise
7. Admin dapat filter/search validations:
   - By status (pending, approved, rejected)
   - By content type
   - By submission date
   - By stakeholder

**Postconditions**: Content berhasil di-validate dan status updated

---

## Fitur Bersama (Shared)

Admin juga dapat menggunakan fitur bersama berikut:
- **Search** (UC-5.1): Cari konten, users, statistik
- **Filter & Sort** (UC-5.2): Filter dan sort data dalam tables
- **Notification** (UC-5.3): Terima notifikasi sistem penting
- **Responsive Design** (UC-5.4): Akses dari berbagai devices
- **Error Handling** (UC-5.5): Validasi form & error feedback

Lihat **USE_CASES_SHARED.md** untuk detail fitur bersama.

---

## Summary Data Administrator

```
User (Role: admin)
├── created_destinations: Destination[]
├── created_virtual_tours: VirtualTour[]
├── created_educational_content: EducationalContent[]
├── validated_content: {events, activities, reports}
├── user_management_access: true
└── system_settings_access: true
```

---

## Status & Workflow Admin

| Objek | Status | Keterangan |
|-------|--------|-----------|
| Destination | `draft`, `published`, `archived` | Admin publish/archive |
| Virtual Tour | `draft`, `published`, `archived` | Admin manage lifecycle |
| Educational Content | `draft`, `pending_validation`, `published`, `archived` | Admin approve/publish |
| User | `active`, `inactive`, `banned` | Admin manage status |
| Validation Task | `pending`, `approved`, `rejected` | Admin action |

---

## Security untuk Admin

🔒 **Role-based Access Control**: Hanya admin role yang akses admin panel  
🔒 **Audit Logging**: Semua admin action di-log (create, edit, delete, approve)  
🔒 **Strong Authentication**: Admin harus login dengan strong password  
🔒 **Session Management**: Admin session dengan timeout & re-authentication untuk sensitive operations  
🔒 **IP Whitelisting**: (Optional) Restrict admin panel access ke specific IP range  
🔒 **Two-Factor Authentication**: (Recommended) Enable 2FA untuk admin accounts  
🔒 **Data Validation**: Input validation & sanitization untuk semua form  

---

## Admin Responsibilities

### Daily Tasks
- Monitor pending validations dari stakeholders
- Check system health & error logs
- Respond to user support requests
- Approve/reject submitted content

### Weekly Tasks
- Review user activity & suspicious accounts
- Check content quality & guidelines compliance
- Monitor system performance metrics
- Update educational content jika diperlukan

### Monthly Tasks
- Generate system reports & analytics
- Review audit logs
- Perform data backups
- Update system settings & configurations

---

## Permission Matrix

| Fitur | Admin | Super Admin |
|-------|-------|------------|
| Manage Destinations | ✅ | ✅ |
| Manage Virtual Tours | ✅ | ✅ |
| Manage Educational Content | ✅ | ✅ |
| Manage Users | ✅ | ✅ |
| Assign Admin Role | ❌ | ✅ |
| System Settings | ❌ | ✅ |
| View Audit Logs | ✅ | ✅ |
| Delete Users | ❌ | ✅ |

---

## Kontak & Support

Untuk bantuan admin:
- **Admin Guide**: `/admin/guide`
- **Documentation**: `/admin/docs`
- **Technical Support**: admin-support@ecocotourism.local

