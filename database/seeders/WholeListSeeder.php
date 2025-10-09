<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WholeList;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WholeListSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //for one entry
//        DB::table('wholeList')->insert([
//            'uid'=>6,
//            'name'=> Str::random(10),
//            'description'=>Str::random(10),
//        ]);
    }
}
