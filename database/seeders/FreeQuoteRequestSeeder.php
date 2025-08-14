<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class FreeQuoteRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\FreeQuoteRequest::factory(10)->create();
    }
}
