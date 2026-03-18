================================================================
SMART ECOTOURISM PLATFORM
CLASS DIAGRAM - MODEL REPRESENTATION IN SQL
================================================================
Bahasa: Indonesia
Tujuan: Menampilkan struktur kelas (model) dengan methods & relationships
Database: smart_ecotourism
Versi: 1.0
================================================================

================================================================
KELAS 1: Pengguna (User)
================================================================
PROPERTIES/FIELDS:
  - id: int (PK, AI)
  - nama: string(255)
  - email: string(255) UNIQUE
  - peran: array JSON ['wisatawan', 'admin', 'pemangkuKepentingan']
  - password: string(255) [encrypted]
  - telepon: string(20)
  - alamat: text
  - avatar: string(255)
  - google_id: string(255)
  - email_terverifikasi_pada: timestamp nullable
  - ingat_token: string(100)
  - dibuat_pada: timestamp
  - diperbarui_pada: timestamp

METHODS (Business Logic):
  + memilikiPeran(peran: string): bool
  + memilikiPeranApa(...peran: string): bool
  + tambahPeran(peran: string): void
  + hapusPeran(peran: string): void
  + adalahAdmin(): bool
  + adalahWisatawan(): bool
  + adalahPemangkuKepentingan(): bool
  + getNamaLengkap(): string
  + getURLAvatar(): string
  + isActive(): bool
  + lastLogin(): datetime
  + updateLastLogin(): void

RELATIONSHIPS:
  ~ hasMany turVirtual (M:N via pivot user_tur_virtual)
  ~ hasMany eventWisata (as pemangku_kepentingan/organizer)
  ~ hasMany aktivitasKonservasi (as pemangku_kepentingan/organizer)
  ~ hasMany pesertaEvent
  ~ hasMany relawan
  ~ hasMany kontenEdukasi (dikirim_oleh_id, divalidasi_oleh_id)
  ~ hasMany laporanLingkungan (as pemangku_kepentingan)

UNIQUE CONSTRAINTS:
  - email
  - google_id

INDEXES:
  - dibuat_pada (untuk sorting/filtering)
  - peran (untuk filtering by role)
================================================================

================================================================
KELAS 2: Destinasi (Destination)
================================================================
PROPERTIES/FIELDS:
  - id: int (PK, AI)
  - nama: string(255)
  - slug: string(255) UNIQUE
  - deskripsi: longtext
  - deskripsi_lengkap: longtext nullable
  - lokasi: string(255)
  - lintang: decimal(10,8)
  - bujur: decimal(11,8)
  - gambar_utama: string(255) nullable
  - galeri: json array
  - status: enum('aktif', 'tidak_aktif')
  - jumlah_tampilan: int unsigned
  - dibuat_pada: timestamp
  - diperbarui_pada: timestamp

METHODS (Business Logic):
  + incrementViewCount(): void
  + getStats(): array
  + getCoordinates(): array
  + isActive(): bool
  + getThumbnailUrl(): string
  + getGalleryUrls(): array
  + getTotalAssets(): int
  + getTotalTours(): int
  + getTotalEvents(): int
  + getTotalActivities(): int
  + getAverageRating(): float
  + getDistance(lat, lon): float

RELATIONSHIPS (HUB SENTRAL):
  ~ hasMany aset (1:N)
  ~ hasMany turVirtual (1:N)
  ~ hasMany eventWisata (1:N)
  ~ hasMany aktivitasKonservasi (1:N)
  ~ hasMany kontenEdukasi (1:N)
  ~ hasMany laporanLingkungan (1:N)

UNIQUE CONSTRAINTS:
  - slug

INDEXES:
  - status (untuk filtering)
  - lokasi (untuk geo search)
  - lintang, bujur (untuk geo queries)
  - dibuat_pada (untuk sorting)
================================================================

================================================================
KELAS 3: Aset (Digital Asset)
================================================================
PROPERTIES/FIELDS:
  - id: int (PK, AI)
  - destinasi_id: int (FK to destinasi)
  - nama: string(255)
  - tipe: enum('model_3d', 'panorama_360', 'texture', 'audio')
  - path_file: string(255)
  - tipe_file: string(100) [MIME type]
  - ukuran_file: int unsigned [in bytes]
  - deskripsi: longtext nullable
  - metadata: json
  - dibuat_pada: timestamp
  - diperbarui_pada: timestamp

