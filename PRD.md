# Product Requirements Document (PRD)

## Project: Rebuild & Modernization Website fixs.co.id
* **Client / Organization**: PT. Frosta Inti Kreasi
* **Target Domain**: [fixs.co.id](https://fixs.co.id)
* **Status**: Draft / Approved for Implementation
* **Version**: 1.0.0

---

### 1. Executive Summary

* **Problem Statement**:
  Website PT. Frosta Inti Kreasi ([fixs.co.id](https://fixs.co.id)) saat ini berjalan di atas WordPress dengan performa yang berat serta memiliki sejumlah tautan dan tombol yang tidak berfungsi (broken links). Hal ini menghambat user experience (UX), kredibilitas brand, dan konversi calon klien. Diperlukan penyegaran infrastruktur agar website menjadi jauh lebih ringan, cepat, dan interaktif dengan tetap mempertahankan desain dan copywriting aslinya secara presisi (1:1).

* **Proposed Solution**:
  Membangun ulang (*rebuild*) website menggunakan arsitektur web modern yang ringan (high-performance frontend) dan dilengkapi dengan sistem Content Management System (CMS) terintegrasi (Front-end & Back-end) yang 100% *editable*. Seluruh broken links/CTA diperbaiki, aset dioptimalkan, dan animasi halus 60fps direplikasi secara identik.

* **Success Criteria**:
  1. **Page Load Time**: Waktu muat halaman pertama di bawah 2 detik (Google Lighthouse Performance score >= 90).
  2. **Link Integrity**: 100% tautan navigasi, tombol Call-to-Action (CTA), form kontak, dan routing nomor telepon/email berfungsi normal tanpa broken link.
  3. **Animation & Visual Fidelity**: Tampilan visual 100% identik dengan website lama dan animasi transisi/scroll berjalan stabil pada 60fps tanpa lagging.
  4. **CMS Usability**: Admin dapat memperbarui seluruh teks copywriting, gambar, layanan konstruksi, dan artikel blog dengan mudah dan aman tanpa perlu menyentuh kode program.

---

### 2. User Experience & Functionality

* **User Personas**:
  1. **Calon Klien / Mitra Konstruksi**: Perusahaan, kontraktor, atau perorangan yang mencari solusi konstruksi spesifik (seperti *Pembuatan Saluran & Drainase*, *Pembangunan & Perbaikan Jalan*, *Pemasangan Panel Beton & Road Barrier*) dan ingin segera menghubungi tim penjualan via CTA / WhatsApp / Telepon.
  2. **Admin Website**: Tim internal PT. Frosta Inti Kreasi yang mengelola portofolio proyek, informasi layanan, dan mempublikasikan artikel berita/blog secara berkala.

* **User Stories**:
  * *Sebagai calon klien*, saya ingin mengakses website dengan cepat dan lancar di perangkat mobile maupun desktop, agar saya nyaman mempelajari profil dan layanan PT. Frosta Inti Kreasi.
  * *Sebagai calon klien*, saya ingin mengklik tombol "GET A QUOTE" atau "LEARN MORE" dan langsung terhubung dengan tim representatif perusahaan tanpa menemukan halaman error/link mati.
  * *Sebagai admin*, saya ingin memperbarui data teks, foto proyek, dan persentase layanan (misal: *Konstruksi Beton Precast 90%*) melalui dashboard CMS secara langsung.

* **Acceptance Criteria**:
  * [ ] Desain dan tata letak direplikasi 1:1 dari [fixs.co.id](https://fixs.co.id) (warna, tipografi, struktur grid, responsivitas).
  * [ ] Animasi (scroll reveal, fade, hover effects) berjalan lancar pada 60fps.
  * [ ] Tombol email dan tautan kontak diarahkan secara tepat ke `support@fixs.co.id`.
  * [ ] Tombol telepon secara otomatis memicu dialer ke `(021) 7579-2500` saat dibuka pada perangkat mobile.
  * [ ] Formulir pesan pada halaman Contact dilengkapi validasi input dan langsung terkirim ke email admin.
  * [ ] Tersedia modul CMS yang aman (dengan autentikasi admin) untuk mengedit konten halaman utama (Home, Services, About, Blog, Contact).
  * [ ] **Dynamic & Nested Navigation Menu**: Menu navigasi utama (Navbar) 100% dinamis dan dapat dikustomisasi bertingkat/bersarang (multi-level nested dropdowns) langsung melalui dashboard CMS (tambah, edit, urutkan, dan atur sub-menu).

* **Non-Goals**:
  * Tidak melakukan *redesign* atau perombakan tata letak (UI/UX) baru.
  * Tidak mengubah copywriting / pesan teks asli dari web lama.
  * Tidak menambahkan fitur transaksi e-commerce, checkout keranjang, atau payment gateway online.

---

### 3. System & Quality Evaluation

* **Extraction & Replication Strategy**:
  * Ekstraksi aset statis (gambar, stylesheet, teks asli) dari domain aktif [fixs.co.id](https://fixs.co.id).
  * Pemetaan ulang *anchor links* dan endpoint yang sebelumnya rusak atau tidak aktif.
* **Evaluation Strategy**:
  * **Visual Regression Testing**: Membandingkan layout dan styling halaman baru dengan halaman WordPress lama untuk memastikan kesamaan 1:1.
  * **Performance & Core Web Vitals**: Pengujian menggunakan Google Lighthouse dan PageSpeed Insights untuk memastikan FCP (*First Contentful Paint*) < 1.2s dan LCP (*Largest Contentful Paint*) < 2.0s.
  * **Cross-Browser & Mobile Responsiveness**: Pengujian kompatibilitas di Chrome, Safari, Edge, Firefox, dan resolusi layar mobile/tablet.

---

### 4. Technical Specifications

* **Architecture Overview**:
  * **Frontend**: HTML5 Semantik, Modern CSS/Tailwind/CSS3 Hardware-Accelerated Animations, dan Lightweight Vanilla/Alpine.js untuk interaktivitas 60fps.
  * **Backend & CMS**: PHP Backend modular (kompatibel dengan Apache/XAMPP dan shared hosting/cPanel) yang aman dan ringan untuk mengelola konten dinamis (Blog, Layanan, Portofolio Proyek, Pengaturan Umum).
  * **Data Storage**: Structured Database (MySQL/SQLite/JSON Flat-file) untuk menyimpan konten artikel dan konfigurasi CMS yang fleksibel.

* **Integration Points**:
  * **Contact & Lead Form**: Integrasi mailer / SMTP untuk notifikasi pengiriman pesan ke `support@fixs.co.id`.
  * **Direct Communication**: `tel:` handler untuk panggilan telepon dan `mailto:` handler untuk pengiriman email.

* **Security & Privacy**:
  * Proteksi halaman Admin CMS dengan autentikasi berbasis session, enkripsi password (bcrypt), dan token CSRF.
  * Sanitasi dan validasi input formulir untuk mencegah serangan XSS dan SQL Injection / Email Injection.
  * Konfigurasi SSL/HTTPS enforcement.

---

### 5. Risks & Roadmap

* **Phased Rollout**:
  * **Fase 1 (Aset & Struktur Statis 1:1)**:
    * Ekstraksi seluruh aset gambar, struktur konten, dan copywriting dari fixs.co.id.
    * Pembuatan halaman frontend statis (Home, About, Services, Blog, Contact).
  * **Fase 2 (Animasi, Interaktivitas & Perbaikan Broken Link)**:
    * Implementasi animasi 60fps (scroll trigger, transisi, hover).
    * Penyesuaian seluruh tombol CTA, phone triggers, dan form submission.
  * **Fase 3 (Integrasi CMS & Admin Panel)**:
    * Pembuatan portal login Admin dan modul manajemen konten (Home content, Services, Blog articles, Media).
  * **Fase 4 (Pengujian Kualitas & Handoff)**:
    * Uji performa Lighthouse, audit tautan, verifikasi fungsional, dan serah terima dokumen petunjuk admin.

* **Technical Risks & Mitigation**:
  * *Risiko*: Perbedaan timing transisi CSS/animasi dibanding plugin WordPress lama.
    * *Mitigasi*: Meneliti kurva bezier, duration, dan delay transisi CSS langsung dari website sumber dan mereproduksinya secara presisi.
  * *Risiko*: File gambar lama berukuran terlalu besar yang memperlambat loading.
    * *Mitigasi*: Konversi dan kompresi otomatis ke format modern (WebP) dengan tetap menjaga ketajaman visual.