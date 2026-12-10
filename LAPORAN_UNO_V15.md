# Laporan Pengembangan & Redesign **U.N.o** (`Use Not Own`)

**Tanggal:** 3 Desember 2026  
**Workspace:** `c:\Users\ditga\UNO`  
**Framework:** Laravel `^13.17` (PHP `^8.3`, PHPUnit `^12.5.12`)  
**Database Aktif (`.env`):** MySQL (`uno_db` @ `127.0.0.1:3306`) — *Test suite berjalan terisolasi di SQLite `:memory:`*

---

## 1. Ringkasan Eksekutif

Proyek **U.N.O (Use Not Own)** telah diperbarui ke **V15 — Premium Yellow Glassmorphism Redesign**, menggabungkan sistem UI *frosted glassmorphism* modern berbasis palet khas U.N.O (**Kuning `#F5E642`**, **Hitam `#1F1F1F`**, **Putih `#FFFFFF`**, dan **Latar Hangat `#F7F7F4`**) tanpa memperkenalkan tema biru serta tanpa mengubah logika bisnis, struktur database inti, otentikasi, maupun kontrol akses peran.

Seluruh fitur inti — termasuk **Dual-Role System (Renter / Owner Switch Mode)**, **Marketplace & Filter Katalog**, **Item Detail (`Rent Now` -> `Chat Owner` -> `Add to Favorites`)**, **Chat Renter–Owner dengan Indikator Unread & Lampiran Gambar Privat**, **Verifikasi KTP Privat**, **Complaints & Damage Reports Terintegrasi**, **Notifikasi**, **Activity Logs**, serta **Integrasi 12 Foto Produk Kurasi** — berjalan penuh dan terverifikasi lulus uji otomatis (`11/11 tests, 139 assertions`).

---

## 2. Arsitektur UI/UX & Sistem Desain (`public/css/uno.css`)

### Palet Warna & Tipografi
- **Primary Yellow:** `#F5E642` (digunakan untuk tombol CTA utama `.btn-uno-primary`, navigasi sidebar aktif, *badge* ketersediaan `available`, indikator penting, dan kategori aktif `.uno-cat-pill.active`)
- **Dark / Ink:** `#1F1F1F` (teks utama, kontras tombol kuning, footer, serta gelembung chat keluar `.uno-chat-out`)
- **Canvas Background:** `#F7F7F4` dengan gradien lembut dan *ambient radial glow* hangat (`rgba(245, 230, 66, 0.20–0.28)`)
- **Surface Glass Cards:** `rgba(255, 255, 255, 0.66)`–`0.80` dengan `backdrop-filter: blur(20px)`, border `rgba(255, 255, 255, 0.86)`, radius `18px`, dan bayangan berlapis halus
- **Tipografi:** `Space Grotesk` (judul & harga/statistik) + `Inter` (teks antarmuka)
- **Ikonografi:** Lucide Icons (`[data-lucide]`) + Bootstrap 5 Icons

### Komponen UI Bersama (`resources/views/components/`)
| Komponen | Fungsi Utama |
| :--- | :--- |
| `navbar.blade.php` | Floating glass navbar publik (`U.N.O`, `Explore Items`, `How It Works`, `About Us`, `Login`, `Get Started`) |
| `sidebar.blade.php` | Floating glass sidebar workspace dengan highlight kuning pada menu aktif |
| `dashboard-header.blade.php` | Floating glass topbar dengan global search bar, panel notifikasi, badge mode + *Switch Mode*, dan menu akun |
| `stat-card.blade.php` | Kartu metrik glassmorphism dengan ikon berlatar `#F5E642` |
| `status-badge.blade.php` | Badge status berbentuk pill (`pending`, `under_review`, `approved`, `active`, `completed`, `available`, `rejected`, `resolved`, dll.) |
| `product-card.blade.php` | Kartu produk marketplace menampilkan foto, kategori, lokasi, status, harga harian, dan tombol favorit |
| `image-gallery.blade.php` | Galeri foto produk interaktif pada halaman Item Detail |
| `favorite-button.blade.php` | Tombol toggle favorit (floating icon pada kartu produk, tombol lebar penuh pada Item Detail) |
| `search-bar.blade.php` | Kotak pencarian glass (`q` & `city`) mengarah ke `/explore` |
| `category-nav.blade.php` | Navigasi pill kategori dinamis berdasarkan parameter `?category=` |
| `notification-panel.blade.php` | Dropdown 5 notifikasi terbaru + tautan ke halaman `/notifications` |
| `alert.blade.php` & `empty-state.blade.php` | Notifikasi flash status/validasi dan tampilan kosong konsisten |
| `footer.blade.php` | Footer `#1F1F1F` berisi tautan Marketplace, Account, Contact (`support@uno-rental.id`), dan tautan sosial |

---

## 3. Halaman Utama & Alur Peran (`resources/views/` & `routes/web.php`)

