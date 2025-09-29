<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Field;
use App\Models\SubField;

class SubFieldSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil semua field yang sudah dibuat
        $fields = Field::all();

        foreach ($fields as $field) {
            // Buat 1-4 sub lapangan untuk setiap field
            for ($i = 1; $i <= 4; $i++) {
                SubField::create([
                    'field_id' => $field->id,
                    'name'     => $field->name . ' ' . $i, // contoh: Futsal 1, Futsal 2
                ]);
            }
        }
    }
}
