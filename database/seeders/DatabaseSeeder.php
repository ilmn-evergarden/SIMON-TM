<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Users
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Bengkel',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'pelanggan@example.com'],
            [
                'name' => 'Budi Pelanggan',
                'role' => 'pelanggan',
                'password' => Hash::make('password'),
            ]
        );

        // Seed Services
        $services = [
            [
                'service_name' => 'Servis Ringan',
                'description' => 'Pembersihan karburator/injeksi, pengecekan busi, dan rantai.',
                'estimated_duration' => 30,
            ],
            [
                'service_name' => 'Ganti Oli',
                'description' => 'Penggantian oli mesin dan oli gardan berkala.',
                'estimated_duration' => 15,
            ],
            [
                'service_name' => 'Servis Besar',
                'description' => 'Turun mesin, pembersihan kerak ruang bakar, ganti piston.',
                'estimated_duration' => 120,
            ],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(
                ['service_name' => $service['service_name']],
                $service
            );
        }
    }
}
