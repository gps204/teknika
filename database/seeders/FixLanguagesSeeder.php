<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Language;

class FixLanguagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $languages = [
            [
                'name' => 'English',
                'code' => 'en',
                'status' => 'active',
            ],
            [
                'name' => 'Indonesia',
                'code' => 'id',
                'status' => 'active',
            ],
        ];

        foreach ($languages as $language) {
            // Check if language already exists to avoid duplicates
            $existing = Language::where('code', $language['code'])->first();
            if (!$existing) {
                Language::create($language);
                $this->command->info("Created language: {$language['name']}");
            } else {
                $this->command->info("Language already exists: {$language['name']}");
            }
        }
    }
}