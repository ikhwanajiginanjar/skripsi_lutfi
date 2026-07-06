<?php

namespace App\Models;

use CodeIgniter\Model;

class ArtikelModel extends Model
{
    protected $table = 'artikel';
    protected $primaryKey = 'id_artikel';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['judul', 'slug', 'konten', 'kategori', 'gambar', 'status', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getBySlug($slug)
    {
        return $this->where('slug', $slug)->where('status', 'Aktif')->first();
    }

    public function getAktif()
    {
        return $this->where('status', 'Aktif')->orderBy('created_at', 'DESC')->findAll();
    }

    public function getAktifLimit($limit = 6)
    {
        return $this->where('status', 'Aktif')->orderBy('created_at', 'DESC')->limit($limit)->findAll();
    }

    public function generateSlug($judul)
    {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $judul)));
        return $slug;
    }
}
