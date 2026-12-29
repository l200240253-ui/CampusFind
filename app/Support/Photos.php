<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class Photos
{
    public const RULES = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];

    // Hapus file lama sesudah transaksi sukses. Bukti klaim selalu di disk privat.
    public static function replace(Request $request, string $key, callable $action)
    {
        $path = $request->file($key)?->store($key === 'photo' ? 'items' : 'proofs', 'local');
        try {
            return DB::transaction(fn () => $action($path));
        } catch (\Throwable $e) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }
            throw $e;
        }
    }

    public static function remove(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'demo/')) {
            DB::afterCommit(fn () => Storage::disk('local')->delete($path));
        }
    }

    public static function response(?string $path)
    {
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path, null, ['X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, no-store']);
    }
}
