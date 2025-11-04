# Google Forms Clone - PHP Native

## Overview
Aplikasi web kloning Google Forms yang dibangun menggunakan PHP native tanpa framework. Aplikasi ini memungkinkan pengguna untuk membuat formulir, mengumpulkan respons, dan melihat hasil dalam format tabel atau CSV.

## Fitur Utama
- Form builder untuk membuat formulir dengan berbagai tipe pertanyaan
- Tipe pertanyaan: text pendek, text panjang, pilihan ganda, checkbox, dropdown
- Halaman publik untuk mengisi formulir
- Dashboard untuk melihat semua respons
- Export respons ke CSV
- Desain mirip Google Forms dengan warna ungu dan putih

## Struktur Proyek
- `/` - Halaman utama dan file PHP
- `/data/` - Penyimpanan JSON untuk formulir dan respons
- `/assets/` - CSS dan JavaScript
- `/includes/` - Helper functions
- `/api/` - API endpoints untuk CRUD operations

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
