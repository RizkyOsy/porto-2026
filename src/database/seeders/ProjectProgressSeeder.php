<?php

namespace Database\Seeders;

use App\Models\ProjectProgress;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProjectProgressSeeder extends Seeder
{
    public function run(): void
    {
        $projectProgresses = [
            [
                'title' => 'Website Portfolio',
                'description' => 'Membangun website portfolio dengan integrasi admin panel menggunakan Laravel dan Filament.',
                'progress' => 85,
                'status' => 'in_progress',
                'icon' => '💻',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Sistem Catatan Pasien Rumah Sakit',
                'description' => 'Aplikasi manajemen pasien, dokter, dan data rumah sakit berbasis web.',
                'progress' => 70,
                'status' => 'testing',
                'icon' => '🏥',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Dashboard Admin',
                'description' => 'Dashboard admin untuk mengelola project, kontak, dan progress secara dinamis.',
                'progress' => 100,
                'status' => 'completed',
                'icon' => '⚙️',
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($projectProgresses as $projectProgress) {
            ProjectProgress::updateOrCreate(
                ['slug' => Str::slug($projectProgress['title'])],
                [
                    'title' => $projectProgress['title'],
                    'description' => $projectProgress['description'],
                    'progress' => $projectProgress['progress'],
                    'status' => $projectProgress['status'],
                    'icon' => $projectProgress['icon'],
                    'is_active' => $projectProgress['is_active'],
                    'sort_order' => $projectProgress['sort_order'],
                ]
            );
        }
    }
}