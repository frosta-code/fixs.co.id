<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\MenuItem;
use App\Models\SiteSetting;
use App\Models\PageSection;
use App\Models\Service;
use App\Models\Project;
use App\Models\Testimonial;
use App\Models\BlogPost;
use Illuminate\Support\Facades\Hash;

class FixsDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Default Admin User
        User::firstOrCreate(
            ['email' => 'admin@fixs.co.id'],
            [
                'name' => 'Admin Fixs',
                'password' => Hash::make('admin123#fixs'),
            ]
        );

        // 2. Site General Settings
        $settings = [
            'site_name' => 'PT. Frosta Inti Kreasi',
            'site_tagline' => 'General Contractor & Infrastructure Solutions',
            'site_logo' => '/assets/images/FIXs-Landscape-ACC-1.png',
            'site_logo_white' => '/assets/images/FIXs-Landscape-Logo-White-web.png',
            'site_icon' => '/assets/images/cropped-FIXs-Square-Icon-BLACK-web-32x32.png',
            'company_address' => 'Palma One, Rasuna Said, Kuningan, Jakarta',
            'company_phone' => '(021) 7579 - 2500',
            'company_phone_clean' => '+622175792500',
            'company_email' => 'support@fixs.co.id',
            'company_whatsapp' => '+628123456789',
            'social_facebook' => 'https://facebook.com',
            'social_twitter' => 'https://twitter.com',
            'social_instagram' => 'https://instagram.com',
            'social_youtube' => 'https://youtube.com',
            'footer_about' => 'PT. Frosta Inti Kreasi adalah perusahaan kontraktor umum yang bergerak di bidang infrastruktur jalan, drainase, precast concrete, dan pembangunan fasilitas modern dengan standar kualitas terbaik.',
            'copyright_text' => 'Copyright © 2026 PT. Frosta Inti Kreasi. All Rights Reserved.'
        ];

        foreach ($settings as $key => $val) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $val, 'group' => 'general']);
        }

        // 3. Dynamic Nested Navigation Menu
        MenuItem::truncate();
        
        $homeMenu = MenuItem::create([
            'title' => 'Home',
            'url' => '/',
            'order' => 1,
            'target' => '_self',
            'is_active' => true,
        ]);

        $servicesMenu = MenuItem::create([
            'title' => 'Services',
            'url' => '/services',
            'order' => 2,
            'target' => '_self',
            'is_active' => true,
        ]);

        $blogMenu = MenuItem::create([
            'title' => 'Blog',
            'url' => '/blog',
            'order' => 3,
            'target' => '_self',
            'is_active' => true,
        ]);

        // Nested sub-menu for Blog
        MenuItem::create([
            'parent_id' => $blogMenu->id,
            'title' => 'Single Post',
            'url' => '/single-post',
            'order' => 1,
            'target' => '_self',
            'is_active' => true,
        ]);

        $aboutMenu = MenuItem::create([
            'title' => 'About',
            'url' => '/about',
            'order' => 4,
            'target' => '_self',
            'is_active' => true,
        ]);

        $contactMenu = MenuItem::create([
            'title' => 'Contact',
            'url' => '/contact-us',
            'order' => 5,
            'target' => '_self',
            'is_active' => true,
        ]);

        // 4. Page Sections (Home)
        PageSection::updateOrCreate(
            ['page' => 'home', 'section_key' => 'hero'],
            [
                'title' => 'SOLUSI KONSTRUKSI & INFRASTRUKTUR TERBAIK',
                'subtitle' => 'Membangun Masa Depan dengan Presisi, Kualitas Tinggi, dan Dedikasi Penuh.',
                'content' => 'PT. Frosta Inti Kreasi hadir sebagai kontraktor terkemuka dalam pengerjaan saluran drainase, pembangunan jalan raya, panel beton pracetak, dan proyek konstruksi komersial di seluruh wilayah Indonesia.',
                'image' => '/assets/images/header-main-scaled.jpg',
                'extra_data' => [
                    'cta_text' => 'GET A QUOTE',
                    'cta_link' => '/contact-us',
                    'learn_more_text' => 'LEARN MORE',
                    'learn_more_link' => '/about'
                ]
            ]
        );

        PageSection::updateOrCreate(
            ['page' => 'home', 'section_key' => 'overview'],
            [
                'title' => 'PT. FROSTA INTI KREASI',
                'subtitle' => 'Kami Mengutamakan Kekuatan Struktur, Ketepatan Waktu, dan Kepuasan Klien',
                'content' => 'Dengan pengalaman bertahun-tahun di industri konstruksi, tim ahli kami menerapkan standar keselamatan tinggi dan teknologi rekayasa modern untuk mewujudkan proyek infrastruktur yang kokoh dan tahan lama.',
                'image' => '/assets/images/about.jpg',
                'extra_data' => [
                    'skills' => [
                        ['label' => 'Konstruksi Beton Precast', 'percentage' => 90],
                        ['label' => 'Pembangunan Saluran & Drainase', 'percentage' => 95],
                        ['label' => 'Pekerjaan Jalan & Paving Block', 'percentage' => 88]
                    ]
                ]
            ]
        );

        PageSection::updateOrCreate(
            ['page' => 'home', 'section_key' => 'stats'],
            [
                'title' => 'PENCAPAIAN KAMI',
                'subtitle' => 'Bukti Dedikasi & Kualitas Kerja Kami',
                'extra_data' => [
                    ['number' => '150', 'suffix' => '+', 'label' => 'Proyek Selesai'],
                    ['number' => '50', 'suffix' => '+', 'label' => 'Mitra & Klien'],
                    ['number' => '100', 'suffix' => '%', 'label' => 'Komitmen Mutu'],
                    ['number' => '15', 'suffix' => '+', 'label' => 'Tahun Pengalaman Tim']
                ]
            ]
        );

        // 5. Services
        $services = [
            [
                'title' => 'Pembuatan Saluran dan Drainase',
                'slug' => 'pembuatan-saluran-dan-drainase',
                'short_description' => 'Pembangunan saluran air, u-ditch, box culvert, dan sistem drainase modern untuk pencegahan banjir dan kelancaran aliran air perkotaan serta industri.',
                'description' => 'Layanan pengerjaan sistem drainase terpadu menggunakan material beton bertulang standar SNI untuk menjamin daya tahan jangka panjang.',
                'icon' => 'fas fa-water',
                'image' => '/assets/images/Untitled-2-2.jpg',
                'percentage' => 95,
                'order' => 1
            ],
            [
                'title' => 'Pembangunan & Perbaikan Jalan',
                'slug' => 'pembangunan-dan-perbaikan-jalan',
                'short_description' => 'Pekerjaan pengaspalan hotmix, pengecoran jalan beton (rigid pavement), dan pemeliharaan jalan raya dengan alat berat modern.',
                'description' => 'Pembangunan infrastruktur transportasi jalan dengan kualitas pemadatan maksimal dan ketahanan beban tinggi.',
                'icon' => 'fas fa-road',
                'image' => '/assets/images/pemasangan-pavingblock-kota-1024x576.jpg',
                'percentage' => 90,
                'order' => 2
            ],
            [
                'title' => 'Pemasangan Panel Beton & Road Barrier',
                'slug' => 'pemasangan-panel-beton-dan-road-barrier',
                'short_description' => 'Pemasangan pagar panel beton precast, pembatas jalan (road barrier), dan retaining wall untuk keamanan area proyek dan jalan raya.',
                'description' => 'Pemasangan panel beton yang cepat, rapi, dan kokoh untuk pembatas lahan, kawasan industri, dan pengamanan perimeter.',
                'icon' => 'fas fa-shield-alt',
                'image' => '/assets/images/panel-beton.jpg',
                'percentage' => 92,
                'order' => 3
            ],
            [
                'title' => 'Pemasangan Paving Block & Hardscape',
                'slug' => 'pemasangan-paving-block-dan-hardscape',
                'short_description' => 'Pemasangan conblock/paving block berkualitas tinggi untuk area parkir, pedestrian, trotoar, dan lanskap perumahan.',
                'description' => 'Pola pemasangan presisi dengan daya serap air optimal dan daya tahan beban kendaraan.',
                'icon' => 'fas fa-th-large',
                'image' => '/assets/images/pemasangan-pavingblock-kota-1024x576.jpg',
                'percentage' => 88,
                'order' => 4
            ],
            [
                'title' => 'Konstruksi Gedung & Hunian Modern',
                'slug' => 'konstruksi-gedung-dan-hunian-modern',
                'short_description' => 'Pembangunan fasilitas gedung perkantoran, rumah tinggal modern, dan renovasi arsitektural dengan desain estetis.',
                'description' => 'Konstruksi bangunan berstandar keselamatan tinggi dengan manajemen mutu ketat dari tahap pondasi hingga finishing.',
                'icon' => 'fas fa-building',
                'image' => '/assets/images/49328-modern-home-e1652148410425.jpg',
                'percentage' => 89,
                'order' => 5
            ]
        ];

        foreach ($services as $srv) {
            Service::updateOrCreate(['slug' => $srv['slug']], $srv);
        }

        // 6. Projects / Portfolio
        $projects = [
            [
                'title' => 'Pemasangan Paving Block Perkotaan',
                'category' => 'Infrastruktur Jalan',
                'location' => 'Jakarta',
                'client' => 'Dinas Bina Marga',
                'image' => '/assets/images/pemasangan-pavingblock-kota-1024x576.jpg',
                'description' => 'Pekerjaan revitalisasi pedestrian dan trotoar perkotaan dengan paving block presisi tinggi.',
                'order' => 1
            ],
            [
                'title' => 'Pemasangan Pagar Panel Beton Precast',
                'category' => 'Precast Concrete',
                'location' => 'Jawa Barat',
                'client' => 'Kawasan Industri',
                'image' => '/assets/images/panel-beton.jpg',
                'description' => 'Pemasangan pagar panel beton setinggi 2.4 meter sepanjang 1.2 KM untuk perimeter keamanan kawasan.',
                'order' => 2
            ],
            [
                'title' => 'Pembangunan Hunian Mewah & Minimalis Modern',
                'category' => 'Konstruksi Gedung',
                'location' => 'Tangerang Selatan',
                'client' => 'Private Owner',
                'image' => '/assets/images/49328-modern-home-e1652148410425.jpg',
                'description' => 'Pembangunan cluster hunian kontemporer dengan finishing interior dan eksterior premium.',
                'order' => 3
            ],
            [
                'title' => 'Apartemen & Bangunan Bertingkat',
                'category' => 'Gedung Komersial',
                'location' => 'Jakarta Selatan',
                'client' => 'Pengembang Properti',
                'image' => '/assets/images/contemporary-design-living-houses-modern-luxury-apartments-buildings-e1652152622236.jpg',
                'description' => 'Struktur bertingkat dengan sistem keamanan dan fasilitas modern.',
                'order' => 4
            ]
        ];

        foreach ($projects as $prj) {
            Project::updateOrCreate(['title' => $prj['title']], $prj);
        }

        // 7. Testimonials
        $testimonials = [
            [
                'client_name' => 'Dina Ayu Lestari',
                'company_or_role' => 'Project Manager - Pemprov Kalbar',
                'feedback' => 'Kinerja tim PT. Frosta Inti Kreasi sangat profesional. Pengerjaan saluran drainase selesai tepat waktu dengan hasil mutu beton yang luar biasa kokoh.',
                'rating' => 5,
                'avatar' => '/assets/images/dinaayulestari-150x150.jpg',
                'order' => 1
            ],
            [
                'client_name' => 'Ahmad Syahrul',
                'company_or_role' => 'Site Supervisor - Proyek BNPB',
                'feedback' => 'Komunikasi dan koordinasi di lapangan sangat lancar. Penanganan proyek perbaikan jalan dan pembatas jalan sangat rapi dan presisi.',
                'rating' => 5,
                'avatar' => '/assets/images/ahmadsyahrul-150x150.jpg',
                'order' => 2
            ],
            [
                'client_name' => 'Yoga Pratama',
                'company_or_role' => 'Fasilitas & Sarana - RSUD Bobong',
                'feedback' => 'Sangat puas dengan hasil pemasangan paving block dan renovasi akses jalan. Tim bekerja disiplin dan menjaga kebersihan area proyek.',
                'rating' => 5,
                'avatar' => '/assets/images/yoga-150x150.jpg',
                'order' => 3
            ]
        ];

        foreach ($testimonials as $tst) {
            Testimonial::updateOrCreate(['client_name' => $tst['client_name']], $tst);
        }

        // 8. Blog Posts
        $posts = [
            [
                'title' => 'Pentingnya Sistem Drainase yang Efektif untuk Infrastruktur Perkotaan',
                'slug' => 'pentingnya-sistem-drainase-yang-efektif',
                'excerpt' => 'Drainase yang terencana dengan baik adalah kunci utama dalam mencegah genangan air dan menjaga ketahanan struktur jalan raya.',
                'content' => '<p>Sistem drainase merupakan salah satu komponen paling vital dalam perencanaan tata kota dan infrastruktur transportasi. Tanpa sistem pembuangan air yang memadai, air hujan dapat mengikis lapisan pondasi jalan dan menyebabkan kerusakan struktural parah dalam waktu singkat.</p><p>PT. Frosta Inti Kreasi mengedepankan penggunaan material precast u-ditch dan box culvert berstandar tinggi untuk memastikan aliran air mengalir optimal tanpa risiko penyumbatan atau keretakan dini.</p>',
                'category' => 'Infrastruktur',
                'image' => '/assets/images/Untitled-2-2.jpg',
                'author' => 'Admin Fixs',
                'published_at' => now()->subDays(5),
                'is_published' => true
            ],
            [
                'title' => 'Keunggulan Menggunakan Pagar Panel Beton Precast untuk Proyek Komersial',
                'slug' => 'keunggulan-pagar-panel-beton-precast',
                'excerpt' => 'Pagar panel beton pracetak menawarkan instalasi yang lebih cepat, efisiensi biaya, dan kekuatan perlindungan maksimal.',
                'content' => '<p>Pagar panel beton kini menjadi pilihan utama kontraktor dan pengembang properti. Dibandingkan dinding bata konvensional, panel beton diproduksi secara presisi di pabrik dengan campuran beton mutu tinggi sehingga hasilnya seragam dan sangat tahan cuaca ekstrem.</p><p>Kecepatan pemasangan di lokasi juga jauh lebih hemat waktu, sehingga proyek pengamanan kawasan dapat diselesaikan dalam hitungan hari.</p>',
                'category' => 'Konstruksi',
                'image' => '/assets/images/panel-beton.jpg',
                'author' => 'Admin Fixs',
                'published_at' => now()->subDays(12),
                'is_published' => true
            ]
        ];

        foreach ($posts as $pst) {
            BlogPost::updateOrCreate(['slug' => $pst['slug']], $pst);
        }
    }
}

