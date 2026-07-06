<?php

namespace App\Controllers;

use App\Models\ArtikelModel;

class ArtikelAdmin extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new ArtikelModel();
    }

    // List semua artikel
    public function index()
    {
        $data['artikel'] = $this->model->orderBy('created_at', 'DESC')->findAll();
        
        return view('admin/artikel_list', $data);
    }

    // Form tambah artikel
    public function tambah()
    {
        return view('admin/artikel_form');
    }

    // Simpan artikel baru
    public function simpan()
    {
        $judul = $this->request->getPost('judul');
        $slug = $this->model->generateSlug($judul);
        
        $data = [
            'judul' => $judul,
            'slug' => $slug,
            'konten' => $this->request->getPost('konten'),
            'kategori' => $this->request->getPost('kategori'),
            'status' => $this->request->getPost('status'),
        ];

        // Handle upload gambar
        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('assets/artikel', $newName);
            $data['gambar'] = 'assets/artikel/' . $newName;
        }

        if ($this->model->insert($data)) {
            session()->setFlashdata('success', 'Artikel berhasil ditambahkan!');
        } else {
            session()->setFlashdata('error', 'Gagal menambahkan artikel');
        }

        return redirect()->to('/admin/artikel');
    }

    // Form edit artikel
    public function edit($id)
    {
        $data['artikel'] = $this->model->find($id);
        
        if (!$data['artikel']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        return view('admin/artikel_form', $data);
    }

    // Update artikel
    public function update($id)
    {
        $artikel = $this->model->find($id);
        if (!$artikel) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $judul = $this->request->getPost('judul');
        $slug = $judul !== $artikel['judul'] ? $this->model->generateSlug($judul) : $artikel['slug'];
        
        $data = [
            'judul' => $judul,
            'slug' => $slug,
            'konten' => $this->request->getPost('konten'),
            'kategori' => $this->request->getPost('kategori'),
            'status' => $this->request->getPost('status'),
        ];

        // Handle upload gambar baru
        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Hapus gambar lama jika ada
            if ($artikel['gambar'] && file_exists(FCPATH . $artikel['gambar'])) {
                unlink(FCPATH . $artikel['gambar']);
            }
            
            $newName = $file->getRandomName();
            $file->move('assets/artikel', $newName);
            $data['gambar'] = 'assets/artikel/' . $newName;
        }

        if ($this->model->update($id, $data)) {
            session()->setFlashdata('success', 'Artikel berhasil diperbarui!');
        } else {
            session()->setFlashdata('error', 'Gagal memperbarui artikel');
        }

        return redirect()->to('/admin/artikel');
    }

    // Hapus artikel
    public function hapus($id)
    {
        $artikel = $this->model->find($id);
        
        if ($artikel) {
            // Hapus file gambar
            if ($artikel['gambar'] && file_exists(FCPATH . $artikel['gambar'])) {
                unlink(FCPATH . $artikel['gambar']);
            }
            
            $this->model->delete($id);
            session()->setFlashdata('success', 'Artikel berhasil dihapus!');
        }

        return redirect()->to('/admin/artikel');
    }
}
