<?php

namespace Database\Seeders;

use App\Models\Shift;
use Illuminate\Database\Seeder;

class ShiftSeeder extends Seeder
{
    public function run(): void
    {
        $shifts = [
            [
                'code' => 'S1',
                'name' => 'Shift 1',
                'start_time' => '07:00:00',
                'end_time' => '15:00:00',
                'break_start' => '12:00:00',
                'break_end' => '13:00:00',
                'late_tolerance' => 10,
                'is_overnight' => false,
                'status' => 'active',
                'description' => 'Shift produksi 1',
            ],

            [
                'code' => 'S2',
                'name' => 'Shift 2',
                'start_time' => '15:00:00',
                'end_time' => '23:00:00',
                'break_start' => '18:00:00',
                'break_end' => '19:00:00',
                'late_tolerance' => 10,
                'is_overnight' => false,
                'status' => 'active',
                'description' => 'Shift produksi 2',
            ],

            [
                'code' => 'S3',
                'name' => 'Shift 3',
                'start_time' => '23:00:00',
                'end_time' => '07:00:00',
                'break_start' => '02:00:00',
                'break_end' => '03:00:00',
                'late_tolerance' => 10,
                'is_overnight' => true,
                'status' => 'active',
                'description' => 'Shift produksi 3',
            ],

            [
                'code' => 'OFFICE',
                'name' => 'Jam Kantor',
                'start_time' => '08:00:00',
                'end_time' => '16:00:00',
                'break_start' => '12:00:00',
                'break_end' => '13:00:00',
                'late_tolerance' => 10,
                'is_overnight' => false,
                'status' => 'active',
                'description' => 'Jam kerja karyawan kantor',
            ],
        ];

        foreach ($shifts as $shift) {
            Shift::updateOrCreate(
                ['code' => $shift['code']],
                $shift
            );
        }
    }
}
