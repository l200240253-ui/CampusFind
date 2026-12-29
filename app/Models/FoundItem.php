<?php

namespace App\Models;

class FoundItem extends Report
{
    public const TYPE = 'temuan';

    public const LOCATION = 'found_location';

    public const DATE = 'found_date';

    protected $casts = ['found_date' => 'date'];

    public function claims()
    {
        return $this->hasMany(Claim::class);
    }
}
