<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@rental.test'],
            ['name' => 'Administrator', 'password' => 'password', 'role' => 'admin']
        );

        $petugas1 = User::firstOrCreate(
            ['email' => 'petugas1@rental.test'],
            ['name' => 'Budi Santoso', 'password' => 'password', 'role' => 'petugas']
        );

        User::firstOrCreate(
            ['email' => 'petugas2@rental.test'],
            ['name' => 'Siti Aminah', 'password' => 'password', 'role' => 'petugas']
        );

        $pelanggan1 = User::firstOrCreate(
            ['email' => 'pelanggan1@rental.test'],
            ['name' => 'Andi Wijaya', 'password' => 'password', 'role' => 'pelanggan']
        );

        $pelanggan2 = User::firstOrCreate(
            ['email' => 'pelanggan2@rental.test'],
            ['name' => 'Rina Kartika', 'password' => 'password', 'role' => 'pelanggan']
        );

        $pelanggan3 = User::firstOrCreate(
            ['email' => 'pelanggan3@rental.test'],
            ['name' => 'Dedi Pratama', 'password' => 'password', 'role' => 'pelanggan']
        );

        Pelanggan::updateOrCreate(
            ['user_id' => $pelanggan1->id],
            [
                'nik' => '3201010101010001',
                'no_sim' => 'SIM-3201-0001',
                'alamat' => 'Jl. Merdeka No. 10, Bogor',
                'telepon' => '081234567801',
            ]
        );

        Pelanggan::updateOrCreate(
            ['user_id' => $pelanggan2->id],
            [
                'nik' => '3201010101010002',
                'no_sim' => 'SIM-3201-0002',
                'alamat' => 'Jl. Pajajaran No. 25, Bogor',
                'telepon' => '081234567802',
            ]
        );

        Pelanggan::updateOrCreate(
            ['user_id' => $pelanggan3->id],
            [
                'nik' => '3201010101010003',
                'no_sim' => 'SIM-3201-0003',
                'alamat' => 'Jl. Sudirman No. 7, Jakarta',
                'telepon' => '081234567803',
            ]
        );

        $this->command?->info("Petugas contoh: {$petugas1->email}");
    }
}
