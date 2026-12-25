<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('daily_checklists', function (Blueprint $table) {

            // Tambah kolom baru (jangan rename dulu biar aman)
            $table->boolean('shoes_right_checked')->default(false)->after('shoes_bc_checked');
            $table->boolean('shoes_left_checked')->default(false)->after('shoes_right_checked');
            $table->boolean('cap_checked')->default(false)->after('shoes_left_checked');

        });

        // OPTIONAL: copy data lama ke kolom baru
        DB::statement("
            UPDATE daily_checklists
            SET shoes_right_checked = shoes_ab_checked,
                shoes_left_checked = shoes_bc_checked
        ");
    }

    public function down(): void
    {
        Schema::table('daily_checklists', function (Blueprint $table) {

            $table->dropColumn([
                'shoes_right_checked',
                'shoes_left_checked',
                'cap_checked'
            ]);

        });
    }
};