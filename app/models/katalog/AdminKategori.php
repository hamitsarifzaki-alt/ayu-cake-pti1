<?php
/* Aturan kategori, termasuk hubungan kategori dengan produk. */

class AdminKategori
{
    /* Muat kategori yang masih tersedia. */
    public function semua(): array
    {
        return array_values(array_filter(DataModel::$data['app_admin_kategori']['items'], static fn ($k) => !$k['dihapus']));
    }

    /* Susun nama kategori berdasarkan ID. */
    public function peta(): array
    {
        return array_column($this->semua(), 'nama', 'id');
    }

    /* Cari kategori berdasarkan ID. */
    public function cari(string $id): ?array
    {
        $kategori = DataModel::$data['app_admin_kategori']['items'][$id] ?? null;
        return $kategori !== null && !$kategori['dihapus'] ? $kategori : null;
    }

    /* Cari produk yang memakai kategori tersebut. */
    public function produkTerhubung(string $id): array
    {
        require_once dirname(__DIR__) . '/katalog/AdminProduk.php';
        return array_values(array_filter((new AdminProduk())->semua(), static fn ($p) => $p['kategori'] === $id));
    }

    /* Siapkan daftar kategori beserta jumlah produk. */
    public function daftar(): array
    {
        require_once dirname(__DIR__) . '/katalog/AdminProduk.php';
        $produk = (new AdminProduk())->semua();
        return array_map(static function ($kategori) use ($produk) {
            $kategori['jumlah'] = count(array_filter($produk, static fn ($p) => $p['kategori'] === $kategori['id']));
            return $kategori;
        }, $this->semua());
    }

    /* Validasi nama dan deskripsi kategori. */
    public function simpan(?string $id, array $input): array
    {
        $lama = $id === null ? null : $this->cari($id);
        if ($id !== null && $lama === null) return ['error' => 'Kategori tidak ditemukan.', 'kode' => 404];
        if ($lama !== null && (string) $lama['versi'] !== ($input['versi'] ?? null)) {
            return ['error' => 'Kategori sudah berubah di tab lain. Muat ulang form sebelum menyimpan.', 'kode' => 409];
        }
        $nama = is_string($input['nama'] ?? null) ? trim($input['nama']) : '';
        $deskripsi = is_string($input['deskripsi'] ?? null) ? trim($input['deskripsi']) : '';
        $error = $this->validasiData($id, $nama, $deskripsi);
        if ($error !== null) return ['error' => $error, 'kode' => 400];
        if ($id === null) $id = 'kategori-' . DataModel::$data['app_admin_kategori']['berikutnya']++;
        DataModel::$data['app_admin_kategori']['items'][$id] = ['id' => $id, 'nama' => $nama,
            'deskripsi' => $deskripsi, 'versi' => ($lama['versi'] ?? 0) + 1, 'dihapus' => false];
        return ['error' => null, 'id' => $id];
    }

    /* Gunakan aturan yang sama ketika menyimpan dan memulihkan kategori. */
    private function validasiData(?string $id, string $nama, string $deskripsi): ?string
    {
        if (mb_strlen($nama) < 3 || mb_strlen($nama) > 50 || !preg_match('/\A\p{L}+(?: +\p{L}+)*\z/u', $nama)) return 'Nama kategori harus berisi 3–50 karakter, hanya huruf dan spasi.';
        if (mb_strlen($deskripsi) < 10 || mb_strlen($deskripsi) > 500) return 'Deskripsi kategori harus berisi 10–500 karakter.';
        foreach ($this->semua() as $kategori) {
            if ($kategori['id'] !== $id && mb_strtolower($kategori['nama']) === mb_strtolower($nama)) {
                return 'Nama kategori sudah digunakan. Gunakan nama lain.';
            }
        }
        return null;
    }

    /* Periksa keterkaitan produk dan versi sebelum menghapus. */
    public function hapus(string $id, string $versi): ?string
    {
        $kategori = $this->cari($id);
        if ($kategori === null) return 'Kategori tidak ditemukan atau sudah dihapus.';
        if ((string) $kategori['versi'] !== $versi) return 'Kategori sudah berubah. Periksa kembali sebelum menghapus.';
        if (count($this->produkTerhubung($id)) > 0) return 'Kategori masih digunakan produk. Pindahkan produk ke kategori lain sebelum menghapus.';
        DataModel::$data['app_admin_kategori']['items'][$id]['dihapus'] = true;
        DataModel::$data['app_admin_kategori']['items'][$id]['versi']++;
        return null;
    }

    /* Aktifkan kembali kategori yang sudah dihapus. */
    public function pulihkan(string $id): bool
    {
        $kategori = DataModel::$data['app_admin_kategori']['items'][$id] ?? null;
        if ($kategori === null || !$kategori['dihapus']) return false;
        if ($this->validasiData($id, $kategori['nama'], $kategori['deskripsi']) !== null) return false;
        DataModel::$data['app_admin_kategori']['items'][$id]['dihapus'] = false;
        DataModel::$data['app_admin_kategori']['items'][$id]['versi']++;
        return true;
    }
}