METHODS (Business Logic):
  + getDownloadUrl(): string
  + getFileSize(): string [formatted KB, MB, GB]
  + isModel3D(): bool
  + isPanorama(): bool
  + isAudio(): bool
  + getMetadata(key: string): mixed
  + setMetadata(key: string, value: mixed): void
  + delete(): bool
  + moveToStorage(path: string): bool
  + getThumbnail(): string
  + getPreviewUrl(): string

RELATIONSHIPS:
  ~ belongsTo destinasi (N:1)

INDEXES:
  - destinasi_id (FK)
  - tipe (untuk filtering)
================================================================

================================================================
KELAS 4: TurVirtual (Virtual Tour 3D)
================================================================
PROPERTIES/FIELDS:
  - id: int (PK, AI)
  - destinasi_id: int (FK to destinasi)
  - nama: string(255)
  - slug: string(255) UNIQUE
  - deskripsi: longtext
  - gambar_utama: string(255) nullable
  - durasi: int unsigned [in minutes]
  - tingkat_kesulitan: enum('mudah', 'sedang', 'sulit')
  - status: enum('aktif', 'tidak_aktif')
  - jumlah_penyelesai: int unsigned [for analytics]
  - dibuat_pada: timestamp
  - diperbarui_pada: timestamp

METHODS (Business Logic):
  + incrementCompletionCount(): void
  + getCompletionPercentage(user: Pengguna): float
  + isCompleted(user: Pengguna): bool
  + getDifficulty(): string
  + getTourSpots(): array
  + getThumbnailUrl(): string
  + getStatus(): string
  + getTotalSpots(): int
  + averageCompletionTime(): int
  + getCompletionRate(): float
  + publish(): void
  + unpublish(): void

RELATIONSHIPS:
  ~ belongsTo destinasi (N:1)
  ~ hasMany hotspotTur (1:N)
  ~ belongsToMany pengguna (M:N via user_tur_virtual)

UNIQUE CONSTRAINTS:
  - slug

INDEXES:
  - destinasi_id (FK)
  - status
================================================================

================================================================
KELAS 5: HotspotTur (Interactive Point in Virtual Tour)
================================================================
PROPERTIES/FIELDS:
  - id: int (PK, AI)
  - tur_virtual_id: int (FK to tur_virtual)
  - nama: string(255)
  - nomor_urutan: int unsigned [sequence in tour]
  - deskripsi: longtext
  - gambar_panorama: string(255) [360 degree panoramic image]
  - posisi_x: decimal(10,2) [3D coordinate X]
  - posisi_y: decimal(10,2) [3D coordinate Y]
  - posisi_z: decimal(10,2) [3D coordinate Z]
  - hotspot: json array [interactive points]
  - panduan_audio: longtext nullable [audio guide URL/path]
  - dibuat_pada: timestamp
  - diperbarui_pada: timestamp

METHODS (Business Logic):
  + getPosition(): array [x, y, z]
  + getPanoramaUrl(): string
  + getHotspots(): array
  + getAudioUrl(): string nullable
  + getNextSpot(): HotspotTur nullable
  + getPreviousSpot(): HotspotTur nullable
  + addHotspot(target: HotspotTur, info: string): void
  + removeHotspot(id: int): void
  + updatePosition(x, y, z): void

RELATIONSHIPS:
  ~ belongsTo turVirtual (N:1)

INDEXES:
  - tur_virtual_id (FK)
  - nomor_urutan (for sequencing)
================================================================

================================================================
KELAS 6: PengganaHotspotTur (PIVOT - M:N User <-> Virtual Tour)
================================================================
PROPERTIES/FIELDS:
  - id: int (PK, AI)
  - pengguna_id: int (FK to pengguna)
  - tur_virtual_id: int (FK to tur_virtual)
  - persentase_selesai: int unsigned [0-100]
  - posisi_terakhir: json [last position in tour]
  - jam_digunakan: int unsigned [total hours used]
  - dibuat_pada: timestamp
  - diperbarui_pada: timestamp

METHODS (Business Logic):
  + markCompleted(): void
  + updateProgress(persentase: int): void
  + saveLastPosition(position: array): void
  + getCompletionPercentage(): float
  + getCertificate(): string [generate certificate if 100%]

RELATIONSHIPS:
  ~ belongsTo pengguna (N:1)
  ~ belongsTo turVirtual (N:1)

