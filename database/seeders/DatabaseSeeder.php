<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Elektronik' => 'Ponsel, laptop, earphone, dan pengisi daya',
            'Dompet & Tas' => 'Dompet, ransel, serta tas jinjing',
            'Botol Minum' => 'Tumbler dan botol minum',
            'Kunci' => 'Kunci kendaraan, rumah, dan loker',
            'Aksesori' => 'Kacamata, jam tangan, atau perhiasan',
            'Kartu & Dokumen' => 'KTM, kartu identitas, dan berkas',
            'Alat Tulis & Buku' => 'Buku, catatan, dan alat tulis',
            'Lainnya' => 'Barang di luar kategori lain',
        ] as $name => $description) {
            Category::firstOrCreate(compact('name'), compact('description'));
        }
    }
}
