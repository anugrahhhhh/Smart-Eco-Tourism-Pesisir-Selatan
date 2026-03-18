# Smart Ecotourism - Fitur Bersama (Shared Features)

**Versi**: 1.0.0  
**Status**: Lengkap  
**Target User**: Semua Role (Wisatawan, Admin, Stakeholder)  
**Tanggal**: Desember 10, 2025

---

## Daftar Isi

1. [Search Functionality](#1-search-functionality)
2. [Filter & Sort](#2-filter--sort)
3. [Notification System](#3-notification-system)
4. [Responsive Design](#4-responsive-design)
5. [Error Handling & Validation](#5-error-handling--validation)

---

## 1. Search Functionality

### UC-5.1: Pencarian Global
**Actor**: Any User (Authenticated or Public)  
**Goal**: Mencari destinations, events, activities, atau educational content

**Main Flow**:
1. User akses search feature:
   - **Global search**: Search bar di top navigation (available di semua halaman)
   - **Page-specific search**: Search di halaman khusus (destinations, events, etc)
2. User input search query (min 2 characters)
3. Sistem search across multiple sources:
   - **Destination names, slugs, descriptions, locations**
   - **Event titles, descriptions**
   - **Activity titles, descriptions, categories**
   - **Educational content titles, descriptions, tags**
   - **Environmental reports titles**
4. Sistem return hasil dengan:
   - **Relevance scoring**: Better match rank higher
   - **Result count**: "Found X results"
   - **Categorized results**:
     - Destinations (number of results)
     - Events (number of results)
     - Activities (number of results)
     - Educational Content (number of results)
     - Reports (number of results)
5. Untuk setiap hasil, tampilkan:
   - **Thumbnail/icon** (jika ada)
   - **Title**
   - **Category/Type badge**
   - **Snippet** (preview dari description, max 100 chars)
   - **Link** ke detail page
6. User klik hasil → navigate ke detail page
7. Search results dapat di-filter & sort (lihat UC-5.2)

**Alternative Flows**:
- **A1**: Pencarian tidak ada hasil
  - Sistem tampilkan "No results found for 'query'"
  - Suggest popular searches atau browsing categories
- **A2**: Query terlalu umum (banyak hasil)
  - Sistem tampilkan "Showing top 20 results. Refine your search for more."
  - Provide filtering options

**Postconditions**: Search results berhasil ditampilkan

---

## 2. Filter & Sort

### UC-5.2: Filter & Sort Content
**Actor**: Any User  
**Goal**: Filter dan sort content sesuai preferensi

**Main Flow - Destinations**:
1. User pada halaman destinations (`/destinations`)
2. User dapat filter by:
   - **Location/Province**: Select dari dropdown (Bali, Yogyakarta, Java, etc)
   - **Category**: Checkbox/dropdown (Conservation area, National park, Beach, Forest, etc)
   - **Status/Feature**: Featured, New, Popular, Most Viewed
   - **View Count**: Filter by popularity (top 10, top 50, etc)
   - **Search**: By name (real-time filter)
3. User dapat sort by:
   - **Nama**: A-Z atau Z-A
   - **View count**: Most viewed first (desc) atau least viewed (asc)
   - **Date**: Newest first atau oldest first
   - **Popularity**: By ratings/reviews (future feature)
4. Sistem update list dengan applied filters/sort instantly
5. Pagination untuk handle large result set (20, 50, 100 items per page)
6. Sistem track filter state (dapat bookmark filtered results)

**Main Flow - Events**:
1. User pada halaman events
2. User dapat filter by:
   - **Date**: Date range picker
   - **Destination**: Multi-select
   - **Status**: Upcoming, ongoing, completed, cancelled
   - **Category**: Type of event
   - **Participant Count**: Available spots remaining
3. User dapat sort by:
   - **Date**: Nearest date first
   - **Popularity**: Most registered
   - **Recently Created**

**Main Flow - Activities**:
1. User pada halaman activities
2. User dapat filter by:
   - **Category**: Beach cleanup, tree planting, wildlife monitoring, etc
   - **Difficulty**: Easy, medium, hard
   - **Volunteer Count**: Available spots
   - **Date**: Upcoming activities
3. User dapat sort by:
   - **Date**: Nearest first
   - **Volunteers**: Most popular

**Main Flow - Educational Content**:
1. User pada halaman educational content
2. User dapat filter by:
   - **Category**: Conservation, wildlife, sustainability, ecotourism, etc
   - **Difficulty Level**: Beginner, intermediate, advanced
   - **Content Type**: Article, video, interactive
   - **Language**: (future multi-language support)
3. User dapat sort by:
   - **Relevance**: Search relevance (jika dari search)
   - **Newest First**
   - **Most Viewed**
   - **Difficulty**: Easy to hard atau hard to easy

**Postconditions**: Content berhasil di-filter dan di-sort sesuai preferensi user

---

## 3. Notification System

### UC-5.3: Sistem Notifikasi
**Actor**: Authenticated User  
**Goal**: Menerima notifikasi tentang aktivitas yang relevan

**Main Flow**:
1. Sistem generate notifikasi otomatis untuk berbagai events:

### Notifikasi untuk Tourist
- **Event Registration Confirmation**: Ketika register event
- **Event Update Notification**: Event detail berubah (date, location)
- **Event Reminder**: Reminder sebelum event (1 hari, 1 jam)
- **Volunteer Activity Confirmation**: Ketika register volunteer
- **Volunteer Activity Update**: Activity status changed/completed
- **Volunteer Activity Reminder**: Reminder sebelum volunteer activity
- **New Content Notification**: New educational content posted (based on interests)
- **Achievement Unlock**: Badge/certificate earned
- **Environmental Update**: Critical environmental concern posted to favorite destinations

### Notifikasi untuk Admin
- **Content Validation Pending**: New content awaiting approval
- **System Alert**: Critical system issues, error rates, storage warnings
- **Suspicious Activity**: Multiple failed logins, spam reports
- **Stakeholder Request**: New stakeholder verification, update requests
- **Popular Content**: Trending destinations, events, content

### Notifikasi untuk Stakeholder
- **Event Registration**: Tourist registered untuk event mereka
- **Volunteer Sign-up**: Tourist registered sebagai volunteer
- **Volunteer No-show Alert**: Volunteer tidak attend (post event)
- **Content Validation Status**: Event/activity/report approval status changed
- **Feedback/Review**: Tourist review atau feedback received
- **Participant Question**: Tourist mengirim pertanyaan/inquiry
- **New Environmental Concern**: Laporan environmental issue di destination mereka

---

### 2. Notifikasi Channels
Notifikasi dapat dikirim via:
- **In-app Notification**: Pop-up atau banner di dashboard
- **Email Notification**: Email ke registered email address
- **Dashboard Notification Center**: Notification list di `/notifications`
- (Future) **Push Notification**: Mobile app push notification
- (Future) **SMS**: Critical alerts only

---

### 3. Notification Management
User dapat manage notification preferences:
1. User access `/settings/notifications` atau `/profile/notifications`
2. User dapat toggle each notification type on/off:
   - For each category (events, activities, system, etc)
   - For each channel (email, in-app, SMS, push)
3. User dapat set notification frequency:
   - Real-time
   - Daily digest
   - Weekly digest
4. User dapat set quiet hours (no notifications between X-Y time)
5. Settings save automatically

---

### 4. Notification Center
1. User dapat access notification center dari dashboard/navigation
2. Notification center menampilkan:
   - List semua notifikasi dengan timestamp
   - Unread count
   - Filter by type (events, activities, system, etc)
   - Mark as read/unread
   - Delete notification
   - Search dalam notifications
3. Notification dapat di-archive (remove dari list tapi tetap di history)
4. Sistem clear old notifications after 30 days (configurable)

**Postconditions**: Notifikasi berhasil dikirim & managed

---

## 4. Responsive Design

### UC-5.4: Responsive Design
**Actor**: Any User  
**Goal**: Akses aplikasi dari berbagai devices dengan optimal UX

**Main Flow**:
1. User akses aplikasi dari berbagai devices:
   - **Desktop** (1920x1080, 1440x900, larger screens)
   - **Tablet** (iPad, Android tablets - 768x1024 to 1024x768)
   - **Mobile** (iPhone, Android - 375x667 to 550x812)
2. Sistem automatically adjust layout:

### Desktop Layout
- Sidebar navigation (persistent, collapse-able)
- Full-width content area
- Multi-column layout untuk lists
- Hover effects pada UI elements
- Desktop-optimized forms

### Tablet Layout
- Top navigation bar with hamburger menu
- Responsive grid (2-3 columns)
- Larger touch targets (44px minimum)
- Collapsible navigation drawer
- Optimized form inputs

### Mobile Layout
- Mobile-first design
- Full-width content
- Single column layout
- Hamburger menu navigation
- Bottom navigation bar (for key features)
- Larger form inputs & buttons (44px+)
- Touch-friendly spacing

---

### 3. Responsive Features
Sistem adjust untuk optimal experience:
- **Navigation**: Hamburger menu on mobile, sidebar on desktop
- **Grid/Card Layout**: 
  - Desktop: 3-4 columns
  - Tablet: 2 columns
  - Mobile: 1 column
- **Images**: 
  - Responsive images (srcset)
  - Lazy loading untuk faster page load
  - Optimized image sizes per device
- **Forms**:
  - Single column on mobile
  - 2 columns on tablet/desktop
  - Auto-focus pada first field
  - Keyboard optimization
- **Tables**: 
  - Horizontal scroll on mobile
  - Sticky header
  - Collapsible columns on mobile
- **Videos**:
  - 16:9 aspect ratio
  - Auto-fit to screen width
  - Controls accessible via touch

---

### 4. Performance on Different Devices
- **Network optimization**: Adaptive image quality based on connection
- **Caching**: Cache pages for offline access (PWA future feature)
- **Battery optimization**: Reduced animations on low-power mode
- **Storage optimization**: Minimize asset sizes

**Postconditions**: Application fully responsive di semua screen sizes dengan optimal performance

---

## 5. Error Handling & Validation

### UC-5.5: Error Handling & Validation
**Actor**: Any User  
**Goal**: Mendapat feedback jelas untuk invalid actions dan errors

**Main Flow - Form Validation**:
1. User fill form pada halaman manapun (register, create event, etc)
2. Sistem provide real-time validation:
   - **Client-side validation**: JavaScript validation sebelum submit
   - **Visual feedback**: 
     - Green checkmark untuk valid fields
     - Red error icon untuk invalid fields
     - Border color change (red untuk error)
   - **Inline error messages**: Below atau next to field
3. Invalid field contoh:
   - Missing required fields → "This field is required"
   - Invalid email format → "Please enter a valid email address"
   - Password too short → "Password must be at least 8 characters"
   - Date range invalid → "End date must be after start date"
   - Duplicate entry → "This email is already registered"
4. User cannot submit form sampai semua validasi pass
5. Submit button disabled dengan tooltip: "Please fix errors before submitting"

---

### 2. Server-side Validation & Errors
Ketika form submitted:
1. Server-side validation run (double-check security)
2. **Validation success**: 
   - Process request
   - Show success message (toast/modal)
   - Redirect atau update page
3. **Validation failure**:
   - Return specific error messages per field
   - Highlight errors on form
   - Scroll to first error field
4. **Server errors**:
   - HTTP 500: "Something went wrong. Please try again later."
   - HTTP 404: "Resource not found"
   - HTTP 403: "You don't have permission to access this"
   - HTTP 429: "Too many requests. Please try again later."

---

### 3. User-friendly Error Messages
- **Never show technical errors** (e.g., database errors, stack traces)
- **Always provide actionable feedback**:
  - What went wrong
  - Why it went wrong
  - How to fix it
- **Examples**:
  - ❌ Bad: "UNIQUE constraint failed: users.email"
  - ✅ Good: "This email is already registered. Please try logging in or use a different email."
  
  - ❌ Bad: "Invalid datetime format"
  - ✅ Good: "Please enter date in format: MM/DD/YYYY (e.g., 12/25/2024)"

---

### 4. Error Recovery
- Provide clear action buttons:
  - "Try Again": Retry the action
  - "Go Back": Return to previous page
  - "Contact Support": Link to support
  - "Report Issue": Send error report untuk debugging
- Clear error messages setelah page navigation
- Save form data (jika applicable) untuk prevent data loss

---

### 5. Security Validation
- **Input sanitization**: Remove potentially harmful characters
- **SQL injection prevention**: Use parameterized queries
- **XSS prevention**: Sanitize user input output
- **CSRF protection**: CSRF token validation
- **Rate limiting**: 
  - Max login attempts: 5 per 15 minutes
  - Max form submissions: 10 per minute
  - Jika exceed: "Too many attempts. Please try again later."
- **File upload validation**:
  - File type whitelist (jpg, png, gif, pdf, etc)
  - File size limit (e.g., 5MB max)
  - Scan untuk malware (server-side)

---

### 6. Accessibility in Error Handling
- Error messages announced untuk screen readers
- Error icons + text (not color alone)
- Sufficient color contrast untuk error messages
- Focus management: Focus ke error field
- ARIA labels untuk error fields

**Postconditions**: User paham error, dapat recover, dan retry successfully

---

## Cross-Role Features Summary

| Fitur | Tourist | Admin | Stakeholder |
|-------|---------|-------|------------|
| Search | ✅ | ✅ | ✅ |
| Filter & Sort | ✅ | ✅ | ✅ |
| Notifications | ✅ | ✅ | ✅ |
| Responsive Design | ✅ | ✅ | ✅ |
| Error Handling | ✅ | ✅ | ✅ |

---

## Performance Considerations

⚡ **Search Optimization**:
- Full-text search index pada database
- Elasticsearch untuk advanced search (future)
- Cache popular searches
- Pagination untuk large results

⚡ **Notification Performance**:
- Async notification delivery (queue-based)
- Batch email notifications
- Push notifications via service workers

⚡ **Responsive Design Performance**:
- Mobile-first CSS
- Lazy load images
- Code splitting untuk different devices
- CSS media queries optimized
- Minimal JavaScript pada mobile

⚡ **Validation Performance**:
- Client-side validation minimal JS impact
- Debounce real-time validation (wait 500ms)
- Batch server-side validation

---

## Accessibility Standards

♿ **WCAG 2.1 Level AA Compliance**:
- Keyboard navigation untuk semua features
- Screen reader support
- Color contrast ratio 4.5:1
- Focus indicators visible
- Semantic HTML
- ARIA labels untuk form fields
- Error messages in plain language

---

## Kontak & Support

Untuk bantuan general:
- **Help Center**: `/help`
- **FAQ**: `/faq`
- **Contact Form**: `/contact`
- **Email**: support@ecocotourism.local
- **Chat Support**: (Future feature)