CONSTRAINTS:
  - UNIQUE(pengguna_id, tur_virtual_id) [one user per tour]

RELASI M:N EXPLANATION:
  1 pengguna dapat menyelesaikan banyak tur virtual
  1 tur virtual dapat diselesaikan oleh banyak pengguna
  Tracking: progress, waktu, posisi terakhir
================================================================

================================================================
KELAS 7: KontenEdukasi (Educational Content with Validation)
================================================================
PROPERTIES/FIELDS:
  - id: int (PK, AI)
  - destinasi_id: int nullable (FK to destinasi)
  - judul: string(255)
  - slug: string(255) UNIQUE
  - tipe: enum('artikel', 'video', 'jurnal', 'infografis')
  - konten: longtext
  - url_video: string(500) nullable [YouTube/Vimeo]
  - url_jurnal: string(500) nullable
  - gambar_utama: string(255) nullable
  - media: json array
  - status: enum('draft', 'published')
  - jumlah_tampilan: int unsigned
  - dikirim_oleh_id: int (FK to pengguna) [submitter]
  - divalidasi_oleh_id: int nullable (FK to pengguna) [validator/admin]
  - status_validasi: enum('menunggu', 'disetujui', 'ditolak')
  - catatan_validasi: longtext nullable
  - divalidasi_pada: timestamp nullable
  - dibuat_pada: timestamp
  - diperbarui_pada: timestamp

METHODS (Business Logic):
  + incrementViewCount(): void
  + submitForValidation(): void
  + approve(notes: string): void
  + reject(notes: string): void
  + publish(): void
  + unpublish(): void
  + getValidationStatus(): string
  + getThumbnailUrl(): string
  + isApproved(): bool
  + isPending(): bool
  + isRejected(): bool
  + isDraft(): bool
  + getAuthorName(): string
  + getValidatorName(): string nullable

RELATIONSHIPS:
  ~ belongsTo destinasi (N:1) [optional]
  ~ belongsTo pengguna as submitter (N:1) [dikirim_oleh_id]
  ~ belongsTo pengguna as validator (N:1) [divalidasi_oleh_id, nullable]

UNIQUE CONSTRAINTS:
  - slug

INDEXES:
  - destinasi_id
  - dikirim_oleh_id
  - divalidasi_oleh_id
  - status
  - status_validasi

VALIDATION WORKFLOW:
  Draft → Submitted → Pending Validation → 
  Approved/Rejected → Published/Unpublished
================================================================

================================================================
KELAS 8: EventWisata (Tourism Event)
================================================================
PROPERTIES/FIELDS:
  - id: int (PK, AI)
  - destinasi_id: int (FK to destinasi)
  - pemangku_kepentingan_id: int (FK to pengguna) [organizer]
  - judul: string(255)
  - deskripsi: longtext
  - tanggal_mulai: datetime
  - tanggal_selesai: datetime
  - lokasi: string(255) nullable
  - status: enum('perencanaan', 'berlangsung', 'selesai', 'dibatalkan')
  - peserta_diharapkan: int unsigned nullable
  - peserta_sebenarnya: int unsigned
  - hasil_akhir: longtext nullable
  - dibuat_pada: timestamp
  - diperbarui_pada: timestamp

METHODS (Business Logic):
  + getParticipantCount(): int
  + updateParticipantCount(): void
  + getStatus(): string
  + isUpcoming(): bool
  + isOngoing(): bool
  + isCompleted(): bool
  + isCancelled(): bool
  + getDuration(): int [in days]
  + getEventDates(): array
  + getOrganizerName(): string
  + cancelEvent(reason: string): void
  + startEvent(): void
  + completeEvent(): void
  + getAttendanceRate(): float
  + generateReport(): string

RELATIONSHIPS:
  ~ belongsTo destinasi (N:1)
  ~ belongsTo pengguna as organizer (N:1) [pemangku_kepentingan_id]
  ~ hasMany pesertaEvent (1:N)
  ~ belongsToMany pengguna (M:N via peserta_event)

INDEXES:
  - destinasi_id
  - pemangku_kepentingan_id
  - status
  - tanggal_mulai, tanggal_selesai
================================================================

