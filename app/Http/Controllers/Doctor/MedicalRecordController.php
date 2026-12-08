<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MedicalRecordController extends Controller
{
    /**
     * Display a listing of the doctor's medical records.
     */
    public function index(Request $request)
    {
        $doctor = Auth::user();

        $query = MedicalRecord::with(['appointment.pet', 'appointment.customer', 'appointment.service', 'prescriptions'])
            ->where('doctor_id', $doctor->id);

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Search by pet name
        if ($request->filled('search')) {
            $query->whereHas('appointment.pet', fn($q) => $q->where('name', 'like', "%{$request->search}%"));
        }

        $medicalRecords = $query->latest()->paginate(20)->withQueryString();

        return view('doctor.medical-records.index', compact('medicalRecords'));
    }

    /**
     * Store a newly created medical record.
     */
    /**
     * Show the form for creating a medical record for a specific appointment.
     * The appointment is chosen via ?appointment_id= (normally linked from
     * the appointment detail page); without one there is nothing to fill.
     */
    public function create(Request $request)
    {
        $this->authorize('create', MedicalRecord::class);

        $appointmentId = $request->query('appointment_id');
        if (!$appointmentId) {
            return redirect()->route('doctor.medical-records.index')
                ->with('error', 'Vui lòng chọn lịch hẹn từ danh sách để viết bệnh án.');
        }

        $appointment = Appointment::with(['customer', 'pet', 'service'])
            ->where('doctor_id', Auth::id())
            ->findOrFail($appointmentId);

        $this->authorize('view', $appointment);

        if ($appointment->medicalRecord) {
            return redirect()->route('doctor.medical-records.edit', $appointment->medicalRecord)
                ->with('info', 'Bệnh án đã tồn tại. Chuyển đến chỉnh sửa.');
        }

        return view('doctor.medical-records.create', compact('appointment'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'appointment_id' => ['required', 'exists:appointments,id'],
            'symptoms' => ['required', 'string'],
            'diagnosis' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
            'next_vaccine_date' => ['nullable', 'date', 'after_or_equal:today'],
            'prescriptions' => ['nullable', 'array'],
            'prescriptions.*.medicine_name' => ['required_with:prescriptions', 'string', 'max:255'],
            'prescriptions.*.quantity' => ['required_with:prescriptions', 'integer', 'min:1'],
            'prescriptions.*.unit' => ['required_with:prescriptions', 'string', 'max:50'],
            'prescriptions.*.dosage' => ['required_with:prescriptions', 'string', 'max:100'],
            'prescriptions.*.instructions' => ['required_with:prescriptions', 'string'],
        ]);

        $appointment = Appointment::findOrFail($validated['appointment_id']);
        
        // Verify doctor owns this appointment
        if ($appointment->doctor_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền tạo bệnh án cho lịch hẹn này.');
        }

        if ($appointment->medicalRecord) {
            return back()->withErrors(['appointment_id' => 'Bệnh án đã tồn tại cho lịch hẹn này.']);
        }

        DB::transaction(function () use ($validated, $appointment) {
            // Create medical record
            $medicalRecord = MedicalRecord::create([
                'appointment_id' => $appointment->id,
                'pet_id' => $appointment->pet_id,
                'doctor_id' => Auth::id(),
                'symptoms' => $validated['symptoms'],
                'diagnosis' => $validated['diagnosis'],
                'notes' => $validated['notes'],
                'next_vaccine_date' => $validated['next_vaccine_date'] ?? null,
                'is_reminded' => false,
            ]);

            // Create prescriptions
            if (!empty($validated['prescriptions'])) {
                foreach ($validated['prescriptions'] as $prescription) {
                    Prescription::create([
                        'medical_record_id' => $medicalRecord->id,
                        'medicine_name' => $prescription['medicine_name'],
                        'quantity' => $prescription['quantity'],
                        'unit' => $prescription['unit'],
                        'dosage' => $prescription['dosage'],
                        'instructions' => $prescription['instructions'],
                    ]);
                }
            }

            // Update appointment status to completed if it was in_progress
            if ($appointment->status === 'in_progress') {
                $appointment->update(['status' => 'completed']);
            }
        });

        return redirect()->route('doctor.appointments.index')
            ->with('success', 'Bệnh án đã được lưu thành công!');
    }

    /**
     * Display the specified medical record.
     */
    public function show(MedicalRecord $medicalRecord)
    {
        $this->authorize('view', $medicalRecord);
        $medicalRecord->load(['appointment.pet', 'appointment.customer', 'appointment.service', 'prescriptions', 'doctor']);
        
        return view('doctor.medical-records.show', compact('medicalRecord'));
    }

    /**
     * Show the form for editing the specified medical record.
     */
    public function edit(MedicalRecord $medicalRecord)
    {
        $this->authorize('update', $medicalRecord);
        $medicalRecord->load(['appointment.pet', 'appointment.customer', 'appointment.service', 'prescriptions']);
        
        return view('doctor.medical-records.edit', compact('medicalRecord'));
    }

    /**
     * Update the specified medical record.
     */
    public function update(Request $request, MedicalRecord $medicalRecord)
    {
        $this->authorize('update', $medicalRecord);

        $validated = $request->validate([
            'symptoms' => ['required', 'string'],
            'diagnosis' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
            'next_vaccine_date' => ['nullable', 'date'],
            'prescriptions' => ['nullable', 'array'],
            'prescriptions.*.id' => ['sometimes', 'integer', 'exists:prescriptions,id'],
            'prescriptions.*.medicine_name' => ['required_with:prescriptions', 'string', 'max:255'],
            'prescriptions.*.quantity' => ['required_with:prescriptions', 'integer', 'min:1'],
            'prescriptions.*.unit' => ['required_with:prescriptions', 'string', 'max:50'],
            'prescriptions.*.dosage' => ['required_with:prescriptions', 'string', 'max:100'],
            'prescriptions.*.instructions' => ['required_with:prescriptions', 'string'],
        ]);

        DB::transaction(function () use ($validated, $medicalRecord) {
            // Update medical record
            $medicalRecord->update([
                'symptoms' => $validated['symptoms'],
                'diagnosis' => $validated['diagnosis'],
                'notes' => $validated['notes'],
                'next_vaccine_date' => $validated['next_vaccine_date'] ?? null,
            ]);

            // Handle prescriptions
            $existingPrescriptionIds = $medicalRecord->prescriptions->pluck('id')->toArray();
            $submittedPrescriptionIds = collect($validated['prescriptions'] ?? [])->pluck('id')->filter()->toArray();
            
            // Delete prescriptions not in submitted data
            $toDelete = array_diff($existingPrescriptionIds, $submittedPrescriptionIds);
            if (!empty($toDelete)) {
                Prescription::whereIn('id', $toDelete)->delete();
            }

            // Update or create prescriptions
            if (!empty($validated['prescriptions'])) {
                foreach ($validated['prescriptions'] as $prescription) {
                    if (isset($prescription['id'])) {
                        // Update existing
                        Prescription::where('id', $prescription['id'])->update([
                            'medicine_name' => $prescription['medicine_name'],
                            'quantity' => $prescription['quantity'],
                            'unit' => $prescription['unit'],
                            'dosage' => $prescription['dosage'],
                            'instructions' => $prescription['instructions'],
                        ]);
                    } else {
                        // Create new
                        Prescription::create([
                            'medical_record_id' => $medicalRecord->id,
                            'medicine_name' => $prescription['medicine_name'],
                            'quantity' => $prescription['quantity'],
                            'unit' => $prescription['unit'],
                            'dosage' => $prescription['dosage'],
                            'instructions' => $prescription['instructions'],
                        ]);
                    }
                }
            }
        });

        return redirect()->route('doctor.medical-records.index')
            ->with('success', 'Bệnh án đã được cập nhật thành công!');
    }

    /**
     * Remove the specified medical record.
     */
    public function destroy(MedicalRecord $medicalRecord)
    {
        $this->authorize('delete', $medicalRecord);

        // Soft delete - just update appointment status back
        $appointment = $medicalRecord->appointment;
        $medicalRecord->delete();

        if ($appointment && $appointment->status === 'completed') {
            $appointment->update(['status' => 'in_progress']);
        }

        return redirect()->route('doctor.medical-records.index')
            ->with('success', 'Bệnh án đã được xóa!');
    }
}