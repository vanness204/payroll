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
        Schema::table('users', function (Blueprint $table) {
            /*
             * Tambahkan employee_id jika belum ada.
             */
            if (!Schema::hasColumn('users', 'employee_id')) {
                $table->foreignId('employee_id')
                    ->nullable()
                    ->unique()
                    ->after('id')
                    ->constrained('employees')
                    ->nullOnDelete();
            }

            /*
             * Tambahkan role jika belum ada.
             *
             * Database kamu saat ini sudah mempunyai role,
             * jadi bagian ini tidak akan menambahkan duplicate column.
             */
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')
                    ->default('employee')
                    ->after('password');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            if (Schema::hasColumn('users', 'employee_id')) {
                $table->dropForeign(['employee_id']);
                $table->dropUnique(['users_employee_id_unique']);
                $table->dropColumn('employee_id');
            }

            /*
             * Jangan otomatis menghapus role jika role sudah ada
             * sebelum migration ini dijalankan.
             */
            if (Schema::hasColumn('users', 'role')) {
                // Sengaja tidak menghapus role.
            }
        });
    }
};
