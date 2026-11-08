<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('employees', 'photo_data')) {
            DB::statement("
                ALTER TABLE employees
                ADD COLUMN photo_data LONGBLOB NULL
                AFTER photo
            ");
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('employees', 'photo_data')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->dropColumn('photo_data');
            });
        }
    }
};