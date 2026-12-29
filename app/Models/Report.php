<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

abstract class Report extends Model
{
    protected $guarded = ['id', 'user_id', 'status'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isFound(): bool
    {
        return $this instanceof FoundItem;
    }

    public function finished(): bool
    {
        return $this->status === 'Dikembalikan';
    }

    public function manageableBy(?User $user): bool
    {
        return $user && ($user->isAdmin() || $this->user_id === $user->id);
    }

    public function url(string $action = 'show'): string
    {
        return route('items.'.$action, [static::TYPE, $this->id]);
    }

    public static function forType(string $kind): string
    {
        return match ($kind) {
            'hilang' => LostReport::class,'temuan' => FoundItem::class,default => abort(404)
        };
    }
}
