<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiteSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('site_settings')->insert([
            'site_name' => 'Teknika Las',
            'tagline' => 'Ahli Pengelasan dan Konstruksi Besi',
            'meta_title' => 'Teknika Las - Solusi Pengelasan Profesional',
            'meta_description' => 'Bengkel Teknika Las adalah mitra terpercaya Anda dalam penyediaan layanan pengelasan profesional dan pembuatan konstruksi besi berkualitas tinggi.',
            'meta_keywords' => 'teknika las, bengkel las, konstruksi besi, pagar, kanopi',
            'logo' => 'img/logoteknika.png',
            'favicon' => 'favicon.ico',
            'contact_email' => 'teknika@gmail.com',
            'contact_phone' => '+62 813-9140-4595',
            'address' => 'jl.raya rt 01 rw 01, Dusun 2, Rabak, Kec. Kalimanah, Kabupaten Purbalingga, Jawa Tengah 53371',
            'footer_text' => '© ' . date('Y') . ' Teknika Las. All rights reserved.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}