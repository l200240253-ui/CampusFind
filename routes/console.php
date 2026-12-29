<?php

use App\Models\User;
use App\Support\AccountRules;
use Illuminate\Support\Facades\Artisan;

Artisan::command('campusfind:admin', function () {
    $data = ['name' => $this->ask('Nama admin'), 'email' => $this->ask('Email admin'), 'no_hp' => $this->ask('Nomor HP'),
        'password' => $this->secret('Kata sandi minimal 8 karakter'), 'password_confirmation' => $this->secret('Ulangi kata sandi')];
    $validator = validator($data, AccountRules::rules(null, false));
    if ($validator->fails()) {
        $this->error($validator->errors()->first());

        return 1;
    }
    $user = new User($validator->validated());
    $user->role = 'admin';
    $user->save();
    $this->info('Akun admin berhasil dibuat.');
})->purpose('Buat akun admin pertama tanpa data contoh');
