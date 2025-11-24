<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Semestre;

class SemestreSeeder extends Seeder
{
    public function run()
    {
        Semestre::firstOrCreate(['nom' => 'Semestre 1']);
        Semestre::firstOrCreate(['nom' => 'Semestre 2']);
    }
}