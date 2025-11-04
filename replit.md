# FormBuilder - Modern SaaS Form Builder

## Overview
FormBuilder adalah aplikasi web modern Software-as-a-Service (SaaS) untuk membuat formulir yang indah dan profesional. Dibangun dengan PHP native dan desain modern yang terinspirasi dari platform SaaS terkemuka. Aplikasi ini memungkinkan pengguna untuk membuat formulir, mengumpulkan respons, dan menganalisis data dengan mudah.

## Fitur Utama
### Landing Page Modern
- Hero section dengan gradient background
- Feature showcase dengan 6 fitur utama
- How it works section dengan 3 langkah sederhana
- Pricing section dengan opsi Free dan Pro
- Call-to-action section yang menarik
- Footer profesional

### Form Builder
- Form builder intuitif untuk membuat formulir
- 5 tipe pertanyaan: text pendek, text panjang, pilihan ganda, checkbox, dropdown
- Validasi field (required/optional)
- Edit dan hapus formulir dengan mudah

### Form Management
- Dashboard modern untuk melihat semua formulir
- Halaman publik untuk mengisi formulir
- Real-time response collection
- Export respons ke CSV dengan proteksi keamanan
- Responsive design untuk semua perangkat

### Design
- Modern purple gradient color scheme
- Smooth animations dan transitions
- Professional typography dengan Inter font
- Card-based layout dengan shadows dan hover effects
- Mobile-responsive design

## Struktur Proyek
```
/
├── index.php              # Landing page modern SaaS
├── dashboard.php          # Dashboard untuk melihat semua formulir
├── create_form.php        # Form builder interface
├── view_form.php          # Halaman publik untuk mengisi formulir
├── responses.php          # Halaman untuk melihat respons
├── export.php             # Export respons ke CSV
├── /data/                 # Penyimpanan JSON
│   ├── forms.json        # Data formulir
│   └── responses.json    # Data respons
├── /assets/               # Frontend assets
│   ├── style.css         # Modern CSS dengan gradients
│   └── script.js         # JavaScript utilities
├── /includes/             # Backend utilities
│   ├── config.php        # Konfigurasi aplikasi
│   ├── functions.php     # Helper functions
│   ├── header.php        # HTML header
│   └── footer.php        # HTML footer
└── /api/                  # API endpoints
    ├── save_form.php     # Create/update formulir
    ├── delete_form.php   # Hapus formulir
    └── submit_response.php # Submit respons
```

## Teknologi
- PHP 8.4
- Bootstrap 5
- Vanilla JavaScript
- JSON file storage

## Cara Menggunakan
1. Buka aplikasi dan klik "Buat Formulir Baru"
2. Isi judul dan deskripsi formulir
3. Tambah pertanyaan dengan berbagai tipe (text, pilihan ganda, checkbox, dll)
4. Simpan formulir
5. Bagikan link formulir kepada responden
6. Lihat respons di halaman "Respons"
7. Export data ke CSV jika diperlukan

## Keamanan
- Semua input pengguna di-sanitasi menggunakan htmlspecialchars
- CSV export dilindungi dari formula injection dengan sanitizeCsvCell
- Session-based form management

## Recent Changes
- 2025-11-04: Initial project setup
- 2025-11-04: Implemented CSV injection protection
- 2025-11-04: MVP completed and tested
- 2025-11-04: Complete SaaS redesign with modern landing page
- 2025-11-04: Updated all pages with gradient navigation and FormBuilder branding
- 2025-11-04: Enhanced CSS with animations, shadows, and modern aesthetics
