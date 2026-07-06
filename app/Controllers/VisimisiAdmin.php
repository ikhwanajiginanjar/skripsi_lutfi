<?php

namespace App\Controllers;

use App\Models\VisimisiModel;

class VisimisiAdmin extends BaseController
{
    public function index()
    {
        $model = new VisimisiModel();
        
        try {
            $data['visimisi'] = $model->first() ?? ['id' => 1, 'visi' => '', 'misi' => ''];
        } catch (\Exception $e) {
            // Jika table belum ada, return data default
            $data['visimisi'] = ['id' => 1, 'visi' => '', 'misi' => ''];
            $data['error'] = 'Perhatian: Database belum diinisialisasi. Jalankan: php spark migrate';
        }
        
        return view('admin/edit_visimisi', $data);
    }

    public function simpan()
    {
        $model = new VisimisiModel();
        
        $data = [
            'visi' => $this->request->getPost('visi'),
            'misi' => $this->request->getPost('misi')
        ];

        try {
            // Cek apakah sudah ada data
            $existing = $model->first();
            
            if ($existing) {
                $model->update($existing['id'], $data);
                $message = 'Visi Misi berhasil diperbarui!';
            } else {
                $model->insert($data);
                $message = 'Visi Misi berhasil disimpan!';
            }

            session()->setFlashdata('success', $message);
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'Gagal menyimpan: ' . $e->getMessage());
        }

        return redirect()->to('/admin/visimisi');
    }
}

