<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ArtikelSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'judul' => 'Memahami Tahap Perkembangan Anak Usia Dini',
                'slug' => 'memahami-tahap-perkembangan-anak-usia-dini',
                'konten' => '<p><strong>Pendahuluan</strong></p><p>Anak usia dini (0-6 tahun) mengalami perkembangan yang sangat pesat dalam berbagai aspek. Memahami tahap perkembangan ini penting bagi orang tua dan pendidik.</p><p><strong>Tahap-Tahap Perkembangan:</strong></p><ol><li><strong>Usia 0-2 Tahun (Infancy)</strong> - Bayi mulai mengenal dunia melalui indera</li><li><strong>Usia 2-3 Tahun (Toddler)</strong> - Mulai berbicara dan belajar kemandirian</li><li><strong>Usia 3-6 Tahun (Preschool)</strong> - Mengembangkan kemampuan sosial dan akademik</li></ol><p><strong>Tips untuk Orang Tua:</strong></p><ul><li>Berikan perhatian dan kasih sayang</li><li>Ciptakan lingkungan yang aman</li><li>Dorong eksplorasi dan bermain</li><li>Bicara dan dengarkan anak</li></ul>',
                'kategori' => 'Perkembangan Anak',
                'gambar' => 'artikel-1.jpg',
                'status' => 'Aktif',
            ],
            [
                'judul' => 'Pentingnya Bermain untuk Perkembangan Anak',
                'slug' => 'pentingnya-bermain-untuk-perkembangan-anak',
                'konten' => '<p><strong>Bermain Bukan Hanya Hiburan</strong></p><p>Bermain adalah cara utama anak belajar dan berkembang. Melalui bermain, anak mengembangkan kemampuan fisik, kognitif, dan sosial emosional.</p><p><strong>Manfaat Bermain:</strong></p><ul><li>Mengembangkan kreativitas dan imajinasi</li><li>Meningkatkan kemampuan motorik</li><li>Belajar berinteraksi dengan orang lain</li><li>Mengungkapkan emosi dengan sehat</li></ul><p><strong>Jenis Permainan yang Bermanfaat:</strong></p><ol><li>Permainan aktif (lari, loncat, main bola)</li><li>Permainan konstruktif (balok, puzzle)</li><li>Permainan imajinasi (bermain peran)</li><li>Permainan kelompok (bermain bersama teman)</li></ol>',
                'kategori' => 'Pembelajaran',
                'gambar' => 'artikel-2.jpg',
                'status' => 'Aktif',
            ],
            [
                'judul' => 'Gizi Seimbang untuk Anak Sekolah',
                'slug' => 'gizi-seimbang-untuk-anak-sekolah',
                'konten' => '<p><strong>Kesehatan Dimulai dari Gizi</strong></p><p>Gizi yang baik sangat penting untuk mendukung pertumbuhan dan perkembangan anak, serta meningkatkan konsentrasi di sekolah.</p><p><strong>Kebutuhan Nutrisi Harian:</strong></p><ul><li>Karbohidrat (energi)</li><li>Protein (pertumbuhan dan perbaikan)</li><li>Lemak sehat (perkembangan otak)</li><li>Vitamin dan mineral (kesehatan)</li><li>Air (cairan tubuh)</li></ul><p><strong>Panduan Makanan Sehat:</strong></p><ul><li>Sarapan bergizi setiap hari</li><li>Minum air putih yang cukup</li><li>Batasi makanan manis dan gorengan</li><li>Makan buah dan sayur setiap hari</li></ul>',
                'kategori' => 'Kesehatan',
                'gambar' => 'artikel-3.jpg',
                'status' => 'Aktif',
            ],
        ];

        $this->db->table('artikel')->insertBatch($data);
    }
}
