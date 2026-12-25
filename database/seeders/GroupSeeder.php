<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GroupSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('groups')->insert([
            [
                'code' => 'A',
                'name' => 'Group A',
                'is_fixed_shift' => false,
                'fixed_shift_code' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'B',
                'name' => 'Group B',
                'is_fixed_shift' => false,
                'fixed_shift_code' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'C',
                'name' => 'Group C',
                'is_fixed_shift' => false,
                'fixed_shift_code' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'D',
                'name' => 'Group D',
                'is_fixed_shift' => false,
                'fixed_shift_code' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'G1S_PCB',
                'name' => '1G1S PCB DRIVER',
                'is_fixed_shift' => true,
                'fixed_shift_code' => 'A',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'G1S_PRK',
                'name' => '1G1S PRAKERIN',
                'is_fixed_shift' => true,
                'fixed_shift_code' => 'A',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}