<?php

namespace App\Controllers;

use App\Models\ArtikelModel;

class Artikel extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new ArtikelModel();
    }

    // Tampilkan detail artikel
    public function detail($slug)
    {
        $data['artikel'] = $this->model->getBySlug($slug);
        
        if (!$data['artikel']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Ambil artikel terkait (kategori sama, exclude artikel ini)
        $data['artikel_terkait'] = $this->model
            ->where('kategori', $data['artikel']['kategori'])
            ->where('id_artikel !=', $data['artikel']['id_artikel'])
            ->where('status', 'Aktif')
            ->limit(3)
            ->findAll();
        
        return view('artikel_detail', $data);
    }
}
