<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('daily_attendance_statuses', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->date('work_date');

        $table->enum('status_code', [
            'hadir',
            'ct',
            'cb',
            'sd',
            'ijin',
            'alpha',
            'ijin_dispen'
        ])->default('alpha');

        $table->text('note')->nullable();
        $table->foreignId('set_by')->nullable()->constrained('users')->nullOnDelete();

        $table->timestamps();

        $table->unique(['user_id', 'work_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_attendance_statuses');
    }
};
