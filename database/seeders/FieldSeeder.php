<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Field;

class FieldSeeder extends Seeder
{
    public function run(): void
    {
        $fields = [
            ['name' => 'Futsal',      'price_per_hour' => 120000],
            ['name' => 'Basket',      'price_per_hour' => 120000],
            ['name' => 'Badminton',   'price_per_hour' => 70000],
            ['name' => 'Mini Soccer', 'price_per_hour' => 200000],
        ];

        foreach ($fields as $field) {
            Field::create($field);
        }
    }
}
