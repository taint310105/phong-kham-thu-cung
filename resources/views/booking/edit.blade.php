@extends('layouts.master')

@section('title', 'Chỉnh sửa lịch hẹn - ' . config('app.name'))

@push('head')
    <style>
        .time-slot-btn { transition: all 0.2s ease; }
        .time-slot-btn:not(.booked):hover { background-color: #d1fae5; border-color: #059669; color: #065f46; }
        .time-slot-btn.selected { background-color: #059669; border-color: #059669; color: white; }
        .time-slot-btn.booked { background-color: #f3f4f6; border-color: #d1d5db; color: #9ca3af; cursor: not-allowed; }
    </style>
@endpush

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Chỉnh sửa lịch hẹn</h1>
            <p class="text-gray-600 mt-1">Cập nhật thông tin đặt lịch cho {{ $appointment->pet->name }}</p>
        </div>

        <form method="POST" action="{{ route('booking.update', $appointment) }}" id="booking-form" class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 space-y-8">
            @csrf
            @method('PUT')

            {{-- Current Appointment Info --}}
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Thông tin hiện tại</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                    <div><p class="text-gray-500">Thú cưng</p><p class="font-medium">{{ $appointment->pet->name }}</p></div>
                    <div><p class="text-gray-500">Dịch vụ</p><p class="font-medium">{{ $appointment->service->name }}</p></div>
                    <div><p class="text-gray-500">Bác sĩ</p><p class="font-medium">BS. {{ $appointment->doctor->name }}</p></div>
                    <div><p class="text-gray-500">Ngày/Giờ</p><p class="font-medium">{{ $appointment->appointment_date->format('d/m/Y') }} - {{ $appointment->time_slot }}</p></div>
                </div>
            </div>

            {{-- Select Pet --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-3">Thú cưng <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($pets as $pet)
                    <label class="relative cursor-pointer">
                        <input type="radio" name="pet_id" value="{{ $pet->id }}" {{ $appointment->pet_id == $pet->id ? 'checked' : '' }} required
                               class="sr-only peer">
                        <div class="border-2 border-gray-200 rounded-xl p-4 hover:border-emerald-300 peer-checked:border-emerald-600 peer-checked:bg-emerald-50 transition-all">
                            <div class="flex items-center space-x-4">
                                @if($pet->image)
                                    <img src="{{ asset('storage/' . $pet->image) }}" alt="{{ $pet->name }}" class="w-16 h-16 rounded-lg object-cover">
                                @else
                                    <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center">
                                        <svg class="h-8 w-8 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                    </div>
                                @endif
                                <div>
                                    <h4 class="font-semibold text-gray-900">{{ $pet->name }}</h4>
                                    <p class="text-sm text-gray-500">{{ $pet->species }} - {{ $pet->breed }}</p>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Select Service & Doctor --}}
            <div class="grid lg:grid-cols-2 gap-8">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">Dịch vụ <span class="text-red-500">*</span></label>
                    @foreach(['exam' => 'Khám bệnh', 'vaccine' => 'Tiêm phòng', 'spa' => 'Spa & Chăm sóc'] as $key => $label)
                        @if(isset($services[$key]))
                        <div class="mb-6">
                            <h4 class="font-medium text-gray-900 mb-3">{{ $label }}</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach($services[$key] as $service)
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="service_id" value="{{ $service->id }}" {{ $appointment->service_id == $service->id ? 'checked' : '' }} required
                                           class="sr-only peer">
                                    <div class="border-2 border-gray-200 rounded-lg p-4 hover:border-emerald-300 peer-checked:border-emerald-600 peer-checked:bg-emerald-50 transition-all">
                                        <h5 class="font-medium text-gray-900">{{ $service->name }}</h5>
                                        <p class="text-sm text-gray-500 mt-1">{{ number_format($service->price) }}đ - {{ $service->duration_minutes }} phút</p>
                                    </div>
                                </label>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    @endforeach
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">Bác sĩ <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-1 gap-3">
                        @foreach($doctors as $doctor)
                        <label class="relative cursor-pointer">
                            <input type="radio" name="doctor_id" value="{{ $doctor->id }}" {{ $appointment->doctor_id == $doctor->id ? 'checked' : '' }} required
                                   class="sr-only peer">
                            <div class="border-2 border-gray-200 rounded-lg p-4 hover:border-blue-300 peer-checked:border-blue-600 peer-checked:bg-blue-50 transition-all flex items-center space-x-4">
                                @if($doctor->avatar)
                                    <img src="{{ asset('storage/' . $doctor->avatar) }}" alt="{{ $doctor->name }}" class="w-14 h-14 rounded-full object-cover">
                                @else
                                    <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center">
                                        <svg class="h-7 w-7 text-blue-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                    </div>
                                @endif
                                <div class="flex-1">
                                    <h5 class="font-semibold text-gray-900">{{ $doctor->name }}</h5>
                                    <p class="text-sm text-blue-600">{{ $doctor->specialty }}</p>
                                </div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Select Date & Time --}}
            <div class="grid lg:grid-cols-2 gap-8">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Ngày khám <span class="text-red-500">*</span></label>
                    <input type="date" name="appointment_date" id="appointment_date" required value="{{ $appointment->appointment_date->format('Y-m-d') }}"
                           min="{{ \Carbon\Carbon::today()->format('Y-m-d') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                           @change="loadTimeSlots()">
                    @error('appointment_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Khung giờ <span class="text-red-500">*</span></label>
                    <div id="time-slots" class="grid grid-cols-2 sm:grid-cols-3 gap-2" x-data="{ slots: [], loading: false }">
                        <template x-if="loading">
                            <div class="col-span-full text-center py-8">
                                <svg class="animate-spin h-8 w-8 text-emerald-600 mx-auto mb-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                <p class="text-gray-500">Đang tải khung giờ...</p>
                            </div>
                        </template>
                        <template x-if="!loading && slots.length === 0">
                            <div class="col-span-full text-center py-8 text-gray-500">
                                <p>Không có khung giờ trống cho ngày này</p>
                            </div>
                        </template>
                        <template x-for="slot in slots" :key="slot.time">
                            <button type="button" 
                                    :class="['time-slot-btn px-4 py-3 rounded-lg border-2 text-center text-sm font-medium transition-all', 
                                             slot.available ? '' : 'booked', 
                                             '{{ $appointment->time_slot }}' === slot.time ? 'selected' : '']"
                                    :disabled="!slot.available"
                                    @click="slot.available && (formData.time_slot = slot.time)"
                                    x-text="slot.label"></button>
                        </template>
                    </div>
                    <input type="hidden" name="time_slot" value="{{ $appointment->time_slot }}" x-model="formData.time_slot">
                    @error('time_slot')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Submit Buttons --}}
            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-100">
                <a href="{{ route('customer.appointments.show', $appointment) }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium transition-colors">
                    Hủy
                </a>
                <button type="submit" class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 font-medium transition-colors">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Cập nhật lịch hẹn
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('bookingEdit', () => ({
                formData: {
                    pet_id: '{{ $appointment->pet_id }}',
                    service_id: '{{ $appointment->service_id }}',
                    doctor_id: '{{ $appointment->doctor_id }}',
                    appointment_date: '{{ $appointment->appointment_date->format("Y-m-d") }}',
                    time_slot: '{{ $appointment->time_slot }}',
                },
                slots: [],
                loading: false,

                init() {
                    document.getElementById('appointment_date').min = new Date().toISOString().split('T')[0];
                    this.loadTimeSlots();
                },

                async loadTimeSlots() {
                    if (!this.formData.doctor_id || !this.formData.service_id || !this.formData.appointment_date) {
                        this.slots = [];
                        return;
                    }

                    this.loading = true;
                    try {
                        const response = await fetch('{{ route("booking.getTimeSlots") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            },
                            body: JSON.stringify({
                                doctor_id: this.formData.doctor_id,
                                service_id: this.formData.service_id,
                                date: this.formData.appointment_date,
                            })
                        });
                        const data = await response.json();
                        this.slots = data.slots || [];
                    } catch (error) {
                        console.error('Error loading time slots:', error);
                        this.slots = [];
                    } finally {
                        this.loading = false;
                    }
                },
            }));
        });
    </script>
@endpush