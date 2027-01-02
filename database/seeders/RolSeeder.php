<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Rol;

class RolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Rol::firstOrCreate(['id' => 1], ['nombre' => 'superadmin']);
        Rol::firstOrCreate(['id' => 2], ['nombre' => 'usuario']);
    }
}
