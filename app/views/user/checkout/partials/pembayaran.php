<?php /* Pilihan bank tujuan pada checkout. */ ?>
<?php /* Pilihan bank berasal dari bankTersedia. Yang dikirim ke server adalah value pada opsi yang dipilih. */ ?>
<div data-checkout-payment>
    <p class="co-help">Metode pembayaran: <strong>Transfer Bank</strong></p>
    <label class="co-field co-payment-field co-payment-bank-field" for="co-payment-bank">
        <span>Bank tujuan *</span>
        <select id="co-payment-bank" name="pembayaran" required<?= !$data['bankTersedia'] ? ' disabled' : '' ?>>
            <option value="">Pilih bank</option>
            <?php /* foreach mengulangi HTML di dalam blok ini untuk tiap item dari data. */ foreach ($data['bankTersedia'] as $kode => $akun): ?>
                <option value="bank-<?= $aman($kode) ?>"><?= $aman($akun['nama']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
</div>
<?php if (!$data['bankTersedia']): ?><p class="co-help">Rekening bank belum tersedia. Hubungi toko sebelum melakukan pemesanan.</p><?php endif; ?>
