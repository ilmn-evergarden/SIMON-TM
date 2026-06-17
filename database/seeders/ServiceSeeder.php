<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('services')->insert([
    [
        'service_name' => 'Ganti Oli',
        'description' => 'Penggantian oli mesin',
    ],
    [
        'service_name' => 'Tune Up',
        'description' => 'Penyetelan mesin',
    ],
    [
        'service_name' => 'Servis Ringan',
        'description' => 'Pemeriksaan umum kendaraan',
    ],
    [
        'service_name' => 'Servis Berat',
        'description' => 'Perbaikan menyeluruh',
    ]
]);
    }
    
}
