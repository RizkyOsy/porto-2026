<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title' => 'Web Development',
                'url' => '#',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'UI/UX Design',
                'url' => '#',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Database Design',
                'url' => '#',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'API Integration',
                'url' => '#',
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['title' => $service['title']],
                $service
            );
        }
    }
}