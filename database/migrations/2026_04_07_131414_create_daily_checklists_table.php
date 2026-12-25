<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('daily_checklists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('work_date');

            $table->boolean('wrist_ab_checked')->default(false);
            $table->boolean('wrist_bc_checked')->default(false);
            $table->boolean('shoes_ab_checked')->default(false);
            $table->boolean('shoes_bc_checked')->default(false);

            $table->timestamps();

            $table->unique(['user_id', 'work_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('daily_checklists');
    }
};