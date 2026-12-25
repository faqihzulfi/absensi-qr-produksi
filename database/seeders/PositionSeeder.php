<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        // ambil id line
        $line1 = DB::table('lines')->where('code', 'LINE1')->first();
        $line2 = DB::table('lines')->where('code', 'LINE2')->first();
        $line3 = DB::table('lines')->where('code', 'LINE3')->first();
        $prakerin = DB::table('lines')->where('code', 'PRAKERIN')->first();

        $positions = [

            // 🔹 LINE 1
            ['line_id' => $line1->id, 'name' => 'SP18'],
            ['line_id' => $line1->id, 'name' => 'CM602'],
            ['line_id' => $line1->id, 'name' => 'LASER1'],
            ['line_id' => $line1->id, 'name' => 'OPTICAL'],
            ['line_id' => $line1->id, 'name' => 'FN+LASER2'],
            ['line_id' => $line1->id, 'name' => 'INSP1'],
            ['line_id' => $line1->id, 'name' => 'INSP2'],
            ['line_id' => $line1->id, 'name' => 'PACKING'],

            // 🔹 LINE 2
            ['line_id' => $line2->id, 'name' => 'CM101'],

            // 🔹 LINE 3 (PCB DRIVER)
            ['line_id' => $line3->id, 'name' => 'SPV'],
            ['line_id' => $line3->id, 'name' => 'CM101'],
            ['line_id' => $line3->id, 'name' => 'CM101/LASER'],
            ['line_id' => $line3->id, 'name' => 'PCB'],
            ['line_id' => $line3->id, 'name' => 'MS'],
            ['line_id' => $line3->id, 'name' => 'TESTER'],
            ['line_id' => $line3->id, 'name' => 'ASSY S2'],

            // 🔹 PRAKERIN
            ['line_id' => $prakerin->id, 'name' => 'LED S2'],
            ['line_id' => $prakerin->id, 'name' => 'H. INSERT'],
            ['line_id' => $prakerin->id, 'name' => 'TESTER PCB'],
            ['line_id' => $prakerin->id, 'name' => 'PACKING'],
        ];

        foreach ($positions as $pos) {
            DB::table('positions')->insert([
                'line_id' => $pos['line_id'],
                'name' => $pos['name'],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}