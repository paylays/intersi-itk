<?php

namespace App\Services\Master;

use App\Models\Mahasiswa;
use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Exception;

class MahasiswaService
{
    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['nama'],
                'username' => $data['email'],
                'email' => $data['email'],
                'password' => Hash::make($data['nim']),
            ]);

            $user->assignRole(UserRole::MAHASISWA->value);

            return Mahasiswa::create([
                'user_id' => $user->id,
                'nama' => $data['nama'],
                'nim' => $data['nim'],
                'email' => $data['email'],
                'nomor_telepon' => $data['nomor_telepon'] ?? null,
            ]);
        });
    }

    public function update(Mahasiswa $mahasiswa, array $data)
    {
        return DB::transaction(function () use ($mahasiswa, $data) {
            if ($mahasiswa->user) {
                $userUpdateData = [
                    'name' => $data['nama'],
                    'email' => $data['email'],
                    'username' => $data['email'],
                ];

                if ($mahasiswa->nim !== $data['nim']) {
                    $userUpdateData['password'] = Hash::make($data['nim']);
                }

                $mahasiswa->user->update($userUpdateData);
            }

            $mahasiswa->update([
                'nama' => $data['nama'],
                'nim' => $data['nim'],
                'email' => $data['email'],
                'nomor_telepon' => $data['nomor_telepon'] ?? null,
            ]);

            return $mahasiswa;
        });
    }

    public function delete(Mahasiswa $mahasiswa)
    {
        return DB::transaction(function () use ($mahasiswa) {
            $user = $mahasiswa->user;
            
            $mahasiswa->delete();

            if ($user) {
                $user->delete();
            }

            return true;
        });
    }
}
