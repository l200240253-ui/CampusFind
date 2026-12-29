<?php

namespace App\Models;

class LostReport extends Report
{
    public const TYPE = 'hilang';

    public const LOCATION = 'last_seen_location';

    public const DATE = 'lost_date';

    protected $casts = ['lost_date' => 'date', 'share_contact' => 'boolean'];
}
