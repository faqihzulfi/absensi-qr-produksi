<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('employee_code')->unique()->after('id');
            $table->string('category')->nullable()->after('name');
            $table->string('gender')->nullable()->after('category');

            $table->foreignId('line_id')
                ->nullable()
                ->after('gender')
                ->constrained('lines')
                ->nullOnDelete();

            $table->foreignId('group_id')
                ->nullable()
                ->after('line_id')
                ->constrained('groups')
                ->nullOnDelete();

            $table->boolean('is_active')->default(true)->after('group_id');
            $table->date('start_work_date')->nullable()->after('is_active');
            $table->date('end_work_date')->nullable()->after('start_work_date');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['group_id']);
            $table->dropForeign(['line_id']);

            $table->dropColumn([
                'employee_code',
                'category',
                'gender',
                'line_id',
                'group_id',
                'is_active',
                'start_work_date',
                'end_work_date',
            ]);
        });
    }
};