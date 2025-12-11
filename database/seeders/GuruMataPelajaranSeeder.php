<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\MataPelajaran;
use Illuminate\Support\Facades\Hash;

class GuruMataPelajaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data mata pelajaran
        $mataPelajaran = [
            'Matematika',
            'Bahasa Inggris',
            'Bahasa Arab',
            'IPA',
            'Prakarya',
            'Basa Sunda',
            'SKI',
            'Akidah Akhlak',
            'Bahasa Indonesia',
            'Fiqih',
            'Al-Qur\'an Hadist',
            'Penjaskes',
            'IPS',
            'PKN',
            'Seni Budaya',
            'Tahsin',
            'TU',
            'BTQ',
            'PJOK',
        ];

        // Simpan mata pelajaran ke database
        $mapelData = [];
        foreach ($mataPelajaran as $mapel) {
            $mapelData[$mapel] = MataPelajaran::firstOrCreate(['nama' => $mapel]);
        }

        // Data guru dan mata pelajaran mereka
        $guruData = [
            [
                'name' => 'Syifa Restu R',
                'email' => 'syifarestu81@gmail.com',
                'password' => Hash::make('password123'),
                'mata_pelajaran' => ['TU', 'Seni Budaya'],
            ],
            [
                'name' => 'Keysa Anjani',
                'email' => 'keysa8406@gmail.com',
                'password' => Hash::make('password123'),
                'mata_pelajaran' => ['Bahasa Inggris'],
            ],
            [
                'name' => 'Desi Nurfalah',
                'email' => 'desinurfalah24@gmail.com',
                'password' => Hash::make('password123'),
                'mata_pelajaran' => ['Bahasa Indonesia'],
            ],
            [
                'name' => 'Sopyan',
                'email' => 'sopyanikhsananda@gmail.com',
                'password' => Hash::make('password123'),
                'mata_pelajaran' => ['PKN'],
            ],
            [
                'name' => 'Weni Azmi',
                'email' => 'wenibustamin27@gmail.com',
                'password' => Hash::make('password123'),
                'mata_pelajaran' => ['Tahsin'],
            ],
            [
                'name' => 'Tintin Martini',
                'email' => 'tintinmartini184@gmail.com',
                'password' => Hash::make('password123'),
                'mata_pelajaran' => ['BTQ'],
            ],
            [
                'name' => 'Fadli',
                'email' => 'fadliziyad123@gmail.com',
                'password' => Hash::make('password123'),
                'mata_pelajaran' => ['Bahasa Arab'],
            ],
            [
                'name' => 'Siti Mundari',
                'email' => 'sitimundari54@gmail.com',
                'password' => Hash::make('password123'),
                'mata_pelajaran' => ['IPA', 'Prakarya'],
            ],
            [
                'name' => 'Nurhadi',
                'email' => 'mundarinurhadi@gmail.com',
                'password' => Hash::make('password123'),
                'mata_pelajaran' => ['Matematika'],
            ],
            [
                'name' => 'Hamzah Najmudin',
                'email' => 'zahnajmudin10@gmail.com',
                'password' => Hash::make('password123'),
                'mata_pelajaran' => ['Penjaskes', 'IPS'],
            ],
            [
                'name' => 'Rizmal',
                'email' => 'rizmalmaulana25@gmail.com',
                'password' => Hash::make('password123'),
                'mata_pelajaran' => ['Al-Qur\'an Hadist', 'Fiqih'],
            ],
            [
                'name' => 'Maman Suparman, A.KS',
                'email' => 'mamansuparmanaks07@gmail.com',
                'password' => Hash::make('password123'),
                'mata_pelajaran' => [], // Kepala Madrasah tidak mengajar mata pelajaran
            ],
        ];

        // Buat user dan attach mata pelajaran
        foreach ($guruData as $guru) {
            $mataPelajaranGuru = $guru['mata_pelajaran'];
            unset($guru['mata_pelajaran']);

            $user = User::firstOrCreate(
                ['email' => $guru['email']],
                $guru
            );

            // Attach mata pelajaran ke user
            $mapelIds = [];
            foreach ($mataPelajaranGuru as $mapelName) {
                if (isset($mapelData[$mapelName])) {
                    $mapelIds[] = $mapelData[$mapelName]->id;
                }
            }
            if (!empty($mapelIds)) {
                $user->mataPelajaran()->sync($mapelIds);
            }
        }
    }
}
