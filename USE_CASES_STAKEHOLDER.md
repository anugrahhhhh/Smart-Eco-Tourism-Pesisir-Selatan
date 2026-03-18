# Smart Ecotourism - Fitur Pemangku Kepentingan (Stakeholder)

**Versi**: 1.0.0  
**Status**: Lengkap  
**Target User**: NGO, Operator Wisata, Organisasi Konservasi  
**Tanggal**: Desember 10, 2025

---

## Daftar Isi

1. [Autentikasi & Akses Stakeholder](#1-autentikasi--akses-stakeholder)
2. [Dasbor Pemangku Kepentingan](#2-dasbor-pemangku-kepentingan)
3. [Manajemen Acara Wisata](#3-manajemen-acara-wisata)
4. [Manajemen Aktivitas Konservasi](#4-manajemen-aktivitas-konservasi)
5. [Laporan Lingkungan](#5-laporan-lingkungan)
6. [Manajemen Destinasi](#6-manajemen-destinasi)
7. [Validasi Konten](#7-validasi-konten-dari-stakeholders)
8. [Export & Reporting](#8-export--reporting)

---

## 1. Autentikasi & Akses Stakeholder

### UC-1.1: Pendaftaran Stakeholder
**Actor**: Calon Pemangku Kepentingan (NGO, Operator Wisata)  
**Goal**: Mendaftar sebagai stakeholder baru

**Main Flow**:
1. Calon stakeholder access `/stakeholder/register` atau `/register?type=stakeholder`
2. Calon stakeholder isi form dengan:
   - Nama lengkap (personal)
   - Email
   - Password
   - Konfirmasi password
   - Nama organisasi
   - Jenis organisasi (NGO, Tour Operator, Conservation Organization, etc)
   - Lokasi organisasi
   - Website/Social media (optional)
   - Logo/Gambar organisasi
3. Calon stakeholder submit form
4. Sistem validasi email unique dan data organisasi
5. Sistem hash password
6. Sistem create user account dengan role `[stakeholder]`
7. Sistem create stakeholder profile dengan status `pending_verification`
8. Admin menerima notifikasi untuk verification
9. Admin verify stakeholder (check organization legitimacy)
10. Stakeholder dapat login setelah di-verify

**Postconditions**: Stakeholder account created, pending admin verification

---

### UC-1.2: Login Stakeholder
**Actor**: Stakeholder Terdaftar  
**Goal**: Masuk ke portal stakeholder

**Main Flow**:
1. Stakeholder mengakses halaman `/stakeholder/login`
2. Stakeholder input email dan password
3. Sistem validasi kredensial dengan role `stakeholder`
4. Sistem cek verification status
5. Jika verified: set session/token stakeholder
6. Sistem audit log login
7. Stakeholder diarahkan ke `/stakeholder/dashboard`

**Alternative Flow**:
- **A1**: Kredensial tidak valid → error message
- **A2**: Akun belum di-verify → message: "Akun menunggu verifikasi admin"
- **A3**: Akun di-suspend → error dan contact support

**Postconditions**: Stakeholder berhasil login ke portal

---

### UC-1.3: Google OAuth Stakeholder
**Actor**: Stakeholder  
**Goal**: Login dengan Google Account

**Main Flow**:
1. Stakeholder klik "Login with Google"
2. System redirect ke Google OAuth
3. Stakeholder authorize aplikasi
4. Google redirect ke `/stakeholder/auth/google/callback`
5. Sistem validasi Google token
6. Sistem cek apakah email associated dengan stakeholder account
7. Jika existing: update/link google_id
8. Jika new: cek apakah email bisa auto-register sebagai stakeholder
9. Stakeholder diarahkan ke `/stakeholder/dashboard` atau `/stakeholder/setup` (jika first login)

**Postconditions**: Stakeholder berhasil login dengan Google OAuth

---

### UC-1.4: Logout Stakeholder
**Actor**: Stakeholder yang sudah login  
**Goal**: Keluar dari portal

**Main Flow**:
1. Stakeholder klik tombol "Logout"
2. Sistem destroy session/token
3. Sistem audit log logout
4. Stakeholder diarahkan ke halaman home atau login

**Postconditions**: Stakeholder berhasil logout

---

### UC-1.5: Reset Password Stakeholder
**Actor**: Stakeholder yang lupa password  
**Goal**: Reset password

**Main Flow**:
1. Stakeholder klik "Forgot Password"
2. Stakeholder input email
3. Sistem validasi email terdaftar sebagai stakeholder
4. Sistem generate reset token dengan expiration (24 jam)
5. Sistem send reset link ke email
6. Stakeholder klik link
7. Stakeholder input password baru
8. Sistem validasi password strength
9. Sistem hash dan update password
10. Sistem send confirmation email
11. Stakeholder dapat login dengan password baru

**Postconditions**: Password berhasil di-reset

---

## 2. Dasbor Pemangku Kepentingan

### UC-4.1: Dasbor Stakeholder
**Actor**: Stakeholder (Logged In)  
**Goal**: Melihat overview aktivitas mereka

**Main Flow**:
1. Stakeholder access `/stakeholder/dashboard`
2. Sistem tampilkan:
   - **Organization Info**: Logo, nama, verifikasi status
   - **Summary Statistics**:
     - Total events created
     - Total participants in events
     - Total activities created
     - Total volunteers
     - Total reports submitted
     - Status recent items (pending, approved, published)
   - **Recent Activities**: 
     - List 5 recent events/activities
     - Quick stats (registrations, volunteers)
   - **Pending Validations**: 
     - Content awaiting admin approval (count & link)
     - Submissions awaiting changes (count & link)
   - **Upcoming Events/Activities**: 
     - List events/activities happening next 30 days
     - Reminder untuk prepare
   - **Quick Actions**:
     - Create Event button
     - Create Activity button
     - Submit Report button
     - View Analytics link
     - Export Data link

3. Stakeholder dapat click untuk navigate ke management pages

**Postconditions**: Dashboard berhasil ditampilkan dengan data real-time

---

## 3. Manajemen Acara Wisata

### UC-4.2: Buat Acara Wisata Baru
**Actor**: Stakeholder  
**Goal**: Membuat event tourism untuk attract tourists

**Main Flow**:
1. Stakeholder access `/stakeholder/events/create`
2. Stakeholder isi form:
   - **Event Info**:
     - Judul event (required)
     - Deskripsi detail (required)
     - Kategori event (nature walk, bird watching, cultural tour, etc)
   - **Location & Date**:
     - Destination (select dari list)
     - Lokasi detail/address
     - Start date & time (required)
     - End date & time (required)
     - Expected participants count (required)
   - **Media**:
     - Thumbnail image
     - Gallery images (multiple)
   - **Additional**:
     - Difficulty level
     - Age requirement
     - Special notes/requirements
3. Stakeholder submit
4. Sistem validasi:
   - Required fields
   - Date validation (end > start)
   - Destination exists
   - Image file types
5. Sistem save event dengan status `draft`
6. Sistem create audit log
7. Stakeholder dapat:
   - **Save Draft**: Kembali nanti untuk complete
   - **Submit for Validation**: Event siap untuk admin review

**Alternative Flow**:
- **A1**: Data tidak valid → tampilkan validation errors
- **A2**: Stakeholder choose "Save Draft" → bisa edit nanti

**Postconditions**: Event berhasil dibuat dalam status draft/pending validation

---

### UC-4.3: Edit Acara Wisata
**Actor**: Stakeholder  
**Goal**: Mengubah event yang sudah dibuat

**Main Flow**:
1. Stakeholder access `/stakeholder/events`
2. Stakeholder lihat list events yang mereka buat dengan status:
   - Draft (tidak published)
   - Pending Validation (waiting admin)
   - Published (visible untuk tourists)
   - Completed (sudah berlangsung)
   - Cancelled (cancelled event)
3. Stakeholder klik event untuk edit
4. Stakeholder access `/stakeholder/events/{event}/edit`
5. Sistem pre-fill form dengan data existing
6. Stakeholder ubah data:
   - Title, description, location, dates, images, etc
7. Stakeholder submit
8. Sistem update event
9. **Workflow berdasarkan status**:
   - **Jika draft**: Changes langsung saved
   - **Jika pending_validation**: Changes saved, perlu resubmit untuk approval
   - **Jika published**: 
     - Changes perlu admin re-validation
     - Status menjadi `pending_validation`
     - Tourists notifikasi ada update event

10. Sistem audit log perubahan

**Postconditions**: Event berhasil diupdate

---

### UC-4.4: Hapus Acara Wisata
**Actor**: Stakeholder  
**Goal**: Menghapus event

**Main Flow**:
1. Stakeholder access event list
2. Stakeholder klik delete pada event
3. Sistem check event status:
   - **Jika draft**: Soft delete direct
   - **Jika published & sudah punya participants**: 
     - Sistem tampilkan confirmation dengan X participants terdaftar
     - Confirmation message: "This will notify all participants about cancellation"
4. Stakeholder confirm deletion
5. Sistem soft delete event (set deleted_at)
6. **Jika event sudah published dengan participants**:
   - Sistem send cancellation email ke semua participants
   - Participants dapat notification di dashboard
7. Sistem audit log deletion

**Postconditions**: Event berhasil dihapus

---

### UC-4.5: View Event Registration & Participants
**Actor**: Stakeholder  
**Goal**: Lihat siapa yang register untuk event mereka

**Main Flow**:
1. Stakeholder access `/stakeholder/events/{event}`
2. Sistem tampilkan event detail + participant list
3. Participant list menampilkan:
   - Name, email, registration date
   - Contact info (phone, address)
   - Status (registered, attended, cancelled)
4. Stakeholder dapat:
   - **Export Participants**: Download CSV dengan participant list
   - **Send Message**: Send message/reminder ke participants
   - **Mark Attended**: Mark participants yang actually attend
   - **View Contact**: Lihat contact info untuk direct communication
5. Sistem tampilkan summary:
   - Total registered
   - Attended count
   - No-show count

**Postconditions**: Stakeholder dapat track participant engagement

---

## 4. Manajemen Aktivitas Konservasi

### UC-4.6: Buat Aktivitas Konservasi
**Actor**: Stakeholder  
**Goal**: Membuat aktivitas konservasi untuk volunteer program

**Main Flow**:
1. Stakeholder access `/stakeholder/conservation/create` atau `/stakeholder/activities/create`
2. Stakeholder isi form:
   - **Activity Info**:
     - Judul activity (required)
     - Deskripsi detail (required)
     - Kategori (beach cleanup, tree planting, wildlife monitoring, habitat restoration, water conservation, etc)
   - **Goals & Impact**:
     - Goals & expected outcomes (required)
     - Expected volunteer count (required)
     - Impact metrics (how success measured)
   - **Location & Date**:
     - Destination (select dari list)
     - Lokasi detail
     - Start date & time
     - End date & time
     - Duration estimate
   - **Media**:
     - Thumbnail image
     - Gallery images (multiple)
   - **Additional**:
     - Difficulty level
     - Age requirement
     - Equipment needed
     - Safety notes
3. Stakeholder submit
4. Sistem validasi data
5. Sistem save activity dengan status `draft`
6. Stakeholder dapat save draft atau submit for validation
7. Sistem create audit log

**Postconditions**: Conservation activity berhasil dibuat

---

### UC-4.7: Update Progress Aktivitas Konservasi
**Actor**: Stakeholder  
**Goal**: Update progress dan hasil aktivitas konservasi

**Main Flow**:
1. Stakeholder access activity yang sedang berlangsung atau sudah completed
2. Stakeholder klik "Update Progress" atau "Complete Activity"
3. Stakeholder isi form:
   - **Results & Outcomes**:
     - Deskripsi hasil activity
     - Outcome vs expected goals
   - **Volunteer Attendance**:
     - Actual volunteer count yang hadir
     - List who attended
   - **Impact Metrics**:
     - Specific numbers (e.g., 500 trees planted, 10km beach cleaned)
     - Before/after photos
     - Environmental impact measurement
   - **Evidence**:
     - Photo evidence (upload multiple)
     - Video clip (optional)
   - **Next Steps** (optional):
     - Follow-up actions
     - Future activities
4. Stakeholder submit
5. Sistem save dengan timestamp
6. Sistem update activity status:
   - Jika ada completion date: status → `completed`
7. **Notifications**:
   - Volunteers dapat notifikasi activity completion & results
   - Related tourists dapat notifikasi di dashboard
   - Admin dapat notifikasi untuk community announcements
8. **Results visible** untuk community (tourists, public)

**Postconditions**: Activity progress berhasil updated, results publicly visible

---

### UC-4.8: View Volunteer Registrations
**Actor**: Stakeholder  
**Goal**: Lihat volunteer registrations untuk activities mereka

**Main Flow**:
1. Stakeholder access `/stakeholder/activities/{activity}`
2. Sistem tampilkan activity detail + volunteer list
3. Volunteer list menampilkan:
   - Name, email, registration date
   - Contact info
   - Status (registered, attended, completed, no-show)
4. Stakeholder dapat:
   - **Export Volunteers**: Download CSV dengan volunteer list
   - **Mark Attended**: Check off volunteers yang attended
   - **Send Reminder**: Send pre-event reminder
   - **Send Feedback**: Send post-event feedback/thanks
   - **View Profile**: Lihat volunteer profile & history
5. Sistem summary:
   - Total registered volunteers
   - Actual attendees
   - No-show count
   - Volunteer satisfaction (if survey done)

**Postconditions**: Stakeholder dapat track volunteer engagement

---

## 5. Laporan Lingkungan

### UC-4.9: Buat Laporan Lingkungan
**Actor**: Stakeholder  
**Goal**: Melaporkan kondisi lingkungan di destination

**Main Flow**:
1. Stakeholder access `/stakeholder/environmental/create` atau `/stakeholder/reports/create`
2. Stakeholder isi form:
   - **Report Info**:
     - Destination (select)
     - Judul report (required)
     - Kategori (water quality, wildlife, vegetation, pollution, weather, etc)
   - **Assessment**:
     - Deskripsi kondisi (required)
     - Observations & findings (detailed)
     - Status assessment (monitoring, concern, critical, resolved)
   - **Evidence**:
     - Photos/evidence (multiple, required)
     - Video (optional)
     - Readings/measurements (jika ada equipment)
   - **Recommendations**:
     - Recommendations untuk improvement
     - Action items
   - **Follow-up**:
     - Frequency (one-time, weekly, monthly)
     - Next review date (jika ongoing monitoring)
3. Stakeholder submit
4. Sistem validasi data dan images
5. Sistem save report dengan timestamp
6. **Report Status**:
   - Jika status "critical": Direct publish & admin notifikasi urgent
   - Jika status "concern" atau "monitoring": Save sebagai draft, dapat edit/submit
7. Report visible untuk tourists immediately (after publish)
8. Sistem create audit log

**Alternative Flow**:
- **A1**: Jika critical status → direct publish, admin notifikasi
- **A2**: Status less urgent → draft, stakeholder can finalize

**Postconditions**: Environmental report berhasil dibuat dan published

---

### UC-4.10: Update Laporan Lingkungan
**Actor**: Stakeholder  
**Goal**: Update existing environmental report dengan findings terbaru

**Main Flow**:
1. Stakeholder access `/stakeholder/environmental/{report}`
2. Stakeholder dapat add update/follow-up ke report:
   - New observations
   - New evidence (photos)
   - Status change (if resolved)
   - Progress update
3. Sistem append update ke report dengan timestamp
4. Report history visible untuk track progress
5. Jika status change dari concern → resolved:
   - Tourists dapat notifikasi positive update
   - System generate summary report

**Postconditions**: Report updated dengan follow-up information

---

## 6. Manajemen Destinasi

### UC-4.11: Manajemen Stakeholder Destinations
**Actor**: Stakeholder  
**Goal**: Mengelola destinations yang mereka manage/organize

**Main Flow**:
1. Stakeholder access `/stakeholder/destinations`
2. Sistem tampilkan destinations yang terkait dengan events/activities mereka
3. Untuk setiap destination, stakeholder dapat:
   - **View Full Details**: Lihat lengkap destination info
   - **Request Updates**: Request admin untuk update destination info
     - Form: What needs to be updated, why, reference
     - Admin dapat approve/reject dengan feedback
   - **Suggest Features**: Suggest improvements untuk destination
     - Form: Suggestion, category (content, features, facilities)
     - Admin dapat review & consider
   - **View Events/Activities**: List own events/activities linked to destination
   - **Link New Event/Activity**: Select destination ketika create event/activity
4. Stakeholder dapat filter/search:
   - By name
   - By location
   - By category

**Postconditions**: Stakeholder dapat manage destination relationships

---

## 7. Validasi Konten dari Stakeholders

### UC-4.12: Validasi Konten Interface (Validator Stakeholder)
**Actor**: Stakeholder (dengan role validator/approver)  
**Goal**: Approve atau reject user-submitted content

**Note**: Beberapa stakeholders dapat diberi role "validator" untuk membantu approve konten

**Main Flow**:
1. Validator Stakeholder access `/stakeholder/validation`
2. Sistem tampilkan list pending content:
   - Events pending approval (dari stakeholders lain)
   - Activities pending approval
   - Reports pending review
3. Validator klik content untuk review
4. Validator access `/stakeholder/validation/{content}`
5. Sistem tampilkan:
   - Content detail lengkap
   - Submission info (who, when, category)
   - Validation history (jika ada)
   - Related destination context
6. Validator dapat:
   - **Approve**: Content siap publish
     - Sistem update status → published
     - Submitter dapat notifikasi approval
     - Content visible untuk tourists
   - **Reject**: Reject dengan feedback
     - Validator isi rejection reason (required)
     - Sistem send rejection ke submitter dengan feedback
     - Content status → draft
     - Submitter dapat revise & resubmit
   - **Request Changes**: Conditional approval
     - Validator specify changes needed (detailed)
     - Content status → pending changes
     - Submitter receive notification
     - Submitter dapat revise & resubmit
7. Validator dapat filter/search:
   - By status (pending, approved, rejected)
   - By content type (event, activity, report)
   - By submission date
   - By submitter stakeholder

**Postconditions**: Content berhasil di-validate

---

### UC-4.13: View Validation History
**Actor**: Stakeholder  
**Goal**: Melihat history validation content mereka

**Main Flow**:
1. Stakeholder access `/stakeholder/validation/history` atau `/stakeholder/submissions`
2. Sistem tampilkan list submissions dengan timeline:
   - Content yang sudah di-approve (dengan approval date)
   - Content yang di-reject (dengan rejection reason)
   - Content pending changes (dengan change requests)
   - Content yang re-submitted
3. Stakeholder dapat:
   - **View Details**: Lihat feedback dari validator
   - **View History**: Lihat approval chain (who approved, when)
   - **Filter by**:
     - Date range
     - Content type (event, activity, report)
     - Status (approved, rejected, pending)
4. Sistem tampilkan approval rate stats

**Postconditions**: Stakeholder dapat track content approval history

---

## 8. Export & Reporting

### UC-4.14: Export Reports & Data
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
   - Date range (start date - end date)
   - Destination filter (select destinations)
   - Status filter (all, draft, published, completed, cancelled)
5. Stakeholder configure export:
   - Select format: PDF atau Excel (CSV)
   - Include analytics: Yes/No
6. Sistem generate file dengan:
   - Filtered data dalam formatted table
   - Summary statistics (total count, participation stats)
   - Charts/graphs:
     - Events: Participant trend over time
     - Activities: Volunteer count over time
     - Reports: Status distribution
   - Organization info header
7. File download ke user device

**Postconditions**: File export berhasil di-download

---

### UC-4.15: Analytics Dashboard
**Actor**: Stakeholder  
**Goal**: View analytics dan performance metrics

**Main Flow**:
1. Stakeholder access `/stakeholder/analytics`
2. Sistem tampilkan:
   - **Events Analytics**:
     - Total events created
     - Average participants per event
     - Total participants across all events
     - Event completion rate
     - Trending events (most registrations)
   - **Activity Analytics**:
     - Total activities created
     - Total volunteers
     - Average volunteers per activity
     - Completion rate
     - Impact metrics summary
   - **Report Analytics**:
     - Total reports submitted
     - Status distribution (monitoring, concern, resolved)
     - Most reported issues
     - Report trend (monthly)
   - **Community Impact**:
     - Total tourists engaged
     - Total volunteer hours
     - Conservation impact summary
3. All data dapat di-filter by:
   - Date range
   - Destination
   - Category

**Postconditions**: Analytics successfully displayed

---

## Fitur Bersama (Shared)

Stakeholder juga dapat menggunakan fitur bersama berikut:
- **Search** (UC-5.1): Cari konten, users, statistik
- **Filter & Sort** (UC-5.2): Filter dan sort data dalam tables
- **Notification** (UC-5.3): Terima notifikasi event registrations, volunteer signups, etc
- **Responsive Design** (UC-5.4): Akses dari berbagai devices
- **Error Handling** (UC-5.5): Validasi form & error feedback

Lihat **USE_CASES_SHARED.md** untuk detail fitur bersama.

---

## Summary Data Stakeholder

```
User (Role: stakeholder)
├── organization_profile: {name, type, location, website, logo}
├── created_events: TourismEvent[]
├── created_activities: ConservationActivity[]
├── created_reports: EnvironmentalReport[]
├── event_participants: EventParticipant[]
├── activity_volunteers: Volunteer[]
├── validation_permissions: boolean
└── analytics_access: true
```

---

## Status & Workflow Stakeholder

| Objek | Status | Keterangan |
|-------|--------|-----------|
| Event | `draft`, `pending_validation`, `published`, `completed`, `cancelled` | Lifecycle management |
| Activity | `draft`, `pending_validation`, `published`, `completed` | Conservation workflow |
| Report | `draft`, `submitted`, `monitoring`, `concern`, `critical`, `resolved` | Environmental reporting |
| Account | `pending_verification`, `active`, `suspended` | Stakeholder verification |

---

## Security & Compliance untuk Stakeholder

✅ **Verified Account**: Stakeholder harus di-verify sebelum dapat publish konten  
✅ **Content Validation**: Semua content melalui approval sebelum publish  
✅ **Data Privacy**: Participant/volunteer data privat & GDPR compliant  
✅ **Audit Trail**: Semua stakeholder action di-log  
✅ **Rate Limiting**: Prevent abuse (max X events/activities per month)  
✅ **Contact Info Protection**: Contact details tidak visible ke public  
✅ **Report Integrity**: Environmental reports verified sebelum public viewing  

---

## Stakeholder Responsibilities

### Content Management
- Create & manage events, activities, reports
- Respond to validation feedback
- Update content jika diperlukan
- Communicate dengan participants/volunteers

### Community Engagement
- Respond to tourist inquiries
- Update volunteer & event status
- Provide feedback & testimonials
- Track & share impact metrics

### Compliance
- Follow content guidelines
- Ensure accurate information
- Submit reports regularly (if monitoring activities)
- Maintain organization verification

---

## Benefits untuk Stakeholder

🌍 **Wider Reach**: Events & activities visible untuk tourists globally  
📊 **Analytics**: Track engagement & impact metrics  
🤝 **Collaboration**: Work dengan other stakeholders  
✨ **Recognition**: Featured events & top-rated activities  
📱 **Communication**: Direct communication dengan participants  
🏆 **Impact Measurement**: Document & share conservation results  

---

## Kontak & Support

Untuk bantuan stakeholder:
- **Stakeholder Guide**: `/stakeholder/guide`
- **Documentation**: `/stakeholder/docs`
- **Support Email**: stakeholder-support@ecocotourism.local
- **Community Forum**: `/community`

