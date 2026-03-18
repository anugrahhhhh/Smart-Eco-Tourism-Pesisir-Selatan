# Smart Ecotourism - Fitur Wisatawan (Tourist)

**Versi**: 1.0.0  
**Status**: Lengkap  
**Target User**: Wisatawan & Pengunjung  
**Tanggal**: Desember 10, 2025

---

## Daftar Isi

1. [Autentikasi & Akses](#1-autentikasi--akses)
2. [Penjelajahan & Discovery](#2-penjelajahan--discovery)
3. [Tur Virtual 3D](#3-tur-virtual-3d)
4. [Konten Edukatif](#4-konten-edukatif)
5. [Acara & Aktivitas](#5-acara--aktivitas)
6. [Laporan Lingkungan](#6-laporan-lingkungan)
7. [Dasbor Personal](#7-dasbor-personal)
8. [Peta Interaktif](#8-peta-interaktif)

---

## 1. Autentikasi & Akses

### UC-1.1: Pendaftaran Wisatawan
**Actor**: Calon Pengguna  
**Goal**: Mendaftar sebagai wisatawan baru  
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

### UC-1.2: Masuk ke Sistem
**Actor**: Pengguna Terdaftar  
**Goal**: Masuk ke sistem dengan credentials

**Main Flow**:
1. User mengakses halaman `/login`
2. User input email dan password
3. Sistem validasi kredensial
4. Sistem set session/token autentikasi
5. User diarahkan ke `/dashboard`

**Alternative Flow**:
- **A1**: Kredensial tidak valid
  - Sistem tampilkan error "Email atau password salah"
- **A2**: Akun belum diaktifkan
  - Sistem tampilkan pesan "Akun belum diaktifkan"

**Postconditions**: User berhasil login dan dapat mengakses fitur wisatawan

---

### UC-1.3: Login dengan Google OAuth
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

### UC-1.4: Keluar dari Sistem
**Actor**: User yang sudah login  
**Goal**: Keluar dari sistem

**Main Flow**:
1. User klik tombol "Logout"
2. Sistem destroy session/token
3. User diarahkan ke halaman home

**Postconditions**: User berhasil logout, session clear

---

### UC-1.5: Reset Password
**Actor**: User yang lupa password  
**Goal**: Reset password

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

## 2. Penjelajahan & Discovery

### UC-3.1: Jelajahi Daftar Destinasi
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

### UC-3.2: Lihat Detail Destinasi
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

## 3. Tur Virtual 3D

### UC-3.3: Alami Tur Virtual 3D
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

## 4. Konten Edukatif

### UC-3.4: Lihat Konten Edukatif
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

## 5. Acara & Aktivitas

### UC-3.5: Daftar untuk Acara Wisata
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

### UC-3.6: Menjadi Volunteer Aktivitas Konservasi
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

## 6. Laporan Lingkungan

### UC-3.7: Lihat Laporan Lingkungan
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

## 7. Dasbor Personal

### UC-3.8: Dasbor Wisatawan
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

### UC-3.9: Update Profil Wisatawan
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

### UC-3.10: Ganti Avatar Profil
**Actor**: Tourist  
**Goal**: Upload dan ganti avatar profil

**Main Flow**:
1. User access `/profile`
2. User klik pada avatar section
3. User upload image atau select dari gallery
4. Sistem validasi file type (jpg, png, gif)
5. Sistem crop/optimize image
6. Sistem save ke storage
7. Avatar immediately updated di dashboard

**Postconditions**: Avatar berhasil diganti

---

## 8. Peta Interaktif

### UC-3.8: Peta Interaktif Destinasi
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

## Fitur Bersama (Shared)

Wisatawan juga dapat menggunakan fitur bersama berikut:
- **Search** (UC-5.1): Cari destinasi, events, activities, konten
- **Filter & Sort** (UC-5.2): Filter dan urutkan konten
- **Notification** (UC-5.3): Terima notifikasi aktivitas relevan
- **Responsive Design** (UC-5.4): Akses dari berbagai devices
- **Error Handling** (UC-5.5): Validasi form dan error feedback

Lihat **USE_CASES_SHARED.md** untuk detail fitur bersama.

---

## Summary Data Wisatawan

```
User (Role: tourist)
├── completed_tours: VirtualTour[]
├── event_registrations: EventParticipant[]
├── volunteer_registrations: Volunteer[]
├── profile: {name, email, avatar, phone, address}
└── achievements: Badge[]
```

---

## Status & Workflow Wisatawan

| Aktivitas | Status | Deskripsi |
|-----------|--------|-----------|
| Virtual Tour | `draft`, `published` | Wisatawan bisa akses jika published |
| Event Registration | `registered`, `completed`, `cancelled` | Tracking registrasi & kehadiran |
| Volunteer Activity | `registered`, `completed`, `attended` | Tracking partisipasi relawan |

---

## Security untuk Wisatawan

✅ **Session-based Authentication**: Login aman dengan session token  
✅ **Profile Privacy**: Hanya user sendiri bisa edit profil mereka  
✅ **Data Validation**: Input form divalidasi client & server side  
✅ **Password Protection**: Password di-hash dengan bcrypt  
✅ **CSRF Protection**: CSRF token untuk form submission  

---

## Performance Tips untuk Wisatawan

⚡ **Lazy Loading**: Images load on demand untuk faster page load  
⚡ **Virtual Tour Caching**: Cache 3D models untuk faster loading  
⚡ **Pagination**: Large lists dipaginasi untuk better performance  
⚡ **CDN**: Static assets & images served dari CDN  
⚡ **Progressive Enhancement**: Basic functionality works tanpa JavaScript  

---

## Kontak & Support

Untuk pertanyaan atau bantuan sebagai wisatawan:
- **Email**: support@ecocotourism.local
- **FAQ**: `/help/faq`
- **Contact Form**: `/contact`

