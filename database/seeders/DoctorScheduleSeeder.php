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

        // BS. Trần Minh Anh - Thứ 2-6 (1-5), Full day: sáng 8:00-12:00, chiều 13:00-17:00
        $doctor1 = $doctors['bs.minhanh@phongkhamthucung.nauto.io.vn'] ?? null;
        if ($doctor1) {
            foreach ([1, 2, 3, 4, 5] as $day) {
                DoctorSchedule::updateOrCreate(
                    ['doctor_id' => $doctor1->id, 'day_of_week' => $day, 'start_time' => '08:00:00'],
                    ['end_time' => '12:00:00', 'is_available' => true]
                );
                DoctorSchedule::updateOrCreate(
                    ['doctor_id' => $doctor1->id, 'day_of_week' => $day, 'start_time' => '13:00:00'],
                    ['end_time' => '17:00:00', 'is_available' => true]
                );
            }
        }

        // BS. Lê Quốc Bảo - Thứ 2,3,5,6,7 (1,2,4,5,6), Full day
        $doctor2 = $doctors['bs.quocbao@phongkhamthucung.nauto.io.vn'] ?? null;
        if ($doctor2) {
            foreach ([1, 2, 4, 5, 6] as $day) {
                DoctorSchedule::updateOrCreate(
                    ['doctor_id' => $doctor2->id, 'day_of_week' => $day, 'start_time' => '08:00:00'],
                    ['end_time' => '12:00:00', 'is_available' => true]
                );
                DoctorSchedule::updateOrCreate(
                    ['doctor_id' => $doctor2->id, 'day_of_week' => $day, 'start_time' => '13:00:00'],
                    ['end_time' => '17:00:00', 'is_available' => true]
                );
            }
        }

        // BS. Phạm Thu Hằng - Thứ 3,4,5,6,7 (2,3,4,5,6), Only morning 8:00-12:00
        $doctor3 = $doctors['bs.thuhang@phongkhamthucung.nauto.io.vn'] ?? null;
        if ($doctor3) {
            foreach ([2, 3, 4, 5, 6] as $day) {
                DoctorSchedule::updateOrCreate(
                    ['doctor_id' => $doctor3->id, 'day_of_week' => $day, 'start_time' => '08:00:00'],
                    ['end_time' => '12:00:00', 'is_available' => true]
                );
            }
        }

        // BS. Nguyễn Văn Đức - Thứ 2-7 (1-6), Sáng 8:00-12:00 (Chief doctor, mornings only + consultation)
        $doctor4 = $doctors['bs.vanduc@phongkhamthucung.nauto.io.vn'] ?? null;
        if ($doctor4) {
            foreach ([1, 2, 3, 4, 5, 6] as $day) {
                DoctorSchedule::updateOrCreate(
                    ['doctor_id' => $doctor4->id, 'day_of_week' => $day, 'start_time' => '08:00:00'],
                    ['end_time' => '12:00:00', 'is_available' => true]
                );
                // Afternoon on Mon, Wed, Fri only
                if (in_array($day, [1, 3, 5])) {
                    DoctorSchedule::updateOrCreate(
                        ['doctor_id' => $doctor4->id, 'day_of_week' => $day, 'start_time' => '13:00:00'],
                        ['end_time' => '17:00:00', 'is_available' => true]
                    );
                }
            }
        }

        // Legacy doctors (if exist from old seed) - add their schedules too for safety
        $khang = $doctors['bs.khang@phongkhamthucung.nauto.io.vn'] ?? null;
        if ($khang) {
            foreach ([1, 2, 3, 4, 5] as $day) {
                DoctorSchedule::updateOrCreate(
                    ['doctor_id' => $khang->id, 'day_of_week' => $day, 'start_time' => '08:00:00'],
                    ['end_time' => '12:00:00', 'is_available' => true]
                );
                DoctorSchedule::updateOrCreate(
                    ['doctor_id' => $khang->id, 'day_of_week' => $day, 'start_time' => '13:00:00'],
                    ['end_time' => '17:00:00', 'is_available' => true]
                );
            }
        }

        $truc = $doctors['bs.truc@phongkhamthucung.nauto.io.vn'] ?? null;
        if ($truc) {
            foreach ([1, 2, 4, 5, 6] as $day) {
                DoctorSchedule::updateOrCreate(
                    ['doctor_id' => $truc->id, 'day_of_week' => $day, 'start_time' => '08:00:00'],
                    ['end_time' => '12:00:00', 'is_available' => true]
                );
                DoctorSchedule::updateOrCreate(
                    ['doctor_id' => $truc->id, 'day_of_week' => $day, 'start_time' => '13:00:00'],
                    ['end_time' => '17:00:00', 'is_available' => true]
                );
            }
        }

        $nam = $doctors['bs.nam@phongkhamthucung.nauto.io.vn'] ?? null;
        if ($nam) {
            foreach ([2, 3, 4, 5, 6] as $day) {
                DoctorSchedule::updateOrCreate(
                    ['doctor_id' => $nam->id, 'day_of_week' => $day, 'start_time' => '08:00:00'],
                    ['end_time' => '12:00:00', 'is_available' => true]
                );
            }
        }
    }
}
