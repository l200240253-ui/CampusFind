<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Validation\Rule;

class AccountRules
{
    public static function rules(?User $user = null, bool $student = true): array
    {
        return [
            'name' => ['required', 'string', 'max:90'],
            'nim' => [$student ? 'required' : 'nullable', 'alpha_num:ascii', 'max:24', Rule::unique('users')->ignore($user?->id)],
            'no_hp' => ['required', 'string', 'regex:/^(\+62|62|0)[0-9]{8,14}$/'],
            'email' => ['required', 'email', 'max:180', Rule::unique('users')->ignore($user?->id)],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'max:72', 'confirmed'],
        ];
    }
}
