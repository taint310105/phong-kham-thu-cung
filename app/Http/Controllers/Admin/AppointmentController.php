<?php

namespace App\Http\Controllers\Admin;

use App\Events\AppointmentStatusChanged;
use App\Events\NewAppointmentCreated;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\DoctorSchedule;
use App\Models\Payment;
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
     * Display a listing of appointments.
     */
    public function index(Request $request)
    {
        $query = Appointment::with(['customer', 'pet', 'doctor', 'service', 'payment']);

        // Search
        if ($request->filled('search')) {
            $query->whereHas('customer', fn($q) => $q->where('name', 'like', "%{$request->search}%"))
                ->orWhereHas('pet', fn($q) => $q->where('name', 'like', "%{$request->search}%"))
                ->orWhereHas('doctor', fn($q) => $q->where('name', 'like', "%{$request->search}%"));
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by date
        if ($request->filled('date_from')) {
            $query->where('appointment_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('appointment_date', '<=', $request->date_to);
        }

        // Filter by doctor
        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        $appointments = $query->latest('appointment_date')->latest('time_slot')->paginate(20)->withQueryString();

        $doctors = User::where('role', 'doctor')->orderBy('name')->get();

        return view('admin.appointments.index', compact('appointments', 'doctors'));
    }

    /**
     * Show the form for creating a new appointment at the counter.
     */
    public function create()
    {
        $customers = User::where('role', 'customer')
            ->with('pets:id,user_id,name,species,breed')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'phone']);
        $doctors = User::where('role', 'doctor')->orderBy('name')->get(['id', 'name', 'specialty']);
        $services = Service::active()->orderBy('category')->orderBy('name')->get()->groupBy('category');

        return view('admin.appointments.create', compact('customers', 'doctors', 'services'));
    }

    /**
     * Store a new appointment created at the counter.
     */
    public function store(Request $request)
    {
        $isNewCustomer = $request->input('customer_mode') === 'new';
        $isNewPet = $request->input('pet_mode') === 'new';

        $validated = $request->validate([
            'customer_mode' => ['required', Rule::in(['existing', 'new'])],
            'customer_id' => $isNewCustomer ? ['nullable'] : ['required', 'exists:users,id'],
            'new_customer_name' => [$isNewCustomer ? 'required' : 'nullable', 'string', 'max:255'],
            'new_customer_phone' => [$isNewCustomer ? 'required' : 'nullable', 'string', 'max:20'],
            'new_customer_email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'pet_mode' => ['required', Rule::in(['existing', 'new'])],
            'pet_id' => $isNewPet ? ['nullable'] : ['required', 'exists:pets,id'],
            'new_pet_name' => [$isNewPet ? 'required' : 'nullable', 'string', 'max:255'],
            'new_pet_species' => [$isNewPet ? 'required' : 'nullable', 'string', 'max:100'],
            'new_pet_breed' => ['nullable', 'string', 'max:100'],
            'new_pet_age' => ['nullable', 'string', 'max:50'],
            'new_pet_weight' => ['nullable', 'numeric', 'min:0'],
            'new_pet_gender' => ['nullable', Rule::in(['male', 'female'])],
            'service_id' => ['required', 'exists:services,id'],
            'doctor_id' => ['required', 'exists:users,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'time_slot' => ['required', 'string', 'regex:/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/'],
            'status' => ['nullable', Rule::in(['pending', 'confirmed', 'in_progress'])],
            'notes' => ['nullable', 'string', 'max:1000'],
            'pay_now' => ['nullable', 'boolean'],
            'payment_method' => [Rule::requiredIf(fn () => $request->boolean('pay_now')), 'nullable', Rule::in(['cash', 'bank_transfer'])],
            'transaction_code' => ['nullable', 'string', 'max:100'],
        ]);

        $doctor = User::where('id', $validated['doctor_id'])->where('role', 'doctor')->firstOrFail();
        $service = Service::findOrFail($validated['service_id']);
        $date = Carbon::parse($validated['appointment_date']);
        $payNow = $request->boolean('pay_now');

        $appointment = DB::transaction(function () use ($validated, $doctor, $service, $date, $payNow, $isNewCustomer, $isNewPet) {
            // Resolve customer (existing or quick-created at the counter)
            if ($isNewCustomer) {
                $customer = User::create([
                    'name' => $validated['new_customer_name'],
                    'email' => ($validated['new_customer_email'] ?? null) ?: 'walkin-' . uniqid() . '@phongkhamthucung.vn',
                    'phone' => $validated['new_customer_phone'],
                    'password' => bcrypt(Str::random(32)),
                    'role' => 'customer',
                ]);
            } else {
                $customer = User::where('id', $validated['customer_id'])->where('role', 'customer')->firstOrFail();
            }

            // Resolve pet (existing or quick-created)
            if ($isNewPet) {
                $pet = Pet::create([
                    'user_id' => $customer->id,
                    'name' => $validated['new_pet_name'],
                    'species' => $validated['new_pet_species'],
                    'breed' => $validated['new_pet_breed'] ?? null,
                    'age' => $validated['new_pet_age'] ?? null,
                    'weight' => $validated['new_pet_weight'] ?? null,
                    'gender' => $validated['new_pet_gender'] ?? 'male',
                ]);
            } else {
                $pet = Pet::where('id', $validated['pet_id'])->where('user_id', $customer->id)->firstOrFail();
            }

            // Slot availability + doctor schedule — same concurrency guard
            // as the customer booking flow (lockForUpdate inside transaction).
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

            $appointment = Appointment::create([
                'customer_id' => $customer->id,
                'pet_id' => $pet->id,
                'doctor_id' => $doctor->id,
                'service_id' => $service->id,
                'appointment_date' => $date->format('Y-m-d'),
                'time_slot' => $validated['time_slot'],
                'status' => $validated['status'] ?? 'confirmed',
                'total_amount' => $service->price,
                'payment_status' => $payNow ? 'paid' : 'unpaid',
                'notes' => $validated['notes'] ?? null,
            ]);

            if ($payNow) {
                Payment::create([
                    'appointment_id' => $appointment->id,
                    'payment_method' => $validated['payment_method'] ?? 'cash',
                    'transaction_code' => $validated['transaction_code'] ?? null,
                    'amount' => $service->price,
                    'status' => 'success',
                    'notes' => 'Thanh toán tại quầy',
                    'paid_at' => now(),
                ]);
            }

            return $appointment;
        });

        NewAppointmentCreated::dispatch($appointment);

        return redirect()->route('admin.appointments.show', $appointment)
            ->with('success', 'Đã tạo lịch hẹn tại quầy thành công!' . ($payNow ? ' Đã ghi nhận thanh toán.' : ''));
    }

    /**
     * Get available time slots for a doctor on a specific date (AJAX).
     * Mirrors the customer booking getTimeSlots logic.
     */
    public function timeSlots(Request $request)
    {
        $request->validate([
            'doctor_id' => ['required', 'exists:users,id'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'service_id' => ['required', 'exists:services,id'],
        ]);

        $doctor = User::findOrFail($request->doctor_id);
        $service = Service::findOrFail($request->service_id);
        $date = Carbon::parse($request->date);
        $dayOfWeek = $date->dayOfWeek;

        $schedules = DoctorSchedule::where('doctor_id', $doctor->id)
            ->where('day_of_week', $dayOfWeek)
            ->where('is_available', true)
            ->get();

        if ($schedules->isEmpty()) {
            return response()->json(['slots' => [], 'message' => 'Bác sĩ không làm việc vào ngày này']);
        }

        $slots = [];
        foreach ($schedules as $schedule) {
            $start = Carbon::parse($schedule->start_time);
            $end = Carbon::parse($schedule->end_time);
            $duration = $service->duration_minutes;

            while ($start->copy()->addMinutes($duration)->lte($end)) {
                $slotTime = $start->format('H:i');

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
     * Display the specified appointment.
     */
    public function show(Appointment $appointment)
    {
        $appointment->load(['customer', 'pet', 'doctor', 'service', 'medicalRecord.prescriptions', 'payment']);
        return view('admin.appointments.show', compact('appointment'));
    }

    /**
     * Show the form for editing the specified appointment.
     */
    public function edit(Appointment $appointment)
    {
        $appointment->load(['customer', 'pet', 'doctor', 'service']);
        $doctors = User::where('role', 'doctor')->orderBy('name')->get();
        $services = \App\Models\Service::active()->orderBy('category')->orderBy('name')->get();
        return view('admin.appointments.edit', compact('appointment', 'doctors', 'services'));
    }

    /**
     * Update the specified appointment.
     */
    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'doctor_id' => ['required', 'exists:users,id'],
            'service_id' => ['required', 'exists:services,id'],
            'appointment_date' => ['required', 'date'],
            'time_slot' => ['required', 'string'],
            'status' => ['required', Rule::in(['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'])],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'payment_status' => ['required', Rule::in(['unpaid', 'paid', 'refunded'])],
        ]);

        $appointment->update($validated);

        return redirect()->route('admin.appointments.index')
            ->with('success', 'Lịch hẹn đã được cập nhật thành công!');
    }

    /**
     * Remove the specified appointment.
     */
    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return redirect()->route('admin.appointments.index')
            ->with('success', 'Lịch hẹn đã được xóa!');
    }

    /**
     * Process payment for appointment.
     */
    public function payment(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'payment_method' => ['required', Rule::in(['cash', 'bank_transfer', 'vnpay', 'momo'])],
            'transaction_code' => ['nullable', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        // Create payment record
        $payment = Payment::create([
            'appointment_id' => $appointment->id,
            'payment_method' => $validated['payment_method'],
            'transaction_code' => $validated['transaction_code'],
            'amount' => $validated['amount'],
            'status' => 'success',
            'notes' => $validated['notes'],
            'paid_at' => now(),
        ]);

        $oldStatus = $appointment->status;
        
        // Update appointment payment status
        $appointment->update([
            'payment_status' => 'paid',
            'status' => $appointment->status === 'pending' ? 'confirmed' : $appointment->status,
        ]);

        // Broadcast status change if status changed
        if ($oldStatus !== $appointment->status) {
            AppointmentStatusChanged::dispatch($appointment, $oldStatus, $appointment->status, Auth::user());
        }

        return redirect()->route('admin.appointments.show', $appointment)
            ->with('success', 'Đã ghi nhận thanh toán thành công!');
    }
}