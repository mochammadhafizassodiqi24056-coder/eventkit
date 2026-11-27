
<?php

require_once __DIR__ . '/config/database.php';

/*
|--------------------------------------------------------------------------
| DATA KATEGORI
|--------------------------------------------------------------------------
*/

$categories = [
    [
        'name' => 'Dekorasi',
        'icon' => 'fa-wand-magic-sparkles',
        'description' => 'Hiasan dan dekorasi untuk berbagai acara.'
    ],
    [
        'name' => 'Catering',
        'icon' => 'fa-utensils',
        'description' => 'Layanan makanan dan minuman acara.'
    ],
    [
        'name' => 'Fotografi',
        'icon' => 'fa-camera',
        'description' => 'Dokumentasikan momen spesial acara.'
    ],
    [
        'name' => 'Venue',
        'icon' => 'fa-building',
        'description' => 'Temukan tempat untuk acara impianmu.'
    ],
    [
        'name' => 'Musik dan Hiburan',
        'icon' => 'fa-music',
        'description' => 'Hiburan untuk membuat acara lebih berkesan.'
    ],
    [
        'name' => 'Event Organizer',
        'icon' => 'fa-calendar-check',
        'description' => 'Bantuan untuk merencanakan acara.'
    ]
];

/*
|--------------------------------------------------------------------------
| DATA VENDOR UNGGULAN
|--------------------------------------------------------------------------
*/

$featured_vendors = [];

$query = mysqli_query($conn, "
    SELECT
        id,
        business_name,
        description,
        city,
        logo
    FROM vendors
    WHERE status = 'approved'
    ORDER BY created_at DESC
    LIMIT 6
");

if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
        $featured_vendors[] = $row;
    }
}

