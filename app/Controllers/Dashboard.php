<?php

namespace App\Controllers;

use App\Models\PendaftaranModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $model = new PendaftaranModel();

        $data = [
            'total'    => $model->countAllResults(),
            'diterima' => $model->where('status', 'Diterima')->countAllResults(),
            'pending'  => $model->where('status', 'Pending')->countAllResults(),
            'ditolak'  => $model->where('status', 'Ditolak')->countAllResults(),
            'recent_pendaftaran' => $model->orderBy('id_pendaftaran', 'DESC')->limit(5)->find()
        ];

        return view('dashboard', $data);
    }
}