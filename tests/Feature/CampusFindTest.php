<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Claim;
use App\Models\FoundItem;
use App\Models\LostReport;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CampusFindTest extends TestCase
{
    use DatabaseMigrations;

    private User $admin;

    private User $student;

    private User $finder;

    private FoundItem $item;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DemoSeeder::class);
        $this->admin = User::where('role', 'admin')->firstOrFail();
        $this->student = User::where('nim', 'M240001')->firstOrFail();
        $this->finder = User::where('nim', 'M240002')->firstOrFail();
        $this->item = FoundItem::firstOrFail();
        Storage::fake('local');
    }

    private function photo()
    {
        return UploadedFile::fake()->createWithContent('bukti.webp', file_get_contents(public_path('assets/demo/00.webp')));
    }

    private function account(): array
    {
        return ['name' => 'Mahasiswa Uji', 'nim' => 'L123456', 'email' => 'uji@example.test', 'no_hp' => '081234567891',
            'password' => 'Secret123', 'password_confirmation' => 'Secret123', 'role' => 'admin'];
    }

    private function report(): array
    {
        return ['item_name' => 'Buku kalkulus', 'description' => 'Bersampul hijau', 'category_id' => Category::first()->id,
            'event_time' => '10:30', 'lost_date' => today()->toDateString(), 'last_seen_location' => 'Ruang A',
            'found_date' => today()->toDateString(), 'found_location' => 'Ruang B', 'storage_location' => 'Lemari rahasia'];
    }

    public function test_public_pages_and_guest_redirects(): void
    {
        foreach (['/', '/panduan', '/masuk', '/daftar', '/barang/hilang/1', '/barang/temuan/1'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/barang/temuan/1')->assertDontSee($this->item->storage_location)->assertDontSee($this->finder->no_hp);
        foreach (['/lapor', '/dashboard', '/klaim', '/riwayat', '/admin/pengguna', '/ajukan/1'] as $url) {
            $this->get($url)->assertRedirect('/masuk');
        }
        $this->get('/barang/salah/1')->assertNotFound();
    }

    public function test_registration_always_creates_a_student_and_breeze_manages_sessions(): void
    {
        $this->post('/daftar', $this->account())->assertSessionHasNoErrors()->assertRedirect('/dashboard');
        $user = User::where('nim', 'L123456')->firstOrFail();
        $this->assertSame('mahasiswa', $user->role);
        $this->assertAuthenticatedAs($user);
        $this->post('/keluar')->assertRedirect('/');
        $this->assertGuest();
        $this->post('/masuk', ['email' => $user->email, 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->post('/masuk', ['email' => $user->email, 'password' => 'Secret123'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_filter_combination_sort_and_pagination(): void
    {
        $query = ['q' => 'earbud', 'location' => 'Pusat', 'category' => $this->item->category_id, 'date' => $this->item->found_date->toDateString(), 'status' => 'Ditemukan', 'sort' => 'az'];
        $this->get(route('home', $query))->assertOk()->assertSee('Earbuds Putih')->assertDontSee('Dompet Kulit Hitam')->assertSee('1 barang');
        $this->get('/?status=Hilang')->assertSee('Dompet Kulit Hitam')->assertDontSee('Earbuds Putih');
        $this->get('/?status=Dikembalikan')->assertSee('Payung Lipat Biru')->assertDontSee('Dompet Kulit Hitam');
        $this->get('/?location=tidakada')->assertSee('Barang tidak ditemukan');
        $this->get('/?sort=lama')->assertSeeInOrder(['Payung Lipat Biru', 'Earbuds Putih']);
        $this->actingAs($this->student)->post('/lapor/temuan', $this->report())->assertSessionHasNoErrors();
        $this->get('/')->assertSee('Berikutnya');
        $this->get('/?page=2')->assertOk()->assertSee('Sebelumnya');
    }

    public function test_student_views_and_admin_boundaries(): void
    {
        $this->actingAs($this->student);
        foreach (['/dashboard', '/riwayat', '/klaim', '/klaim/1', '/klaim/1/ubah', '/lapor', '/lapor/hilang', '/lapor/temuan', '/ajukan/1', '/barang/hilang/1/ubah'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/dashboard')->assertSee('Dompet Kulit Hitam')->assertDontSee('Earbuds Putih');
        foreach (['/admin/kategori', '/admin/pengguna', '/barang/temuan/1/ubah'] as $url) {
            $this->get($url)->assertForbidden();
        }
        $this->patch('/admin/klaim/1', ['status' => 'Disetujui'])->assertForbidden();
        $this->delete('/barang/temuan/1')->assertForbidden();
        $this->get('/barang/temuan/1')->assertDontSee($this->item->storage_location);
    }

    public function test_admin_views_and_limits(): void
    {
        $this->actingAs($this->admin);
        foreach (['/dashboard', '/riwayat', '/klaim', '/klaim/1', '/klaim/2', '/lapor/temuan', '/barang/temuan/1/ubah', '/admin/pengguna', '/admin/pengguna/baru', '/admin/pengguna/2/ubah', '/admin/kategori', '/admin/kategori/baru', '/admin/kategori/1/ubah'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/lapor')->assertRedirect('/lapor/temuan');
        $this->post('/lapor/hilang', $this->report())->assertForbidden();
        $this->post('/ajukan/1', ['proof_description' => 'Contoh ciri khusus'])->assertForbidden();
        $this->get('/barang/temuan/1')->assertSee($this->item->storage_location);
        $this->delete('/admin/pengguna/1')->assertSessionHasErrors();
    }

    public function test_lost_report_crud_contact_visibility_and_ownership(): void
    {
        $data = $this->report() + ['photo' => $this->photo(), 'share_contact' => 1, 'status' => 'Dikembalikan', 'user_id' => 1];
        $this->actingAs($this->student)->post('/lapor/hilang', $data)->assertSessionHasNoErrors();
        $item = LostReport::latest('id')->first();
        $this->assertSame('Hilang', $item->status);
        $this->assertSame($this->student->id, $item->user_id);
        Storage::disk('local')->assertExists($item->photo);
        $this->get($item->url('photo'))->assertOk();
        $this->actingAs($this->finder)->get($item->url())->assertSee($this->student->no_hp);
        $this->put($item->url('update'), $this->report())->assertForbidden();
        $this->actingAs($this->student)->put($item->url('update'), ['item_name' => 'Buku Baru'] + $this->report())->assertSessionHasNoErrors();
        $this->assertSame('Buku Baru', $item->fresh()->item_name);
        $this->delete($item->url('destroy'))->assertRedirect('/dashboard');
        $this->assertModelMissing($item);
        Storage::disk('local')->assertMissing($item->photo);
    }

    public function test_lost_item_close_is_final(): void
    {
        $this->actingAs($this->finder)->patch('/selesai/1')->assertForbidden();
        $this->actingAs($this->student)->patch('/selesai/1')->assertSessionHasNoErrors();
        $this->assertDatabaseHas('lost_reports', ['id' => 1, 'status' => 'Dikembalikan']);
        $this->delete('/barang/hilang/1')->assertSessionHasErrors('item');
    }

    public function test_found_item_crud_and_required_storage(): void
    {
        $this->actingAs($this->admin)->post('/lapor/temuan', ['storage_location' => null] + $this->report())->assertSessionHasErrors('storage_location');
        $this->post('/lapor/temuan', $this->report() + ['photo' => $this->photo()])->assertSessionHasNoErrors();
        $item = FoundItem::latest('id')->first();
        $this->put($item->url('update'), ['item_name' => 'Buku Merah', 'photo' => $this->photo()] + $this->report())->assertSessionHasNoErrors();
        Storage::disk('local')->assertMissing($item->photo);
        $this->assertSame('Buku Merah', $item->fresh()->item_name);
        $this->delete($item->url('destroy'))->assertRedirect('/dashboard');
        $this->assertModelMissing($item);
    }

    public function test_invalid_date_and_upload_rejected(): void
    {
        $this->actingAs($this->student)->post('/lapor/hilang', ['lost_date' => today()->addDay()->toDateString(), 'photo' => UploadedFile::fake()->create('a.txt', 10)] + $this->report())->assertSessionHasErrors(['lost_date', 'photo']);
        $this->post('/lapor/temuan', ['photo' => $this->photo()->size(3000)] + $this->report())->assertSessionHasErrors('photo');
    }

    public function test_claim_photo_privacy_pending_update_and_cancellation(): void
    {
        $this->actingAs($this->finder)->post('/ajukan/1', ['proof_description' => 'Ciri tertentu'])->assertForbidden();
        $this->actingAs($this->student)->post('/ajukan/1', [])->assertSessionHasErrors('proof_description');
        $this->post('/ajukan/1', ['proof_photo' => $this->photo()])->assertSessionHasNoErrors();
        $claim = $this->item->claims()->firstOrFail();
        $this->get(route('claims.proof', $claim))->assertOk();
        $this->post('/ajukan/1', ['proof_description' => 'Ciri lain lagi'])->assertSessionHasErrors('claim');
        $this->put(route('claims.update', $claim), ['proof_description' => 'Ciri di samping kiri'])->assertSessionHasNoErrors();
        $this->assertSame('Ciri di samping kiri', $claim->fresh()->proof_description);
        $this->actingAs($this->admin)->get(route('claims.proof', $claim))->assertOk();
        $this->actingAs($this->finder)->get(route('claims.proof', $claim))->assertForbidden();
        $this->get(route('claims.show', $claim))->assertForbidden();
        $this->delete(route('claims.destroy', $claim))->assertForbidden();
        $this->delete('/barang/temuan/1')->assertSessionHasErrors('item');
        $this->actingAs($this->student)->delete(route('claims.destroy', $claim))->assertRedirect('/klaim');
        $this->assertModelMissing($claim);
        Storage::disk('local')->assertMissing($claim->proof_photo);
    }

    public function test_verification_returns_item_and_rejects_competing_claims(): void
    {
        $third = User::factory()->create();
        foreach ([$third, $this->student] as $user) {
            $this->actingAs($user)->post('/ajukan/1', ['proof_description' => 'Ada tulisan di kotak.'])->assertRedirect()->assertSessionHasNoErrors();
        }
        [$first,$second] = $this->item->claims()->orderBy('id')->get();
        $this->actingAs($this->admin)->patch(route('claims.review', $second), ['status' => 'Disetujui'])->assertSessionHasNoErrors();
        $this->assertSame('Dikembalikan', $this->item->refresh()->status);
        $this->assertSame('Disetujui', $second->refresh()->status);
        $this->assertSame('Ditolak', $first->refresh()->status);
        $this->patch(route('claims.review', $first), ['status' => 'Disetujui'])->assertSessionHasErrors('status');
        $this->actingAs($this->student)->delete(route('claims.destroy', $second))->assertForbidden();
        $this->get('/riwayat')->assertSee('Klaim disetujui');
        $this->get('/barang/temuan/1')->assertSee($this->item->storage_location);
    }

    public function test_rejections_need_a_note_and_leave_the_item_available(): void
    {
        $this->actingAs($this->admin)->patch('/admin/klaim/1', ['status' => 'Ditolak'])->assertSessionHasErrors('admin_note');
        $this->patch('/admin/klaim/1', ['status' => 'Ditolak', 'admin_note' => 'Mohon foto lama'])->assertSessionHasNoErrors();
        $claim = Claim::findOrFail(1);
        $this->assertSame('Ditemukan', $claim->foundItem->status);
        $this->actingAs($this->student)->get('/klaim/1')->assertOk()->assertSee('Mohon foto lama');
        $this->post('/ajukan/'.$claim->found_item_id, ['proof_description' => 'Dua tanda pada bagian bawah'])->assertSessionHasNoErrors();
    }

    public function test_category_crud_guards_existing_reports(): void
    {
        $this->actingAs($this->admin)->post('/admin/kategori', ['name' => 'Pakaian'])->assertSessionHasNoErrors();
        $cat = Category::whereName('Pakaian')->firstOrFail();
        $this->put(route('categories.update', $cat), ['name' => 'Jaket'])->assertSessionHasNoErrors();
        $this->assertSame('Jaket', $cat->fresh()->name);
        $this->delete(route('categories.destroy', $cat))->assertSessionHasNoErrors();
        $this->assertModelMissing($cat);
        $this->delete('/admin/kategori/1')->assertSessionHasErrors();
    }

    public function test_admin_user_crud_and_data_protection(): void
    {
        $this->actingAs($this->admin)->post('/admin/pengguna', $this->account())->assertSessionHasNoErrors();
        $user = User::where('nim', 'L123456')->firstOrFail();
        $this->put(route('users.update', $user), ['role' => 'mahasiswa', 'password' => null, 'password_confirmation' => null] + $this->account())->assertSessionHasNoErrors();
        $this->assertSame('mahasiswa',$user->fresh()->role);
        $this->delete(route('users.destroy',$user))->assertSessionHasNoErrors();
        $this->assertModelMissing($user);
        $this->delete('/admin/pengguna/2')->assertSessionHasErrors();
    }
}
