<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LineSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('lines')->insert([
            [
                'code' => 'LINE1',
                'name' => 'LINE 1 - ASSEMBLY & PACKING',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'LINE2',
                'name' => 'LINE 2 - MACHINE',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'LINE3',
                'name' => 'LINE 3 - PCB',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'PRAKERIN',
                'name' => 'PRAKERIN SMK',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}