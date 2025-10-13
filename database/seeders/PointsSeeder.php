<?php

namespace Database\Seeders;

use App\Models\Points;
use App\Models\WholeList;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PointsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //for one entry
//        DB::table('points')->insert([
//            'description'=>Str::random(10),
//            'wholeListId'=>1,
//            'importance'=>0,
//            'tag'=>0,
//        ]);
    }
}

