<?php

namespace App\Controllers;

use App\Models\PendaftaranModel;

class Ppdb extends BaseController
{
    public function index()
    {
        return view('ppdb');
    }

    public function simpan()
    {
        try {

            $model = new PendaftaranModel();

            $data = [
                'nama_siswa'     => $this->request->getPost('nama_siswa'),
                'agama'          => $this->request->getPost('agama'),
                'tempat_lahir'   => $this->request->getPost('tempat_lahir'),
                'jenis_kelamin'  => $this->request->getPost('jenis_kelamin'),
                'tanggal_lahir'  => $this->request->getPost('tanggal_lahir'),
                'alamat'         => $this->request->getPost('alamat'),
                'nama_ayah'      => $this->request->getPost('nama_ayah'),
                'nama_ibu'       => $this->request->getPost('nama_ibu'),
                'pekerjaan_ayah' => $this->request->getPost('pekerjaan_ayah'),
                'pekerjaan_ibu'  => $this->request->getPost('pekerjaan_ibu'),
                'no_hp'          => $this->request->getPost('no_hp'),
                'status'         => 'Pending'
            ];

            $model->insert($data);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Pendaftaran berhasil dikirim! Data Anda telah kami terima dan akan segera diproses.'
            ]);

        } catch (\Exception $e) {

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ])->setStatusCode(400);

        }
    }

    public function data()
    {
        $model = new PendaftaranModel();

        $data['pendaftaran'] = $model->findAll();

        return view('data_pendaftaran', $data);
    }

    public function edit($id)
    {
        $model = new PendaftaranModel();

        $data['siswa'] = $model->find($id);

        return view('edit_pendaftaran', $data);
    }

    public function update($id)
    {
        $model = new PendaftaranModel();

        $model->update($id, [
            'nama_siswa'     => $this->request->getPost('nama_siswa'),
            'agama'          => $this->request->getPost('agama'),
            'tempat_lahir'   => $this->request->getPost('tempat_lahir'),
            'jenis_kelamin'  => $this->request->getPost('jenis_kelamin'),
            'tanggal_lahir'  => $this->request->getPost('tanggal_lahir'),
            'alamat'         => $this->request->getPost('alamat'),
            'nama_ayah'      => $this->request->getPost('nama_ayah'),
            'nama_ibu'       => $this->request->getPost('nama_ibu'),
            'pekerjaan_ayah' => $this->request->getPost('pekerjaan_ayah'),
            'pekerjaan_ibu'  => $this->request->getPost('pekerjaan_ibu'),
            'no_hp'          => $this->request->getPost('no_hp')
        ]);

        return redirect()->to('/pendaftaran');
    }

    public function hapus($id)
    {
        $model = new PendaftaranModel();

        $model->delete($id);

        return redirect()->to('/pendaftaran');
    }

    public function terima($id)
    {
        $model = new PendaftaranModel();

        $model->update($id, [
            'status' => 'Diterima'
        ]);

        return redirect()->to('/pendaftaran');
    }

    public function tolak($id)
    {
        $model = new PendaftaranModel();

        $model->update($id, [
            'status' => 'Ditolak'
        ]);

        return redirect()->to('/pendaftaran');
    }
}