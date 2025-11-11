<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Penjualan;

class penjualanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Penjualan::create([
            'name' => 'Ahmad Rahman',
            'username' => 'ahmad_rahman',
            'email' => 'ahmad.rahman@example.com',
            'diskon' => 10.00,
            'tanggal' => '2025-01-15',
        ]);

        Penjualan::create([
            'name' => 'Siti Nurhaliza',
            'username' => 'siti_nurhaliza',
            'email' => 'siti.nurhaliza@example.com',
            'diskon' => 15.50,
            'tanggal' => '2025-02-20',
        ]);

        Penjualan::create([
            'name' => 'Budi Santoso',
            'username' => 'budi_santoso',
            'email' => 'budi.santoso@example.com',
            'diskon' => 5.00,
            'tanggal' => '2025-03-10',
        ]);

        Penjualan::create([
            'name' => 'Maya Sari',
            'username' => 'maya_sari',
            'email' => 'maya.sari@example.com',
            'diskon' => 20.00,
            'tanggal' => '2025-04-05',
        ]);

        Penjualan::create([
            'name' => 'Rizki Pratama',
            'username' => 'rizki_pratama',
            'email' => 'rizki.pratama@example.com',
            'diskon' => 8.75,
            'tanggal' => '2025-05-12',
        ]);
    }
}
