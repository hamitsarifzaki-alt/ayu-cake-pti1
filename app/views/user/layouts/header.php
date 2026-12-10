<?php
/* Judul, pencarian, navigasi, dan aset halaman pelanggan. */

$profilHeader = $data['profilToko'];
$amanHeader = static fn($s): string => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
<?php /* Daftar file CSS yang dimuat untuk halaman pelanggan. Urutan di sini menentukan urutan penerapan gaya. */ ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/ui-bersama.css?v=10">
<?php /* Skrip yang dimuat untuk mengatur interaksi pada bagian halaman ini. */ ?>
        <script src="<?= BASE_URL ?>/public/assets/js/ui-bersama.js?v=7" data-notification-url="<?= BASE_URL ?>/index.php?page=notifikasi-ringkasan" defer></script>
        <script src="<?= BASE_URL ?>/public/assets/js/form-perubahan.js?v=1" defer></script>
    <script src="<?= BASE_URL ?>/public/assets/js/module-navigation.js?v=7" defer></script>

        <meta
            name="viewport"
            content="width=device-width, initial-scale=1.0"
        >

        <title>
            <?= htmlspecialchars(
                $data['title'] ?? 'Ayu Cake',
                ENT_QUOTES,
                'UTF-8'
            ) ?>
        </title>

    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/user/style.css?v=2">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/user/etalase.css?v=1">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/user/informasi.css?v=1">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/user/checkout.css?v=1">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/user/pesanan.css?v=2">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/user/akun.css?v=1">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/user/interaksi.css?v=1">

    </head>

    <body>

    <div class="announcement">
        <div class="container announcement-inner">
            <span>Dibuat dengan sepenuh hati untuk momen spesialmu</span>
            <span>Ayu Cake &bull; Kue basah &amp; bolu</span>
        </div>
    </div>

<?php /* Identitas Ayu Cake, pencarian, dan menu akun. */ ?>
    <header class="site-header">
        <div class="container header-inner">

            <a
                class="brand"
                href="<?= BASE_URL ?>/"
                aria-label="<?= $amanHeader('Beranda ' . $profilHeader['nama']) ?>"
            >
                <span class="brand-logo" aria-hidden="true"<?= $profilHeader['logo'] !== '' ? ' style="background-image: url(\'' . $amanHeader($profilHeader['logo']) . '\')"' : '' ?>></span>

                <span class="brand-copy">
                    <span class="brand-name"><?= $amanHeader($profilHeader['nama']) ?></span>
                    <span class="brand-tagline"><?= $amanHeader($profilHeader['slogan']) ?></span>
                </span>
            </a>

<?php /* Bagian ini berisi kolom isian dan tombol kirim. action menunjukkan tujuan formulir, sedangkan name menjadi nama data yang dikirim. */ ?>
            <form
                class="search-form"
                action="<?= BASE_URL ?>/index.php"
                method="get"
                role="search"
            >
                <input type="hidden" name="page" value="katalog">

                <label class="sr-only" for="search">
                    Cari produk
                </label>

                <input
                    id="search"
                    type="search"
                    name="q"
                    placeholder="Cari kue favoritmu..."
                >

                <button type="submit" aria-label="Cari produk">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="10.5" cy="10.5" r="6.5"></circle>
                        <path d="m16 16 5 5"></path>
                    </svg>
                </button>
            </form>

            <?php require __DIR__ . '/partials/header-actions.php'; ?> 

        </div>
    </header>

    <?php
    $halamanAktif = $_GET['page'] ?? 'home';
    ?>
<?php /* Daftar tautan navigasi pelanggan. */ ?>
<?php /* Tautan navigasi. Teks di dalam a adalah label yang terlihat dan href adalah alamat tujuannya. */ ?>
    <nav class="main-nav" aria-label="Navigasi utama">
        <div class="container nav-inner">

            <a
                href="<?= BASE_URL ?>/"
                class="<?= $halamanAktif === 'home' ? 'active' : '' ?>"
            >
                BERANDA
            </a>

            <a
                href="<?= BASE_URL ?>/index.php?page=katalog"
                class="<?= in_array($halamanAktif, ['katalog', 'detail-produk'], true) ? 'active' : '' ?>"
            >
                KATALOG
            </a>

            <a
                href="<?= BASE_URL ?>/index.php?page=cara-pesan"
                class="<?= $halamanAktif === 'cara-pesan' ? 'active' : '' ?>"
            >
                FAQ &amp; CARA PESAN
            </a>

            <a
                href="<?= BASE_URL ?>/index.php?page=kontak"
                class="<?= $halamanAktif === 'kontak' ? 'active' : '' ?>"
            >
                TENTANG KAMI &amp; KONTAK
            </a>

        </div>
    </nav>
