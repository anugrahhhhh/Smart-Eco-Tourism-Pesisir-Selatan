# 📊 Flowchart - Smart Ecotourism Platform

**Versi:** 1.0  
**Tanggal:** Desember 2025  
**Bahasa:** Indonesia

---

## 📁 Daftar Flowchart

### 1. **flowchart-sistem-lama.puml** 📵
**Judul:** Flowchart Sistem yang Berjalan (Current System)

**Deskripsi:**
Flowchart sistem manual saat ini - cara wisatawan mencari informasi destinasi wisata secara tradisional sebelum adanya platform digital.

**Isi Flowchart:**
- Wisatawan mencari informasi dari berbagai sumber terpisah
- Sumber informasi: Instagram, baliho, rekomendasi orang, website/blog, agen travel
- Informasi tidak terkoordinasi & sering tidak lengkap
- Booking destinasi/event dilakukan secara manual via WA/telepon
- Proses tunggu respon, koordinasi rumit, pembayaran via transfer bank
- Tidak ada dokumentasi digital, sertifikat, atau tracking

**Alur Utama:**
```
Cari Info (Instagram/Baliho/Blog/WA)
        ↓
Kumpulkan dari berbagai sumber
        ↓
Info tidak lengkap/outdated
        ↓
Hubungi operator via WA
        ↓
Tunggu respon (berapa jam/hari)
        ↓
Koordinasi booking manual
        ↓
Transfer bank
        ↓
Tunggu konfirmasi
        ↓
Datang ke lokasi wisata
        ↓
Tidak ada sertifikat/dokumentasi
```

**Masalah Utama:**
```
❌ Info tersebar di banyak tempat
❌ Data tidak akurat atau outdated
❌ Booking manual via WA (lama & repot)
❌ Tidak ada sistem pembayaran aman
❌ Tidak ada dokumentasi digital
❌ Tidak ada sertifikat atau badge
❌ Sulit tracking event/aktivitas
❌ Monitoring lingkungan tidak terkoordinasi
❌ Tidak ada laporan atau analytics
❌ User experience buruk & tidak efisien
```

**Waktu Proses:** ~30 menit - 2 jam per pencarian/booking

---

### 2. **flowchart-sistem-baru.puml** ✅
**Judul:** Flowchart Sistem yang Diusulkan (Proposed System)

**Deskripsi:**
Flowchart sistem baru Smart Ecotourism Platform - platform digital terpadu yang mengintegrasikan semua fitur wisata dalam satu aplikasi modern.

**Isi Flowchart:**
- User registrasi/login ke Smart Ecotourism Platform
- Dashboard terpusat menampilkan semua fitur
- 9 fitur utama terintegrasi:
  1. **Browse Destinasi** - Lihat semua destinasi dengan info lengkap (galeri, map, rating)
  2. **Tur Virtual 3D** - Jelajahi destinasi dengan panorama 360° + audio guide
  3. **Event Wisata** - Lihat & daftar event dengan sistem booking otomatis
  4. **Aktivitas Konservasi** - Daftar menjadi relawan & track kontribusi
  5. **Konten Edukatif** - Baca artikel, tonton video, lihat jurnal/infografis
  6. **Laporan Lingkungan** - Buat laporan monitoring lingkungan dengan foto
  7. **Profil & Settings** - Kelola profil pribadi & notifikasi
  8. **Notifikasi Real-time** - Update instant untuk event & aktivitas
  9. **Analytics Dashboard** - Lihat statistik & laporan (untuk admin)

**Alur Utama:**
```
Buka Smart Ecotourism Platform
        ↓
Login/Registrasi (atau OAuth Google)
        ↓
Dashboard: Semua info terpadu
        ↓
Pilih fitur (Destinasi/Event/Tur Virtual/dll)
        ↓
Browse & filter sesuai kebutuhan
        ↓
Klik detail untuk info lengkap
        ↓
Register/Book online (instant)
        ↓
Pembayaran via payment gateway
        ↓
Email + SMS konfirmasi instant
        ↓
E-tiket + QR code otomatis
        ↓
Notifikasi reminder otomatis
        ↓
Check-in dengan scan QR code
        ↓
Dokumentasi & sertifikat digital
        ↓
Analytics & tracking lengkap
```

**Keuntungan Utama:**
```
✅ Platform terpadu - semua info di satu tempat
✅ Data lengkap & selalu terbaru (real-time)
✅ Booking/registrasi online instant (2-5 menit)
✅ Payment gateway terintegrasi & aman
✅ Notifikasi real-time untuk event & update
✅ Tur virtual 3D immersive - experience sebelum datang
✅ Dokumentasi digital otomatis
✅ Sertifikat digital & gamification
✅ Monitoring lingkungan terkoordinasi
✅ Analytics komprehensif untuk tracking
✅ Seamless user experience (web + mobile)
✅ Security & data privacy terjamin
```

**Waktu Proses:** Semua otomatis & instant

---

## 🎨 Cara Membuka Flowchart

### Metode 1: PlantUML Online Editor
1. Kunjungi: https://www.plantuml.com/plantuml/uml/
2. Copy-paste isi file `.puml`
3. Klik "Render" atau tekan Ctrl+Enter

### Metode 2: VS Code Plugin
1. Install extension "PlantUML" 
2. Buka file `.puml`
3. Tekan `Alt+D` untuk preview

### Metode 3: Command Line
```bash
# Install PlantUML
brew install plantuml

# Generate image
plantuml flowchart-sistem-lama.puml -o ../output/
plantuml flowchart-sistem-baru.puml -o ../output/
```

---

## 📊 Perbandingan Ringkas

| Aspek | Sistem Lama | Sistem Baru |
|-------|-----------|-----------|
| **Platform** | Tersebar (Instagram, WA, blog) | Terpusat (1 aplikasi) |
| **Informasi** | Fragmented, outdated | Lengkap, real-time |
| **Booking** | Manual via WA | Online instant |
| **Pembayaran** | Transfer bank (risky) | Payment gateway aman |
| **Konfirmasi** | Chat manual | Email + SMS otomatis |
| **E-tiket** | Tidak ada | E-tiket + QR code |
| **Check-in** | Manual list | Scan QR code |
| **Sertifikat** | Tidak ada/manual | Digital instant |
| **Notifikasi** | Tidak ada | Real-time |
| **Dokumentasi** | Tidak ada | Otomatis lengkap |
| **Tracking** | Tidak ada | Complete analytics |
| **Waktu Proses** | 30 min - 2 jam | 2-5 menit |

---

## 📝 Catatan Penting

**File Flowchart:**
- `flowchart-sistem-lama.puml` - Sistem saat ini (manual/traditional)
- `flowchart-sistem-baru.puml` - Sistem yang diusulkan (digital/smart)

**Untuk melihat flowchart detail:**
- Gunakan PlantUML Online Editor (cara termudah)
- Atau install plugin di IDE favorit Anda

**Hubungan dengan dokumen lain:**
- Lihat `DOKUMENTASI_USECASE.md` untuk detail use case
- Lihat `usecase-summary-table.md` untuk tabel ringkasan
- Lihat `GLOSSARY.md` untuk terminologi

---

**© 2025 Smart Ecotourism Platform - All Rights Reserved**
