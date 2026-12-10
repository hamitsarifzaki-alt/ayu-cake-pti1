<?php
/* Daftar FAQ yang ditampilkan kepada pelanggan. */

class Faq
{
    /* Muat FAQ yang masih ditampilkan pada halaman pelanggan. */
    public function semua(): array
    {
        return array_values(array_map(
            static fn ($f) => ['pertanyaan' => $f['pertanyaan'], 'jawaban' => $f['jawaban'], 'terbuka' => $f['terbuka']],
            array_filter(DataModel::$data['app_faq']['items'], static fn ($f) => !$f['dihapus'])
        ));
    }
}
