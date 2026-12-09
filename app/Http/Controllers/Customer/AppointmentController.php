<?php

namespace App\Http\Controllers\Customer;

use App\Events\AppointmentStatusChanged;
use App\Events\NewAppointmentCreated;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\DoctorSchedule;
use App\Models\Pet;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the customer's appointments.
     */
    public function index(Request $request)
    {
        $query = Auth::user()->appointmentsAsCustomer()->with(['pet', 'doctor', 'service', 'payment']);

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

        $appointments = $query->latest('appointment_date')->latest('time_slot')->paginate(10)->withQueryString();

        return view('customer.appointments.index', compact('appointments'));
    }

    /**
     * Show the booking form (Step 1: Select Pet).
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        $isGuest = !$user || $user->role !== 'customer';

        $pets = $isGuest ? collect() : $user->pets()->get();

        $services = Service::active()->orderBy('category')->orderBy('name')->get()->groupBy('category');
        $doctors = User::where('role', 'doctor')->with('doctorSchedules')->get();

        // Pre-select from query params
        $preselected = [
            'pet_id' => $request->query('pet'),
            'service_id' => $request->query('service'),
            'doctor_id' => $request->query('doctor'),
        ];

        return view('booking.create', compact('pets', 'services', 'doctors', 'preselected', 'isGuest'));
    }

    /**
     * Get available time slots for a doctor on a specific date (AJAX).
     */
    public function getTimeSlots(Request $request)
    {
        $request->validate([
            'doctor_id' => ['required', 'exists:users,id'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'service_id' => ['required', 'exists:services,id'],
        ]);

        $doctor = User::findOrFail($request->doctor_id);
        $service = Service::findOrFail($request->service_id);
        $date = Carbon::parse($request->date);
        $dayOfWeek = $date->dayOfWeek; // 0=Sunday, 6=Saturday

        // Get doctor's schedule for this day
        $schedules = DoctorSchedule::where('doctor_id', $doctor->id)
            ->where('day_of_week', $dayOfWeek)
            ->where('is_available', true)
            ->get();

        if ($schedules->isEmpty()) {
            return response()->json(['slots' => [], 'message' => 'Bác sĩ không làm việc vào ngày này']);
        }

        // Generate time slots based on schedules
        $slots = [];
        foreach ($schedules as $schedule) {
            $start = Carbon::parse($schedule->start_time);
            $end = Carbon::parse($schedule->end_time);
            $duration = $service->duration_minutes;

            while ($start->copy()->addMinutes($duration)->lte($end)) {
                $slotTime = $start->format('H:i');
                
                // Check if slot is already booked
                $isBooked = Appointment::where('doctor_id', $doctor->id)
                    ->where('appointment_date', $date->format('Y-m-d'))
                    ->where('time_slot', $slotTime)
                    ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
                    ->exists();

                $slots[] = [
                    'time' => $slotTime,
                    'available' => !$isBooked,
                    'label' => $start->format('H:i') . ' - ' . $start->copy()->addMinutes($duration)->format('H:i'),
                ];

                $start->addMinutes($duration);
            }
        }

        return response()->json([
            'slots' => $slots,
            'doctor' => $doctor->name,
            'date' => $date->format('d/m/Y'),
        ]);
    }

    /**
     * Store a new appointment booking.
     *
     * Supports both logged-in customers (existing pet or new pet inline)
     * and guest visitors (find-or-create customer by phone + new pet).
     * Slot availability uses the same transaction + lockForUpdate guard
     * as the admin counter booking.
     */
    public function store(Request $request)
    {
        // Honeypot: bots fill the hidden "website" field — pretend success.
        if ($request->filled('website')) {
            return redirect()->route('home')->with('success', 'Đặt lịch thành công! Phòng khám sẽ liên hệ xác nhận.');
        }

        $user = Auth::user();
        $isGuest = !$user || $user->role !== 'customer';

        $validated = $request->validate([
            'customer_name' => [$isGuest ? 'required' : 'nullable', 'string', 'max:255'],
            'customer_phone' => $isGuest
                ? ['required', 'string', 'regex:/^0[3-9]\d{8}$/']
                : ['nullable', 'string'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'pet_id' => ['nullable', 'exists:pets,id'],
            'new_pet_name' => ['required_without:pet_id', 'nullable', 'string', 'max:255'],
            'new_pet_species' => ['required_without:pet_id', 'nullable', 'string', 'max:100'],
            'new_pet_breed' => ['nullable', 'string', 'max:100'],
            'new_pet_age' => ['nullable', 'string', 'max:50'],
            'new_pet_weight' => ['nullable', 'numeric', 'min:0'],
            'new_pet_gender' => ['nullable', Rule::in(['male', 'female'])],
            'service_id' => ['required', 'exists:services,id'],
            'doctor_id' => ['required', 'exists:users,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'time_slot' => ['required', 'string', 'regex:/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $doctor = User::where('id', $validated['doctor_id'])->where('role', 'doctor')->firstOrFail();
        $service = Service::findOrFail($validated['service_id']);
        $date = Carbon::parse($validated['appointment_date']);

        $appointment = DB::transaction(function () use ($validated, $doctor, $service, $date, $user, $isGuest) {
            // Resolve customer: logged-in user, or find-or-create by phone (guest walk-in).
            if (!$isGuest) {
                $customer = $user;
            } else {
                $phone = $validated['customer_phone'];
                $email = $validated['customer_email'] ?? null;

                $customer = User::where('role', 'customer')->where('phone', $phone)->first()
                    ?? ($email ? User::where('role', 'customer')->where('email', $email)->first() : null)
                    ?? User::create([
                        'name' => $validated['customer_name'],
                        'email' => $email ?: 'guest-' . $phone . '-' . uniqid() . '@phongkhamthucung.vn',
                        'phone' => $phone,
                        'password' => bcrypt(Str::random(32)),
                        'role' => 'customer',
                    ]);
            }

            // Resolve pet: existing (must belong to the customer) or new inline.
            if (!empty($validated['pet_id'] ?? null)) {
                $pet = Pet::where('id', $validated['pet_id'])
                    ->where('user_id', $customer->id)
                    ->firstOrFail();
            } else {
                $pet = Pet::create([
                    'user_id' => $customer->id,
                    'name' => $validated['new_pet_name'],
                    'species' => $validated['new_pet_species'],
                    'breed' => $validated['new_pet_breed'] ?? null,
                    'age' => $validated['new_pet_age'] ?? null,
                    'weight' => $validated['new_pet_weight'] ?? null,
                    'gender' => $validated['new_pet_gender'] ?? 'male',
                ]);
            }

            // Slot availability + doctor schedule — concurrency guard (lockForUpdate).
            $existing = Appointment::where('doctor_id', $doctor->id)
                ->where('appointment_date', $date->format('Y-m-d'))
                ->where('time_slot', $validated['time_slot'])
                ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
                ->lockForUpdate()
                ->first();

            $slotTime = Carbon::parse($validated['time_slot']);
            $schedule = DoctorSchedule::where('doctor_id', $doctor->id)
                ->where('day_of_week', $date->dayOfWeek)
                ->where('is_available', true)
                ->where('start_time', '<=', $slotTime->format('H:i:s'))
                ->where('end_time', '>', $slotTime->format('H:i:s'))
                ->first();

            if ($existing || !$schedule) {
                throw ValidationException::withMessages([
                    'time_slot' => 'Khung giờ này đã được đặt hoặc bác sĩ không làm việc vào khung giờ này. Vui lòng chọn khung giờ khác.',
                ]);
            }

            return Appointment::create([
                'customer_id' => $customer->id,
                'pet_id' => $pet->id,
                'doctor_id' => $doctor->id,
                'service_id' => $service->id,
                'appointment_date' => $date->format('Y-m-d'),
                'time_slot' => $validated['time_slot'],
                'status' => 'pending',
                'total_amount' => $service->price,
                'payment_status' => 'unpaid',
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        NewAppointmentCreated::dispatch($appointment);

        if ($isGuest) {
            $appointment->load(['customer', 'pet', 'doctor', 'service']);

            return redirect()->route('booking.success')->with('guestAppointment', [
                'id' => $appointment->id,
                'customer_name' => $appointment->customer->name,
                'pet_name' => $appointment->pet->name,
                'service_name' => $appointment->service->name,
                'doctor_name' => $appointment->doctor->name,
                'date' => Carbon::parse($appointment->appointment_date)->format('d/m/Y'),
                'time_slot' => $appointment->time_slot,
                'total_amount' => number_format($appointment->total_amount) . 'đ',
            ]);
        }

        return redirect()->route('customer.appointments.show', $appointment)
            ->with('success', 'Đặt lịch thành công! Vui lòng chờ xác nhận từ phòng khám.');
    }

    /**
     * Guest booking success page (summary kept in session after POST).
     */
    public function success(Request $request)
    {
        $summary = $request->session()->get('guestAppointment');

        if (!$summary) {
            return redirect()->route('booking.create')
                ->with('info', 'Vui lòng điền form bên dưới để đặt lịch khám.');
        }

        return view('booking.success', compact('summary'));
    }

    /**
     * Display the specified appointment.
     */
    public function show(Appointment $appointment)
    {
        $this->authorize('view', $appointment);
        $appointment->load(['pet', 'doctor', 'service', 'payment', 'medicalRecord.prescriptions']);
        return view('customer.appointments.show', compact('appointment'));
    }

    /**
     * Show the form for editing the appointment (cancel/reschedule).
     */
    public function edit(Appointment $appointment)
    {
        $this->authorize('update', $appointment);

        // Only allow editing if status is pending or confirmed
        if (!in_array($appointment->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'Không thể thay đổi lịch hẹn ở trạng thái này.');
        }

        $pets = Auth::user()->pets()->get();
        $services = Service::active()->orderBy('category')->orderBy('name')->get()->groupBy('category');
        $doctors = User::where('role', 'doctor')->with('doctorSchedules')->get();

        return view('booking.edit', compact('appointment', 'pets', 'services', 'doctors'));
    }

    /**
     * Update the appointment (reschedule).
     */
    public function update(Request $request, Appointment $appointment)
    {
        $this->authorize('update', $appointment);

        if (!in_array($appointment->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'Không thể thay đổi lịch hẹn ở trạng thái này.');
        }

        $validated = $request->validate([
            'pet_id' => ['required', 'exists:pets,id'],
            'service_id' => ['required', 'exists:services,id'],
            'doctor_id' => ['required', 'exists:users,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'time_slot' => ['required', 'string', 'regex:/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/'],
        ]);

        // Verify pet belongs to user
        Pet::where('id', $validated['pet_id'])->where('user_id', Auth::id())->firstOrFail();
        
        $doctor = User::where('id', $validated['doctor_id'])->where('role', 'doctor')->firstOrFail();
        $service = Service::findOrFail($validated['service_id']);
        $date = Carbon::parse($validated['appointment_date']);

        // Check slot availability (excluding current appointment)
        $slotAvailable = DB::transaction(function () use ($validated, $doctor, $date, $appointment) {
            $existing = Appointment::where('doctor_id', $doctor->id)
                ->where('appointment_date', $date->format('Y-m-d'))
                ->where('time_slot', $validated['time_slot'])
                ->where('id', '!=', $appointment->id)
                ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
                ->lockForUpdate()
                ->first();

            if ($existing) {
                return false;
            }

            $dayOfWeek = $date->dayOfWeek;
            $slotTime = Carbon::parse($validated['time_slot']);
            
            $schedule = DoctorSchedule::where('doctor_id', $doctor->id)
                ->where('day_of_week', $dayOfWeek)
                ->where('is_available', true)
                ->where('start_time', '<=', $slotTime->format('H:i:s'))
                ->where('end_time', '>', $slotTime->format('H:i:s'))
                ->first();

            if (!$schedule) {
                return false;
            }

            return true;
        });

        if (!$slotAvailable) {
            return back()->withErrors(['time_slot' => 'Khung giờ này đã được đặt hoặc bác sĩ không làm việc vào khung giờ này.'])->withInput();
        }

        $oldStatus = $appointment->status;
        
        $appointment->update([
            'pet_id' => $validated['pet_id'],
            'service_id' => $validated['service_id'],
            'doctor_id' => $validated['doctor_id'],
            'appointment_date' => $date->format('Y-m-d'),
            'time_slot' => $validated['time_slot'],
            'total_amount' => $service->price,
        ]);

        // Broadcast status change if status changed
        if ($oldStatus !== $appointment->status) {
            AppointmentStatusChanged::dispatch($appointment, $oldStatus, $appointment->status, Auth::user());
        }

        return redirect()->route('customer.appointments.show', $appointment)
            ->with('success', 'Cập nhật lịch hẹn thành công!');
    }

    /**
     * Cancel the appointment.
     */
    public function destroy(Appointment $appointment)
    {
        $this->authorize('delete', $appointment);

        // Only allow cancellation if before appointment time and at least 2 hours before
        $appointmentDateTime = Carbon::parse($appointment->appointment_date . ' ' . $appointment->time_slot);
        $minCancelTime = Carbon::now()->addHours(2);

        if ($appointmentDateTime->lt($minCancelTime)) {
            return back()->with('error', 'Chỉ có thể hủy lịch trước 2 tiếng so với giờ hẹn.');
        }

        if (!in_array($appointment->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'Không thể hủy lịch hẹn ở trạng thái này.');
        }

        $oldStatus = $appointment->status;
        
        $appointment->update(['status' => 'cancelled']);

        // Broadcast status change
        AppointmentStatusChanged::dispatch($appointment, $oldStatus, 'cancelled', Auth::user());

        return redirect()->route('customer.appointments.index')
            ->with('success', 'Đã hủy lịch hẹn thành công!');
    }
}