<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin Dapur Pak Pede',
            'email'    => 'admin@dapurpakpede.test',
            'password' => 'password',   // otomatis di-hash oleh cast 'hashed'
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Karyawan Contoh',
            'email'    => 'karyawan@dapurpakpede.test',
            'password' => 'password',
            'role'     => 'karyawan',
        ]);
    }
}