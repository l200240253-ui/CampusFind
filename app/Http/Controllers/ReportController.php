<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Category;
use App\Models\Report;
use App\Support\Photos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReportController extends Controller
{
    private function get(string $kind, int $id, bool $lock = false): Report
    {
        $model = Report::forType($kind);

        return $model::query()->when($lock, fn ($q) => $q->lockForUpdate())->findOrFail($id);
    }

    public function show(Request $request, string $kind, int $id)
    {
        $item = $this->get($kind, $id);
        $user = $request->user();
        $manage = $item->manageableBy($user);
        $claim = $item->isFound() && $user ? $item->claims()->where('user_id', $user->id)->latest('id')->first() : null;

        return view('items.show', compact('item', 'kind', 'manage', 'claim'));
    }

    public function photo(string $kind, int $id)
    {
        return Photos::response($this->get($kind, $id)->photo);
    }

    private function editable(Report $item): void
    {
        abort_unless($item->manageableBy(auth()->user()), 403);
        if ($item->finished() || ($item->isFound() && $item->claims()->where('status', 'Menunggu')->exists())) {
            throw ValidationException::withMessages(['item' => 'Laporan terkunci selama verifikasi atau setelah pengembalian.']);
        }
    }

    public function form(Request $request, string $kind, ?int $id = null)
    {
        $model = Report::forType($kind);
        $item = $id !== null ? $this->get($kind, $id) : new $model;
        if ($item->exists) {
            $this->editable($item);
        } else {
            abort_if($request->user()->isAdmin() && ! $item->isFound(), 403);
        }
        $categories = Category::orderBy('name')->get();

        return view('items.form', compact('kind', 'item', 'categories'));
    }

    public function save(Request $request, string $kind, ?int $id = null)
    {
        $model = Report::forType($kind);
        if ($id === null) {
            abort_if($request->user()->isAdmin() && $kind === 'hilang', 403);
        } else {
            $this->editable($this->get($kind, $id));
        }
        $rules = [
            'item_name' => 'required|string|max:100', 'category_id' => 'required|exists:categories,id',
            'description' => 'required|string|min:5|max:2000', $model::LOCATION => 'required|string|max:150',
            $model::DATE => 'required|date_format:Y-m-d|before_or_equal:today',
            'event_time' => 'nullable|date_format:H:i', 'photo' => Photos::RULES,
        ];
        if ($kind === 'temuan') {
            $rules['storage_location'] = 'required|string|max:150';
        } else {
            $rules['share_contact'] = 'sometimes|boolean';
        }
        $data = $request->validate($rules);
        unset($data['photo']);
        if ($kind === 'hilang') {
            $data['share_contact'] = $request->boolean('share_contact');
        }
        $item = Photos::replace($request, 'photo', function ($path) use ($request, $model, $kind, $id, $data) {
            if ($id === null) {
                $item = new $model;
                $item->user()->associate($request->user());
            } else {
                $item = $this->get($kind, $id, true);
                $this->editable($item);
            }
            if ($path) {
                Photos::remove($item->photo);
                $item->photo = $path;
            }
            $item->fill($data)->save();
            Activity::record(($id ? 'Mengubah' : 'Membuat').' laporan '.$kind.' · '.$item->item_name, $item->user_id);

            return $item;
        });

        return redirect($item->url())->with('success', 'Laporan berhasil disimpan.');
    }

    public function close(int $id)
    {
        DB::transaction(function () use ($id) {
            $item = $this->get('hilang', $id, true);
            $this->editable($item);
            $item->status = 'Dikembalikan';
            $item->save();
            Activity::record('Barang sudah kembali · '.$item->item_name, $item->user_id);
        });

        return back()->with('success', 'Laporan ditutup. Status barang kini Dikembalikan.');
    }

    public function destroy(string $kind, int $id)
    {
        DB::transaction(function () use ($kind, $id) {
            $item = $this->get($kind, $id, true);
            $this->editable($item);
            if ($item->isFound() && $item->claims()->exists()) {
                throw ValidationException::withMessages(['item' => 'Barang dengan riwayat klaim tidak dapat dihapus.']);
            }
            Activity::record('Menghapus laporan '.$kind.' · '.$item->item_name, $item->user_id);
            $item->delete();
            Photos::remove($item->photo);
        });

        return to_route('dashboard')->with('success','Laporan dihapus.');
    }
}
