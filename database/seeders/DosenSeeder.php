<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('DOSEN_EMAIL', 'dosen@example.test');
        $password = env('DOSEN_PASSWORD');

        if (! $password) {
            $this->command->error('Isi DOSEN_PASSWORD di file .env dulu, lalu jalankan seeder lagi.');
            return;
        }

        $user = User::firstOrNew(['email' => $email]);
        $user->forceFill([
            'name'     => 'Dosen',
            'password' => Hash::make($password),
            'role'     => 'dosen',
        ])->save();

        $this->command->info("Akun dosen siap: {$email}");
    }
}