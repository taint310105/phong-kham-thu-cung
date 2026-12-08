@extends('layouts.master')

@section('title', 'Chỉnh sửa lịch hẹn - ' . config('app.name'))
@section('meta_description', 'Cập nhật thông tin lịch hẹn khám thú cưng của bạn.')

@push('head')
    <style>
        .time-slot-btn { transition: all 0.2s ease; }
        .time-slot-btn:not(.booked):hover { background-color: #f0fdfa; border-color: #14b8a6; color: #0f766e; }
        .time-slot-btn.selected { background-color: #0d9488; border-color: #0d9488; color: white; }
        .time-slot-btn.booked { background-color: #f8fafc; border-color: #e2e8f0; color: #94a3b8; cursor: not-allowed; }
        .check-indicator { border-color: #cbd5e1; color: transparent; }
        .peer:checked + div .check-indicator { background-color: #0d9488; border-color: #0d9488; color: #fff; }
    </style>
@endpush

@section('content')
@include('partials.page-hero', [
    'eyebrow' => 'Quản lý lịch hẹn',
    'title' => 'Chỉnh sửa lịch hẹn',
    'subtitle' => 'Cập nhật thông tin đặt lịch cho ' . $appointment->pet->name,
])

<section class="bg-brand-50/40 py-12 sm:py-16">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('booking.update', $appointment) }}" id="booking-form" class="card-clay space-y-8 p-6 sm:p-8" x-data="bookingEdit">
            @csrf
            @method('PUT')

            {{-- Current Appointment Info --}}
            <div class="rounded-2xl border border-brand-100 bg-brand-50/60 p-6">
                <h2 class="mb-4 text-lg font-bold text-slate-900">Thông tin hiện tại</h2>
                <dl class="grid grid-cols-2 gap-4 text-sm md:grid-cols-4">
                    <div><dt class="text-slate-500">Thú cưng</dt><dd class="mt-0.5 font-semibold text-slate-900">{{ $appointment->pet->name }}</dd></div>
                    <div><dt class="text-slate-500">Dịch vụ</dt><dd class="mt-0.5 font-semibold text-slate-900">{{ $appointment->service->name }}</dd></div>
                    <div><dt class="text-slate-500">Bác sĩ</dt><dd class="mt-0.5 font-semibold text-slate-900">BS. {{ $appointment->doctor->name }}</dd></div>
                    <div><dt class="text-slate-500">Ngày/Giờ</dt><dd class="mt-0.5 font-semibold text-slate-900">{{ $appointment->appointment_date->format('d/m/Y') }} · {{ $appointment->time_slot }}</dd></div>
                </dl>
            </div>

            {{-- Select Pet --}}
            <div>
                <span class="block text-sm font-semibold text-slate-700">Thú cưng <span class="text-red-500">*</span></span>
                <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @foreach ($pets as $pet)
                        <label class="relative cursor-pointer">
                            <input type="radio" name="pet_id" value="{{ $pet->id }}" {{ $appointment->pet_id == $pet->id ? 'checked' : '' }} required
                                   class="peer sr-only">
                            <div class="flex items-center gap-4 rounded-2xl border-2 border-slate-200 bg-white p-4 transition-all peer-checked:border-brand-500 peer-checked:bg-brand-50">
                                @if ($pet->image)
                                    <img src="{{ asset('storage/' . $pet->image) }}" alt="{{ $pet->name }}" class="h-16 w-16 rounded-xl object-cover">
                                @else
                                    <div class="grid h-16 w-16 shrink-0 place-items-center rounded-xl bg-brand-100 text-brand-600">
                                        <svg class="h-8 w-8" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <h3 class="font-bold text-slate-900">{{ $pet->name }}</h3>
                                    <p class="text-sm text-slate-500">{{ $pet->species }}@if($pet->breed) – {{ $pet->breed }}@endif</p>
                                </div>
                                <span class="check-indicator ml-auto grid h-6 w-6 shrink-0 place-items-center rounded-full border-2" aria-hidden="true">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                </span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Select Service & Doctor --}}
            <div class="grid gap-8 lg:grid-cols-2">
                <div>
                    <span class="block text-sm font-semibold text-slate-700">Dịch vụ <span class="text-red-500">*</span></span>
                    @php
                        $categoryMeta = [
                            'exam' => 'Khám bệnh',
                            'vaccine' => 'Tiêm phòng',
                            'spa' => 'Spa & Chăm sóc',
                            'specialist' => 'Chuyên khoa',
                            'dental' => 'Nha khoa',
                        ];
                    @endphp
                    @foreach ($services as $key => $items)
                        <div class="mt-5">
                            <h4 class="mb-3 text-sm font-bold uppercase tracking-wide text-slate-600">{{ $categoryMeta[$key] ?? ucfirst($key) }}</h4>
                            <div class="space-y-2">
                                @foreach ($items as $service)
                                    <label class="relative block cursor-pointer">
                                        <input type="radio" name="service_id" value="{{ $service->id }}" {{ $appointment->service_id == $service->id ? 'checked' : '' }} required
                                               class="peer sr-only">
                                        <div class="flex items-center justify-between gap-3 rounded-xl border-2 border-slate-200 bg-white p-4 transition-all peer-checked:border-brand-500 peer-checked:bg-brand-50">
                                            <div>
                                                <p class="font-semibold text-slate-900">{{ $service->name }}</p>
                                                <p class="mt-0.5 text-sm text-slate-500">{{ number_format($service->price) }}đ · {{ $service->duration_minutes }} phút</p>
                                            </div>
                                            <span class="check-indicator grid h-6 w-6 shrink-0 place-items-center rounded-full border-2" aria-hidden="true">
                                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                            </span>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <div>
                    <span class="block text-sm font-semibold text-slate-700">Bác sĩ <span class="text-red-500">*</span></span>
                    <div class="mt-3 space-y-2">
                        @foreach ($doctors as $doctor)
                            <label class="relative block cursor-pointer">
                                <input type="radio" name="doctor_id" value="{{ $doctor->id }}" {{ $appointment->doctor_id == $doctor->id ? 'checked' : '' }} required
                                       class="peer sr-only">
                                <div class="flex items-center gap-4 rounded-xl border-2 border-slate-200 bg-white p-4 transition-all peer-checked:border-brand-500 peer-checked:bg-brand-50">
                                    @if ($doctor->avatar)
                                        <img src="{{ asset('storage/' . $doctor->avatar) }}" alt="{{ $doctor->name }}" class="h-14 w-14 rounded-full object-cover">
                                    @else
                                        <div class="grid h-14 w-14 shrink-0 place-items-center rounded-full bg-brand-100 text-brand-600">
                                            <svg class="h-7 w-7" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                        </div>
                                    @endif
                                    <div class="min-w-0 flex-1">
                                        <p class="font-bold text-slate-900">{{ $doctor->name }}</p>
                                        @if ($doctor->specialty)
                                            <p class="text-sm font-semibold text-brand-600">{{ $doctor->specialty }}</p>
                                        @endif
                                    </div>
                                    <span class="check-indicator grid h-6 w-6 shrink-0 place-items-center rounded-full border-2" aria-hidden="true">
                                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    </span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Select Date & Time --}}
            <div class="grid gap-8 lg:grid-cols-2">
                <div>
                    <label for="appointment_date" class="block text-sm font-semibold text-slate-700">Ngày khám <span class="text-red-500">*</span></label>
                    <input type="date" name="appointment_date" id="appointment_date" required
                           min="{{ \Carbon\Carbon::today()->format('Y-m-d') }}"
                           class="mt-1.5 w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-200"
                           x-model="formData.appointment_date"
                           @change="loadTimeSlots()">
                    @error('appointment_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <span class="block text-sm font-semibold text-slate-700">Khung giờ <span class="text-red-500">*</span></span>
                    <div id="time-slots" class="mt-1.5 grid grid-cols-2 gap-2 sm:grid-cols-3">
                        <template x-if="loading">
                            <div class="col-span-full py-8 text-center">
                                <svg class="mx-auto mb-2 h-8 w-8 animate-spin text-brand-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                <p class="text-sm text-slate-500">Đang tải khung giờ...</p>
                            </div>
                        </template>
                        <template x-if="!loading && slots.length === 0">
                            <div class="col-span-full rounded-2xl border border-slate-200 bg-slate-50 py-8 text-center text-sm text-slate-500">
                                Không có khung giờ trống cho ngày này.
                            </div>
                        </template>
                        <template x-for="slot in slots" :key="slot.time">
                            <button type="button"
                                    :class="['time-slot-btn rounded-xl border-2 border-slate-200 bg-white px-3 py-3 text-center text-sm font-semibold text-slate-700',
                                             slot.available ? '' : 'booked',
                                             formData.time_slot === slot.time ? 'selected' : '']"
                                    :disabled="!slot.available"
                                    @click="slot.available && (formData.time_slot = slot.time)"
                                    x-text="slot.label"></button>
                        </template>
                    </div>
                    <input type="hidden" name="time_slot" x-model="formData.time_slot">
                    @error('time_slot')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Submit Buttons --}}
            <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
                <a href="{{ route('customer.appointments.show', $appointment) }}" class="btn-outline px-6 py-2.5">Hủy</a>
                <button type="submit" class="btn-primary px-6 py-2.5">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Cập nhật lịch hẹn
                </button>
            </div>
        </form>
    </div>
</section>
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
                    const dateInput = document.getElementById('appointment_date');
                    if (dateInput) {
                        dateInput.min = new Date().toISOString().split('T')[0];
                    }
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
