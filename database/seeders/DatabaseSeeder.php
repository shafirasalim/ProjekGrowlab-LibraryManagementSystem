<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // role
        $adminRole = Role::create(['name' => 'Admin']);
        $studentRole = Role::create(['name' => 'Student']);

        // user admin
        $admin = User::create([
            'name' => 'Admin Perpustakaan',
            'email' => 'admin@library.com',
            'password' => bcrypt('admin123'),
        ]);
        $admin->assignRole($adminRole);

        // user student
        $student = User::create([
            'name' => 'Budi Mahasiswa',
            'email' => 'budi@college.com',
            'password' => bcrypt('budi123'),
        ]);
        $student->assignRole($studentRole);
    }
}