### A. Publik, Eksplorasi, Item Detail & Autentikasi
- **Landing Page (`/` — `resources/views/public/home.blade.php`):**
  - Hero *"USE MORE. OWN LESS."* disertai tombol kuning **Explore Items**, **Start Renting**, **Glass Search Bar**, serta panel foto besar `camera.jpg` dan `mountain-bike.jpg`.
  - **Glass Category Navigation** dan *editorial showcase grid* kategori.
  - **Featured Rental Items** & **Latest Arrivals** langsung dari database melalui `HomeController@index`.
  - Bagian **How It Works** (3 langkah) dan blok CTA akhir **Why Buy When You Can Borrow?**.
- **Marketplace (`/explore` — `resources/views/public/explore.blade.php`):**
  - Pencarian nama barang (`q`), lokasi (`city`), kategori (`category`), kondisi (`condition`), ketersediaan (`availability`), rentang harga (`min_price`–`max_price`), dan pengurutan (`latest`, `highest_rated`, `popular`, `price_low`, `price_high`).
- **Item Detail (`/items/{slug}` — `resources/views/public/item-detail.blade.php`):**
  - Galeri foto, informasi pemilik + lencana verifikasi KTP, harga sewa harian, deposit, durasi min/maks, ulasan penyewa, dan tombol CTA berurutan:
    1. **Rent Now** (kuning `.btn-uno-primary`)
    2. **Chat Owner** (putih bergaris gelap, ikon `message-circle`, membuat atau memakai ulang percakapan per Renter–Owner–Item)
    3. **Add to Favorites** (toggle favorit)
- **Auth (`/login`, `/register`, `/become-owner`, `/verification`) & Custom 404 (`errors/404.blade.php`).**

### B. Renter Dashboard (`/renter/*`)
Sidebar Renter (`layouts/renter.blade.php`) mencakup 9 menu:
1. Overview (`/renter/dashboard`)
2. Explore Items (`/explore`)
3. My Bookings (`/renter/bookings`)
4. Favorites (`/renter/favorites`)
5. Chat (`/messages` / `/renter/chat`)
6. Complaints (`/renter/complaints`)
7. Notifications (`/notifications`)
8. Activity History (`/renter/activity`)
9. Settings (`/renter/profile`)

### C. Owner Dashboard (`/owner/*`)
Sidebar Owner (`layouts/owner.blade.php`) mencakup 10 menu:
1. Overview (`/owner/dashboard` — 4 kartu statistik: Total Items, Active Listings, Pending Bookings, Completed Rentals; grafik Chart.js **Rental Performance 6-Month Trend**; Recent Activity; Recent Booking Requests)
2. My Items (`/owner/items` — tabel dengan thumbnail produk, kategori, harga/hari, lokasi, status, Edit/Delete dengan `SoftDeletes`)
3. Add New Item (`/owner/items/create`)
4. Booking Management (`/owner/bookings` — Approve / Reject dalam batas 24 jam, Mark Active, Complete)
5. Availability Calendar (`/owner/availability`)
6. Reviews (`/owner/reviews`)
7. Chat (`/messages`)
8. Notifications (`/notifications`)
9. Activity History (`/owner/activity`)
10. Settings (`/owner/profile`)

### D. Admin Dashboard (`/admin/*`)
Sidebar Admin (`layouts/admin.blade.php`) mencakup 7 menu:
1. Overview (`/admin/dashboard` — 6 kartu statistik: Total Renters, Total Owners, Total Items, Total Bookings, Pending Complaints, Pending KTP Verification; serta grafik Chart.js transaksi & distribusi kategori)
2. User Management (`/admin/users`)
3. KTP Verification (`/admin/verifications`)
4. Complaints (`/admin/complaints` — mencakup seluruh kategori termasuk **Damaged Item** dan **Lost Item** beserta Evidence Viewer privat dan catatan internal Admin yang tidak dibocorkan ke Renter)
5. Review Management (`/admin/reviews`)
6. Activity History (`/admin/logs`)
7. Settings (`/admin/settings`)

*Catatan Routing Keamanan Admin:* Menu `Items Monitoring`, `Booking Monitoring`, dan `Damage Report` terpisah dihapus dari sidebar Admin; akses ke URL lama `/admin/items/*`, `/admin/bookings/*`, dan `/admin/damage-reports/*` otomatis diarahkan (`redirect`) ke `/admin/dashboard` tanpa menghapus data Owner dari database.

---

## 4. Fitur Tambahan & Integrasi Aset Foto Produk

### A. Sistem Chat dengan Unread Indicator & Lampiran Gambar Privat
- **Migrasi:** `database/migrations/2026_12_01_000023_add_attachment_path_to_messages_table.php` (penambahan kolom nullable `attachment_path` pada tabel `messages`, non-destruktif).
- **Controller & Route (`app/Http/Controllers/ChatController.php`, `routes/web.php`):**
  - Menghitung `unread_count` pesan masuk yang belum dibaca (`whereNull('read_at')`) per percakapan di `/messages` dan sidebar `/messages/{conversation}`.
  - Mendukung unggahan lampiran gambar (`jpeg`, `jpg`, `png`, `webp`, maks 2MB) ke disk privat `local/chat-attachments`.
  - Endpoint privat `/messages/attachment/{message}` (`messages.attachment`) memvalidasi bahwa pengguna adalah `renter_id` atau `owner_id` percakapan (menolak pihak lain dengan `403`).

