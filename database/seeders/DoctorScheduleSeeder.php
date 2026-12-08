<?php

namespace Database\Seeders;

use App\Models\DoctorSchedule;
use App\Models\User;
use Illuminate\Database\Seeder;

class DoctorScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $doctors = User::where('role', 'doctor')->get()->keyBy('email');

        // BS. Trần Minh Khang (bs.khang@...) - Làm việc Thứ 2-6: Sáng 8:00-12:00, Chiều 13:00-17:00
        $khang = $doctors['bs.khang@phongkhamthucung.nauto.io.vn'] ?? null;
        if ($khang) {
            $schedules = [
                // Thứ 2 (1)
                ['day_of_week' => 1, 'start_time' => '08:00:00', 'end_time' => '12:00:00'],
                ['day_of_week' => 1, 'start_time' => '13:00:00', 'end_time' => '17:00:00'],
                // Thứ 3 (2)
                ['day_of_week' => 2, 'start_time' => '08:00:00', 'end_time' => '12:00:00'],
                ['day_of_week' => 2, 'start_time' => '13:00:00', 'end_time' => '17:00:00'],
                // Thứ 4 (3)
                ['day_of_week' => 3, 'start_time' => '08:00:00', 'end_time' => '12:00:00'],
                ['day_of_week' => 3, 'start_time' => '13:00:00', 'end_time' => '17:00:00'],
                // Thứ 5 (4)
                ['day_of_week' => 4, 'start_time' => '08:00:00', 'end_time' => '12:00:00'],
                ['day_of_week' => 4, 'start_time' => '13:00:00', 'end_time' => '17:00:00'],
                // Thứ 6 (5)
                ['day_of_week' => 5, 'start_time' => '08:00:00', 'end_time' => '12:00:00'],
                ['day_of_week' => 5, 'start_time' => '13:00:00', 'end_time' => '17:00:00'],
            ];
            foreach ($schedules as $s) {
                DoctorSchedule::create([
                    'doctor_id' => $khang->id,
                    'day_of_week' => $s['day_of_week'],
                    'start_time' => $s['start_time'],
                    'end_time' => $s['end_time'],
                    'is_available' => true,
                ]);
            }
        }

        // BS. Lê Thị Thanh Trúc (bs.truc@...) - Làm việc Thứ 2,3,5,6,7: Sáng 8:00-12:00, Chiều 13:00-17:00 (Thứ 4 nghỉ)
        $truc = $doctors['bs.truc@phongkhamthucung.nauto.io.vn'] ?? null;
        if ($truc) {
            $days = [1, 2, 4, 5, 6]; // Thứ 2,3,5,6,7
            foreach ($days as $day) {
                DoctorSchedule::create([
                    'doctor_id' => $truc->id,
                    'day_of_week' => $day,
                    'start_time' => '08:00:00',
                    'end_time' => '12:00:00',
                    'is_available' => true,
                ]);
                DoctorSchedule::create([
                    'doctor_id' => $truc->id,
                    'day_of_week' => $day,
                    'start_time' => '13:00:00',
                    'end_time' => '17:00:00',
                    'is_available' => true,
                ]);
            }
        }

        // BS. Phạm Hoàng Nam (bs.nam@...) - Làm việc Thứ 3-7: Sáng 8:00-12:00 (Chỉ làm buổi sáng)
        $nam = $doctors['bs.nam@phongkhamthucung.nauto.io.vn'] ?? null;
        if ($nam) {
            $days = [2, 3, 4, 5, 6]; // Thứ 3,4,5,6,7
            foreach ($days as $day) {
                DoctorSchedule::create([
                    'doctor_id' => $nam->id,
                    'day_of_week' => $day,
                    'start_time' => '08:00:00',
                    'end_time' => '12:00:00',
                    'is_available' => true,
                ]);
            }
        }
    }
}