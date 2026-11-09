
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {

            // Sumber absensi: HP atau tablet kiosk.
            if (!Schema::hasColumn('attendances', 'attendance_source')) {
                $table->string('attendance_source', 20)
                    ->default('mobile')
                    ->after('employee_id');
            }

            // Perangkat kiosk yang digunakan.
            // NULL berarti absensi bukan dari kiosk.
            if (!Schema::hasColumn('attendances', 'kiosk_device_id')) {
                $table->foreignId('kiosk_device_id')
                    ->nullable()
                    ->after('attendance_source')
                    ->constrained('kiosk_devices')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('attendances', 'kiosk_device_id')) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->dropForeign(['kiosk_device_id']);
                $table->dropColumn('kiosk_device_id');
            });
        }

        if (Schema::hasColumn('attendances', 'attendance_source')) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->dropColumn('attendance_source');
            });
        }
    }
};
