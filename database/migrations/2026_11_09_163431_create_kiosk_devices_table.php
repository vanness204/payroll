
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kiosk_devices', function (Blueprint $table) {
            $table->id();

            // Lokasi utama perangkat kiosk
            $table->foreignId('location_id')
                ->constrained('locations')
                ->restrictOnDelete();

            // Identitas perangkat
            $table->string('name');
            $table->string('device_code', 100)->unique();

            // Token disimpan dalam bentuk hash SHA-256
            $table->string('device_token', 64)->unique();

            // Informasi tambahan
            $table->text('description')->nullable();

            // Status perangkat
            $table->boolean('is_active')->default(true);

            // Aktivitas terakhir perangkat
            $table->timestamp('last_seen_at')->nullable();

            $table->timestamps();

            $table->index('is_active');
            $table->index('location_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kiosk_devices');
    }
};
