<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo, hanya untuk pengujian lokal.
        $accounts = [
            ['24110000', 'Mahasiswa STMIK', Role::Student, 'Teknik Informatika'],
            ['24110001', 'Suci Fera Marsanda', Role::Student, 'Teknik Informatika'],
            ['24110009', 'Rosa Sri Setiawati', Role::Student, 'Teknik Informatika'],
            ['24110034', 'Risman Nurrizki', Role::Student, 'Teknik Informatika'],
            ['24110037', 'Rizki Swi Santoso', Role::Student, 'Teknik Informatika'],
            ['admin', 'Admin Perpustakaan', Role::Admin, null],
            ['kepala', 'Kepala Perpustakaan', Role::Head, null],
        ];

        foreach ($accounts as [$username, $name, $role, $program]) {
            User::updateOrCreate(['username' => $username], [
                'name' => $name,
                'role' => $role,
                'study_program' => $program,
                'password' => Hash::make('password'),
            ]);
        }

        $this->call([CatalogSeeder::class, LoanSeeder::class]);
    }
}
