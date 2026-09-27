<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('employee_faces')) {
            return;
        }

        Schema::create('employee_faces', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Karyawan
            |--------------------------------------------------------------------------
            */

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Face Encoding
            |--------------------------------------------------------------------------
            |
            | Encoding wajah akan dikirim dari Python Face Recognition
            | dalam bentuk JSON.
            |
            */

            $table->longText('face_encoding');

            /*
            |--------------------------------------------------------------------------
            | Foto referensi
            |--------------------------------------------------------------------------
            |
            | Menyimpan foto wajah yang digunakan ketika registrasi.
            |
            */

            $table->string('photo_path')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            */

            $table->boolean('is_active')
                ->default(true);

            /*
            |--------------------------------------------------------------------------
            | Waktu registrasi
            |--------------------------------------------------------------------------
            */

            $table->timestamp('registered_at')->nullable();

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Index
            |--------------------------------------------------------------------------
            */

            $table->index([
                'employee_id',
                'is_active',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_faces');
    }
};
