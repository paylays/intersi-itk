<?php

namespace App\Services\Master;

use App\Models\Dosen;
use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Exception;

class DosenService
{
    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'username' => $data['email'],
                'email' => $data['email'],
                'password' => Hash::make($data['nip']), 
            ]);

            $this->assignRolesToUser($user, $data['roles'] ?? []);

            return Dosen::create([
                'user_id' => $user->id,
                'nama_dosen' => $data['name'],
                'email' => $data['email'],
                'nip' => $data['nip'],
                'prodi' => $data['prodi'] ?? null,
                'asal_instansi' => $data['asal_instansi'] ?? null,
                'jabatan_akademik' => $data['jabatan_akademik'] ?? null,
                'is_eksternal' => !empty($data['asal_instansi']),
            ]);
        });
    }

    public function update(Dosen $dosen, array $data)
    {
        return DB::transaction(function () use ($dosen, $data) {
            if ($dosen->user) {
                $userUpdateData = [
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'username' => $data['email'],
                ];

                if ($dosen->nip !== $data['nip']) {
                    $userUpdateData['password'] = Hash::make($data['nip']);
                }

                $dosen->user->update($userUpdateData);

                $this->assignRolesToUser($dosen->user, $data['roles'] ?? [], true);
            }

            $dosen->update([
                'nama_dosen' => $data['name'],
                'email' => $data['email'],
                'nip' => $data['nip'],
                'prodi' => $data['prodi'] ?? null,
                'asal_instansi' => $data['asal_instansi'] ?? null,
                'jabatan_akademik' => $data['jabatan_akademik'] ?? null,
                'is_eksternal' => !empty($data['asal_instansi']),
            ]);

            return $dosen;
        });
    }

    public function delete(Dosen $dosen)
    {
        return DB::transaction(function () use ($dosen) {
            $user = $dosen->user;
            $dosen->delete();

            if ($user) {
                $user->delete();
            }
            
            return true;
        });
    }

    private function assignRolesToUser(User $user, array $extraRoles, bool $isSync = false)
    {
        $roles = [UserRole::DOSEN->value];

        if (!empty($extraRoles)) {
            $roles = array_unique(array_merge($roles, $extraRoles));
        }

        if ($isSync) {
            $user->syncRoles($roles);
        } else {
            $user->assignRole($roles);
        }
    }
}
