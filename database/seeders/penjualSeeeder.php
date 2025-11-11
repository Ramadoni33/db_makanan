<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class penjualSeeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('penjuals')->insert([
            'name' => 'Doni',
            'username' => 'doni123',
            'email' => 'doni@example.com',
            'tanggal' => now(),
            'diskon' => 10.00,
        ]);
    }
}
