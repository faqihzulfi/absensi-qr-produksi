<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->date('work_date');

            $table->foreignId('assigned_group_id')
                ->constrained('groups')
                ->cascadeOnDelete();

            $table->text('note')->nullable();

            $table->timestamps();

            // supaya 1 user cuma bisa 1 assignment per hari
            $table->unique(['user_id', 'work_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_assignments');
    }
};
