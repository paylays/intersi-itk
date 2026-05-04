<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Mahasiswa;
use App\Enums\UserRole;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dataMahasiswa = [
            ['nama' => 'Tiyas Intan Saputri', 'nim' => '10221001'],
            ['nama' => 'Nurma Yulan Dari', 'nim' => '10221002'],
            ['nama' => 'Permadi', 'nim' => '10221003'],
            ['nama' => 'Maria Reminiscere Siregar Silo', 'nim' => '10221004'],
            ['nama' => 'Intan', 'nim' => '10221005'],
            ['nama' => 'Gibran Ivantry Dilma', 'nim' => '10221006'],
            ['nama' => 'Marshanda Aura Zefanya Susilo', 'nim' => '10221007'],
            ['nama' => 'Dicky Ramadhoni Oktagian', 'nim' => '10221009'],
            ['nama' => 'Nakhwah Fadiyatul Abidah', 'nim' => '10221010'],
            ['nama' => 'Robert Rizaldy Salu', 'nim' => '10221011'],
            ['nama' => 'Adji Muhammad Rizki Armanda', 'nim' => '10221012'],
            ['nama' => 'Rafi Nurhidayatullah', 'nim' => '10221013'],
            ['nama' => 'Siti Aminatuzzuhriyah', 'nim' => '10221014'],
            ['nama' => 'Hikmah Alusmawati', 'nim' => '10221015'],
            ['nama' => 'Nur Halizah', 'nim' => '10221016'],
            ['nama' => 'Aa Maylia Wahyuningtias', 'nim' => '10221017'],
            ['nama' => 'Muhammad Raflie Noor Rizqi', 'nim' => '10221018'],
            ['nama' => 'Nur Fadillah', 'nim' => '10221019'],
            ['nama' => 'Andini Callista Hendriani', 'nim' => '10221020'],
            ['nama' => 'Anggi Virnanda', 'nim' => '10221021'],
            ['nama' => 'Muhammad Irgie Yanuar', 'nim' => '10221022'],
            ['nama' => 'Andi Mira Detavia', 'nim' => '10221023'],
            ['nama' => 'Elifas Lolo Padang', 'nim' => '10221024'],
            ['nama' => 'Muhammad Fajrian Sidiq', 'nim' => '10221025'],
            ['nama' => 'Adhitya Hermawan', 'nim' => '10221026'],
            ['nama' => 'Rahmatullah', 'nim' => '10221027'],
            ['nama' => 'Zaidan Ramadhan Arrazy', 'nim' => '10221028'],
            ['nama' => 'Abdul Fahmi Aziz', 'nim' => '10221029'],
            ['nama' => 'Achmad Maulana Kusnadi', 'nim' => '10221030'],
            ['nama' => 'Jein Ananda', 'nim' => '10221031'],
            ['nama' => 'Tri Wahyuni', 'nim' => '10221032'],
            ['nama' => 'Fathun Ilham', 'nim' => '10221033'],
            ['nama' => 'Zidane Alfarizi', 'nim' => '10221034'],
            ['nama' => 'Muhammad Syahril Faizal', 'nim' => '10221035'],
            ['nama' => 'Siti Ramadhana', 'nim' => '10221036'],
            ['nama' => 'Priyo Galih Prasetyo', 'nim' => '10221037'],
            ['nama' => 'Rahmad Hidayat', 'nim' => '10221038'],
            ['nama' => 'Nadya Siti Malika', 'nim' => '10221039'],
            ['nama' => 'Raihan Abdul Azis Ahyani', 'nim' => '10221040'],
            ['nama' => 'Shello Juliano Julius', 'nim' => '10221041'],
            ['nama' => 'Kayla Salbina a', 'nim' => '10221042'],
            ['nama' => 'Rifki Anashirul', 'nim' => '10221044'],
            ['nama' => 'Khaedar Akhmal Muzacky', 'nim' => '10221045'],
            ['nama' => 'Muhammad Nurhadi Efendi', 'nim' => '10221046'],
            ['nama' => 'Nurisa Rahmi Audining Putri', 'nim' => '10221047'],
            ['nama' => 'Mohammad Qudus', 'nim' => '10221048'],
            ['nama' => 'Hardi Wira Pratama', 'nim' => '10221049'],
            ['nama' => 'Jonathan Mulyadi', 'nim' => '10221050'],
            ['nama' => 'Muhammad Fachrurrozi Attar', 'nim' => '10221051'],
            ['nama' => 'Faiq Athari', 'nim' => '10221052'],
            ['nama' => 'Tiara Anggreiningrum', 'nim' => '10221053'],
            ['nama' => 'Muhammad Surya Saniansyah', 'nim' => '10221054'],
            ['nama' => 'Muhammad Aulia Rahman', 'nim' => '10221055'],
            ['nama' => 'Ghina Alyaa Farraas', 'nim' => '10221056'],
            ['nama' => 'Cahya Galur Permana', 'nim' => '10221057'],
            ['nama' => 'Muhammad Daffa Rayhan', 'nim' => '10221058'],
            ['nama' => 'Gilang Setiawan', 'nim' => '10221059'],
            ['nama' => 'Ghea Amanda Aulia Putri', 'nim' => '10221060'],
            ['nama' => 'Ni Putu Dian Pramesti', 'nim' => '10221061'],
            ['nama' => 'Muhammad Akhza Fachrozy', 'nim' => '10221062'],
            ['nama' => 'Ahmad Baihaqi', 'nim' => '10221063'],
            ['nama' => 'Faris Razzan Rahmatullah', 'nim' => '10221064'],
            ['nama' => 'Eli Satriah Putra', 'nim' => '10221065'],
            ['nama' => 'Faradila Zakiah Nur Hafitsa', 'nim' => '10221066'],
            ['nama' => 'Efhy Wati Manalu', 'nim' => '10221067'],
            ['nama' => 'Zaka Dimasqi Almeyda', 'nim' => '10221068'],
            ['nama' => 'Aqilla Najwan Hamman', 'nim' => '10221069'],
            ['nama' => 'Nandha Aulia', 'nim' => '10221071'],
            ['nama' => 'Rezza Dwi Kirana', 'nim' => '10221072'],
            ['nama' => 'Julice Vaneza Sihaloho', 'nim' => '10221073'],
            ['nama' => 'Anggara Kurniawan', 'nim' => '10221074'],
            ['nama' => 'Nurul Adinda Thalia Salsabila', 'nim' => '10221075'],
            ['nama' => 'Zahra Elycia Armans', 'nim' => '10221076'],
            ['nama' => 'Muhammad Alif Syauqi', 'nim' => '10221077'],
            ['nama' => 'Chintya', 'nim' => '10221078'],
            ['nama' => 'Daniel Jul Braner Cristian Hutabarat', 'nim' => '10221079'],
            ['nama' => 'Muhammad Daffa Rivaldy Darwis', 'nim' => '10221080'],
            ['nama' => 'Taufik Ilham', 'nim' => '10221081'],
            ['nama' => 'Bintang Eka Pratama Pamian', 'nim' => '10221082'],
            ['nama' => 'Alya Vindi Ervia', 'nim' => '10221083'],
            ['nama' => 'Nadhilah Nur Amalina', 'nim' => '10221084'],
            ['nama' => 'Nadia Arviani', 'nim' => '10221085'],
            ['nama' => 'Nadya Alivia Raaph', 'nim' => '10221086'],
            ['nama' => 'Mohammad Adita Nur Syafitra', 'nim' => '10221087'],
            ['nama' => 'Sheva Aryo Susanto', 'nim' => '10221088'],
        ];

        foreach ($dataMahasiswa as $data) {
            DB::transaction(function () use ($data) {
                $email = $data['nim'] . '@student.itk.ac.id';

                if (User::where('email', $email)->exists()) {
                    return;
                }

                // 1. Create User
                $user = User::create([
                    'name'     => $data['nama'],
                    'username' => $email,
                    'email'    => $email,
                    'password' => Hash::make($data['nim']),
                ]);

                // 2. Assign Role Mahasiswa
                $user->assignRole(UserRole::MAHASISWA->value);

                // 3. Create Profile Mahasiswa
                Mahasiswa::create([
                    'user_id'       => $user->id,
                    'nama'          => $data['nama'],
                    'nim'           => $data['nim'],
                    'email'         => $email,
                    'nomor_telepon' => null,
                ]);
            });
        }
    }
}