function landingEscape($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <meta name="description"
        content="EVENTKIT membantu kamu menemukan vendor dan layanan terbaik untuk merencanakan berbagai acara.">

    <title>EVENTKIT | Temukan Vendor Acara Terbaik</title>

    <link rel="stylesheet"
        href="assets/css/landing.css?v=999">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<!-- =====================================
     NAVBAR
===================================== -->

<header class="landing-header">

    <div class="landing-container landing-navbar">

        <a href="index.php" class="landing-brand">
            <img
                src="assets/images/landing/logo.jpeg"
                alt="Logo EVENTKIT">
        </a>

        <button class="landing-menu-toggle"
            id="landingMenuToggle"
            type="button"
            aria-label="Buka navigasi">

            <i class="fa-solid fa-bars"></i>

        </button>

        <nav class="landing-nav" id="landingNav">

            <a href="#home" class="active">Beranda</a>

            <a href="#categories">Layanan</a>

            <a href="#about">Tentang Kami</a>

            <a href="#how-it-works">Cara Kerja</a>

            <a href="#vendors">Vendor</a>

        </nav>

        <div class="landing-nav-actions">

            <a href="login.php" class="landing-login">
                Masuk
            </a>

            <a href="register.php" class="landing-register">
                Daftar Sekarang
            </a>

        </div>

    </div>

</header>


<!-- =====================================
     HERO
===================================== -->

<section class="landing-hero" id="home">

    <div class="landing-container landing-hero-content">

        <div class="landing-hero-text">

            <span class="landing-eyebrow">
                YOUR EVENT, OUR SOLUTION
            </span>

            <h1>
                Wujudkan Acara Impian
                <span>Bersama EVENTKIT</span>
            </h1>

            <p>
                Temukan berbagai vendor dan layanan acara
                dalam satu platform. Lebih mudah mencari,
                membandingkan, dan memesan layanan sesuai
                kebutuhan acaramu.
            </p>

            <div class="landing-hero-actions">

                <a href="register.php"
                    class="landing-button-primary">

                    Mulai Sekarang

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

                <a href="#about"
                    class="landing-button-outline">

                    Pelajari EVENTKIT

                </a>

            </div>

            <div class="landing-hero-note">

                <i class="fa-solid fa-circle-check"></i>

                Solusi praktis untuk kebutuhan acara dalam satu platform.

            </div>

        </div>

        <div class="landing-hero-image">

            <img
                src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=1100&q=85"
                alt="Dekorasi acara elegan">

            <div class="landing-image-caption">

                <i class="fa-solid fa-calendar-check"></i>

                <div>
                    <strong>Plan Your Perfect Event</strong>
                    <span>Everything starts here.</span>
                </div>

            </div>

        </div>

    </div>

</section>


<!-- =====================================
     INTRO
===================================== -->

<section class="landing-intro">

    <div class="landing-container landing-intro-content">

        <div>

            <span class="landing-section-label">
                EVENT PLANNING MADE EASIER
            </span>

            <h2>
                Semua Kebutuhan Acara,
                <span>Dalam Satu Tempat.</span>
            </h2>

        </div>

        <p>
            Tidak perlu lagi mencari vendor dari berbagai tempat.
            EVENTKIT hadir untuk menghubungkan pelanggan dengan
            penyedia jasa acara sehingga proses perencanaan
            menjadi lebih praktis dan terorganisir.
        </p>

    </div>

</section>


<!-- =====================================
     CATEGORIES
===================================== -->

<section class="landing-categories" id="categories">

    <div class="landing-container">

        <div class="landing-section-heading">

            <span class="landing-section-label">
                EXPLORE OUR SERVICES
            </span>

            <h2>
                Temukan Layanan
                <span>yang Kamu Butuhkan</span>
            </h2>

            <p>
                Berbagai kebutuhan untuk membantu mewujudkan
                acara yang sesuai dengan rencanamu.
            </p>

        </div>

        <div class="landing-category-grid">

            <?php foreach ($categories as $category): ?>

                <div class="landing-category-card">

                    <div class="landing-category-icon">

                        <i class="fa-solid <?= landingEscape($category['icon']); ?>"></i>

                    </div>

                    <h3>
                        <?= landingEscape($category['name']); ?>
                    </h3>

                    <p>
                        <?= landingEscape($category['description']); ?>
                    </p>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>


<!-- =====================================
     ABOUT
===================================== -->

<section class="landing-about" id="about">

    <div class="landing-container landing-about-content">

        <div class="landing-about-image">

            <img
                src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1000&q=85"
                alt="Persiapan acara">

        </div>

        <div class="landing-about-text">

            <span class="landing-section-label">
                ABOUT EVENTKIT
            </span>

            <h2>
                Mengenal Lebih Dekat
                <span>EVENTKIT</span>
            </h2>

            <p>
                EVENTKIT merupakan platform marketplace
                yang dirancang untuk membantu masyarakat
                menemukan berbagai vendor dan layanan
                penyelenggaraan acara.
            </p>

            <p>
                Melalui satu platform, pelanggan dapat
                menjelajahi layanan, melihat informasi vendor,
                melakukan pemesanan, dan menyelesaikan
                pembayaran secara lebih terorganisir.
            </p>

            <a href="register.php"
                class="landing-text-link">

                Bergabung dengan EVENTKIT

                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </div>

    </div>

</section>


<!-- =====================================
     HOW IT WORKS
===================================== -->

<section class="landing-process" id="how-it-works">

    <div class="landing-container">

        <div class="landing-section-heading">

            <span class="landing-section-label">
                SIMPLE AND PRACTICAL
            </span>

            <h2>
                Bagaimana EVENTKIT
                <span>Bekerja?</span>
            </h2>

            <p>
                Empat langkah sederhana untuk memulai
                perencanaan acaramu.
            </p>

        </div>

        <div class="landing-process-grid">

            <div class="landing-process-card">

                <span class="landing-step-number">01</span>

                <div class="landing-process-icon">
                    <i class="fa-solid fa-user-plus"></i>
                </div>

                <h3>Buat Akun</h3>

                <p>
                    Daftarkan akun untuk mulai menggunakan
                    layanan EVENTKIT.
                </p>

            </div>

            <div class="landing-process-card">

                <span class="landing-step-number">02</span>

                <div class="landing-process-icon">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>

                <h3>Cari Vendor</h3>

                <p>
                    Jelajahi berbagai vendor dan pilih
                    layanan sesuai kebutuhan.
                </p>

            </div>

            <div class="landing-process-card">

                <span class="landing-step-number">03</span>

                <div class="landing-process-icon">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>

                <h3>Buat Pesanan</h3>

                <p>
                    Pilih layanan dan ajukan pemesanan
                    kepada vendor.
                </p>

            </div>

            <div class="landing-process-card">

                <span class="landing-step-number">04</span>

                <div class="landing-process-icon">
                    <i class="fa-solid fa-credit-card"></i>
                </div>

                <h3>Lakukan Pembayaran</h3>

                <p>
                    Selesaikan pembayaran melalui metode
                    yang tersedia di EVENTKIT.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- =====================================
     FEATURED VENDORS
===================================== -->

<section class="landing-vendors" id="vendors">

    <div class="landing-container">

        <div class="landing-section-heading">

            <span class="landing-section-label">
                OUR PARTNERS
            </span>

            <h2>
                Kenali Vendor
                <span>EVENTKIT</span>
            </h2>

            <p>
                Temukan penyedia layanan yang telah bergabung
                dengan platform EVENTKIT.
            </p>

        </div>

        <?php if (!empty($featured_vendors)): ?>

            <div class="landing-vendor-grid">

                <?php foreach ($featured_vendors as $vendor): ?>

                    <article class="landing-vendor-card">

                        <?php if (!empty($vendor['logo'])): ?>

                            <img
                                src="<?= landingEscape(
                                    '/' . ltrim($vendor['logo'], '/')
                                ); ?>"
                                alt="<?= landingEscape($vendor['business_name']); ?>">

                        <?php else: ?>

                            <div class="landing-vendor-placeholder">
                                <i class="fa-solid fa-store"></i>
                            </div>

                        <?php endif; ?>

                        <div class="landing-vendor-body">

                            <h3>
                                <?= landingEscape($vendor['business_name']); ?>
                            </h3>

                            <span class="landing-vendor-city">

                                <i class="fa-solid fa-location-dot"></i>

                                <?= landingEscape($vendor['city'] ?: 'Lokasi belum tersedia'); ?>

                            </span>

                            <p>
                                <?= landingEscape(
                                    mb_strimwidth(
                                        $vendor['description'] ?? '',
                                        0,
                                        110,
                                        '...'
                                    )
                                ); ?>
                            </p>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="landing-vendor-empty">

                <i class="fa-solid fa-store"></i>

                <h3>Vendor Segera Hadir</h3>

                <p>
                    Informasi vendor akan ditampilkan di sini
                    setelah tersedia di EVENTKIT.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>


