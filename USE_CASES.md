# Smart Ecotourism - Use Cases

## Daftar Isi
1. [Autentikasi & Otorisasi](#1-autentikasi--otorisasi)
2. [Admin Features](#2-admin-features)
3. [Tourist Features](#3-tourist-features)
4. [Stakeholder Features](#4-stakeholder-features)
5. [Shared Features](#5-shared-features)

---

## 1. Autentikasi & Otorisasi

### UC-1.1: Tourist Register
**Actor**: Calon Pengguna  
**Goal**: Mendaftar sebagai tourist baru  
**Preconditions**: User belum memiliki akun

**Main Flow**:
1. User mengakses halaman `/register`
2. User mengisi form dengan:
   - Nama lengkap
   - Email
   - Password
   - Konfirmasi password
3. User submit form
4. Sistem validasi email unique
5. Sistem hash password dan simpan ke database dengan role `[tourist]`
6. User diarahkan ke halaman login
7. User login dengan email dan password

**Alternative Flow**:
- **A1**: User sudah memiliki akun
  - User dikembalikan ke halaman login
- **A2**: Email sudah terdaftar
  - Sistem tampilkan error message "Email sudah terdaftar"
- **A3**: Password tidak memenuhi requirement
  - Sistem tampilkan error message validasi

**Postconditions**: User berhasil terdaftar dengan role `tourist`

---

### UC-1.2: User Login
**Actor**: Pengguna Terdaftar (Tourist/Admin/Stakeholder)  
**Goal**: Masuk ke sistem sesuai role mereka

**Main Flow**:
1. User mengakses halaman login sesuai role:
   - `/login` untuk Tourist
   - `/admin/login` untuk Admin
   - `/stakeholder/login` untuk Stakeholder
2. User input email dan password
3. Sistem validasi kredensial
4. Sistem set session/token autentikasi
5. User diarahkan ke dashboard sesuai role:
   - Tourist → `/dashboard`
   - Admin → `/admin/dashboard`
   - Stakeholder → `/stakeholder/dashboard`

**Alternative Flow**:
- **A1**: Kredensial tidak valid
  - Sistem tampilkan error "Email atau password salah"
- **A2**: Akun belum diaktifkan
  - Sistem tampilkan pesan "Akun belum diaktifkan"

**Postconditions**: User berhasil login dan dapat mengakses fitur sesuai role

---

### UC-1.3: Google OAuth Login
**Actor**: Calon Pengguna / Pengguna Terdaftar  
**Goal**: Login atau register menggunakan Google Account

**Main Flow**:
1. User klik tombol "Login with Google"
2. System redirect ke Google OAuth
3. User authorize application di Google
4. Google redirect kembali ke `/auth/google/callback`
5. Sistem validasi Google token
6. **Jika user baru**: Sistem create akun baru dengan role `[tourist]`, nama dan email dari Google
7. **Jika user existing**: Sistem update/link `google_id`
8. User diarahkan ke dashboard

**Postconditions**: User berhasil login dengan Google OAuth

---

### UC-1.4: Logout
**Actor**: User yang sudah login  
**Goal**: Keluar dari sistem

**Main Flow**:
1. User klik tombol "Logout"
2. Sistem destroy session/token
3. User diarahkan ke halaman home

**Postconditions**: User berhasil logout, session clear

---

### UC-1.5: Forgot Password / Reset Password
**Actor**: User yang lupa password  
**Goal**: Reset password tanpa verifikasi email

**Main Flow**:
1. User klik "Forgot Password"
2. User input email
3. Sistem validasi email terdaftar
4. Sistem generate temporary password / reset token
5. User diarahkan ke form reset
6. User input password baru
7. Sistem hash dan update password
8. User dapat login dengan password baru

**Postconditions**: Password berhasil di-reset, user dapat login

---

## 2. Admin Features

### UC-2.1: View Dashboard
**Actor**: Admin  
**Goal**: Melihat overview sistem

**Main Flow**:
1. Admin access `/admin/dashboard`
2. Sistem fetch dan tampilkan:
   - Total destinations
   - Total virtual tours
   - Total educational content
   - Total users dengan breakdown per role
   - Statistik aktivitas (events, activities, reports)

**Postconditions**: Dashboard berhasil ditampilkan dengan data real-time

---

### UC-2.2: Create Destination
**Actor**: Admin  
**Goal**: Menambah destination ecotourism baru

**Main Flow**:
1. Admin access `/admin/destinations/create`
2. Admin isi form:
   - Nama destination
   - Deskripsi singkat
   - Deskripsi lengkap
   - Lokasi (address)
   - Latitude & Longitude
   - Thumbnail image
   - Gallery images (multiple)
3. Admin submit form
4. Sistem validasi required fields
5. Sistem process dan save images ke storage
6. Sistem generate slug otomatis dari nama
7. Sistem save destination dengan status `draft`

**Postconditions**: Destination berhasil dibuat, ready untuk di-publish

---

### UC-2.3: Edit Destination
**Actor**: Admin  
**Goal**: Mengubah informasi destination

**Main Flow**:
1. Admin access `/admin/destinations/{id}/edit`
2. Sistem pre-fill form dengan data existing
3. Admin ubah data yang diperlukan
4. Admin submit form
5. Sistem validasi dan update database
6. Sistem invalidate cache jika ada

**Postconditions**: Destination berhasil diupdate

---

### UC-2.4: Delete Destination
**Actor**: Admin  
**Goal**: Menghapus destination

**Main Flow**:
1. Admin access destination list
2. Admin klik tombol delete pada destination
3. Sistem tampilkan confirmation dialog
4. Admin confirm delete
5. Sistem soft delete destination (jika ada relasi) atau hard delete
6. Sistem clean up associated assets

**Postconditions**: Destination berhasil dihapus

---

### UC-2.5: Manage Virtual Tours
**Actor**: Admin  
**Goal**: CRUD virtual tour 3D

**Main Flow** (Create):
1. Admin access `/admin/virtual-tours/create`
2. Admin isi form:
   - Nama tour
   - Destination (select)
   - Deskripsi
   - 3D model file (upload)
   - Thumbnail
3. Admin submit
4. Sistem save dan create related tour spots
5. Virtual tour tersedia untuk tourist

**Related Flows**:
- **Edit**: Admin dapat update tour info
- **Delete**: Admin hapus tour dan asset terkait
- **View**: Admin lihat tour dengan preview 3D

**Postconditions**: Virtual tour berhasil dikelola

---

### UC-2.6: Manage Educational Content
**Actor**: Admin  
**Goal**: Membuat konten edukatif tentang ecotourism

**Main Flow**:
1. Admin access `/admin/educational-contents/create`
2. Admin isi form:
   - Judul
   - Kategori (conservation, sustainability, wildlife, etc)
   - Deskripsi
   - Konten (article/video/interactive content)
   - Thumbnail
   - Related destinations
3. Admin submit
4. Sistem save dan indexing untuk search

**Postconditions**: Educational content berhasil dibuat dan accessible

---

### UC-2.7: Manage Users
**Actor**: Admin  
**Goal**: Mengelola user roles dan permissions

**Main Flow**:
1. Admin access `/admin/users`
2. Admin lihat list semua users dengan role
3. Admin bisa:
   - **View Detail**: Lihat info user lengkap
   - **Edit Role**: Ubah role user (add/remove stakeholder role)
   - **Deactivate**: Non-aktifkan user
   - **View Profile**: Lihat activity history user

**Postconditions**: User roles berhasil dimanage

---

## 3. Tourist Features

### UC-3.1: Browse Destinations
**Actor**: Tourist (Public/Authenticated)  
**Goal**: Melihat list ecotourism destinations

**Main Flow**:
1. User access `/destinations`
2. Sistem fetch dan tampilkan:
   - List destination cards dengan thumbnail
   - Pagination
   - Search/filter option
3. Setiap card menampilkan:
   - Nama destination
   - Deskripsi singkat
   - Thumbnail image
   - View count
   - Location badge
4. User bisa sort by:
   - Nama (A-Z)
   - View count (most viewed)
   - Terbaru
5. User klik destination → detail page

**Postconditions**: User lihat daftar destination, increment view_count

---

### UC-3.2: View Destination Detail
**Actor**: Tourist  
**Goal**: Melihat detail lengkap destination

**Main Flow**:
1. User access `/destinations/{slug}`
2. Sistem fetch destination data:
   - Nama, deskripsi lengkap
   - Lokasi, koordinat (map)
   - Gallery images
   - Virtual tours tersedia
   - Tourism events upcoming
   - Conservation activities
   - Environmental reports
3. Sistem increment view_count
4. Sistem tampilkan related educational content
5. Tourist bisa:
   - Lihat detail tour spots
   - Lihat events yang akan datang
   - Register events/activities
   - Lihat reports

**Postconditions**: Destination detail berhasil ditampilkan, view count updated

---

### UC-3.3: Experience Virtual Tour
**Actor**: Tourist  
**Goal**: Jelajahi destination melalui virtual tour 3D

**Main Flow**:
1. User access `/virtual-tours/{slug}`
2. Sistem load 3D model (A-Frame/Three.js)
3. User bisa:
   - **Rotate/Pan**: Navigasi 360° view
   - **Zoom**: Zoom in/out
   - **Hotspots**: Klik hotspot untuk info tour spot
   - **Audio Guide**: Dengar narasi (jika available)
4. User jelajahi seluruh tour
5. Pada end of tour, sistem prompt untuk mark as complete
6. User klik "Mark as Complete"
7. Sistem save ke `user_virtual_tour` pivot table
8. Sistem track completion progress

**Postconditions**: Tour completion recorded, badge/certificate generated

---

### UC-3.4: View Educational Content
**Actor**: Tourist  
**Goal**: Belajar tentang ecotourism dan conservation

**Main Flow**:
1. User access `/educational`
2. Sistem tampilkan educational content cards dengan filter:
   - Category (conservation, wildlife, sustainability, etc)
   - Difficulty level
3. User klik content
4. User access `/educational/{slug}`
5. Sistem tampilkan:
   - Artikel content
   - Video/interactive elements
   - Related destinations
   - Related conservation activities
6. User bisa:
   - Read/watch content
   - Share content
   - Save untuk bookmark (future)
   - Check learning progress

**Postconditions**: Educational content berhasil diakses

---

### UC-3.5: Register for Tourism Event
**Actor**: Tourist  
**Goal**: Daftar untuk mengikuti tourism event

**Main Flow**:
1. User access `/events` atau dari destination detail
2. Sistem tampilkan list upcoming events dengan info:
   - Nama event
   - Tanggal/waktu
   - Lokasi
   - Expected participants
   - Status (open, almost full, closed)
3. User pilih event
4. User access `/events/{event}`
5. Sistem tampilkan detail:
   - Deskripsi lengkap
   - Jadwal
   - Lokasi + map
   - Stakeholder organizer
   - Participant list (registered count)
6. User logged in → klik "Register"
7. Sistem tampilkan confirmation
8. User confirm
9. Sistem create `EventParticipant` record
10. Sistem increment `actual_participants`
11. Sistem send confirmation email/notification
12. User lihat di dashboard mereka

**Alternative Flow**:
- **A1**: Event sudah penuh
  - Sistem tampilkan "Kapasitas penuh, silakan daftar event lain"
- **A2**: User sudah terdaftar
  - Sistem tampilkan "Anda sudah terdaftar untuk event ini"

**Postconditions**: Tourist berhasil register event, dapat notifikasi

---

### UC-3.6: Volunteer for Conservation Activity
**Actor**: Tourist  
**Goal**: Daftar sebagai volunteer untuk aktivitas konservasi

**Main Flow**:
1. User access `/activities`
2. Sistem tampilkan list conservation activities:
   - Nama activity
   - Kategori (beach cleanup, tree planting, wildlife monitoring, etc)
   - Tanggal
   - Lokasi
   - Volunteer count
3. User klik activity
4. User access `/activities/{conservation_activity}`
5. Sistem tampilkan:
   - Detail activity
   - Deskripsi dan goals
   - Tanggal/waktu
   - Lokasi + map
   - Volunteer list dengan count
   - Results (jika sudah selesai)
6. User klik "Register as Volunteer"
7. Sistem create `Volunteer` record
8. Sistem increment `volunteers_count`
9. Sistem send confirmation
10. Activity organizer (Stakeholder) dapat notifikasi volunteer baru

**Postconditions**: Tourist berhasil register sebagai volunteer, dapat konfirmasi

---

### UC-3.7: View Environmental Reports
**Actor**: Tourist  
**Goal**: Lihat laporan kondisi lingkungan di destinations

**Main Flow**:
1. User access `/reports`
2. Sistem tampilkan list environmental reports:
   - Judul report
   - Destination
   - Tanggal
   - Status (monitoring, concern, resolved)
3. User klik report
4. User access `/reports/{environmental_report}`
5. Sistem tampilkan:
   - Deskripsi kondisi
   - Findings dan observations
   - Photos/evidence
   - Recommendations
   - Timeline/history

**Postconditions**: Report detail berhasil diakses

---

### UC-3.8: View Interactive Map
**Actor**: Tourist  
**Goal**: Melihat semua destinations di interactive map

**Main Flow**:
1. User access `/map`
2. Sistem load leaflet/mapbox dengan markers:
   - Setiap destination = marker dengan icon
   - Marker color = kategori destination
3. User bisa:
   - **Pan/Zoom**: Navigasi map
   - **Click Marker**: Show destination popup
   - **Filter**: Filter by category/status
4. User klik destination marker
5. Sistem tampilkan mini info:
   - Nama
   - Deskripsi singkat
   - Thumbnail
   - Link ke detail page
6. User klik "View Details" → navigate ke destination detail

**Postconditions**: Map berhasil ditampilkan, destination accessible

---

### UC-3.9: Tourist Dashboard
**Actor**: Tourist (Logged In)  
**Goal**: Melihat personal dashboard dan activity history

**Main Flow**:
1. User access `/dashboard`
2. Sistem tampilkan:
   - **Profile Section**: Avatar, name, email, edit profile link
   - **Completed Tours**: List virtual tours completed dengan % progress
   - **Registered Events**: Event yang sudah/akan diikuti
   - **Volunteer Activities**: Activities yang sudah/akan diikuti
   - **Learning Progress**: Educational content completed
   - **Badges/Certificates**: Achievement badges
3. User bisa:
   - **Edit Profile**: Ubah name, email, avatar, phone, address
   - **Continue Tour**: Lanjut virtual tour yang belum selesai
   - **Event Details**: Lihat event detail dari registered list
   - **Activity Updates**: Lihat update dari activity organizer

**Postconditions**: Dashboard berhasil ditampilkan dengan data personal

---

### UC-3.10: Update User Profile
**Actor**: Tourist  
**Goal**: Update informasi profil personal

**Main Flow**:
1. User access `/profile`
2. Sistem pre-fill form dengan data:
   - Nama
   - Email
   - Phone
   - Address
   - Avatar
3. User ubah data
4. User klik "Save"
5. Sistem validasi unique email
6. Sistem update database
7. Sistem send confirmation message

**Postconditions**: Profile berhasil diupdate

---

## 4. Stakeholder Features

### UC-4.1: Stakeholder Dashboard
**Actor**: Stakeholder  
**Goal**: Melihat overview aktivitas mereka

**Main Flow**:
1. Stakeholder access `/stakeholder/dashboard`
2. Sistem tampilkan:
   - **Summary Statistics**:
     - Total events created
     - Total activities created
     - Total reports submitted
     - Total participants/volunteers
   - **Recent Activities**: List recent events/activities
   - **Pending Validations**: Content awaiting approval
   - **Export Options**: Quick access to export data
3. Stakeholder bisa click untuk navigate ke management pages

**Postconditions**: Dashboard berhasil ditampilkan

---

### UC-4.2: Create Tourism Event
**Actor**: Stakeholder  
**Goal**: Membuat event tourism untuk attract tourists

**Main Flow**:
1. Stakeholder access `/stakeholder/events/create`
2. Stakeholder isi form:
   - Judul event
   - Destination (select)
   - Deskripsi detail
   - Start date & time
   - End date & time
   - Lokasi (address)
   - Expected participants count
3. Stakeholder submit
4. Sistem validasi:
   - Required fields
   - Date validation (end > start)
   - Destination exists
5. Sistem save event dengan status `draft`
6. **Content Validation Flow**: Event submit untuk approval oleh admin/validator
7. Admin review dan approve/reject
8. Jika approve: event status = `published`, visible untuk tourists
9. Jika reject: Stakeholder dapat feedback

**Postconditions**: Event berhasil dibuat, pending approval

---

### UC-4.3: Edit Tourism Event
**Actor**: Stakeholder  
**Goal**: Mengubah event yang sudah dibuat

**Main Flow**:
1. Stakeholder access `/stakeholder/events`
2. Stakeholder lihat list events yang mereka buat
3. Stakeholder klik event untuk edit
4. Stakeholder access `/stakeholder/events/{event}/edit`
5. Sistem pre-fill form dengan data existing
6. Stakeholder ubah data
7. Stakeholder submit
8. Sistem update event
9. **Jika event sudah published**: 
   - Perubahan perlu re-validation
   - Status menjadi `pending_validation`
   - Tourists notifikasi update

**Postconditions**: Event berhasil diupdate

---

### UC-4.4: Delete Tourism Event
**Actor**: Stakeholder  
**Goal**: Menghapus event

**Main Flow**:
1. Stakeholder access event list
2. Stakeholder klik delete
3. Sistem confirm dialog
4. Stakeholder confirm
5. Sistem soft delete event
6. **Jika event sudah ada participants**: Participants diberitahu cancellation

**Postconditions**: Event berhasil dihapus

---

### UC-4.5: Create Conservation Activity
**Actor**: Stakeholder  
**Goal**: Membuat aktivitas konservasi untuk volunteer program

**Main Flow**:
1. Stakeholder access `/stakeholder/conservation/create`
2. Stakeholder isi form:
   - Judul activity
   - Destination (select)
   - Kategori (beach cleanup, tree planting, wildlife monitoring, habitat restoration, etc)
   - Deskripsi detail
   - Goals & expected outcomes
   - Start date & time
   - End date & time
   - Expected volunteers count
   - Image/photo
3. Stakeholder submit
4. Sistem validasi dan save dengan status `draft`
5. Content validation flow (same as event)
6. Admin approve → status `published`

**Postconditions**: Conservation activity berhasil dibuat

---

### UC-4.6: Update Conservation Activity Progress
**Actor**: Stakeholder  
**Goal**: Update progress dan hasil aktivitas konservasi

**Main Flow**:
1. Stakeholder access activity detail
2. Setelah activity selesai, Stakeholder update:
   - Hasil/outcomes
   - Photo evidence
   - Volunteer actual count
   - Impact metrics
3. Stakeholder submit
4. Sistem update activity dengan status `completed`
5. Volunteers dan related tourists diberitahu
6. Report/results visible untuk community

**Postconditions**: Activity progress berhasil updated

---

### UC-4.7: Create Environmental Report
**Actor**: Stakeholder  
**Goal**: Melaporkan kondisi lingkungan di destination

**Main Flow**:
1. Stakeholder access `/stakeholder/environmental/create`
2. Stakeholder isi form:
   - Destination (select)
   - Judul report
   - Deskripsi kondisi
   - Observations & findings
   - Status (monitoring, concern, critical, resolved)
   - Photos/evidence (multiple)
   - Recommendations
3. Stakeholder submit
4. Sistem save dengan timestamp
5. Report available untuk tourists
6. Admin dapat notifikasi untuk critical reports

**Postconditions**: Environmental report berhasil dibuat dan published

---

### UC-4.8: Manage Stakeholder Destinations
**Actor**: Stakeholder  
**Goal**: Mengelola destinations yang mereka manage

**Main Flow**:
1. Stakeholder access `/stakeholder/destinations`
2. Stakeholder lihat destinations yang terkait dengan events/activities mereka
3. Stakeholder bisa:
   - **View**: Lihat full destination detail
   - **Request Updates**: Request admin untuk update destination info
   - **Suggest Features**: Suggest features/improvements untuk destination
4. Stakeholder bisa add/link destination untuk events mereka

**Postconditions**: Stakeholder dapat manage destination relationships

---

### UC-4.9: Content Validation Interface
**Actor**: Stakeholder (dengan role validator/approver)  
**Goal**: Approve atau reject user-submitted content

**Main Flow**:
1. Stakeholder access `/stakeholder/validation`
2. Sistem tampilkan list pending content:
   - Events pending approval
   - Activities pending approval
   - Reports pending review
3. Stakeholder klik content untuk review
4. Stakeholder access `/stakeholder/validation/{content}`
5. Sistem tampilkan:
   - Content detail
   - Submission info (who, when)
   - Validation history
6. Stakeholder bisa:
   - **Approve**: Content siap publish
     - Sistem update status → published
     - Submitter dapat notifikasi
   - **Reject**: Reject dengan feedback
     - Sistem send rejection reason
     - Submitter dapat revise dan resubmit
   - **Request Changes**: Conditional approval dengan specific changes needed

**Postconditions**: Content berhasil di-validate/diapprove

---

### UC-4.10: Validation History
**Actor**: Stakeholder  
**Goal**: Melihat history validation mereka

**Main Flow**:
1. Stakeholder access `/stakeholder/validation/history`
2. Sistem tampilkan list:
   - Content yang pernah di-approve/reject
   - Tanggal validation
   - Alasan (untuk rejected)
   - Status current
3. Stakeholder bisa filter by:
   - Date range
   - Content type
   - Status

**Postconditions**: Validation history berhasil ditampilkan

---

### UC-4.11: Export Reports
**Actor**: Stakeholder  
**Goal**: Export aktivitas data untuk reporting/analysis

**Main Flow**:
1. Stakeholder access `/stakeholder/export`
2. Sistem tampilkan 3 opsi export:
   - **Export Events**
   - **Export Activities**
   - **Export Reports**
3. Stakeholder select option
4. Sistem tampilkan filter options:
   - Date range
   - Destination filter
   - Status filter
5. Stakeholder select filter
6. Sistem generate PDF/Excel file dengan:
   - Filtered data dalam formatted table
   - Summary statistics
   - Charts/graphs (untuk activities: volunteer count over time)
7. File download ke user device

**Postconditions**: File berhasil di-export

---

## 5. Shared Features

### UC-5.1: Search Functionality
**Actor**: Any User  
**Goal**: Mencari destinations, events, activities, atau educational content

**Main Flow**:
1. User akses search feature (global search atau page-specific search)
2. User input search query
3. Sistem search across:
   - Destination names & descriptions
   - Event titles
   - Activity titles
   - Educational content
4. Sistem return hasil dengan relevance scoring
5. Sistem tampilkan:
   - Result count
   - Categorized results (destinations, events, etc)
   - Snippet preview
   - Thumbnail/image
6. User klik result → navigate ke detail page

**Postconditions**: Search results berhasil ditampilkan

---

### UC-5.2: Filter & Sort
**Actor**: Any User  
**Goal**: Filter dan sort content sesuai preferensi

**Main Flow** (Destinations):
1. User on destinations page
2. User dapat filter by:
   - **Location/Province**: Select dari dropdown
   - **Category**: Conservation area, National park, Beach, etc
   - **Status**: Featured, New, Popular
   - **View Count**: Most viewed
3. User dapat sort by:
   - Nama (A-Z)
   - View count (ascending/descending)
   - Newest/Oldest
4. Sistem update list dengan applied filters/sort
5. Pagination untuk handle large result set

**Postconditions**: Content berhasil di-filter dan di-sort

---

### UC-5.3: Notification System
**Actor**: Authenticated User  
**Goal**: Menerima notifikasi tentang aktivitas yang relevan

**Main Flow**:
1. Sistem generate notifikasi untuk:
   - **Tourist**: 
     - Event registration confirmation
     - Volunteer activity confirmation
     - Event/activity date reminders
     - New content related to interests
   - **Stakeholder**:
     - Event/activity registration
     - Volunteer joined
     - Content approval status
     - New environmental concerns
     - Pending validations

2. Notifikasi dapat dikirim via:
   - In-app notification (dalam dashboard)
   - Email notification
   - (Future) Push notification

3. User dapat manage notification preferences

**Postconditions**: Notifikasi berhasil dikirim & terepresentasi

---

### UC-5.4: Responsive Design
**Actor**: Any User  
**Goal**: Akses aplikasi dari berbagai devices dengan optimal UX

**Main Flow**:
1. User akses dari:
   - **Desktop**: Full layout dengan sidebar navigation
   - **Tablet**: Responsive layout dengan collapsible menu
   - **Mobile**: Mobile-first layout dengan hamburger menu
2. Sistem adjust:
   - Navigation layout
   - Grid/card layout
   - Form inputs (larger touch targets)
   - Image optimization
3. Semua fitur accessible di semua devices

**Postconditions**: Application fully responsive di semua screen sizes

---

### UC-5.5: Error Handling & Validation
**Actor**: Any User  
**Goal**: Mendapat feedback jelas untuk invalid actions

**Main Flow**:
1. User submit form dengan error:
   - Missing required fields
   - Invalid data format
   - Duplicate entries
2. Sistem provide feedback:
   - Highlight invalid fields dengan error messages
   - Contextual hints untuk fix
3. Form tidak di-submit sampai valid
4. Untuk server errors:
   - Sistem show user-friendly error message
   - Technical details logged untuk debugging
   - User dapat report issue

**Postconditions**: User paham error dan dapat correct

---

## Data Relationships Summary

```
User
├── roles: [tourist, admin, stakeholder]
├── completedTours: VirtualTour[]
└── (relationships through junction tables)

Destination
├── assets: Asset[]
├── virtualTours: VirtualTour[]
├── tourismEvents: TourismEvent[]
├── conservationActivities: ConservationActivity[]
└── environmentalReports: EnvironmentalReport[]

VirtualTour
├── destination: Destination
├── tourSpots: TourSpot[]
└── completedBy: User[] (via user_virtual_tour pivot)

TourismEvent
├── destination: Destination
├── stakeholder: User
└── participants: EventParticipant[]

ConservationActivity
├── destination: Destination
├── stakeholder: User
└── volunteers: Volunteer[]

EnvironmentalReport
├── destination: Destination
└── stakeholder: User

EventParticipant
└── tourismEvent: TourismEvent

Volunteer
└── conservationActivity: ConservationActivity
```

---

## Status Flow Summary

### Destination Status
- `draft` → `published` → `archived`

### Virtual Tour Status
- `draft` → `published` → `archived`

### Tourism Event Status
- `draft` → `pending_validation` → `published` → `completed`/`cancelled`

### Conservation Activity Status
- `draft` → `pending_validation` → `published` → `completed`

### Environmental Report Status
- `submitted` → `under_review` → `monitoring`/`concern`/`critical`/`resolved`

### Educational Content Status
- `draft` → `pending_validation` → `published` → `archived`

---

## Security Considerations

1. **Authentication**: Session-based + optional API token for mobile apps
2. **Authorization**: Role-based access control (RBAC)
3. **Validation**: Input validation & sanitization on both client & server
4. **Data Protection**: Sensitive data encrypted, password hashed with bcrypt
5. **File Upload**: Whitelist file types, scan for malware
6. **CSRF**: CSRF token protection for state-changing operations
7. **Rate Limiting**: Prevent spam/brute force attacks
8. **Audit Logging**: Track admin actions & sensitive operations

---

## Performance Considerations

1. **Caching**: Cache popular destinations, educational content
2. **Pagination**: Implement for large lists
3. **Image Optimization**: Lazy loading, responsive images
4. **Database Indexing**: Index frequently searched fields
5. **API Optimization**: Minimize payload, efficient queries
6. **CDN**: Serve static assets & images from CDN
7. **Compression**: GZIP compression untuk HTTP responses
