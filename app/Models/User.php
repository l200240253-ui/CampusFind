<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $attributes = ['role' => 'mahasiswa'];

    protected $fillable = ['name', 'email', 'password', 'nim', 'no_hp'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function lostReports()
    {
        return $this->hasMany(LostReport::class);
    }

    public function foundItems()
    {
        return $this->hasMany(FoundItem::class);
    }

    public function claims()
    {
        return $this->hasMany(Claim::class);
    }
}
