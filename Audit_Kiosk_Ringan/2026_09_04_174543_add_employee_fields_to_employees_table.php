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
        Schema::table('employees', function (Blueprint $table) {
            $table->string('nik')->unique()->after('id');
            $table->string('name')->after('nik');
            $table->string('email')->nullable()->unique()->after('name');
            $table->string('phone')->nullable()->after('email');
            $table->string('department')->nullable()->after('phone');
            $table->string('position')->nullable()->after('department');
            $table->date('join_date')->nullable()->after('position');
            $table->enum('status', ['active', 'inactive'])->default('active')->after('join_date');
            $table->string('photo')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropUnique(['nik']);
            $table->dropUnique(['email']);

            $table->dropColumn([
                'nik',
                'name',
                'email',
                'phone',
                'department',
                'position',
                'join_date',
                'status',
                'photo',
            ]);
        });
    }
};
