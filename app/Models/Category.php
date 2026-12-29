<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'description'];

    public function lostReports()
    {
        return $this->hasMany(LostReport::class);
    }

    public function foundItems()
    {
        return $this->hasMany(FoundItem::class);
    }
}
