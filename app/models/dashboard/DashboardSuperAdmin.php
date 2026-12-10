<?php
/* Ringkasan akun serta penjualan bulan berjalan. */

require_once dirname(__DIR__) . '/dashboard/DashboardAdmin.php';
require_once dirname(__DIR__) . '/laporan/AdminLaporan.php';
require_once dirname(__DIR__) . '/akun/KelolaAkunAdmin.php';
require_once dirname(__DIR__) . '/akun/KelolaAkunPelanggan.php';

class DashboardSuperAdmin
{
    /* Hitung akun dan total penjualan bulan berjalan. */
    public function ringkasan(): array
    {
        $hari = new DateTimeImmutable('today', new DateTimeZone('Asia/Jakarta'));
        $laporan = (new AdminLaporan($hari))->buat((new DashboardAdmin())->pesanan(), []);
        $pelanggan = (new KelolaAkunPelanggan())->semua();
        $admin = (new KelolaAkunAdmin())->semua();
        return ['hari' => $hari->format('Y-m-d'), 'laporan' => $laporan, 'pelanggan' => $pelanggan,
            'adminAktif' => count(array_filter($admin, static fn ($a) => $a['aktif']))];
    }
}
