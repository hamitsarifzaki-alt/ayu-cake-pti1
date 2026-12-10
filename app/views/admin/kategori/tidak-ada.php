<?php /* Pesan saat kategori yang diminta tidak tersedia. */ ?>
<?php /* Isi utama halaman. Teks judul dan isi panel ada di bawah tag ini, sedangkan nilai dari sistem biasanya dibaca lewat $data. */ ?>
<main class="ad-container ad-main" id="ad-main"><section class="ad-panel ad-empty"><h1>Kategori tidak ditemukan</h1><p><?= $aman($data['error']) ?></p><a class="ad-button" href="<?= $aman($urlKategori) ?>">Kembali ke Kelola Kategori</a></section></main>
