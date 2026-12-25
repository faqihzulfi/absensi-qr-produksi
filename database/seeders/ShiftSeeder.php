<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Shift;

class ShiftSeeder extends Seeder
{
    public function run(): void
    {
        Shift::insert([
            [
                'name' => 'Shift A',
                'start_time' => '06:55',
                'end_time' => '15:50',
                'checkin_open' => '05:00',
                'late_after' => '06:55',
                'checkout_open' => '15:50',
                'overtime_after' => '18:50',
            ],
            [
                'name' => 'Shift B',
                'start_time' => '15:50',
                'end_time' => '23:20',
                'checkin_open' => '14:00',
                'late_after' => '15:50',
                'checkout_open' => '23:20',
                'overtime_after' => '02:20',
            ],
            [
                'name' => 'Shift C',
                'start_time' => '23:20',
                'end_time' => '06:55',
                'checkin_open' => '21:30',
                'late_after' => '23:20',
                'checkout_open' => '06:55',
                'overtime_after' => '09:55',
            ],
        ]);
    }
}