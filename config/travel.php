<?php

return [
    'name' => 'Jalisa Travel',
    'wa_number' => env('WHATSAPP_NUMBER', '6281234567890'),
    'email' => env('TRAVEL_EMAIL', 'halo@jalisatravel.id'),
    'tagline' => 'Perjalanan Nyaman, Penjemputan Tepat Waktu di Jabodetabek',
    'address' => 'Jakarta, Indonesia',
    'hours' => 'Senin - Minggu, 24 Jam',
    'maps_url' => 'https://maps.google.com/?q=Jakarta,Indonesia',

    'socials' => [
        ['label' => 'Instagram', 'url' => 'https://instagram.com', 'icon' => 'instagram'],
        ['label' => 'Facebook', 'url' => 'https://facebook.com', 'icon' => 'facebook'],
        ['label' => 'TikTok', 'url' => 'https://tiktok.com', 'icon' => 'tiktok'],
        ['label' => 'YouTube', 'url' => 'https://youtube.com', 'icon' => 'youtube'],
    ],

    'stats' => [
        ['value' => '500+', 'label' => 'Pelanggan Puas'],
        ['value' => '24 Jam', 'label' => 'Siap Melayani'],
        ['value' => '50+', 'label' => 'Unit Armada'],
        ['value' => '4.9/5', 'label' => 'Rating Pelanggan'],
    ],

    'advantages' => [
        [
            'title' => 'Tepat Waktu',
            'description' => 'Driver kami datang sesuai jadwal. Anda tidak perlu menunggu lama, perjalanan lebih tenang.',
            'icon' => 'clock',
        ],
        [
            'title' => 'Driver Profesional',
            'description' => 'Driver berpengalaman, ramah, dan memahami rute Jabodetabek serta destinasi wisata favorit.',
            'icon' => 'driver',
        ],
        [
            'title' => 'Armada Bersih',
            'description' => 'Semua unit dirawat rutin, wangi, nyaman, dan didesain untuk perjalanan jauh maupun city tour.',
            'icon' => 'sparkle',
        ],
        [
            'title' => 'Harga Terjangkau',
            'description' => 'Harga transparan tanpa biaya tersembunyi. Bisa request penawaran khusus untuk rombongan.',
            'icon' => 'wallet',
        ],
    ],

    'services' => [
        [
            'title' => 'Penjemputan Bandara',
            'description' => 'Antar jemput Soekarno-Hatta, Halim, hingga bandara internasional dengan jadwal yang menyesuaikan penerbangan Anda.',
            'icon' => 'plane',
        ],
        [
            'title' => 'Private Tour',
            'description' => 'Wisata Puncak, Bandung, Anyer, dan destinasi lain dengan driver pribadi sepanjang hari.',
            'icon' => 'compass',
        ],
        [
            'title' => 'Drop Off Antar Kota',
            'description' => 'Perjalanan luar kota yang nyaman dengan tarif jelas dan armada siap jalan kapan saja.',
            'icon' => 'route',
        ],
        [
            'title' => 'Sewa Harian',
            'description' => 'Sewa mobil plus driver harian untuk kebutuhan bisnis, keluarga, maupun acara resmi.',
            'icon' => 'calendar',
        ],
        [
            'title' => 'Antar Jemput Karyawan',
            'description' => 'Solusi transportasi rutin perusahaan dengan jadwal dan rute yang bisa disesuaikan.',
            'icon' => 'users',
        ],
        [
            'title' => 'Paket Wisata Keluarga',
            'description' => 'Liburan keluarga tanpa ribet: kendaraan, driver, dan itinerary fleksibel dalam satu paket.',
            'icon' => 'umbrella',
        ],
    ],

    'cars' => [
        [
            'name' => 'Toyota Avanza',
            'capacity' => '6 Penumpang',
            'price' => 350000,
            'image' => 'images/cars/avanza.svg',
            'description' => 'Pilihan hemat dan lincah untuk perjalanan dalam kota maupun drop off.',
            'features' => ['AC', 'Audio', 'Driver'],
        ],
        [
            'name' => 'Toyota Innova Reborn',
            'capacity' => '7 Penumpang',
            'price' => 500000,
            'image' => 'images/cars/innova.svg',
            'description' => 'Kabupaten lega dengan kenyamanan ekstra untuk keluarga dan perjalanan jauh.',
            'features' => ['AC', 'Audio', 'Driver', 'Bagasi Luas'],
        ],
        [
            'name' => 'Toyota Hiace Commuter',
            'capacity' => '14 Penumpang',
            'price' => 900000,
            'image' => 'images/cars/hiace.svg',
            'description' => 'Andalan rombongan kecil untuk tour, kantor, dan antar jemput bersama.',
            'features' => ['AC', 'Audio', 'Driver', 'Bagasi Luas'],
        ],
        [
            'name' => 'Toyota Alphard',
            'capacity' => '6 Penumpang',
            'price' => 1500000,
            'image' => 'images/cars/alphard.svg',
            'description' => 'Kemewahan dan privasi untuk tamu VIP, wedding, dan perjalanan bisnis.',
            'features' => ['AC', 'Audio', 'Driver', 'Premium Interior'],
        ],
        [
            'name' => 'Isuzu Elf Long',
            'capacity' => '19 Penumpang',
            'price' => 1200000,
            'image' => 'images/cars/elf.svg',
            'description' => 'Kapasitas besar untuk rombongan wisata, keluarga besar, dan acara grup.',
            'features' => ['AC', 'Audio', 'Driver', 'Bagasi Luas'],
        ],
    ],

    'packages' => [
        ['name' => 'Transfer Bandara', 'price' => 250000, 'desc' => 'Soekarno-Hatta / Halim', 'highlight' => false],
        ['name' => 'Full Day 12 Jam', 'price' => 700000, 'desc' => 'Bebas ke mana saja dalam Jabodetabek', 'highlight' => true],
        ['name' => 'Private Tour Puncak', 'price' => 900000, 'desc' => 'Full day + driver + BBM', 'highlight' => false],
        ['name' => 'Private Tour Bandung', 'price' => 1200000, 'desc' => 'Full day + driver + BBM + tol', 'highlight' => false],
    ],

    'testimonials' => [
        [
            'name' => 'Rina Wijaya',
            'role' => 'Pelanggan Setia',
            'rating' => 5,
            'message' => 'Driver datang tepat waktu dan sangat ramah. Mobil bersih dan wangi. Perjalanan ke Bandara Soekarno-Hatta jadi sangat nyaman.',
        ],
        [
            'name' => 'Dimas Pratama',
            'role' => 'Manager Perusahaan',
            'rating' => 5,
            'message' => 'Sudah beberapa kali pakai Jalisa Travel untuk antar jemput tamu kantor. Pelayanan cepat, profesional, dan harganya masuk akal.',
        ],
        [
            'name' => 'Sari & Keluarga',
            'role' => 'Private Tour Puncak',
            'rating' => 5,
            'message' => 'Liburan keluarga ke Puncak dibantu banget sama driver-nya. Rute diatur, anak-anak nyaman, dan tidak capek. Recommended!',
        ],
        [
            'name' => 'Andi Kurniawan',
            'role' => 'Pelanggan Rombongan',
            'rating' => 5,
            'message' => 'Sewa Hiace untuk acara keluarga besar. Unitnya bersih, AC dingin, dan driver sabar. Semua puas dan pasti akan pesan lagi.',
        ],
    ],

    'steps' => [
        [
            'number' => '01',
            'title' => 'Pilih Layanan',
            'description' => 'Tentukan armada atau paket yang sesuai dengan kebutuhan perjalanan Anda.',
            'icon' => 'list',
        ],
        [
            'number' => '02',
            'title' => 'Chat WhatsApp',
            'description' => 'Klik tombol WhatsApp, tim kami akan membantu cek ketersediaan dan harga.',
            'icon' => 'chat',
        ],
        [
            'number' => '03',
            'title' => 'Driver Datang',
            'description' => 'Setujui jadwal, driver kami datang tepat waktu ke lokasi penjemputan Anda.',
            'icon' => 'flag',
        ],
    ],
];
