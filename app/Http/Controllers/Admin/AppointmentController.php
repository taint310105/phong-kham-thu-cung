<?php

namespace App\Http\Controllers\Admin;

use App\Events\AppointmentStatusChanged;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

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