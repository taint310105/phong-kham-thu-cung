<?php

namespace App\Http\Controllers\Doctor;

use App\Events\AppointmentStatusChanged;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\DoctorSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    /**
     * Display the doctor's dashboard with today's appointments.
     */
    public function index()
    {
        $today = Carbon::today();
        $doctor = Auth::user();

        // Today's appointments
        $todayAppointments = Appointment::with(['customer', 'pet', 'service', 'doctor'])
            ->where('doctor_id', $doctor->id)
            ->where('appointment_date', $today)
            ->orderBy('time_slot')
            ->get()
            ->groupBy('status');

        // This week's appointments
        $weekStart = Carbon::today()->startOfWeek();
        $weekEnd = Carbon::today()->endOfWeek();
        
        $weekAppointments = Appointment::with(['customer', 'pet', 'service', 'doctor'])
            ->where('doctor_id', $doctor->id)
            ->whereBetween('appointment_date', [$weekStart, $weekEnd])
            ->orderBy('appointment_date')
            ->orderBy('time_slot')
            ->get()
            ->groupBy('appointment_date');

        // Statistics
        $stats = [
            'today_total' => $todayAppointments->count(),
            'today_pending' => $todayAppointments->get('pending')?->count() ?? 0,
            'today_confirmed' => $todayAppointments->get('confirmed')?->count() ?? 0,
            'today_in_progress' => $todayAppointments->get('in_progress')?->count() ?? 0,
            'today_completed' => $todayAppointments->get('completed')?->count() ?? 0,
            'upcoming_week' => Appointment::where('doctor_id', $doctor->id)
                ->where('appointment_date', '>', $today)
                ->whereIn('status', ['pending', 'confirmed'])
                ->count(),
        ];

        // Doctor's schedule for today
        $dayOfWeek = $today->dayOfWeek; // 0=Sunday
        $todaySchedule = DoctorSchedule::where('doctor_id', $doctor->id)
            ->where('day_of_week', $dayOfWeek)
            ->where('is_available', true)
            ->orderBy('start_time')
            ->get();

        return view('doctor.dashboard', compact(
            'todayAppointments',
            'weekAppointments',
            'stats',
            'todaySchedule',
            'today'
        ));
    }

    /**
     * Display the doctor's appointments list with filters.
     */
    public function list(Request $request)
    {
        $doctor = Auth::user();

        $query = Appointment::with(['customer', 'pet', 'service'])
            ->where('doctor_id', $doctor->id);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->where('appointment_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('appointment_date', '<=', $request->date_to);
        }

        // Search by pet name or customer name
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('pet', fn($qq) => $qq->where('name', 'like', "%{$request->search}%"))
                    ->orWhereHas('customer', fn($qq) => $qq->where('name', 'like', "%{$request->search}%"));
            });
        }

        $appointments = $query->latest('appointment_date')->latest('time_slot')->paginate(20)->withQueryString();

        return view('doctor.appointments.index', compact('appointments'));
    }

    /**
     * Display the specified appointment.
     */
    public function show(Appointment $appointment)
    {
        $this->authorize('view', $appointment);
        
        $appointment->load(['customer', 'pet', 'service', 'medicalRecord.prescriptions']);
        
        return view('doctor.appointments.show', compact('appointment'));
    }

    /**
     * Update appointment status (check-in, start exam, complete).
     */
    public function updateStatus(Request $request, Appointment $appointment)
    {
        $this->authorize('update', $appointment);

        $validated = $request->validate([
            'status' => ['required', \Illuminate\Validation\Rule::in(['confirmed', 'in_progress', 'completed', 'cancelled'])],
        ]);

        // Validate status transitions
        $validTransitions = [
            'pending' => ['confirmed', 'cancelled'],
            'confirmed' => ['in_progress', 'cancelled'],
            'in_progress' => ['completed', 'cancelled'],
        ];

        if (isset($validTransitions[$appointment->status]) && !in_array($validated['status'], $validTransitions[$appointment->status])) {
            return back()->withErrors(['status' => 'Không thể chuyển sang trạng thái này từ trạng thái hiện tại.']);
        }

        $oldStatus = $appointment->status;
        
        $appointment->update(['status' => $validated['status']]);

        // Broadcast status change
        AppointmentStatusChanged::dispatch($appointment, $oldStatus, $validated['status'], Auth::user());

        $statusLabels = [
            'pending' => 'Chờ xác nhận',
            'confirmed' => 'Đã xác nhận',
            'in_progress' => 'Đang khám',
            'completed' => 'Hoàn thành',
            'cancelled' => 'Đã hủy',
        ];

        return back()->with('success', "Đã cập nhật trạng thái: {$statusLabels[$validated['status']]}");
    }

    /**
     * Show form to create medical record for appointment.
     */
    public function createMedicalRecord(Appointment $appointment)
    {
        $this->authorize('view', $appointment);

        if ($appointment->medicalRecord) {
            return redirect()->route('doctor.medical-records.edit', $appointment->medicalRecord)
                ->with('info', 'Bệnh án đã tồn tại. Chuyển đến chỉnh sửa.');
        }

        $appointment->load(['customer', 'pet', 'service']);
        
        return view('doctor.medical-records.create', compact('appointment'));
    }
}