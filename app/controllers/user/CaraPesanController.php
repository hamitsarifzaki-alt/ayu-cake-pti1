<?php
/* Halaman panduan pemesanan dan daftar FAQ pelanggan. */

require_once APP_PATH . '/models/faq/Faq.php';

class CaraPesanController extends Controller
{
    /* Muat panduan pemesanan dan FAQ. */
    public function index()
    {
        $modelFaq = new Faq();

        $this->view('cara-pesan/index', [
            'title' => 'FAQ & Cara Pesan | Ayu Cake',
            'faq' => $modelFaq->semua(),
        ]);
    }
}