================================================================
KELAS 9: PesertaEvent (PIVOT - M:N User <-> Event)
================================================================
PROPERTIES/FIELDS:
  - id: int (PK, AI)
  - pengguna_id: int (FK to pengguna)
  - event_wisata_id: int (FK to event_wisata)
  - status: enum('menunggu', 'terdaftar', 'hadir', 'dibatalkan')
  - terdaftar_pada: timestamp [registration date]
  - verifikasi_kehadiran: timestamp nullable [attendance verified]
  - dibuat_pada: timestamp
  - diperbarui_pada: timestamp

METHODS (Business Logic):
  + markAttended(): void
  + markCancelled(): void
  + getStatus(): string
  + isAttended(): bool
  + isPending(): bool
  + isRegistered(): bool
  + getRegistrationDate(): datetime
  + getAttendanceDate(): datetime nullable

RELATIONSHIPS:
  ~ belongsTo pengguna (N:1)
  ~ belongsTo eventWisata (N:1)

CONSTRAINTS:
  - UNIQUE(pengguna_id, event_wisata_id) [one user per event]

INDEXES:
  - pengguna_id
  - event_wisata_id
  - status

RELASI M:N EXPLANATION:
  1 pengguna dapat mengikuti banyak event wisata
  1 event wisata dapat diikuti oleh banyak pengguna
  Tracking: status partisipasi, tanggal registrasi, verifikasi kehadiran
================================================================

================================================================
KELAS 10: AktivitasKonservasi (Conservation Activity)
================================================================
PROPERTIES/FIELDS:
  - id: int (PK, AI)
  - destinasi_id: int (FK to destinasi)
  - pemangku_kepentingan_id: int (FK to pengguna) [organizer]
  - judul: string(255)
  - deskripsi: longtext
  - kategori: enum('reboisasi', 'pembersihan', 'penelitian', 'lainnya')
  - status: enum('direncanakan', 'berlangsung', 'selesai')
  - tanggal_mulai: datetime
  - tanggal_selesai: datetime nullable
  - jumlah_relawan: int unsigned [tracking for analytics]
  - hasil_akhir: longtext nullable
  - gambar: string(255) nullable
  - dibuat_pada: timestamp
  - diperbarui_pada: timestamp

METHODS (Business Logic):
  + getVolunteerCount(): int
  + updateVolunteerCount(): void
  + getStatus(): string
  + isPlanned(): bool
  + isOngoing(): bool
  + isCompleted(): bool
  + getCategory(): string
  + getImageUrl(): string nullable
  + calculateImpact(): array
  + getTotalHours(): int
  + getAverageHoursPerVolunteer(): float
  + startActivity(): void
  + completeActivity(): void
  + addResult(result: string): void

RELATIONSHIPS:
  ~ belongsTo destinasi (N:1)
  ~ belongsTo pengguna as organizer (N:1) [pemangku_kepentingan_id]
  ~ hasMany relawan (1:N)
  ~ belongsToMany pengguna (M:N via relawan)

INDEXES:
  - destinasi_id
  - pemangku_kepentingan_id
  - kategori
  - status
================================================================

================================================================
KELAS 11: Relawan (PIVOT - M:N User <-> Activity)
================================================================
PROPERTIES/FIELDS:
  - id: int (PK, AI)
  - pengguna_id: int (FK to pengguna)
  - aktivitas_konservasi_id: int (FK to aktivitas_konservasi)
  - status: enum('menunggu', 'disetujui', 'aktif', 'selesai')
  - motivasi: longtext nullable
  - jam_dikontribusikan: int unsigned [total hours contributed]
  - catatan_dampak: longtext nullable
  - dibuat_pada: timestamp
  - diperbarui_pada: timestamp

METHODS (Business Logic):
  + recordHours(jam: int): void
  + markComplete(): void
  + markApproved(): void
  + getStatus(): string
  + getTotalHours(): int
  + getMotivation(): string nullable
  + getImpactNotes(): string nullable
  + generateCertificate(): string [if completed]
  + addImpactNote(note: string): void

RELATIONSHIPS:
  ~ belongsTo pengguna (N:1)
  ~ belongsTo aktivitasKonservasi (N:1)

CONSTRAINTS:
  - UNIQUE(pengguna_id, aktivitas_konservasi_id) [one user per activity]

INDEXES:
  - pengguna_id
  - aktivitas_konservasi_id
  - status

