<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\DoctorSchedule;

class DoctorController extends Controller
{
    /**
     * Display a listing of doctors.
     */
    public function index()
    {
        $doctors = User::where('role', 'doctor')
            ->with('doctorSchedules')
            ->get();

        $seo = [
            'title' => 'Đội ngũ bác sĩ - ' . config('app.name'),
            'meta_description' => 'Gặp gỡ đội ngũ bác sĩ thú y giàu kinh nghiệm, chuyên môn cao tại ' . config('app.name') . '. Chuyên khoa: Nội khoa, Ngoại khoa, Tiêm phòng, Dinh dưỡng.',
            'meta_keywords' => 'bác sĩ thú y, đội ngũ bác sĩ, chuyên khoa thú y, bác sĩ thú cưng uy tín',
            'og_image' => asset('images/og-doctors.jpg'),
        ];

        return view('doctors.index', compact('doctors', 'seo'));
    }

    /**
     * Display the specified doctor.
     */
    public function show(User $doctor)
    {
        if ($doctor->role !== 'doctor') {
            abort(404);
        }

        $doctor->load('doctorSchedules');

        // Group schedules by day
        $scheduleByDay = $doctor->doctorSchedules
            ->where('is_available', true)
            ->groupBy('day_of_week')
            ->map(function ($schedules) {
                return $schedules->sortBy('start_time');
            });

        $dayNames = ['Chủ nhật', 'Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7'];

        $seo = [
            'title' => $doctor->name . ' - ' . config('app.name'),
            'meta_description' => $doctor->bio ?? $doctor->name . ' - ' . ($doctor->specialty ?? 'Bác sĩ thú y') . ' tại ' . config('app.name') . '. Đặt lịch khám với bác sĩ này ngay hôm nay.',
            'meta_keywords' => $doctor->name . ', ' . ($doctor->specialty ?? 'bác sĩ thú y') . ', đặt lịch khám, bác sĩ thú cưng',
            'og_image' => $doctor->avatar ? asset('storage/' . $doctor->avatar) : asset('images/og-default.jpg'),
            'og_type' => 'profile',
        ];

        return view('doctors.show', compact('doctor', 'scheduleByDay', 'dayNames', 'seo'));
    }
}