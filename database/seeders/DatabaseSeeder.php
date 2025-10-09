<?php

namespace Database\Seeders;

use App\Models\Points;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\WholeList;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()
            ->count(10)
            ->has(WholeList::factory()->count(10)->has(Points::factory(10)))
            ->create();
    }
}
