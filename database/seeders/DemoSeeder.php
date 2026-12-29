<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Category;
use App\Models\FoundItem;
use App\Models\LostReport;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new \RuntimeException('Akun demo hanya untuk lingkungan lokal.');
        }
        DB::transaction(function () {
            $this->call(DatabaseSeeder::class);
            if (User::exists()) {
                throw new \RuntimeException('Gunakan database baru yang belum berisi pengguna untuk demo.');
            }
            $admin = User::create(['name' => 'Admin Kampus', 'role' => 'admin', 'email' => 'admin@campusfind.test', 'password' => 'Kampus!2026', 'no_hp' => '080000000001']);
            $student = User::create(['name' => 'Alya Putri', 'nim' => 'M240001', 'role' => 'mahasiswa', 'email' => 'mahasiswa@campusfind.test', 'password' => 'Kampus!2026', 'no_hp' => '080000000002']);
            $friend = User::create(['name' => 'Raka Aditya', 'nim' => 'M240002', 'role' => 'mahasiswa', 'email' => 'raka@campusfind.test', 'password' => 'Kampus!2026', 'no_hp' => '080000000003']);
            $rows = [
                ['Earbuds Putih', 'Elektronik', 'Perpustakaan Pusat', 'Sepasang earbud putih dengan kotak pengisi daya. Ditemukan di meja baca lantai dua.', true],
                ['Dompet Kulit Hitam', 'Dompet & Tas', 'Kantin Kampus 2', 'Dompet lipat warna hitam. Terakhir saya bawa saat makan siang di kantin.', false],
                ['Tumbler Pink', 'Botol Minum', 'Gedung FKI', 'Botol minum berwarna merah muda dengan pegangan pada tutupnya.', true],
                ['Kunci Motor Honda', 'Kunci', 'Parkiran Kampus 1', 'Kunci motor dengan kepala hitam dan gantungan berbentuk cincin.', false],
                ['Ransel Biru Dongker', 'Dompet & Tas', 'Ruang Kuliah J.203', 'Ransel kain dengan saku depan. Tertinggal di kursi paling belakang.', true],
                ['Kacamata Bulat', 'Aksesori', 'Perpustakaan Pusat', 'Kacamata berbingkai tipis warna hitam, terakhir dipakai di ruang baca.', false],
                ['Ponsel Hitam', 'Elektronik', 'GOR Kampus', 'Ponsel berwarna hitam dengan dua kamera belakang, ditemukan di tribun.', true],
                ['KTM dan Tali Biru', 'Kartu & Dokumen', 'Taman Kampus 2', 'Kartu mahasiswa dan tali biru dengan tempat kartu plastik bening.', false],
                ['Tempat Pensil Hijau', 'Alat Tulis & Buku', 'Laboratorium Komputer', 'Kotak pensil kanvas warna hijau zaitun dengan ritsleting.', true],
                ['Jam Tangan Hitam', 'Aksesori', 'Masjid Kampus', 'Jam analog dengan tali hitam, tertinggal setelah salat siang.', false],
                ['Buku Catatan Merah', 'Alat Tulis & Buku', 'Gedung FKI', 'Buku bersampul merah dengan penanda halaman pita.', true],
                ['Payung Lipat Biru', 'Lainnya', 'Halte Kampus', 'Payung kecil bergagang hitam dan bersarung biru tua.', true],
            ];
            foreach ($rows as $i => [$name,$category,$location,$desc,$found]) {
                $item = $found ? new FoundItem : new LostReport;
                $item->user()->associate($found ? $friend : $student);
                $item->category()->associate(Category::where('name', $category)->firstOrFail());
                $item->item_name = $name;
                $item->description = $desc;
                $item->{$item::LOCATION} = $location;
                $item->created_at = $when = now()->subHours(3 + $i * 9);
                $item->{$item::DATE} = $when->toDateString();
                $item->event_time = $when->format('H:i');
                $item->photo = sprintf('demo/%02d.webp', $i);
                if ($found) {
                    $item->storage_location = 'Pos keamanan Kampus 2, lemari '.($i + 1);
                }
                if ($i === 11) {
                    $item->status = 'Dikembalikan';
                }
                $item->save();
                $activity = new Activity(['user_id' => $item->user_id, 'actor_id' => $item->user_id, 'message' => 'Membuat laporan '.$item::TYPE.' · '.$name]);
                $activity->created_at = $when;
                $activity->save();
                if (in_array($i, [4, 11])) {
                    $approved = $i === 11;
                    $item->claims()->create(['user_id' => $student->id,
                        'proof_description' => $approved ? 'Ada tanda berupa benang putih di ujung tali payung.' : 'Ada bordir inisial AP dan gantungan kecil di dalam saku kiri.',
                        'status' => $approved ? 'Disetujui' : 'Menunggu', 'reviewer_id' => $approved ? $admin->id : null,
                        'admin_note' => $approved ? 'Ciri sudah cocok dan payung sudah diserahkan.' : null, 'reviewed_at' => $approved ? now() : null]);
                    Activity::create(['user_id' => $student->id, 'actor_id' => $student->id, 'message' => 'Mengajukan klaim · '.$name]);
                    if ($approved) {
                        Activity::create(['user_id' => $student->id, 'actor_id' => $admin->id, 'message' => 'Klaim disetujui · '.$name]);
                    }
                }
            }
        });
    }
}
