<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            ['name' => 'User Mahasiswa', 'email' => 'mahasiswa@itk.ac.id', 'username' => 'mahasiswa', 'role' => 'mahasiswa'],
            ['name' => 'User Dosen', 'email' => 'dosen@itk.ac.id', 'username' => 'dosen', 'role' => 'dosen'],
            ['name' => 'User Tenaga Kependidikan', 'email' => 'tendik@itk.ac.id', 'username' => 'tendik', 'role' => 'tendik'],
            ['name' => 'User Koordinator Program Studi', 'email' => 'koorpro@itk.ac.id', 'username' => 'koorpro', 'role' => 'koorpro']
        ];

        foreach ($users as $userData) {
            $user = User::create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'username' => $userData['username'],
                'password' => Hash::make('password')
            ]);

            $user->assignRole($userData['role']);
        }
    }
}
