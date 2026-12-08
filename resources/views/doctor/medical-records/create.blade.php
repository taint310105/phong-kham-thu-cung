@extends('layouts.master')

@section('title', 'Viết bệnh án mới - ' . config('app.name'))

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
                    <h1 class="text-3xl font-bold text-gray-900">Viết bệnh án mới</h1>
                    <p class="text-gray-600 mt-1">{{ $appointment->pet->name }} - {{ $appointment->service->name }} - {{ $appointment->appointment_date->format('d/m/Y') }}</p>
                </div>
                <a href="{{ route('doctor.appointments.show', $appointment) }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
                    Quay lại
                </a>
            </div>
        </div>

        <form method="POST" action="{{ route('doctor.medical-records.store') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 space-y-8">
            @csrf
            <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">

            {{-- Appointment Info --}}
            <div class="bg-gray-50 rounded-xl p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Thông tin lịch hẹn</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
                    <div><p class="text-gray-500">Thú cưng</p><p class="font-medium">{{ $appointment->pet->name }} ({{ $appointment->pet->species }} - {{ $appointment->pet->breed }})</p></div>
                    <div><p class="text-gray-500">Chủ nuôi</p><p class="font-medium">{{ $appointment->customer->name }} - {{ $appointment->customer->phone }}</p></div>
                    <div><p class="text-gray-500">Dịch vụ</p><p class="font-medium">{{ $appointment->service->name }}</p></div>
                    <div><p class="text-gray-500">Ngày/Giờ</p><p class="font-medium">{{ $appointment->appointment_date->format('d/m/Y') }} - {{ $appointment->time_slot }}</p></div>
                </div>
            </div>

            {{-- Medical Record Form --}}
            <div class="space-y-6">
                <div>
                    <label for="symptoms" class="block text-sm font-medium text-gray-700 mb-1">Triệu chứng lâm sàng <span class="text-red-500">*</span></label>
                    <textarea name="symptoms" id="symptoms" rows="4" required
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                              placeholder="Mô tả triệu chứng: ho, sốt, nôn, tiêu chảy, chán ăn, khó thở..."></textarea>
                    @error('symptoms')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="diagnosis" class="block text-sm font-medium text-gray-700 mb-1">Chẩn đoán bệnh <span class="text-red-500">*</span></label>
                    <textarea name="diagnosis" id="diagnosis" rows="4" required
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                              placeholder="Chẩn đoán xác định hoặc chẩn đoán biệt..."></textarea>
                    @error('diagnosis')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Lời dặn của bác sĩ</label>
                    <textarea name="notes" id="notes" rows="3"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                              placeholder="Lời khuyên chăm sóc, tái khám, chế độ ăn uống, chăm sóc sau phẫu thuật..."></textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="next_vaccine_date" class="block text-sm font-medium text-gray-700 mb-1">Ngày tiêm mũi tiếp theo (nếu có)</label>
                    <input type="date" name="next_vaccine_date" id="next_vaccine_date"
                           min="{{ \Carbon\Carbon::tomorrow()->format('Y-m-d') }}"
                           class="w-full max-w-xs px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    <p class="mt-1 text-sm text-gray-500">Để trống nếu không cần thiết lập lịch tiêm nhắc. Hệ thống sẽ tự động gửi email nhắc nhở trước 1-3 ngày.</p>
                    @error('next_vaccine_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Prescriptions Section --}}
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Đơn thuốc</h3>
                        <button type="button" @click="addPrescription()" class="px-3 py-1 text-sm bg-purple-100 text-purple-700 rounded-lg hover:bg-purple-200 font-medium transition-colors flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Thêm thuốc
                        </button>
                    </div>

                    <div id="prescriptions-container" class="space-y-4" x-data="{ prescriptions: [] }" x-init="addPrescription()">
                        <template x-for="(prescription, index) in prescriptions" :key="index">
                            <div class="prescription-row bg-gray-50 rounded-lg p-4 border border-gray-200" x-transition>
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-3 mb-3">
                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Tên thuốc <span class="text-red-500">*</span></label>
                                        <input type="text" :name="`prescriptions[${index}][medicine_name]`" required
                                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                               placeholder="Ví dụ: Amoxicillin 500mg, Marbocyl 2%...">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Số lượng <span class="text-red-500">*</span></label>
                                        <input type="number" :name="`prescriptions[${index}][quantity]`" required min="1"
                                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                               value="1">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Đơn vị <span class="text-red-500">*</span></label>
                                        <select :name="`prescriptions[${index}][unit]`" required
                                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                            <option value="viên">Viên</option>
                                            <option value="gói">Gói</option>
                                            <option value="ml">ml</option>
                                            <option value="lọ">Lọ</option>
                                            <option value="tuýp">Tuýp</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Liều dùng <span class="text-red-500">*</span></label>
                                        <input type="text" :name="`prescriptions[${index}][dosage]`" required
                                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                               placeholder="Ví dụ: 1 viên x 2 lần/ngày">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Cách dùng <span class="text-red-500">*</span></label>
                                    <textarea :name="`prescriptions[${index}][instructions]`" rows="2" required
                                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                              placeholder="Uống sau ăn 30 phút, chia 2 lần/ngày trong 7 ngày..."></textarea>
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
                <a href="{{ route('doctor.appointments.show', $appointment) }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
                    Hủy
                </a>
                <button type="submit" class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 text-sm font-medium transition-colors">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Lưu bệnh án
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
                    this.addPrescription();
                },

                addPrescription() {
                    this.prescriptions.push({
                        index: this.nextIndex++,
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