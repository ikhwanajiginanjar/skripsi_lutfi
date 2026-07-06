<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class VisimisiSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'id' => 1,
            'visi' => 'Menjadikan anak yang semangat, cerdas, dan berakhlak mulia.',
            'misi' => '<ul><li>Membiasakan anak didik untuk bersemangat dalam semua kegiatan pembelajaran.</li><li>Menyiapkan anak didik untuk berfikir cerdas sesuai tingkat usia.</li><li>Membiasakan anak didik untuk bersikap dan bertutur kata meneladani Rasulullah SAW.</li></ul>',
        ];

        $this->db->table('visimisi')->insert($data);
    }
}
