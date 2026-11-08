<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_schedules', function (Blueprint $table) {
            $table->id();

            // Nama jadwal
            $table->string('name', 100);

            // Keterangan jadwal
            $table->text('description')->nullable();

            // Jenis jadwal
            // regular = jam kantor
            // shift = menggunakan master shift
            $table->enum('type', ['regular', 'shift'])
                ->default('regular');

            // Status jadwal
            $table->enum('status', ['active', 'inactive'])
                ->default('active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_schedules');
    }
};
