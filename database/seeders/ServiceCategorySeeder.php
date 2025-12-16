<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServiceCategory;

class ServiceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Haircuts',
                'slug' => 'haircuts',
            ],
            [
                'name' => 'Beard & Facial Grooming',
                'slug' => 'beard-facial-grooming',
            ],
            [
                'name' => 'Hair & Scalp Treatments',
                'slug' => 'hair-scalp-treatments',
            ],
        ];

        foreach ($categories as $data) {
            ServiceCategory::firstOrCreate(
                ['slug' => $data['slug']], // unique key
                $data
            );
        }
    }
}

