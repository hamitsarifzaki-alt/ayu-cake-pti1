<?php /* Formulir tambah dan edit kategori. */
$form = $data['form']; $edit = $data['kategoriEdit']; ?>
<?php /* Isi utama halaman. Teks judul dan isi panel ada di bawah tag ini, sedangkan nilai dari sistem biasanya dibaca lewat $data. */ ?>
<main class="ad-container ad-main" id="ad-main">
    <div class="ad-pesanan-intro"><p class="ad-eyebrow">ADMIN / PRODUK / <?= $edit !== null ? 'EDIT' : 'TAMBAH' ?> KATEGORI</p><h1><?= $edit !== null ? 'Edit Kategori' : 'Tambah Kategori' ?></h1><p>Atur nama dan deskripsi untuk mengelompokkan produk.</p></div>
    <a class="ad-product-back" href="<?= $aman($urlKategori) ?>">← Kembali ke Kelola Kategori</a>
<?php /* Blok konten halaman. class menghubungkan elemen ini ke aturan CSS. */ ?>
    <section class="ad-panel ad-category-form-panel" aria-labelledby="ad-category-form-title">
        <h2 id="ad-category-form-title">Informasi kategori</h2>
        <?php if ($data['error'] !== null): ?><p class="ad-form-error" role="alert" tabindex="-1" data-dismissible-notice><?= $aman($data['error']) ?></p><?php endif; ?>
<?php /* Bagian ini berisi kolom isian dan tombol kirim. action menunjukkan tujuan formulir, sedangkan name menjadi nama data yang dikirim. */ ?>
        <form action="<?= BASE_URL ?>/index.php?page=admin-kategori-form<?= $edit !== null ? '&amp;id=' . $aman(rawurlencode($edit['id'])) : '' ?>" method="post" data-track-changes data-form-baseline="<?= htmlspecialchars(json_encode($edit ?? ['nama' => '', 'deskripsi' => ''], JSON_THROW_ON_ERROR), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="token_admin" value="<?= $aman($data['token']) ?>"><input type="hidden" name="versi" value="<?= $aman($form['versi']) ?>">
            <div class="ad-product-fields ad-category-fields"><label>Nama kategori<input type="text" name="nama" value="<?= $aman($form['nama']) ?>" minlength="3" maxlength="50" pattern="\p{L}+(?: +\p{L}+)*" title="3–50 karakter, hanya huruf dan spasi." required placeholder="Contoh: Kue Tradisional"></label><label>Deskripsi kategori<textarea name="deskripsi" rows="4" minlength="10" maxlength="500" required placeholder="Jelaskan kategori (10–500 karakter)."><?= $aman($form['deskripsi']) ?></textarea></label></div>
            <p class="ad-muted">Deskripsi menjelaskan jenis produk dalam kategori ini. Pelanggan melihatnya di halaman Katalog saat memilih kategori tersebut.</p>
            <?php if ($edit !== null): ?><p class="ad-category-note"><?= count($data['produkTerhubung']) ?> produk terhubung. Mengubah nama kategori tetap mempertahankan hubungan produk.</p><?php endif; ?>
            <div class="ad-product-form-actions"><a class="ad-button" data-cancel-url="<?= $aman($urlKategori) ?>" data-cancel-changes role="link" aria-disabled="true" tabindex="-1">Batal</a><button class="ad-button" type="submit" data-save-changes disabled>Simpan Kategori</button></div>
        </form>
    </section>
</main>
