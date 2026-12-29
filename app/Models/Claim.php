<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Claim extends Model
{
    protected $fillable = ['proof_description', 'proof_photo'];

    protected $casts = ['reviewed_at' => 'datetime'];

    public function foundItem()
    {
        return $this->belongsTo(FoundItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function pending(): bool
    {
        return $this->status === 'Menunggu';
    }
}
