<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Dosen;
use App\Enums\UserRole;

class DosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dataDosen = [
            [
                'name' => 'Rosa Eliviani, S.Kom., M.T',
                'nip' => '199808102025062011',
                'email' => 'rosa.eliviani@lecturer.itk.ac.id'
            ],
            [
                'name' => 'Arif Wicaksono Septyanto, M.Kom',
                'nip' => '199209182022031009',
                'email' => 'arif.wicaksono@lecturer.itk.ac.id'
            ],
            [
                'name' => 'Henokh Lugo Hariyanto, M.Sc',
                'nip' => '199303062022041001',
                'email' => 'henokh.lugo@lecturer.itk.ac.id'
            ],
            [
                'name' => 'Nursanti Novi Arisa, M.Kom',
                'nip' => '199111032020122004',
                'email' => 'nursanti.novi@lecturer.itk.ac.id'
            ],
            [
                'name' => 'Vika Fitratunnany Insanittaqwa, S.Kom., M.Kom',
                'nip' => '199107152022032016',
                'email' => 'vika.fitra@lecturer.itk.ac.id'
            ],
            [
                'name' => 'Hendy Indrawan Sunardi, S.Kom., M.Eng',
                'nip' => '199203302024061002',
                'email' => 'hendyindrawan@lecturer.itk.ac.id'
            ],
            [
                'name' => 'Dwi Nur Amalia, S.Kom., M.Kom',
                'nip' => '199510172024062001',
                'email' => 'amalia@lecturer.itk.ac.id'
            ],
            [
                'name' => 'Aidil Saputra Kirsan, S.ST., M.Tr.Kom',
                'nip' => '199403172025061004',
                'email' => 'aidil@lecturer.itk.ac.id'
            ],
            [
                'name' => 'M. Ihsan Alfani Putera, S.Tr.Kom, M.Kom',
                'nip' => '199208302019031016',
                'email' => 'ihsanalfani@lecturer.itk.ac.id'
            ],
            [
                'name' => 'Ir. I Putu Deny Arthawan Sugih Prabowo, M.Eng',
                'nip' => '199010192019031008',
                'email' => 'putudeny.asp@lecturer.itk.ac.id'
            ],
            [
                'name' => 'Dwi Arief Prambudi, M.Kom.',
                'nip' => '199208012019031010',
                'email' => 'dwiariefprambudi@lecturer.itk.ac.id'
            ],
            [
                'name' => 'M. Gilvy Langgawan Putra, S.Kom., M.MT',
                'nip' => '199405112019031010',
                'email' => 'gilvy.langgawan@lecturer.itk.ac.id'
            ],
            [
                'name' => 'Yuyun Tri Wiranti, S.Kom., M.MT',
                'nip' => '199008092019032016',
                'email' => 'yuyun@lecturer.itk.ac.id'
            ],
            [
                'name' => 'Sri Rahayu Natasia, S.Kom, M.Si., M.Sc',
                'nip' => '199001082020122003',
                'email' => 'natasia.ayu@lecturer.itk.ac.id'
            ],
            [
                'name' => 'Lovinta Happy Atrinawati, S.T., M.T., CISA',
                'nip' => '198904152018032001',
                'email' => 'lovinta@lecturer.itk.ac.id'
            ],
        ];

        foreach ($dataDosen as $data) {
            DB::transaction(function () use ($data) {
                if (User::where('email', $data['email'])->exists()) {
                    return;
                }

                // 1. Create User
                $user = User::create([
                    'name'     => $data['name'],
                    'username' => $data['email'],
                    'email'    => $data['email'],
                    'password' => Hash::make($data['nip']),
                ]);

                // 2. Assign Role Dosen
               $user->assignRole(UserRole::DOSEN->value);

                // 3. Create Profile Dosen
                Dosen::create([
                    'user_id'          => $user->id,
                    'nama_dosen'       => $data['name'],
                    'email'            => $data['email'],
                    'nip'              => $data['nip'],
                    'prodi'            => 'Sistem Informasi',
                    'asal_instansi'    => null,
                    'jabatan_akademik' => 'Asisten Ahli',
                    'is_eksternal'     => false,
                ]);
            });
        }
    }
}