RELASI M:N EXPLANATION:
  1 pengguna dapat menjadi relawan di banyak aktivitas konservasi
  1 aktivitas konservasi dapat memiliki banyak relawan
  Tracking: status, jam kontribusi, dampak, motivasi
================================================================

================================================================
KELAS 12: LaporanLingkungan (Environmental Report)
================================================================
PROPERTIES/FIELDS:
  - id: int (PK, AI)
  - destinasi_id: int (FK to destinasi)
  - pemangku_kepentingan_id: int (FK to pengguna) [reporter/stakeholder]
  - tipe_laporan: enum('kerusakan', 'sampah', 'polusi', 'satwa_liar', 'titik_wisatawan', 'lainnya')
  - deskripsi: longtext
  - dampak: longtext nullable
  - tingkat_keparahan: enum('rendah', 'sedang', 'tinggi', 'kritis')
  - status: enum('dilaporkan', 'diselidiki', 'tindakan_diambil', 'diselesaikan')
  - gambar: string(255) nullable
  - dilaporkan_pada: datetime
  - diselesaikan_pada: datetime nullable
  - tindakan_dilakukan: longtext nullable
  - dibuat_pada: timestamp
  - diperbarui_pada: timestamp

METHODS (Business Logic):
  + getStatus(): string
  + markAsInvestigating(): void
  + markAsResolved(action: string): void
  + getSeverity(): string
  + getImageUrl(): string nullable
  + getReportAge(): int [in days]
  + isResolved(): bool
  + isPending(): bool
  + isInvestigating(): bool
  + isHighSeverity(): bool
  + getReporterName(): string
  + addAction(action: string): void
  + generateReport(): string [for admin]

RELATIONSHIPS:
  ~ belongsTo destinasi (N:1)
  ~ belongsTo pengguna as reporter (N:1) [pemangku_kepentingan_id]

INDEXES:
  - destinasi_id
  - pemangku_kepentingan_id
  - status
  - tingkat_keparahan
================================================================

================================================================
SUMMARY: 12 MODEL CLASSES
================================================================

CORE MODELS:
1. Pengguna              (Hub Central - User Management with RBAC)
2. Destinasi             (Hub Central - Tourism Destination)
3. Aset                  (Digital Assets for Destination)
4. TurVirtual            (3D Virtual Tour)
5. HotspotTur            (Interactive Points in Virtual Tour)
6. PengganaHotspotTur    (PIVOT M:N User <-> Virtual Tour)
7. KontenEdukasi         (Educational Content with Validation Workflow)
8. EventWisata           (Tourism Event)
9. PesertaEvent          (PIVOT M:N User <-> Event)
10. AktivitasKonservasi  (Conservation Activity)
11. Relawan              (PIVOT M:N User <-> Activity)
12. LaporanLingkungan    (Environmental Report/Monitoring)

================================================================
TOTAL RELATIONSHIPS: 27
================================================================
1:N Relationships: 9
N:1 Relationships: 15 (inverse of 1:N)
M:N Relationships: 3 (via Pivot Tables)

================================================================
INFORMATION FOR ELOQUENT LARAVEL
================================================================
Each model corresponds to a table with the same name (snake_case)

Model Classes:
  App\Models\Pengguna
  App\Models\Destinasi
  App\Models\Aset
  App\Models\TurVirtual
  App\Models\HotspotTur
  App\Models\UserTurVirtual (Pivot Model)
  App\Models\KontenEdukasi
  App\Models\EventWisata
  App\Models\PesertaEvent (Pivot Model)
  App\Models\AktivitasKonservasi
  App\Models\Relawan (Pivot Model)
  App\Models\LaporanLingkungan

Eloquent Relationships:
  - hasMany()      : 1:N relationships
  - belongsTo()    : N:1 relationships
  - hasMany()      : 1:N relationships (reverse)
  - belongsToMany(): M:N relationships (through pivot table)

Example in Model:
  class Destinasi extends Model {
      public function aset() {
          return $this->hasMany(Aset::class);
      }
      public function turVirtual() {
          return $this->hasMany(TurVirtual::class);
      }
  }

  class Pengguna extends Model {
      public function turVirtual() {
          return $this->belongsToMany(TurVirtual::class, 'user_tur_virtual')
              ->withPivot('persentase_selesai', 'jam_digunakan');
      }
  }

================================================================
END OF CLASS DIAGRAM IN SQL FORMAT
================================================================
