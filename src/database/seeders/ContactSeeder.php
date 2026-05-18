<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        $contacts = [
            [
                'name' => 'Instagram',
                'icon' => '📷',
                'url' => 'https://instagram.com/ikkkyyyss',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'GitHub',
                'icon' => '💻',
                'url' => 'https://github.com/RizkyOsy',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'LinkedIn',
                'icon' => '💼',
                'url' => 'https://linkedin.com/in/username',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'WhatsApp',
                'icon' => '💬',
                'url' => 'https://wa.me/6289509452079',
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($contacts as $contact) {
            Contact::updateOrCreate(
                ['name' => $contact['name']],
                $contact
            );
        }
    }
}