<?php

namespace App\Controllers;

use App\Models\PendaftaranModel;

class PpdbAdmin extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new PendaftaranModel();
    }

    // List semua pendaftaran
    public function index()
    {
        $data['pendaftaran'] = $this->model->orderBy('id_pendaftaran', 'DESC')->findAll();
        
        return view('admin/pendaftaran_list', $data);
    }

    // Form tambah pendaftaran
    public function tambah()
    {
        return view('admin/pendaftaran_form');
    }

    // Simpan pendaftaran baru
    public function simpan()
    {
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

        if ($this->model->insert($data)) {
            session()->setFlashdata('success', 'Data pendaftar berhasil ditambahkan!');
        } else {
            session()->setFlashdata('error', 'Gagal menambahkan data pendaftar');
        }

        return redirect()->to('/admin/ppdb');
    }
    public function detail($id)
    {
        $data['siswa'] = $this->model->find($id);
        
        if (!$data['siswa']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        return view('admin/pendaftaran_detail', $data);
    }

    // Update status terima
    public function terima($id)
    {
        $this->model->update($id, [
            'status' => 'Diterima'
        ]);

        session()->setFlashdata('success', 'Pendaftaran diterima!');
        return redirect()->to('/admin/ppdb');
    }

    // Update status tolak
    public function tolak($id)
    {
        $this->model->update($id, [
            'status' => 'Ditolak'
        ]);

        session()->setFlashdata('success', 'Pendaftaran ditolak!');
        return redirect()->to('/admin/ppdb');
    }

    // Hapus pendaftaran
    public function hapus($id)
    {
        $this->model->delete($id);

        session()->setFlashdata('success', 'Pendaftaran berhasil dihapus!');
        return redirect()->to('/admin/ppdb');
    }

    // Update data pendaftaran
    public function update($id)
    {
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
            'no_hp'          => $this->request->getPost('no_hp')
        ];

        $this->model->update($id, $data);

        session()->setFlashdata('success', 'Data pendaftaran berhasil diupdate!');
        return redirect()->to('/admin/ppdb');
    }
}
