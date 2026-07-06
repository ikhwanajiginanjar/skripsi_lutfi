<?php

namespace App\Controllers;

use App\Models\VisimisiModel;
use App\Models\ArtikelModel;

class Home extends BaseController
{
    public function index()
    {
        return view('home');
    }

    public function visimisi()
    {
        $model = new VisimisiModel();
        $data['visimisi'] = $model->first() ?? [
            'visi' => 'Menjadikan anak yang semangat, cerdas, dan berakhlak mulia.',
            'misi' => '<ul><li>Membiasakan anak didik untuk bersemangat dalam semua kegiatan pembelajaran.</li><li>Menyiapkan anak didik untuk berfikir cerdas sesuai tingkat usia.</li><li>Membiasakan anak didik untuk bersikap dan bertutur kata meneladani Rasulullah SAW.</li></ul>'
        ];
        
        return view('visimisi', $data);
    }

    public function edukasi()
    {
        $modelArtikel = new ArtikelModel();
        $data['artikel'] = $modelArtikel->getAktif();
        
        return view('edukasi', $data);
    }
}