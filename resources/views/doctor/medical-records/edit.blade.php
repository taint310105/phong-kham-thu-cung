@extends('layouts.master')

@section('title', 'Chỉnh sửa bệnh án - ' . config('app.name'))

@push('head')
    <style>
        .prescription-row { transition: all 0.2s ease; }
        .prescription-row:hover .remove-btn { opacity: 1; }
        .remove-btn { opacity: 0; transition: opacity 0.2s ease; }
    </style>
@endpush

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Chỉnh sửa bệnh án</h1>
                    <p class="text-gray-600 mt-1">{{ $medicalRecord->appointment->pet->name }} - {{ $medicalRecord->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <a href="{{ route('doctor.medical-records.show', $medicalRecord) }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
                    Xem chi tiết
                </a>
            </div>
        </div>

        <form method="POST" action="{{ route('doctor.medical-records.update', $medicalRecord) }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 space-y-8">
            @csrf
            @method('PUT')
            <input type="hidden" name="appointment_id" value="{{ $medicalRecord->appointment_id }}">

            {{-- Appointment Info --}}
            <div class="bg-gray-50 rounded-xl p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Thông tin lịch hẹn</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
                    <div><p class="text-gray-500">Thú cưng</p><p class="font-medium">{{ $medicalRecord->appointment->pet->name }} ({{ $medicalRecord->appointment->pet->species }} - {{ $medicalRecord->appointment->pet->breed }})</p></div>
                    <div><p class="text-gray-500">Chủ nuôi</p><p class="font-medium">{{ $medicalRecord->appointment->customer->name }} - {{ $medicalRecord->appointment->customer->phone }}</p></div>
                    <div><p class="text-gray-500">Dịch vụ</p><p class="font-medium">{{ $medicalRecord->appointment->service->name }}</p></div>
                    <div><p class="text-gray-500">Ngày khám</p><p class="font-medium">{{ $medicalRecord->appointment->appointment_date->format('d/m/Y') }} - {{ $medicalRecord->appointment->time_slot }}</p></div>
                </div>
            </div>

            {{-- Medical Record Form --}}
            <div class="space-y-6">
                <div>
                    <label for="symptoms" class="block text-sm font-medium text-gray-700 mb-1">Triệu chứng lâm sàng <span class="text-red-500">*</span></label>
                    <textarea name="symptoms" id="symptoms" rows="4" required
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500">{{ $medicalRecord->symptoms }}</textarea>
                    @error('symptoms')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="diagnosis" class="block text-sm font-medium text-gray-700 mb-1">Chẩn đoán bệnh <span class="text-red-500">*</span></label>
                    <textarea name="diagnosis" id="diagnosis" rows="4" required
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500">{{ $medicalRecord->diagnosis }}</textarea>
                    @error('diagnosis')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Lời dặn của bác sĩ</label>
                    <textarea name="notes" id="notes" rows="3"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500">{{ $medicalRecord->notes }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="next_vaccine_date" class="block text-sm font-medium text-gray-700 mb-1">Ngày tiêm mũi tiếp theo</label>
                    <input type="date" name="next_vaccine_date" id="next_vaccine_date"
                           value="{{ $medicalRecord->next_vaccine_date?->format('Y-m-d') }}"
                           min="{{ \Carbon\Carbon::tomorrow()->format('Y-m-d') }}"
                           class="w-full max-w-xs px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500">
                    <p class="mt-1 text-sm text-gray-500">Để trống nếu không cần thiết lập lịch tiêm nhắc.</p>
                    @error('next_vaccine_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Prescriptions Section --}}
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Đơn thuốc</h3>
                        <button type="button" @click="addPrescription()" class="px-3 py-1 text-sm bg-brand-100 text-brand-700 rounded-lg hover:bg-brand-200 font-medium transition-colors flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Thêm thuốc
                        </button>
                    </div>

                    <div id="prescriptions-container" class="space-y-4" x-data="{ prescriptions: {{ Illuminate\Support\Js::from($medicalRecord->prescriptions->map(fn($p) => ['id' => $p->id, 'medicine_name' => $p->medicine_name, 'quantity' => $p->quantity, 'unit' => $p->unit, 'dosage' => $p->dosage, 'instructions' => $p->instructions])->values()) }} }" x-init="if (prescriptions.length === 0) addPrescription()">
                        <template x-for="(prescription, index) in prescriptions" :key="prescription.id || index">
                            <div class="prescription-row bg-gray-50 rounded-lg p-4 border border-gray-200" x-transition>
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-3 mb-3">
                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Tên thuốc <span class="text-red-500">*</span></label>
                                        <input type="hidden" :name="`prescriptions[${index}][id]`" :value="prescription.id || ''">
                                        <input type="text" :name="`prescriptions[${index}][medicine_name]`" :value="prescription.medicine_name" required
                                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500"
                                               placeholder="Ví dụ: Amoxicillin 500mg, Marbocyl 2%...">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Số lượng <span class="text-red-500">*</span></label>
                                        <input type="number" :name="`prescriptions[${index}][quantity]`" :value="prescription.quantity" required min="1"
                                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Đơn vị <span class="text-red-500">*</span></label>
                                        <select :name="`prescriptions[${index}][unit]`" :value="prescription.unit" required
                                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500">
                                            <option value="viên" {{ prescription.unit === 'viên' ? 'selected' : '' }}>Viên</option>
                                            <option value="gói" {{ prescription.unit === 'gói' ? 'selected' : '' }}>Gói</option>
                                            <option value="ml" {{ prescription.unit === 'ml' ? 'selected' : '' }}>ml</option>
                                            <option value="lọ" {{ prescription.unit === 'lọ' ? 'selected' : '' }}>Lọ</option>
                                            <option value="tuýp" {{ prescription.unit === 'tuýp' ? 'selected' : '' }}>Tuýp</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Liều dùng <span class="text-red-500">*</span></label>
                                        <input type="text" :name="`prescriptions[${index}][dosage]`" :value="prescription.dosage" required
                                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500"
                                               placeholder="Ví dụ: 1 viên x 2 lần/ngày">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Cách dùng <span class="text-red-500">*</span></label>
                                    <textarea :name="`prescriptions[${index}][instructions]`" rows="2" required
                                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500">{{ prescription.instructions }}</textarea>
                                </div>
                                <div class="flex justify-end">
                                    <button type="button" @click="removePrescription(index)" class="remove-btn px-3 py-1 text-sm text-red-600 hover:text-red-800 font-medium transition-colors flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        Xóa
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Submit Buttons --}}
            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-100">
                <a href="{{ route('doctor.medical-records.show', $medicalRecord) }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
                    Hủy
                </a>
                <button type="submit" class="px-6 py-2 bg-brand-600 text-white rounded-lg hover:bg-brand-700 text-sm font-medium transition-colors">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Cập nhật bệnh án
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('medicalRecordForm', () => ({
                prescriptions: [],
                nextIndex: 0,

                init() {
                    if (this.prescriptions.length === 0) {
                        this.addPrescription();
                    }
                },

                addPrescription() {
                    this.prescriptions.push({
                        index: this.nextIndex++,
                        id: null,
                        medicine_name: '',
                        quantity: 1,
                        unit: 'viên',
                        dosage: '',
                        instructions: '',
                    });
                },

                removePrescription(index) {
                    if (this.prescriptions.length > 1) {
                        this.prescriptions.splice(index, 1);
                    }
                },
            }));
        });
    </script>
@endpush