# Smart Ecotourism - Dokumentasi Lengkap Sistem

**Versi**: 1.0.0  
**Bahasa**: Indonesia  
**Status**: Production Ready  
**Tanggal**: Desember 10, 2025

---

## 📋 Daftar Isi

1. [Pengantar Sistem](#pengantar-sistem)
2. [Arsitektur & Aktor](#arsitektur--aktor)
3. [Fitur Wisatawan](#fitur-wisatawan)
4. [Fitur Administrator](#fitur-administrator)
5. [Fitur Pemangku Kepentingan](#fitur-pemangku-kepentingan)
6. [Fitur Bersama](#fitur-bersama)
7. [Database & API](#database--api)
8. [Keamanan](#keamanan)

---

## Pengantar Sistem

Smart Ecotourism adalah platform digital terintegrasi untuk ekowisata berkelanjutan.

**Tujuan**:
- Mempromosikan pariwisata berkelanjutan
- Meningkatkan kesadaran lingkungan
- Mendukung program konservasi
- Menghubungkan wisatawan dengan peluang relawan
- Memantau & melaporkan kondisi lingkungan

---

## Arsitektur & Aktor

Sistem terdiri dari **3 aktor utama**:

### 1. Wisatawan (Tourist)
- Menjelajahi destinasi ekowisata
- Mengikuti tur virtual 3D
- Mendaftar event wisata & aktivitas relawan
- Belajar melalui konten edukatif

### 2. Administrator (Admin)
- Mengelola destinasi, konten, & tur virtual
- Manajemen user & roles
- Validasi konten dari stakeholder
- Monitoring sistem & statistik

### 3. Pemangku Kepentingan (Stakeholder)
- NGO, Operator Wisata, Organisasi Konservasi
- Membuat event wisata & aktivitas konservasi
- Melaporkan kondisi lingkungan
- Analytics & export data

---

## Fitur Wisatawan

### 1. Registrasi & Login
- **Daftar**: Email, password, nama
- **Login**: Email + password
- **Google OAuth**: Signup/login dengan Google
- **Lupa Password**: Reset password via email

### 2. Jelajahi Destinasi
- **List**: Semua destinasi dengan foto, nama, lokasi
- **Detail**: Info lengkap, galeri, GPS, kategori
- **Search**: Cari by nama
- **Filter**: By kategori, lokasi, status
- **Pagination**: Tampilkan per halaman

### 3. Tur Virtual 3D
- **Load**: Model 3D (.glb/.gltf)
- **Navigasi**: 360° rotate, pan, zoom dengan mouse
- **Hotspot**: Klik untuk info detail lokasi
- **Audio Guide**: Narasi (optional)
- **Mark Complete**: Catat completion & unlock badge

### 4. Konten Edukatif
- **Browse**: Artikel, video, konten interaktif
- **Filter**: By kategori, difficulty level
- **Read/Watch**: Akses konten lengkap
- **Related**: Link ke destinasi terkait

### 5. Event Wisata
- **Browse**: List event dengan tanggal, lokasi, organizer
- **Detail**: Deskripsi, jadwal, peta, participant list
- **Register**: Daftar sebagai peserta (dengan validasi kapasitas)
- **Reminder**: Email/notifikasi sebelum event
- **Attendance**: Track attendance di event

### 6. Aktivitas Relawan
- **Browse**: List aktivitas konservasi
- **Detail**: Goals, volunteer needed, organizer, hasil (jika sudah selesai)
- **Register**: Daftar sebagai volunteer
- **Reminder**: Notifikasi sebelum activity
- **Impact**: Lihat hasil & impact metrics

### 7. Laporan Lingkungan
- **List**: Report per destinasi dengan status
- **Detail**: Deskripsi, foto, rekomendasi, timeline
- **Filter**: By destinasi, kategori, status

### 8. Dashboard Pribadi
- **Profile**: Avatar, nama, email
- **Completed Tours**: Tur yang sudah selesai + progress %
- **Events**: Event yang akan datang & riwayat
- **Volunteer**: Aktivitas relawan yang akan datang & riwayat
- **Badges**: Achievement badges & sertifikat

### 9. Edit Profil
- **Form**: Nama, email, phone, address, avatar
- **Validasi**: Email unique
- **Update**: Save ke database

### 10. Peta Interaktif
- **Leaflet/Mapbox**: Marker setiap destinasi
- **Filter**: By kategori
- **Click**: Popup info mini
- **Detail**: Link ke destination detail page

---

## Fitur Administrator

### 1. Login Admin
- Email + password
- Validasi role = admin
- Session admin

### 2. Dashboard Admin
- **Statistik**: Total destinasi, tur, konten, users, events, activities, reports
- **Pending Validations**: Count pending content
- **Activity Logs**: Recent actions
- **System Health**: Database, storage status

### 3. Manajemen Destinasi
- **Create**: Form with fields (nama, deskripsi, GPS, kategori, gambar)
- **Edit**: Update destinasi
- **Delete**: Soft/hard delete
- **List**: Table with filter, search, pagination
- **Publish**: Draft → Published
- **Archive**: Published → Archived

### 4. Manajemen Tur Virtual 3D
- **Create**: Upload model 3D + info
- **Tour Spots**: Add hotspots (coordinates, title, description, audio)
- **Edit**: Update tour & spots
- **Delete**: Remove tour
- **Preview**: Preview 3D model

### 5. Manajemen Konten Edukatif
- **Create**: Form (judul, kategori, deskripsi, konten, tipe: article/video/interactive)
- **Jika Video**: Embed atau upload
- **Tags**: Assign tags & related destinasi
- **Edit**: Update konten
- **Delete**: Remove konten
- **Publish**: Langsung publish atau draft

### 6. Manajemen User
- **List**: Table semua user (nama, email, roles, status, actions)
- **Filter**: By role, status
- **Search**: By email/nama
- **Edit Role**: Assign/remove roles (tourist, admin, stakeholder)
- **Deactivate**: Disable user akun
- **Reactivate**: Enable inactive user

### 7. Validasi Konten
- **List**: Pending events, activities, reports dari stakeholder
- **Review**: Detail view dengan submission info & history
- **Approve**: Publish konten & notify submitter
- **Reject**: Reject dengan feedback reason
- **History**: Track approval/rejection decisions

---

## Fitur Pemangku Kepentingan

### 1. Registrasi Organisasi
- **Form**: Nama personal, email, password, nama org, jenis org, lokasi, logo
- **Status**: Pending verification
- **Admin Approval**: Admin verify & approve
- **Login**: Setelah approved

### 2. Dashboard Stakeholder
- **Org Info**: Logo, nama, verified badge
- **Stats**: Total events, participants, activities, volunteers, reports
- **Recent Items**: 5 event/activity terbaru
- **Pending Validations**: Count pending content
- **Quick Actions**: Create Event, Create Activity, Submit Report buttons

### 3. Manajemen Event Wisata
- **Create**: Form (judul, deskripsi, kategori, destinasi, tanggal, kapasitas, lokasi, gambar)
- **Save Draft**: Edit nanti
- **Submit for Validation**: Minta approve admin
- **Edit**: Update event (status bergantung: draft auto-save, published → pending validation)
- **Delete**: Soft delete dengan notifikasi ke participants jika ada
- **List**: Table events (status: draft, pending, published, completed, cancelled)
- **Participants**: View list peserta (nama, email, status), mark attended, export CSV
- **Contact**: View contact info peserta

### 4. Manajemen Aktivitas Konservasi
- **Create**: Form (judul, deskripsi, kategori, goals, destinasi, tanggal, expected volunteers, gambar)
- **Submit for Validation**: Minta approve admin
- **Edit**: Update aktivitas
- **Delete**: Soft delete
- **List**: Table activities (status tracking)
- **Volunteers**: View list volunteer (nama, email, status), mark attended, export CSV
- **Update Progress**: Setelah activity selesai
  - Deskripsi hasil
  - Outcome vs goals
  - Actual volunteer count
  - Impact metrics (numbers)
  - Foto evidence
- **Mark Complete**: Status → completed, notify volunteers & related tourists
- **Results**: Publish hasil & impact ke community

### 5. Laporan Lingkungan
- **Create**: Form (destinasi, judul, kategori, deskripsi detail, observations, status assessment, foto bukti, rekomendasi)
- **Status**: monitoring, concern, critical, resolved
- **Publish**: Langsung publish jika critical (notify admin urgent), draft jika concern/monitoring
- **Update**: Add follow-up dengan new observations, photos, status changes
- **List**: Table laporan yang dibuat

### 6. Analytics & Export
- **Analytics Dashboard**: Events stats, activities stats, reports distribution, community impact
- **Charts**: Participant trend, volunteer trend, monthly reports
- **Filter**: By date range, destinasi, kategori
- **Export**: Select type (events/activities/reports), format (CSV/PDF), include analytics
- **Download**: Generate & download file

---

## Fitur Bersama

### 1. Search (Pencarian)
- **Global Search**: Search box di navigation bar
- **Scope**: Destinasi, events, activities, konten edukatif, laporan
- **Hasil**: Relevant ranking, snippet preview, link ke detail
- **Min Character**: 2 karakter untuk trigger search

### 2. Filter & Sort
- **Filter Options**:
  - Destinasi: lokasi, kategori, status
  - Events: destinasi, status, date range
  - Activities: kategori, difficulty, volunteers needed
  - Konten: kategori, difficulty level, tipe

- **Sort Options**:
  - Destinasi: nama (A-Z), view count, terbaru
  - Events: tanggal terdekat, paling populer
  - Konten: relevance, newest, most viewed

### 3. Notifikasi
- **Wisatawan**: Event reminders, volunteer reminders, achievements, critical environmental alerts
- **Admin**: Pending validations, system alerts, critical reports
- **Stakeholder**: Event registrations, volunteer sign-ups, validation status, feedback
- **Channels**: In-app notification, email
- **Preferences**: User dapat manage notification settings

### 4. Responsive Design
- **Desktop**: Sidebar nav, multi-column layout, full features
- **Tablet**: Hamburger menu, 2-column, touch-friendly
- **Mobile**: Mobile-first, single column, bottom navigation, larger buttons

### 5. Error Handling
- **Client-side**: Real-time validation, visual feedback (green/red), inline errors
- **Server-side**: User-friendly messages, specific field errors, recovery options
- **Form Validation**: Email unique, required fields, date validation, file type validation

---

## Database & API

### Entities Utama
```
User (roles: tourist, admin, stakeholder)
├── Destination (kategori, status, view_count)
├── VirtualTour (model 3D, spots)
├── EducationalContent (tipe: article/video/interactive)
├── TourismEvent (organizer: stakeholder, participants)
├── ConservationActivity (organizer: stakeholder, volunteers)
├── EnvironmentalReport (organizer: stakeholder)
├── EventParticipant (status: registered/attended/no-show)
├── Volunteer (status: registered/attended/no-show)
└── StakeholderProfile (organization info, verification)
```

### API Endpoints (Sample)
```
Authentication:
  POST /api/auth/register
  POST /api/auth/login
  POST /api/auth/google-callback
  POST /api/auth/forgot-password

Destinations:
  GET  /api/destinations
  GET  /api/destinations/{id}
  POST /api/destinations (admin)
  PUT  /api/destinations/{id} (admin)
  DELETE /api/destinations/{id} (admin)

Virtual Tours:
  GET  /api/virtual-tours
  GET  /api/virtual-tours/{id}
  POST /api/virtual-tours (admin)
  POST /api/virtual-tours/{id}/mark-complete

Events:
  GET  /api/events
  POST /api/events (stakeholder)
  GET  /api/events/{id}/participants
  POST /api/events/{id}/register (tourist)

Activities:
  GET  /api/activities
  POST /api/activities (stakeholder)
  GET  /api/activities/{id}/volunteers
  POST /api/activities/{id}/volunteer (tourist)
  PUT  /api/activities/{id}/complete (stakeholder)

Reports:
  GET  /api/reports
  POST /api/reports (stakeholder)
  PUT  /api/reports/{id} (stakeholder)

Validations:
  GET  /api/validations (admin)
  POST /api/validations/{id}/approve (admin)
  POST /api/validations/{id}/reject (admin)

Admin:
  GET  /api/admin/dashboard
  GET  /api/admin/users
  PUT  /api/admin/users/{id}/roles

Stakeholder:
  GET  /api/stakeholder/dashboard
  GET  /api/stakeholder/analytics
  POST /api/stakeholder/export
```

---

## Keamanan

### Authentication & Password
- ✅ Password hashing dengan bcrypt
- ✅ Session-based login
- ✅ Google OAuth2
- ✅ Email verification (optional)
- ⚠️ Recommended: 2FA untuk admin

### Authorization (RBAC)
- ✅ Tourist: read destinasi, events, activities, konten; create registrasi
- ✅ Admin: full control semua konten; manage users; validate submissions
- ✅ Stakeholder: create/manage own events, activities, reports

### Data Protection
- ✅ Input validation & sanitization (client + server)
- ✅ CSRF token untuk form submission
- ✅ SQL injection prevention (parameterized queries)
- ✅ XSS prevention (output encoding)
- ✅ Sensitive data: password hash, email private

### Audit & Logging
- ✅ Log admin actions (create, edit, delete)
- ✅ Log login attempts
- ✅ Log validation decisions
- ✅ Track sensitive operations

### File Upload Security
- ✅ Whitelist file types (jpg, png, gif, glb, gltf)
- ✅ Validate file size (max 50MB untuk 3D, 5MB untuk image)
- ✅ Store di private directory atau CDN
- ✅ Scan malware (optional)

### Rate Limiting
- ✅ Login attempts: max 5 per 15 minutes
- ✅ API requests: max 100 per minute
- ✅ Form submissions: max 10 per minute

### Privacy & GDPR
- ✅ Contact info tidak public
- ✅ Participant list hanya untuk organizer
- ✅ User dapat delete akun
- ✅ Data retention: hapus soft-deleted setelah 90 hari

---

## Testing Checklist

### Authentication
- [ ] Register, login, logout
- [ ] Google OAuth
- [ ] Reset password
- [ ] Session timeout
- [ ] Invalid credentials error

### Wisatawan Features
- [ ] Browse destinations (search, filter, pagination)
- [ ] View detail (images, location, related)
- [ ] Virtual tour (navigation, hotspots, audio, mark complete)
- [ ] Educational content (browse, read/watch, filter)
- [ ] Register event (capacity check, duplicate check)
- [ ] Register volunteer
- [ ] View reports
- [ ] Dashboard (completed tours, events, volunteer, badges)
- [ ] Edit profile

### Admin Features
- [ ] Dashboard & statistics
- [ ] Destination CRUD
- [ ] Virtual tour CRUD
- [ ] Content CRUD
- [ ] User management & role editing
- [ ] Deactivate/reactivate user
- [ ] Content validation (approve/reject)

### Stakeholder Features
- [ ] Register & verify organization
- [ ] Dashboard
- [ ] Create/edit/delete event
- [ ] View event participants
- [ ] Create/edit/delete activity
- [ ] Update activity progress
- [ ] Create environmental report
- [ ] Analytics & export data

### Shared Features
- [ ] Search functionality
- [ ] Filter & sort
- [ ] Notifications (in-app & email)
- [ ] Responsive design (desktop, tablet, mobile)
- [ ] Form validation & error messages

### Security
- [ ] SQL injection prevention
- [ ] XSS prevention
- [ ] CSRF token validation
- [ ] Authorization checks
- [ ] Rate limiting
- [ ] File upload security

---

## Deployment Checklist

- [ ] Database setup & migrations
- [ ] Environment variables configured
- [ ] HTTPS enabled
- [ ] CORS configured
- [ ] CDN setup untuk static assets
- [ ] Email service (SMTP)
- [ ] Google OAuth credentials
- [ ] Storage service (S3, GCP, etc)
- [ ] Backup strategy
- [ ] Monitoring & logging
- [ ] Performance optimization
- [ ] Security headers (CSP, X-Frame-Options, etc)

---

## Kesimpulan

Smart Ecotourism adalah platform **lengkap** untuk ekowisata berkelanjutan dengan:

✅ Fitur essential untuk wisatawan (explore, tour, event, volunteer, profile)  
✅ Fitur essential untuk admin (manage content, users, validate)  
✅ Fitur essential untuk stakeholder (create event/activity, report, analytics)  
✅ Fitur shared (search, filter, notifications, responsive)  
✅ Security best practices implemented  
✅ Ready untuk development & deployment  

Platform ini menghubungkan wisatawan, admin, dan stakeholder dalam ekosistem ekowisata yang terintegrasi! 🌍🚀

