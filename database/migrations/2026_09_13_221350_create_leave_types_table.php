<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_types', function (Blueprint $table) {
            $table->id();

            $table->string('code', 50)->unique();
            $table->string('name');

            // Jumlah hak cuti default per tahun
            $table->unsignedInteger('default_quota')->default(0);

            // Apakah cuti tetap dibayar
            $table->boolean('is_paid')->default(true);

            $table->enum('status', [
                'active',
                'inactive',
            ])->default('active');

            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_types');
    }
};
