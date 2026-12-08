<?php

namespace Database\Seeders;

use App\Models\Prodi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        // 1. Super Admin (BAAK / Akademik Pusat)
        User::updateOrCreate(
            ['email' => 'admin@politeknik.ac.id'],
            [
                'name' => 'Super Admin (BAAK)',
                'password' => $password,
                'role' => 'superadmin',
                'prodi_id' => null,
            ]
        );

        // 2. Admin Prodi untuk masing-masing program studi
        $prodiUsers = [
            'TREM' => ['name' => 'Admin Prodi TREM', 'email' => 'admin.trem@politeknik.ac.id'],
            'RPL' => ['name' => 'Admin Prodi RPL',  'email' => 'admin.rpl@politeknik.ac.id'],
            'BD' => ['name' => 'Admin Prodi BD',   'email' => 'admin.bd@politeknik.ac.id'],
            'MRI' => ['name' => 'Admin Prodi MRI',  'email' => 'admin.mri@politeknik.ac.id'],
        ];

        foreach ($prodiUsers as $kode => $userData) {
            $prodi = Prodi::where('kode', $kode)->first();
            if ($prodi) {
                User::updateOrCreate(
                    ['email' => $userData['email']],
                    [
                        'name' => $userData['name'],
                        'password' => $password,
                        'role' => 'admin_prodi',
                        'prodi_id' => $prodi->id,
                    ]
                );
            }
        }
    }
}
