<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();

            $table->string('code', 20)->unique();
            $table->string('name', 100);

            $table->time('start_time');
            $table->time('end_time');

            $table->time('break_start')->nullable();
            $table->time('break_end')->nullable();

            $table->unsignedInteger('late_tolerance')
                ->default(15)
                ->comment('Toleransi keterlambatan dalam menit');

            $table->boolean('is_overnight')
                ->default(false)
                ->comment('Shift melewati tengah malam');

            $table->enum('status', ['active', 'inactive'])
                ->default('active');

            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};
