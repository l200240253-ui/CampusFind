<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = ['user_id', 'actor_id', 'message'];

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public static function record(string $message, ?int $owner = null): void
    {
        self::create(['user_id' => $owner ?? auth()->id(), 'actor_id' => auth()->id(), 'message' => $message]);
    }
}