<!-- =====================================
     CTA
===================================== -->

<section class="landing-cta">

    <div class="landing-container landing-cta-content">

        <span>READY TO PLAN YOUR EVENT?</span>

        <h2>
            Mulai Rencanakan Acara
            Bersama EVENTKIT
        </h2>

        <p>
            Temukan layanan yang tepat dan wujudkan
            acara yang telah kamu impikan.
        </p>

        <a href="register.php" class="landing-button-primary">

            Daftar Sekarang

            <i class="fa-solid fa-arrow-right"></i>

        </a>

    </div>

</section>


<!-- =====================================
     FOOTER
===================================== -->

<footer class="landing-footer">

    <div class="landing-container">

        <div class="landing-footer-grid">

            <div class="landing-footer-brand">

                <a href="index.php" class="landing-brand">
                    <img
                        src="assets/images/landing/logo.jpeg"
                        alt="Logo EVENTKIT">
                </a>

                <p>
                    Platform marketplace untuk membantu
                    menemukan vendor dan layanan kebutuhan acara
                    dalam satu tempat.
                </p>

            </div>

            <div class="landing-footer-column">

                <h3>Navigasi</h3>

                <a href="#home">Beranda</a>
                <a href="#categories">Layanan</a>
                <a href="#about">Tentang Kami</a>
                <a href="#how-it-works">Cara Kerja</a>

            </div>

            <div class="landing-footer-column">

                <h3>Akun</h3>

                <a href="login.php">Masuk</a>
                <a href="register.php">Daftar</a>

            </div>

            <div class="landing-footer-column">

                <h3>Informasi</h3>

                <a href="#vendors">Vendor</a>
                <a href="#about">Tentang EVENTKIT</a>

            </div>

        </div>

        <div class="landing-footer-bottom">

            <p>
                &copy; <?= date('Y'); ?> EVENTKIT.
                All Rights Reserved.
            </p>

            <span>
                Your Event, Our Solution.
            </span>

        </div>

    </div>

</footer>


<script src="assets/js/landing.js?v=999"></script>

</body>
</html>
