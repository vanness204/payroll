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
        Schema::dropIfExists('positions');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('positions')) {
            Schema::create('positions', function (Blueprint $table) {
                $table->id();

                $table->string('code', 20)->unique();

                $table->string('name');

                $table->foreignId('department_id')
                    ->nullable()
                    ->constrained('departments')
                    ->cascadeOnUpdate()
                    ->nullOnDelete();

                $table->text('description')
                    ->nullable();

                $table->enum('status', [
                    'active',
                    'inactive',
                ])->default('active');

                $table->timestamps();
            });
        }
    }
};
