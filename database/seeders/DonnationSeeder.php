<?php

namespace Database\Seeders;

use App\Models\Donnation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DonnationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Donnation::factory()->count(100)->create();
    }
}
