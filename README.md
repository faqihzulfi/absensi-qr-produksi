# Sistem Absensi QR Lini Produksi PCB

Aplikasi absensi berbasis Laravel untuk karyawan lini produksi PCB, dibuat saat kerja praktik di perusahaan manufaktur. Karyawan check-in dan check-out dengan memindai QR pribadi, dan rekap checklist bulanan terisi otomatis.

## Tampilan

Semua data pada gambar adalah data fiktif.

### Dashboard

![Dashboard](docs/dashboard.png)

### TV board manpower

![TV board manpower](docs/tv-board.png)

### Halaman scanner

![Halaman scanner](docs/scanner.png)

### Attendance (admin)

![Attendance (admin)](docs/attendance.png)

### Riwayat absensi

![Riwayat absensi](docs/records.png)

### Data user

![Data user](docs/users.png)

### Rekap checklist karyawan

![Rekap checklist karyawan](docs/checklist.png)

### Rekap checklist magang dan prakerin

![Rekap checklist magang dan prakerin](docs/checklist-magang.png)

## Peran saya

Proyek ini saya kerjakan sendiri selama kerja praktik.

## Masalah yang diselesaikan

Alat scanner yang tersedia terbatas, sehingga **satu scanner dipakai untuk check-in dan check-out**. Sistem menentukan sendiri jenis scan:

1. Belum ada absensi pada tanggal kerja dan shift tersebut: **check-in**.
2. Sudah check-in, belum check-out, dan sudah lewat minimal 30 menit: **check-out**.
3. Kurang dari 30 menit: ditolak, supaya scan ganda tidak langsung menjadi check-out.
4. Absensi sudah lengkap: ditolak.

Ada juga jeda 5 detik antar-scan.

## Rekap checklist

Saat check-in lewat scan, item wrist strap (A-B, B-C), ESD shoes (kanan, kiri), dan topi otomatis tercatat OK untuk hari itu. Kotak centang di halaman scanner disembunyikan, jadi rekap ini menandai kehadiran dan bukan hasil pengukuran atau pemeriksaan alat. Rekap bulanan bisa diekspor ke Excel.

## Shift

- Shift A, B, atau C ditentukan otomatis dari jam scan, kecuali untuk group dengan shift tetap.
- Shift C yang melewati tengah malam tetap dicatat pada tanggal kerja sebelumnya.

## Fitur admin

- Monitoring kehadiran harian dan status manual (Hadir, Alpha, Ijin, CT, CB, SD, Dispen)
- Dashboard ringkasan kehadiran
- TV board manpower per group
- Penugasan harian ke group lain tanpa mengubah data tetap
- Riwayat absensi dengan filter tanggal dan pencarian
- Rekap checklist bulanan dan export Excel

## Tech stack

Laravel, Blade, Tailwind CSS, Laravel Excel. Database MySQL (demo lokal memakai SQLite).

## Demo lokal

```bash
composer install && npm install && npm run build
cp .env.example .env && php artisan key:generate
php artisan migrate --seed
php artisan db:seed --class=DemoSeeder
php artisan serve
```

Login demo: `admin@example.com` / `password`. Semua data di dalamnya fiktif.
