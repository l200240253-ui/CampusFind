<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Claim;
use App\Models\FoundItem;
use App\Support\Photos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ClaimController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['status' => 'nullable|in:Menunggu,Disetujui,Ditolak']);
        $claims = Claim::with(['user', 'foundItem'])
            ->when(! $request->user()->isAdmin(), fn ($q) => $q->where('user_id', $request->user()->id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest('id')->paginate(15)->withQueryString();

        return view('claims.index', compact('claims'));
    }

    private function authorizeRead(Claim $claim): void
    {
        abort_unless(auth()->user()->isAdmin() || $claim->user_id === auth()->id(), 403);
    }

    public function show(Claim $claim)
    {
        $this->authorizeRead($claim);

        return view('claims.show', compact('claim'));
    }

    public function proof(Claim $claim)
    {
        $this->authorizeRead($claim);

        return Photos::response($claim->proof_photo);
    }

    private function check(FoundItem $item, ?Claim $claim = null): void
    {
        abort_if($item->user_id === auth()->id(), 403);
        if ($claim) {
            abort_unless($claim->user_id === auth()->id() && $claim->pending(), 403);
        }
        if ($item->finished()) {
            throw ValidationException::withMessages(['claim' => 'Barang ini sudah dikembalikan.']);
        }
        if (! $claim && $item->claims()->where('user_id', auth()->id())->where('status', 'Menunggu')->exists()) {
            throw ValidationException::withMessages(['claim' => 'Kamu masih memiliki klaim yang menunggu verifikasi.']);
        }
    }

    public function create(FoundItem $item)
    {
        $this->check($item);

        return view('claims.form', ['item' => $item, 'claim' => new Claim]);
    }

    public function edit(Claim $claim)
    {
        $this->check($claim->foundItem, $claim);

        return view('claims.form', ['item' => $claim->foundItem, 'claim' => $claim]);
    }

    public function store(Request $request, FoundItem $item)
    {
        return $this->save($request, $item);
    }

    public function update(Request $request, Claim $claim)
    {
        return $this->save($request, $claim->foundItem, $claim);
    }

    private function save(Request $request, FoundItem $item, ?Claim $claim = null)
    {
        $this->check($item, $claim);
        $request->validate([
            'proof_description' => [$claim?->proof_photo ? 'nullable' : 'required_without:proof_photo', 'nullable', 'string', 'min:10', 'max:2000'],
            'proof_photo' => Photos::RULES,
        ]);
        $saved = Photos::replace($request, 'proof_photo', function ($path) use ($request, $item, $claim) {
            $locked = FoundItem::lockForUpdate()->findOrFail($item->id);
            $current = $claim ? Claim::lockForUpdate()->findOrFail($claim->id) : null;
            $this->check($locked, $current);
            $current ??= new Claim;
            $current->user()->associate($request->user());
            $current->proof_description = $request->input('proof_description');
            if ($path) {
                Photos::remove($current->proof_photo);
                $current->proof_photo = $path;
            }
            $locked->claims()->save($current);
            Activity::record(($claim ? 'Mengubah' : 'Mengajukan').' klaim · '.$locked->item_name);

            return $current;
        });

        return to_route('claims.show', $saved)->with('success', 'Klaim disimpan dan menunggu verifikasi admin.');
    }

    public function destroy(Claim $claim)
    {
        DB::transaction(function () use ($claim) {
            $item = FoundItem::lockForUpdate()->findOrFail($claim->found_item_id);
            $current = Claim::lockForUpdate()->findOrFail($claim->id);
            $this->check($item, $current);
            $current->delete();
            Photos::remove($current->proof_photo);
            Activity::record('Membatalkan klaim · '.$item->item_name);
        });

        return to_route('claims.index')->with('success', 'Klaim dibatalkan.');
    }

    public function review(Request $request, Claim $claim)
    {
        $data = $request->validate(['status' => 'required|in:Disetujui,Ditolak', 'admin_note' => 'nullable|required_if:status,Ditolak|string|max:1000'],
            ['admin_note.required_if' => 'Tuliskan alasan penolakan agar pengaju dapat memperbaiki bukti.']);
        DB::transaction(function () use ($claim, $data) {
            // Semua operasi klaim mengunci barang terlebih dahulu untuk mencegah persetujuan ganda.
            $item = FoundItem::lockForUpdate()->findOrFail($claim->found_item_id);
            $current = Claim::lockForUpdate()->findOrFail($claim->id);
            abort_if($current->user_id === auth()->id(), 403);
            if ($item->finished() || ! $current->pending()) {
                throw ValidationException::withMessages(['status' => 'Klaim ini sudah selesai diproses.']);
            }
            $this->decide($current, $item, $data['status'], $data['admin_note'] ?? null);
            if ($data['status'] === 'Disetujui') {
                $item->status = 'Dikembalikan';
                $item->save();
                Activity::record('Barang dikembalikan · '.$item->item_name, $item->user_id);
                foreach ($item->claims()->where('status', 'Menunggu')->lockForUpdate()->get() as $other) {
                    $this->decide($other, $item, 'Ditolak', 'Barang telah dikembalikan kepada pemilik yang terverifikasi.');
                }
            }
        });

        return to_route('claims.show', $claim)->with('success', 'Keputusan berhasil dicatat.');
    }

    private function decide(Claim $claim, FoundItem $item, string $status, ?string $note): void
    {
        $claim->status = $status;
        $claim->reviewer_id = auth()->id();
        $claim->reviewed_at = now();
        $claim->admin_note = $note;
        $claim->save();
        Activity::record('Klaim '.strtolower($status).' · '.$item->item_name,$claim->user_id);
    }
}
