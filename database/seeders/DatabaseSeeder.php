<?php

namespace Database\Seeders;

use App\Models\Aspiration;
use App\Models\Event;
use App\Models\Post;
use App\Models\Program;
use App\Models\SiteProfile;
use App\Models\UmkmPartner;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@peka.or.id'],
            [
                'name' => 'Admin Pusat PEKA',
                'password' => Hash::make('peka2026'),
                'role' => 'super_admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $profiles = [
            [
                'key' => 'party_identity',
                'eyebrow' => 'PARTAI EKONOMI KERAKYATAN',
                'title' => 'PEKA — Partai Ekonomi Kerakyatan',
                'subtitle' => 'Rakyat Berdaya, Ekonomi Berjaya.',
                'content' => 'Platform politik ekonomi kerakyatan modern yang berpihak pada UMKM, pengusaha komersial, dan perintis usaha di seluruh Indonesia.',
                'items' => [
                    ['label' => 'Nama Resmi', 'value' => 'PEKA (Partai Ekonomi Kerakyatan)'],
                    ['label' => 'Slogan Utama', 'value' => 'Rakyat Berdaya, Ekonomi Berjaya.'],
                    ['label' => 'Email Resmi', 'value' => 'halo@peka.or.id'],
                    ['label' => 'WhatsApp Center', 'value' => '+62 811-2026-7352'],
                    ['label' => 'Sekretariat', 'value' => 'Jl. Ekonomi Kerakyatan No. 45, Jakarta Selatan'],
                ],
                'sort_order' => 1,
            ],
            [
                'key' => 'who_are_we',
                'eyebrow' => 'WHO ARE WE?',
                'title' => 'KENALAN DULU, YUK!',
                'subtitle' => 'Dekat dengan pelaku usaha, nyata dalam pemberdayaan.',
                'content' => "PEKA atau Partai Ekonomi Kerakyatan adalah partai yang membawa semangat ekonomi kerakyatan dengan fokus pada pemberdayaan UMKM dan pengusaha lokal.\nKami percaya bahwa setiap masyarakat berhak memiliki kesempatan yang sama untuk berkembang secara ekonomi.",
                'items' => [
                    'Berpihak pada pelaku UMKM & pengusaha lokal',
                    'Kesempatan berkembang yang setara untuk semua',
                    'Energi kolaborasi lintas generasi & komunitas usaha',
                ],
                'sort_order' => 2,
            ],
            [
                'key' => 'ideology',
                'eyebrow' => 'OUR IDEOLOGY',
                'title' => 'APA YANG KAMI PERCAYAI?',
                'subtitle' => 'Nasionalisme Ekonomi Berbasis Ekonomi Kerakyatan.',
                'content' => "PEKA berlandaskan ideologi Nasionalisme Ekonomi Berbasis Ekonomi Kerakyatan.\nArtinya, pembangunan ekonomi harus melibatkan kekuatan masyarakat sendiri, memberikan ruang bagi usaha lokal, serta menciptakan ekonomi yang mandiri dan berkeadilan.",
                'items' => [
                    'Kekuatan masyarakat sebagai motor utama ekonomi',
                    'Ruang tumbuh adil bagi produk & usaha lokal',
                    'Ekonomi nasional yang mandiri dan berkeadilan',
                ],
                'sort_order' => 3,
            ],
            [
                'key' => 'vision',
                'eyebrow' => 'OUR VISION (VISI)',
                'title' => 'APA TUJUAN KAMI?',
                'subtitle' => 'Arah masa depan ekonomi kerakyatan Indonesia.',
                'content' => 'Mewujudkan ekonomi kerakyatan yang mandiri, inklusif, dan berdaya saing melalui pemberdayaan UMKM serta pemanfaatan teknologi digital.',
                'items' => [
                    'Mandiri dalam produksi & rantai pasok lokal',
                    'Inklusif bagi perintis usaha & komunitas daerah',
                    'Berdaya saing lewat adopsi teknologi digital',
                ],
                'sort_order' => 4,
            ],
            [
                'key' => 'mission',
                'eyebrow' => 'OUR MISSION (MISI)',
                'title' => 'APA YANG KAMI PERJUANGKAN?',
                'subtitle' => 'Empat pilar aksi nyata untuk usaha lokal naik kelas.',
                'content' => 'Misi PEKA diterjemahkan ke dalam langkah konkret yang menyentuh langsung kebutuhan perintis usaha, UMKM, dan pengusaha komersial.',
                'items' => [
                    'Mendorong UMKM agar mampu berkembang dan bersaing.',
                    'Memperluas akses pasar bagi produk lokal.',
                    'Meningkatkan kemampuan digital pelaku usaha.',
                    'Membangun kolaborasi untuk memperkuat ekonomi masyarakat.',
                ],
                'sort_order' => 5,
            ],
            [
                'key' => 'focus',
                'eyebrow' => 'OUR FOCUS',
                'title' => 'KENAPA UMKM?',
                'subtitle' => 'Digitalisasi sebagai jembatan peluang baru.',
                'content' => "UMKM memiliki peran penting dalam perekonomian masyarakat. Namun, masih banyak pelaku usaha yang menghadapi keterbatasan akses pasar, teknologi, dan pengembangan usaha.\nPEKA ingin menjadikan digitalisasi sebagai salah satu jalan untuk membuka lebih banyak peluang bagi UMKM.",
                'items' => [
                    ['label' => 'Tantangan Utama', 'value' => 'Akses pasar terbatas, literasi teknologi, dan pengembangan kapasitas usaha'],
                    ['label' => 'Solusi PEKA', 'value' => 'Digitalisasi, perluasan pasar lokal, edukasi bisnis, dan jejaring kolaborasi'],
                ],
                'sort_order' => 6,
            ],
            [
                'key' => 'closing_cta',
                'eyebrow' => 'EKONOMI KUAT, RAKYAT BERDAYA!',
                'title' => 'Saatnya Usaha Lokal Naik Kelas!',
                'subtitle' => 'Rakyat Berdaya, Ekonomi Berjaya.',
                'content' => "Kami percaya perubahan ekonomi dimulai dari kesempatan yang diberikan kepada masyarakat untuk tumbuh dan berkembang.\nBersama PEKA, saatnya usaha lokal naik kelas dan ekonomi kerakyatan semakin kuat.",
                'items' => null,
                'sort_order' => 7,
            ],
            [
                'key' => 'ruang_peka',
                'eyebrow' => 'RUANG PEKA',
                'title' => 'Dari Aspirasi, Menjadi Aksi.',
                'subtitle' => 'Sampaikan suara, ide kebijakan, atau kendala usahamu langsung ke tim PEKA.',
                'content' => 'Setiap aspirasi yang masuk di Ruang PEKA akan dicatat, ditinjau secara terbuka, dan dihubungkan ke program aksi nyata PEKA Digitalisasi, PEKA Market, PEKA Edukasi, maupun PEKA Connect.',
                'items' => null,
                'sort_order' => 8,
            ],
        ];

        foreach ($profiles as $profile) {
            SiteProfile::updateOrCreate(['key' => $profile['key']], $profile);
        }

        $programsData = [
            [
                'name' => 'PEKA Digitalisasi',
                'slug' => 'peka-digitalisasi',
                'badge' => 'Go-Digital',
                'tagline' => 'Transformasi operasional usaha dari manual ke ekosistem digital.',
                'description' => 'Pendampingan adopsi teknologi praktis bagi UMKM dan perintis usaha: mulai dari pencatatan keuangan digital, QRIS & pembayaran non-tunai, katalog online, hingga optimasi media sosial dan AI untuk produktivitas bisnis.',
                'benefits' => [
                    'Audit kesiapan digital usaha secara gratis',
                    'Setup katalog WhatsApp Business & landing page mikro',
                    'Integrasi pembukuan kasir & pembayaran QRIS',
                ],
                'target_audience' => 'Perintis Usaha & UMKM Tahap Awal',
                'icon' => 'cpu',
                'accent_color' => 'blue',
                'sort_order' => 1,
            ],
            [
                'name' => 'PEKA Market',
                'slug' => 'peka-market',
                'badge' => 'Akses Pasar',
                'tagline' => 'Memperluas jangkauan produk lokal ke pasar nasional dan digital.',
                'description' => 'Etalase kurasi produk lokal dan jembatan distribusi B2B maupun B2C. PEKA Market membantu pelaku UMKM terhubung dengan pembeli komersial, reseller, marketplace, dan bazar ekonomi kerakyatan di berbagai kota.',
                'benefits' => [
                    'Masuk Direktori Etalase Produk Lokal PEKA',
                    'Kurasi & pendampingan foto produk + kemasan siap jual',
                    'Business matching dengan pengusaha komersial & ritel',
                ],
                'target_audience' => 'UMKM Produktif & Pengusaha Lokal',
                'icon' => 'shopping-bag',
                'accent_color' => 'yellow',
                'sort_order' => 2,
            ],
            [
                'name' => 'PEKA Edukasi',
                'slug' => 'peka-edukasi',
                'badge' => 'Skill & Inkubasi',
                'tagline' => 'Meningkatkan kapasitas bisnis dan literasi digital pelaku usaha.',
                'description' => 'Kelas intensif, bootcamp akhir pekan, dan modul praktis mengenai strategi pricing, branding Gen-Z, pemasaran konten pendek, legalitas usaha (NIB/PIRT/Halal), serta manajemen arus kas agar bisnis tahan banting.',
                'benefits' => [
                    'Bootcamp rutin bersama praktisi & mentor industri',
                    'Klinik konsultasi legalitas usaha (NIB, Halal, HAKI)',
                    'Akses modul video & template keuangan UMKM',
                ],
                'target_audience' => 'Perintis Usaha, Mahasiswa & Pelaku UMKM',
                'icon' => 'academic-cap',
                'accent_color' => 'cyan',
                'sort_order' => 3,
            ],
            [
                'name' => 'PEKA Connect',
                'slug' => 'peka-connect',
                'badge' => 'Kolaborasi',
                'tagline' => 'Membangun jejaring kolaborasi antar UMKM, mentor, dan pengusaha.',
                'description' => 'Ekosistem komunitas dan forum temu bisnis lintas skala: mempertemukan perintis usaha dengan pengusaha komersial berpengalaman, penyedia bahan baku lokal, hingga mitra logistik dan pembiayaan.',
                'benefits' => [
                    'Forum temu bisnis & networking antar pelaku usaha',
                    'Program kemitraan rantai pasok sesama anggota',
                    'Akses klinik konsultasi pembiayaan & permodalan sehat',
                ],
                'target_audience' => 'Pengusaha Komersial, Komunitas & Mitra UMKM',
                'icon' => 'users',
                'accent_color' => 'indigo',
                'sort_order' => 4,
            ],
        ];

        $programs = [];
        foreach ($programsData as $item) {
            $programs[$item['slug']] = Program::updateOrCreate(['slug' => $item['slug']], $item);
        }

        $postsData = [
            [
                'user_id' => $admin->id,
                'title' => 'PEKA Luncurkan Gerakan Nasionalisasi Digital UMKM di 15 Kota',
                'slug' => 'peka-luncurkan-gerakan-digital-umkm-15-kota',
                'category' => 'Berita Partai',
                'excerpt' => 'Melalui PEKA Digitalisasi dan PEKA Market, Partai Ekonomi Kerakyatan menargetkan 10.000 pelaku usaha lokal terhubung ke ekosistem pemasaran digital tahun ini.',
                'content' => "Partai Ekonomi Kerakyatan (PEKA) resmi menggerakkan program kolaborasi digitalisasi UMKM secara serentak di 15 kota sebagai bagian dari komitmen mewujudkan ekonomi kerakyatan yang mandiri, inklusif, dan berdaya saing.\n\nProgram ini menggabungkan pendampingan teknis langsung di lapangan dengan akses kurasi produk lokal agar pelaku usaha tidak sekadar hadir di internet, tetapi benar-benar menghasilkan transaksi yang berkelanjutan.\n\n\"Setiap masyarakat berhak memiliki kesempatan yang sama untuk berkembang secara ekonomi. Digitalisasi bukan hanya milik korporasi besar, tapi harus menjadi senjata utama warung, pengrajin, petani muda, dan perintis usaha lokal,\" tegas tim inisiator PEKA.\n\nMelalui empat pilar gerakan—PEKA Digitalisasi, PEKA Market, PEKA Edukasi, dan PEKA Connect—pelaku usaha dapat mendaftarkan profil bisnisnya sekaligus menyampaikan kebutuhan riil melalui kanal Ruang PEKA.",
                'status' => 'published',
                'is_featured' => true,
                'views_count' => 428,
                'published_at' => now()->subDays(1),
            ],
            [
                'user_id' => $admin->id,
                'title' => 'Dari Dapur Rumah ke Rak Ritel Modern: Kisah Kopi & Camilan Lokal Mitra PEKA',
                'slug' => 'dari-dapur-rumah-ke-rak-ritel-modern-mitra-peka',
                'category' => 'Kisah UMKM',
                'excerpt' => 'Bagaimana perintis usaha kuliner lokal menaikkan omzet 3x lipat setelah membenahi kemasan, pembukuan kas, dan katalog digital melalui PEKA Market.',
                'content' => "Banyak produk lokal memiliki cita rasa unggulan, namun terkendala kemasan, pencatatan keuangan, dan akses masuk ke jaringan ritel komersial.\n\nMelalui sesi kurasi PEKA Market dan pendampingan PEKA Edukasi, puluhan pelaku kuliner rumahan mendapatkan bimbingan langsung mengenai standar pelabelan, perhitungan HPP yang sehat, serta pembuatan katalog B2B.\n\nHasilnya, dalam tiga bulan pendampingan, para mitra mulai masuk ke jaringan toko oleh-oleh dan kedai kopi lokal di wilayah Jabodetabek dan Bandung Raya. Kolaborasi antarpelaku usaha lokal membuktikan bahwa ketika diberi ruang dan kesempatan, UMKM mampu bersaing dengan produk impor sekalipun.",
                'status' => 'published',
                'is_featured' => false,
                'views_count' => 295,
                'published_at' => now()->subDays(3),
            ],
            [
                'user_id' => $admin->id,
                'title' => '5 Langkah Praktis Digitalisasi UMKM untuk Perintis Usaha Pemula',
                'slug' => '5-langkah-praktis-digitalisasi-umkm-perintis-usaha',
                'category' => 'Edukasi Bisnis',
                'excerpt' => 'Panduan ringkas membangun fondasi digital bisnis tanpa modal besar: dari Google Business Profile, QRIS, hingga katalog WhatsApp yang rapi.',
                'content' => "Memulai digitalisasi usaha sering kali terasa rumit bagi perintis usaha baru. Padahal, langkah paling berdampak bisa dimulai dari hal sederhana dan berbiaya nol.\n\n1. Klaim dan lengkapi profil lokasi usaha agar mudah ditemukan konsumen sekitar.\n2. Pisahkan rekening usaha dan aktifkan pembayaran digital seperti QRIS.\n3. Rapikan katalog produk dengan foto pencahayaan alami dan deskripsi harga transparan.\n4. Catat setiap pemasukan dan pengeluaran harian menggunakan aplikasi kasir sederhana.\n5. Bangun komunitas pelanggan tetap dan ikuti jejaring kolaborasi seperti PEKA Connect.\n\nJika kamu butuh pendampingan langsung untuk mempraktikkan kelima langkah ini, daftarkan usahamu di direktori PEKA atau ikuti kelas PEKA Edukasi terdekat.",
                'status' => 'published',
                'is_featured' => false,
                'views_count' => 362,
                'published_at' => now()->subDays(5),
            ],
            [
                'user_id' => $admin->id,
                'title' => 'Membaca Arah Nasionalisme Ekonomi Kerakyatan di Era Ekonomi Digital',
                'slug' => 'nasionalisme-ekonomi-kerakyatan-di-era-digital',
                'category' => 'Kebijakan Ekonomi',
                'excerpt' => 'Mengapa kebijakan ekonomi harus memberi ruang adil bagi pelaku lokal di tengah gempuran platform global dan arus barang impor.',
                'content' => "Nasionalisme Ekonomi Berbasis Ekonomi Kerakyatan berarti memastikan nilai tambah ekonomi berputar dan dinikmati oleh masyarakat sendiri.\n\nDi era platform digital, tantangan terbesar UMKM bukan hanya kualitas produk, melainkan ketimpangan visibilitas algoritma dan akses permodalan. PEKA mendorong ekosistem kebijakan dan gerakan akar rumput yang melindungi usaha lokal sekaligus meningkatkan daya saingnya melalui teknologi.\n\nEkonomi yang kuat lahir dari jutaan pelaku usaha kecil yang naik kelas bersama, bukan dari monopoli segelintir pihak.",
                'status' => 'published',
                'is_featured' => false,
                'views_count' => 214,
                'published_at' => now()->subDays(8),
            ],
            [
                'user_id' => $admin->id,
                'title' => 'Ruang PEKA Gelar Forum Serap Aspirasi Pengusaha Muda & Perintis Usaha',
                'slug' => 'ruang-peka-gelar-forum-serap-aspirasi-pengusaha-muda',
                'category' => 'Agenda & Aksi',
                'excerpt' => 'Lebih dari 120 aspirasi terkait izin usaha, akses pasar daerah, dan pelatihan konten digital ditindaklanjuti dalam peta aksi PEKA.',
                'content' => "Mengusung semangat 'Dari Aspirasi, Menjadi Aksi', tim Ruang PEKA mempertemukan perintis usaha Gen-Z, pelaku UMKM kuliner, serta pengusaha komersial dalam satu forum diskusi terbuka.\n\nTiga isu utama yang paling banyak disuarakan adalah kemudahan perizinan produk pangan mikro, biaya logistik antar-pulau bagi produk lokal, serta kebutuhan mentor pemasaran digital.\n\nSeluruh masukan kini dapat dipantau status tindak lanjutnya secara transparan melalui papan aspirasi publik Ruang PEKA di website resmi ini.",
                'status' => 'published',
                'is_featured' => false,
                'views_count' => 189,
                'published_at' => now()->subDays(11),
            ],
        ];

        foreach ($postsData as $post) {
            Post::updateOrCreate(['slug' => $post['slug']], $post);
        }

        $aspirationsData = [
            [
                'sender_name' => 'Raka Pratama',
                'business_name' => 'Kopi Seduh Nusantara',
                'business_type' => 'Pelaku UMKM',
                'city' => 'Bandung',
                'contact_whatsapp' => '081234560001',
                'category' => 'Akses Pasar',
                'title' => 'Butuh Jembatan Masuk ke Kafe & Minimarket Lokal',
                'message' => 'Produk biji kopi sangrai kami sudah punya PIRT dan kemasan modern, tapi masih kesulitan menembus kurasi gerai ritel komersial di kota besar. Semoga PEKA Market bisa memfasilitasi temu bisnis langsung.',
                'status' => 'dalam_aksi',
                'admin_response' => 'Terima kasih Kang Raka! Tim PEKA Market sedang menjadwalkan kurasi batch berikutnya bulan depan dan menghubungkan brand kopi lokal dengan jaringan hotel & ritel mitra PEKA Connect.',
                'upvotes' => 47,
                'is_public' => true,
            ],
            [
                'sender_name' => 'Nadia Kusuma',
                'business_name' => 'LokalKriya Studio',
                'business_type' => 'Perintis Usaha',
                'city' => 'Yogyakarta',
                'contact_whatsapp' => '081234560002',
                'category' => 'Digitalisasi',
                'title' => 'Pelatihan Foto Produk & Konten TikTok/Reels untuk Pengrajin',
                'message' => 'Banyak perajin anyaman di daerah kami punya produk bagus tapi belum paham cara bikin video pendek dan live commerce. Sangat butuh workshop praktik langsung pakai HP saja.',
                'status' => 'selesai',
                'admin_response' => 'Sudah terealisasi dalam modul Bootcamp PEKA Edukasi seri Konten HP-Only! Jadwal sesi lanjutan wilayah DIY sudah tayang di menu Agenda.',
                'upvotes' => 63,
                'is_public' => true,
            ],
            [
                'sender_name' => 'Hendra Wijaya',
                'business_name' => 'CV Agro Sejahtera',
                'business_type' => 'Pengusaha Komersial',
                'city' => 'Surabaya',
                'contact_whatsapp' => '081234560003',
                'category' => 'Kolaborasi',
                'title' => 'Siap Jadi Mitra Offtaker Bahan Baku Pertanian Lokal',
                'message' => 'Kami mencari petani dan UMKM olahan pangan di Jawa Timur untuk kolaborasi suplai bahan baku kemasan berkelanjutan. Harapannya bisa disambungkan lewat PEKA Connect.',
                'status' => 'ditinjau',
                'admin_response' => 'Tim PEKA Connect telah mencatat penawaran kemitraan Anda dan sedang mencocokkan dengan daftar UMKM sektor Pertanian & Agro yang terverifikasi.',
                'upvotes' => 35,
                'is_public' => true,
            ],
            [
                'sender_name' => 'Siti Aminah',
                'business_name' => 'Dapur Mbok Siti',
                'business_type' => 'Pelaku UMKM',
                'city' => 'Semarang',
                'contact_whatsapp' => '081234560004',
                'category' => 'Regulasi UMKM',
                'title' => 'Pendampingan Pengurusan Sertifikasi Halal & NIB Gratis',
                'message' => 'Banyak ibu-ibu pelaku kuliner rumahan bingung alur pendaftaran NIB dan sertifikasi halal self-declare. Mohon ada klinik pendampingan keliling.',
                'status' => 'dalam_aksi',
                'admin_response' => 'Klinik Legalitas UMKM PEKA Edukasi hadir setiap Sabtu secara online dan tatap muka bergilir di sentra UMKM.',
                'upvotes' => 52,
                'is_public' => true,
            ],
            [
                'sender_name' => 'Dimas Ardiansyah',
                'business_name' => 'RintisTech POS',
                'business_type' => 'Perintis Usaha',
                'city' => 'Jakarta Selatan',
                'contact_whatsapp' => '081234560005',
                'category' => 'Edukasi & Mentoring',
                'title' => 'Mentoring Pricing & Keuangan untuk Founder Baru',
                'message' => 'Banyak usaha baru ramai orderan tapi tetap boncos karena salah hitung margin dan biaya iklan. Perlu kelas khusus bedah arus kas UMKM.',
                'status' => 'baru',
                'admin_response' => null,
                'upvotes' => 24,
                'is_public' => true,
            ],
        ];

        if (Aspiration::count() === 0) {
            foreach ($aspirationsData as $item) {
                Aspiration::create($item);
            }
        }

        $partnersData = [
            [
                'program_id' => $programs['peka-market']->id,
                'business_name' => 'Kopi Seduh Nusantara',
                'owner_name' => 'Raka Pratama',
                'business_scale' => 'UMKM Mikro/Kecil',
                'sector' => 'Kuliner & F&B',
                'city' => 'Bandung',
                'whatsapp' => '081234560001',
                'instagram_or_web' => '@kopiseduh.id',
                'description' => 'Roastery kopi arabika Priangan dengan kemasan ramah lingkungan untuk pasar kafe dan oleh-oleh.',
                'status' => 'featured',
            ],
            [
                'program_id' => $programs['peka-digitalisasi']->id,
                'business_name' => 'LokalKriya Studio',
                'owner_name' => 'Nadia Kusuma',
                'business_scale' => 'Perintis Usaha',
                'sector' => 'Fashion & Kriya',
                'city' => 'Yogyakarta',
                'whatsapp' => '081234560002',
                'instagram_or_web' => '@lokalkriya.studio',
                'description' => 'Tas dan dekorasi rumah berbahan anyaman mendong dan tenun pengrajin lokal Yogyakarta.',
                'status' => 'featured',
            ],
            [
                'program_id' => $programs['peka-connect']->id,
                'business_name' => 'CV Agro Sejahtera',
                'owner_name' => 'Hendra Wijaya',
                'business_scale' => 'Pengusaha Komersial',
                'sector' => 'Pertanian & Agro',
                'city' => 'Surabaya',
                'whatsapp' => '081234560003',
                'instagram_or_web' => 'agrosejahtera.co.id',
                'description' => 'Distributor dan mitra offtaker hasil tani serta olahan rempah kering Nusantara skala komersial.',
                'status' => 'verified',
            ],
            [
                'program_id' => $programs['peka-edukasi']->id,
                'business_name' => 'Dapur Mbok Siti',
                'owner_name' => 'Siti Aminah',
                'business_scale' => 'UMKM Mikro/Kecil',
                'sector' => 'Kuliner & F&B',
                'city' => 'Semarang',
                'whatsapp' => '081234560004',
                'instagram_or_web' => '@dapurmboksiti',
                'description' => 'Produsen sambal kemasan dan lauk siap saji rumahan bersertifikat halal tanpa pengawet.',
                'status' => 'verified',
            ],
            [
                'program_id' => $programs['peka-digitalisasi']->id,
                'business_name' => 'KreatifHub Indonesia',
                'owner_name' => 'Bagas Mahendra',
                'business_scale' => 'Perintis Usaha',
                'sector' => 'Jasa & Kreatif',
                'city' => 'Malang',
                'whatsapp' => '081234560006',
                'instagram_or_web' => '@kreatifhub.mlg',
                'description' => 'Agensi micro-branding dan desain kemasan terjangkau khusus UMKM dan startup daerah.',
                'status' => 'verified',
            ],
            [
                'program_id' => $programs['peka-market']->id,
                'business_name' => 'Sinar Niaga Mandiri',
                'owner_name' => 'Dewi Lestari',
                'business_scale' => 'Pengusaha Komersial',
                'sector' => 'Perdagangan',
                'city' => 'Makassar',
                'whatsapp' => '081234560007',
                'instagram_or_web' => '@sinarniaga.id',
                'description' => 'Jaringan grosir dan distribusi produk makanan ringan lokal untuk kawasan Indonesia Timur.',
                'status' => 'featured',
            ],
        ];

        if (UmkmPartner::count() === 0) {
            foreach ($partnersData as $partner) {
                UmkmPartner::create($partner);
            }
        }

        $eventsData = [
            [
                'program_id' => $programs['peka-digitalisasi']->id,
                'title' => 'Bootcamp Go-Digital UMKM: Bikin Katalog & QRIS dalam 2 Jam',
                'slug' => 'bootcamp-go-digital-umkm-katalog-qris',
                'event_type' => 'Workshop Digital',
                'location' => 'Online via Zoom & YouTube Live',
                'event_date' => now()->addDays(6)->setTime(19, 0),
                'quota' => 250,
                'description' => 'Sesi praktik langsung membuat katalog digital rapi, setup WhatsApp Business, serta aktivasi QRIS agar UMKM siap terima transaksi non-tunai.',
                'registration_link' => '#gabung-umkm',
                'is_published' => true,
            ],
            [
                'program_id' => $programs['peka-connect']->id,
                'title' => 'Temu Bisnis PEKA Connect: UMKM Bertemu Pengusaha Komersial',
                'slug' => 'temu-bisnis-peka-connect-umkm-pengusaha',
                'event_type' => 'Temu UMKM',
                'location' => 'Co-Working Space Hub, Jakarta Selatan',
                'event_date' => now()->addDays(12)->setTime(14, 0),
                'quota' => 100,
                'description' => 'Business matching antara produsen lokal terkurasi dengan buyer ritel, distributor, dan mitra rantai pasok nasional.',
                'registration_link' => '#gabung-umkm',
                'is_published' => true,
            ],
            [
                'program_id' => $programs['peka-edukasi']->id,
                'title' => 'Klinik Legalitas & Branding Gen-Z untuk Perintis Usaha',
                'slug' => 'klinik-legalitas-branding-genz-perintis-usaha',
                'event_type' => 'Talkshow Ekonomi',
                'location' => 'Creative Center, Bandung',
                'event_date' => now()->addDays(18)->setTime(10, 0),
                'quota' => 120,
                'description' => 'Pendampingan pengurusan NIB gratis di tempat plus bedah strategi konten media sosial yang relatable bagi target pasar muda.',
                'registration_link' => '#gabung-umkm',
                'is_published' => true,
            ],
        ];

        foreach ($eventsData as $event) {
            Event::updateOrCreate(['slug' => $event['slug']], $event);
        }
    }
}