### B. Pusat Notifikasi (`/notifications`)
- **Controller & View:** `app/Http/Controllers/NotificationController.php` dan `resources/views/notifications/index.blade.php`.
- Memilih layout otomatis sesuai peran/mode aktif (`layouts.admin`, `layouts.owner`, atau `layouts.renter`) melalui `$user->role === 'admin'`, `$user->hasRole('owner') && session('active_mode') === 'owner'`.
- Menyediakan aksi `POST /notifications/mark-read` (`notifications.read-all`).

### C. Integrasi 12 Aset Foto Produk Kurasi (`public/images/products/`)
Seluruh 12 file gambar individual telah ditempatkan di `public/images/products/`:
`action-camera.jpg`, `camera.jpg`, `camping-table-set.jpg`, `camping-tent.jpg`, `cordless-drill.jpg`, `game-console.jpg`, `headphones.jpg`, `laptop.jpg`, `mountain-bike.jpg`, `portable-speaker.jpg`, `projector.jpg`, `suitcase.jpg`.

- **Perlindungan Upload Owner:** `App\Models\Item::displayImageUrl()` dan `galleryImageUrls()` selalu memprioritaskan foto asli yang diunggah Owner di `storage/items/...`. Gambar kurasi di `public/images/products/` hanya dipakai sebagai ilustrasi fallback apabila listing belum memiliki foto unggahan (atau hanya memiliki placeholder `.svg` lama).
- `App\Models\Category::editorialImageUrls()` menyediakan pasangan visual kurasi per kategori pada Landing Page (`camera.jpg` + `laptop.jpg` untuk Electronics, `mountain-bike.jpg`, `cordless-drill.jpg`, `camping-tent.jpg`, `action-camera.jpg`, dll.).

---

## 5. Perbaikan Bug Runtime (`SoftDeletes` Pada Data Booking/Relasi Historis)

### Masalah Ditemukan
Dari log `storage/logs/laravel.log`, pengguna Owner (`userId: 11`) mengalami error HTTP 500 saat membuka `/owner/bookings`:
```
Attempt to read property "title" on null (View: resources/views/owner/bookings/index.blade.php)
```
Hal ini terjadi karena beberapa barang yang memiliki riwayat booking telah dihapus secara *soft delete* (`SoftDeletes`), sementara relasi `belongsTo(Item::class)` mengembalikan `null` saat tidak menyertakan `withTrashed()`.

### Solusi Diterapkan
1. Menambahkan `->withTrashed()` pada relasi `item()` di:
   - `app/Models/Booking.php`
   - `app/Models/Review.php`
   - `app/Models/Conversation.php`
   - `app/Models/DamageReport.php`
2. Menambahkan *null-safe operator* (`?->`) dan penjagaan item terarsip (`trashed()`) di seluruh view terkait:
   - `resources/views/owner/bookings/index.blade.php` (termasuk `$booking->owner_deadline_at` null guard)
   - `resources/views/owner/dashboard.blade.php`
   - `resources/views/owner/damage-reports/index.blade.php`
   - `resources/views/renter/dashboard.blade.php`
   - `resources/views/renter/bookings/index.blade.php`
   - `resources/views/renter/bookings/confirmation.blade.php`
   - `resources/views/renter/complaints/index.blade.php`
   - `resources/views/renter/reviews/index.blade.php`
   - `resources/views/renter/favorites/index.blade.php`
   - `resources/views/chat/show.blade.php`

---

## 6. Hasil Pengujian & Verifikasi

1. **Verifikasi Template Blade:**
   - Menjalankan `php artisan view:clear; php artisan view:cache; php artisan view:clear` -> seluruh template Blade terkompilasi tanpa error sintaks maupun route hilang.
2. **Audit Konsistensi Tema:**
   - Pemindaian file CSS & Blade memastikan tidak ada token tema biru (`#3979E8`, `#EAF2FC`, `#F5F8FE`, `btn-primary`, `bg-primary`, `text-primary`) tersisa.
3. **Pengujian Rute Langsung Database MySQL (`uno_db`) untuk `User 11 (owner)`:**
   - `/`, `/explore`, `/owner/dashboard`, `/owner/items`, `/owner/items/create`, `/owner/bookings`, `/owner/availability`, `/owner/reviews`, `/owner/activity`, `/owner/profile`, `/messages`, `/notifications` -> **semuanya mengembalikan HTTP `200`**.
4. **Automated Feature Test Suite (`tests/Feature/UnoMarketplaceTest.php`):**
   - Menjalankan `php artisan test` -> **11 passed (11 tests, 139 assertions)** mencakup halaman publik, otorisasi peran & Dual Mode Switch, alur booking & tenggat 24 jam, KTP verification privat, evidence complaint & catatan internal Admin, pengalihan URL Admin lama & halaman 404 kustom, chat Renter–Owner + unread indicator + lampiran gambar privat, fallback aset foto produk tanpa menimpa unggahan Owner, serta ketahanan booking terhadap item yang telah di-*soft delete*.
