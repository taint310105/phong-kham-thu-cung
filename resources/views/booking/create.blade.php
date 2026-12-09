@extends('layouts.master')

@section('title', 'Đặt lịch khám - ' . config('app.name'))
@section('meta_description', 'Đặt lịch khám thú cưng trực tuyến nhanh chóng: chọn thú cưng, dịch vụ, bác sĩ và khung giờ phù hợp.')

@push('head')
    <style>
        .step-indicator { transition: all 0.3s ease; }
        .step-indicator.active { background-color: #0d9488; color: white; border-color: #0d9488; }
        .step-indicator.completed { background-color: #0d9488; color: white; border-color: #0d9488; }
        .time-slot-btn { transition: all 0.2s ease; }
        .time-slot-btn:not(.booked):hover { background-color: #f0fdfa; border-color: #14b8a6; color: #0f766e; }
        .time-slot-btn.selected { background-color: #0d9488; border-color: #0d9488; color: white; }
        .time-slot-btn.booked { background-color: #f8fafc; border-color: #e2e8f0; color: #94a3b8; cursor: not-allowed; }
        .check-indicator { border-color: #cbd5e1; color: transparent; }
        .peer:checked + div .check-indicator { background-color: #0d9488; border-color: #0d9488; color: #fff; }
    </style>
@endpush

@section('content')
{{-- Page Header --}}
@include('partials.page-hero', [
    'eyebrow' => 'Đặt lịch trực tuyến',
    'title' => 'Đặt lịch khám',
    'subtitle' => 'Chỉ vài bước đơn giản để "bạn nhỏ" có lịch hẹn với bác sĩ phù hợp.',
])

<section class="bg-brand-50/40 py-12 sm:py-16" x-data="bookingForm">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        {{-- Progress Steps --}}
        <ol class="mb-8 flex items-center justify-between gap-2" aria-label="Các bước đặt lịch">
            @php
                $steps = [
                    1 => 'Chọn thú cưng',
                    2 => 'Dịch vụ & Bác sĩ',
                    3 => 'Ngày & Giờ',
                    4 => 'Xác nhận',
                ];
            @endphp
            @foreach ($steps as $index => $label)
                <li class="flex flex-1 flex-col items-center gap-2 text-center">
                    <button type="button"
                            @click="currentStep > {{ $index }} && (currentStep = {{ $index }})"
                            :class="['step-indicator grid h-10 w-10 place-items-center rounded-full border-2 border-slate-200 bg-white text-sm font-bold text-slate-500', currentStep >= {{ $index }} ? 'active' : '', currentStep > {{ $index }} ? 'completed' : '', currentStep > {{ $index }} ? 'cursor-pointer' : 'cursor-default']"
                            :aria-label="'Bước {{ $index }}: {{ $label }}'"
                            :aria-current="currentStep === {{ $index }} ? 'step' : false">
                        <span x-show="currentStep < {{ $index + 1 }}">{{ $index }}</span>
                        <svg x-show="currentStep > {{ $index }}" x-cloak class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    </button>
                    <span class="hidden text-sm font-medium text-slate-700 sm:block" :class="currentStep === {{ $index }} ? 'text-brand-700 font-semibold' : ''">{{ $label }}</span>
                </li>
            @endforeach
        </ol>

        {{-- Booking Form --}}
        <form method="POST" action="{{ route('booking.store') }}" id="booking-form" class="card-clay p-6 sm:p-8">
            @csrf

            {{-- Step 1: Customer (guest) & Pet --}}
            <div id="step-1" x-show="currentStep === 1" x-transition.opacity.duration.200ms>
                @if ($isGuest)
                    <h2 class="text-2xl font-bold text-slate-900">Thông tin của bạn</h2>
                    <p class="mt-1 text-sm text-slate-500">Điền thông tin liên hệ để phòng khám xác nhận lịch hẹn với bạn.</p>

                    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div>
                            <label for="customer_name" class="block text-sm font-semibold text-slate-700">Họ tên <span class="text-red-500">*</span></label>
                            <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name') }}" placeholder="Nguyễn Văn A" autocomplete="name"
                                   class="mt-1.5 w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-200">
                            @error('customer_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="customer_phone" class="block text-sm font-semibold text-slate-700">Số điện thoại <span class="text-red-500">*</span></label>
                            <input type="tel" name="customer_phone" id="customer_phone" value="{{ old('customer_phone') }}" placeholder="0901 234 567" autocomplete="tel" inputmode="tel"
                                   class="mt-1.5 w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-200">
                            @error('customer_phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="customer_email" class="block text-sm font-semibold text-slate-700">Email <span class="font-normal text-slate-400">(không bắt buộc)</span></label>
                            <input type="email" name="customer_email" id="customer_email" value="{{ old('customer_email') }}" placeholder="ban@email.com" autocomplete="email"
                                   class="mt-1.5 w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-200">
                            @error('customer_email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <p class="mt-2 text-xs text-slate-400">Chưa có tài khoản? Không sao — phòng khám sẽ tự lưu hồ sơ của bạn.</p>
                    <h2 class="mt-8 text-2xl font-bold text-slate-900">Thông tin thú cưng</h2>
                    <p class="mt-1 text-sm text-slate-500">Cho phòng khám biết "bạn nhỏ" sẽ đến khám (có thể điền trực tiếp nếu chưa có hồ sơ).</p>
                @else
                    <h2 class="text-2xl font-bold text-slate-900">Chọn thú cưng</h2>
                    <p class="mt-1 text-sm text-slate-500">Chọn hồ sơ thú cưng bạn muốn đặt lịch khám.</p>
                @endif

                {{-- Honeypot chống spam --}}
                <div class="hidden" aria-hidden="true">
                    <input type="text" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @if ($pets->isNotEmpty())
                    @foreach ($pets as $pet)
                        <label class="relative cursor-pointer">
                            <input type="radio" name="pet_id" value="{{ $pet->id }}" {{ $preselected['pet_id'] == $pet->id ? 'checked' : '' }} required
                                   class="peer sr-only" x-model="formData.pet_id">
                            <div class="flex items-center gap-4 rounded-2xl border-2 border-slate-200 bg-white p-4 transition-all peer-checked:border-brand-500 peer-checked:bg-brand-50 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-300">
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
                                    <p class="mt-0.5 text-xs text-slate-400">{{ $pet->age }} · {{ $pet->weight }} kg · {{ $pet->gender === 'male' ? 'Đực' : 'Cái' }}</p>
                                </div>
                                <span class="check-indicator ml-auto grid h-6 w-6 shrink-0 place-items-center rounded-full border-2" aria-hidden="true">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                </span>
                            </div>
                        </label>
                    @endforeach
                    @else
                    {{-- New pet inline (guest flow when no saved pets) --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div>
                            <label for="new_pet_name" class="block text-sm font-semibold text-slate-700">Tên thú cưng <span class="text-red-500">*</span></label>
                            <input type="text" name="new_pet_name" id="new_pet_name" value="{{ old('new_pet_name') }}" placeholder="Bông" required
                                   class="mt-1.5 w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-200">
                            @error('new_pet_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="new_pet_species" class="block text-sm font-semibold text-slate-700">Loài <span class="text-red-500">*</span></label>
                            <input type="text" name="new_pet_species" id="new_pet_species" value="{{ old('new_pet_species') }}" placeholder="Chó / Mèo..." list="species-list" required
                                   class="mt-1.5 w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-200">
                            <datalist id="species-list">
                                <option value="Chó"></option>
                                <option value="Mèo"></option>
                                <option value="Thỏ"></option>
                                <option value="Chim cảnh"></option>
                                <option value="Hamster"></option>
                            </datalist>
                            @error('new_pet_species') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="new_pet_breed" class="block text-sm font-semibold text-slate-700">Giống <span class="font-normal text-slate-400">(không bắt buộc)</span></label>
                            <input type="text" name="new_pet_breed" id="new_pet_breed" value="{{ old('new_pet_breed') }}" placeholder="Poodle, Anh lông ngắn..."
                                   class="mt-1.5 w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-200">
                            @error('new_pet_breed') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="new_pet_age" class="block text-sm font-semibold text-slate-700">Độ tuổi <span class="font-normal text-slate-400">(không bắt buộc)</span></label>
                            <input type="text" name="new_pet_age" id="new_pet_age" value="{{ old('new_pet_age') }}" placeholder="2 tuổi"
                                   class="mt-1.5 w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-200">
                        </div>
                        <div>
                            <label for="new_pet_weight" class="block text-sm font-semibold text-slate-700">Cân nặng (kg) <span class="font-normal text-slate-400">(không bắt buộc)</span></label>
                            <input type="number" name="new_pet_weight" id="new_pet_weight" value="{{ old('new_pet_weight') }}" step="0.1" min="0" placeholder="4.5"
                                   class="mt-1.5 w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-200">
                        </div>
                        <div>
                            <label for="new_pet_gender" class="block text-sm font-semibold text-slate-700">Giới tính</label>
                            <select name="new_pet_gender" id="new_pet_gender"
                                    class="mt-1.5 w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-200">
                                <option value="male" {{ old('new_pet_gender', 'male') === 'male' ? 'selected' : '' }}>Đực</option>
                                <option value="female" {{ old('new_pet_gender') === 'female' ? 'selected' : '' }}>Cái</option>
                            </select>
                        </div>
                    </div>
                    @endif
                </div>

                @if (!$isGuest)
                <p class="mt-4 text-sm text-slate-500">
                    Chưa thấy thú cưng?
                    <a href="{{ route('customer.pets.create') }}" class="font-semibold text-brand-700 hover:text-brand-800">Thêm hồ sơ mới</a>
                </p>
                @endif
            </div>

            {{-- Step 2: Select Service & Doctor --}}
            <div id="step-2" x-show="currentStep === 2" x-cloak x-transition.opacity.duration.200ms>
                <h2 class="text-2xl font-bold text-slate-900">Chọn dịch vụ & Bác sĩ</h2>
                <p class="mt-1 text-sm text-slate-500">Chọn dịch vụ phù hợp và bác sĩ bạn muốn gặp.</p>

                <div class="mt-6 grid gap-8 lg:grid-cols-2">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Dịch vụ</h3>

                        @php
                            $categoryMeta = [
                                'exam' => ['label' => 'Khám bệnh', 'icon' => 'stethoscope'],
                                'vaccine' => ['label' => 'Tiêm phòng', 'icon' => 'syringe'],
                                'spa' => ['label' => 'Spa & Chăm sóc', 'icon' => 'sparkles'],
                                'specialist' => ['label' => 'Chuyên khoa', 'icon' => 'shield'],
                                'dental' => ['label' => 'Nha khoa', 'icon' => 'tooth'],
                            ];
                        @endphp

                        @forelse ($services as $key => $items)
                            @php $cat = $categoryMeta[$key] ?? ['label' => ucfirst($key), 'icon' => 'sparkles']; @endphp
                            <div class="mt-5">
                                <h4 class="flex items-center gap-2 text-sm font-bold uppercase tracking-wide text-slate-600">
                                    <span class="grid h-8 w-8 place-items-center rounded-lg bg-brand-100 text-brand-700">
                                        @if ($cat['icon'] === 'stethoscope')
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        @elseif ($cat['icon'] === 'syringe')
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                                        @else
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                                        @endif
                                    </span>
                                    {{ $cat['label'] }}
                                </h4>

                                <div class="mt-3 space-y-2">
                                    @foreach ($items as $service)
                                        <label class="relative block cursor-pointer">
                                            <input type="radio" name="service_id" value="{{ $service->id }}" {{ $preselected['service_id'] == $service->id ? 'checked' : '' }} required
                                                   class="peer sr-only" x-model="formData.service_id">
                                            <div class="flex items-center justify-between gap-3 rounded-xl border-2 border-slate-200 bg-white p-4 transition-all peer-checked:border-brand-500 peer-checked:bg-brand-50 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-300">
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
                        @empty
                            <div class="mt-6 rounded-2xl border border-brand-100 bg-brand-50 p-6 text-sm text-slate-600">
                                Dịch vụ đang được cập nhật. Vui lòng liên hệ hotline để được tư vấn.
                            </div>
                        @endforelse
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Bác sĩ</h3>

                        <div class="mt-5 space-y-2">
                            @forelse ($doctors as $doctor)
                                <label class="relative block cursor-pointer">
                                    <input type="radio" name="doctor_id" value="{{ $doctor->id }}" {{ $preselected['doctor_id'] == $doctor->id ? 'checked' : '' }} required
                                           class="peer sr-only" x-model="formData.doctor_id">
                                    <div class="flex items-center gap-4 rounded-xl border-2 border-slate-200 bg-white p-4 transition-all peer-checked:border-brand-500 peer-checked:bg-brand-50 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-300">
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
                                            @if ($doctor->bio)
                                                <p class="mt-0.5 line-clamp-2 text-xs text-slate-500">{{ $doctor->bio }}</p>
                                            @endif
                                        </div>
                                        <span class="check-indicator grid h-6 w-6 shrink-0 place-items-center rounded-full border-2" aria-hidden="true">
                                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                        </span>
                                    </div>
                                </label>
                            @empty
                                <div class="rounded-2xl border border-brand-100 bg-brand-50 p-6 text-sm text-slate-600">
                                    Đội ngũ bác sĩ đang được cập nhật. Vui lòng liên hệ hotline để được hỗ trợ.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            {{-- Step 3: Select Date & Time --}}
            <div id="step-3" x-show="currentStep === 3" x-cloak x-transition.opacity.duration.200ms>
                <h2 class="text-2xl font-bold text-slate-900">Chọn ngày & Khung giờ</h2>
                <p class="mt-1 text-sm text-slate-500">Chọn ngày khám và khung giờ còn trống.</p>

                <div class="mt-6 grid gap-8 lg:grid-cols-2">
                    <div>
                        <label for="appointment_date" class="block text-sm font-semibold text-slate-700">Ngày khám <span class="text-red-500">*</span></label>
                        <input type="date" name="appointment_date" id="appointment_date" required
                               :min="today"
                               class="mt-1.5 w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-200"
                               x-model="formData.appointment_date"
                               @change="loadTimeSlots()">
                        @error('appointment_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-2 text-xs text-slate-400">Giờ làm việc: Thứ 2 – Thứ 7 (08:00 – 17:00), Chủ nhật (08:00 – 12:00).</p>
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
                                    <p>Không có khung giờ trống cho ngày này.</p>
                                    <p class="mt-1 text-xs">Vui lòng chọn ngày khác.</p>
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
            </div>

            {{-- Step 4: Confirm --}}
            <div id="step-4" x-show="currentStep === 4" x-cloak x-transition.opacity.duration.200ms>
                <h2 class="text-2xl font-bold text-slate-900">Xác nhận đặt lịch</h2>
                <p class="mt-1 text-sm text-slate-500">Kiểm tra lại thông tin trước khi hoàn tất.</p>

                <div class="mt-6 space-y-4 rounded-2xl border border-brand-100 bg-brand-50/60 p-6">
                    <template x-if="formData.pet_id">
                        <div class="flex items-center gap-4">
                            <div class="grid h-16 w-16 shrink-0 place-items-center overflow-hidden rounded-xl bg-white text-brand-600 shadow-clay-sm">
                                <template x-if="getPetImage(formData.pet_id)">
                                    <img :src="getPetImage(formData.pet_id)" :alt="getPetName(formData.pet_id)" class="h-full w-full object-cover">
                                </template>
                                <template x-if="!getPetImage(formData.pet_id)">
                                    <svg class="h-8 w-8" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                </template>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900" x-text="getPetName(formData.pet_id)"></h3>
                                <p class="text-sm text-slate-500" x-text="getPetInfo(formData.pet_id)"></p>
                            </div>
                        </div>
                    </template>

                    <dl class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <dt class="text-slate-500">Dịch vụ</dt>
                            <dd class="mt-0.5 font-semibold text-slate-900" x-text="getServiceName(formData.service_id)"></dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Bác sĩ</dt>
                            <dd class="mt-0.5 font-semibold text-slate-900" x-text="getDoctorName(formData.doctor_id)"></dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Ngày khám</dt>
                            <dd class="mt-0.5 font-semibold text-slate-900" x-text="formattedDate"></dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Khung giờ</dt>
                            <dd class="mt-0.5 font-semibold text-slate-900" x-text="formData.time_slot || '—'"></dd>
                        </div>
                    </dl>

                    <div class="flex items-center justify-between border-t border-brand-200/60 pt-4">
                        <span class="text-lg font-bold text-slate-900">Tổng tiền:</span>
                        <span class="font-display text-2xl font-bold text-accent-600" x-text="formattedPrice"></span>
                    </div>
                </div>

                <div class="mt-4 flex items-start gap-3 rounded-2xl bg-white p-4 text-sm text-slate-600 shadow-clay-sm">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <p>Thông tin của bạn được bảo mật. Phòng khám sẽ liên hệ xác nhận lịch hẹn trong thời gian sớm nhất.</p>
                </div>
            </div>

            {{-- Navigation Buttons --}}
            <div class="mt-8 flex items-center justify-between border-t border-slate-100 pt-6">
                <button type="button" @click="prevStep()" x-show="currentStep > 1" x-cloak class="btn-outline px-6 py-2.5">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    Quay lại
                </button>
                <span x-show="currentStep === 1" class="text-sm text-slate-400">Bước 1 / 4</span>

                <div class="ml-auto flex gap-3">
                    <button type="button" @click="nextStep()" x-show="currentStep < 4" class="btn-primary px-6 py-2.5">
                        Tiếp theo
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                    <button type="submit" x-show="currentStep === 4" x-cloak class="btn-accent px-6 py-2.5">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Xác nhận đặt lịch
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection

@php
    $petsJson = $pets->keyBy('id')->map(fn ($p) => [
        'name' => $p->name,
        'species' => $p->species,
        'breed' => $p->breed,
        'age' => $p->age,
        'weight' => $p->weight,
        'gender' => $p->gender,
        'image' => $p->image,
    ])->all();

    $servicesJson = $services->flatten()->keyBy('id')->map(fn ($s) => [
        'name' => $s->name,
        'price' => $s->price,
        'duration_minutes' => $s->duration_minutes,
    ])->all();

    $doctorsJson = $doctors->keyBy('id')->map(fn ($d) => [
        'name' => $d->name,
        'specialty' => $d->specialty,
        'bio' => $d->bio,
        'avatar' => $d->avatar,
    ])->all();
@endphp

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('bookingForm', () => ({
                currentStep: 1,
                formData: {
                    pet_id: {{ $preselected['pet_id'] ? $preselected['pet_id'] : 'null' }},
                    service_id: {{ $preselected['service_id'] ? $preselected['service_id'] : 'null' }},
                    doctor_id: {{ $preselected['doctor_id'] ? $preselected['doctor_id'] : 'null' }},
                    appointment_date: '',
                    time_slot: '',
                    customer_name: '',
                    customer_phone: '',
                    customer_email: '',
                    new_pet_name: '',
                    new_pet_species: '',
                    new_pet_breed: '',
                    new_pet_age: '',
                    new_pet_weight: '',
                    new_pet_gender: 'male',
                },
                isGuest: {{ $isGuest ? 'true' : 'false' }},
                slots: [],
                loading: false,
                today: '',
                pets: {{ Illuminate\Support\Js::from($petsJson) }},
                services: {{ Illuminate\Support\Js::from($servicesJson) }},
                doctors: {{ Illuminate\Support\Js::from($doctorsJson) }},

                init() {
                    this.today = new Date().toISOString().split('T')[0];
                    const dateInput = document.getElementById('appointment_date');
                    if (dateInput) {
                        dateInput.min = this.today;
                    }

                    this.$watch('currentStep', (step) => {
                        if (step === 3) {
                            this.loadTimeSlots();
                        }
                    });
                },

                nextStep() {
                    if (this.validateStep(this.currentStep)) {
                        this.currentStep++;
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                },

                prevStep() {
                    this.currentStep = Math.max(1, this.currentStep - 1);
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                },

                validateStep(step) {
                    switch (step) {
                        case 1:
                            if (this.isGuest) {
                                const name = document.getElementById('customer_name')?.value?.trim();
                                const phone = document.getElementById('customer_phone')?.value?.trim();
                                if (!name) {
                                    alert('Vui lòng nhập họ tên của bạn');
                                    return false;
                                }
                                if (!phone || !/^0[3-9]\d{8}$/.test(phone.replace(/\s/g, ''))) {
                                    alert('Số điện thoại chưa đúng (10 số, bắt đầu bằng 03,05,07,08 hoặc 09)');
                                    return false;
                                }
                            }
                            // If no existing pet selected, require new pet info
                            if (!this.formData.pet_id) {
                                const newName = document.getElementById('new_pet_name')?.value?.trim();
                                const newSpecies = document.getElementById('new_pet_species')?.value?.trim();
                                if (!newName) {
                                    alert('Vui lòng nhập tên thú cưng');
                                    return false;
                                }
                                if (!newSpecies) {
                                    alert('Vui lòng nhập loài thú cưng');
                                    return false;
                                }
                            }
                            break;
                        case 2:
                            if (!this.formData.service_id) {
                                alert('Vui lòng chọn dịch vụ');
                                return false;
                            }
                            if (!this.formData.doctor_id) {
                                alert('Vui lòng chọn bác sĩ');
                                return false;
                            }
                            break;
                        case 3:
                            if (!this.formData.appointment_date) {
                                alert('Vui lòng chọn ngày khám');
                                return false;
                            }
                            if (!this.formData.time_slot) {
                                alert('Vui lòng chọn khung giờ');
                                return false;
                            }
                            break;
                    }
                    return true;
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

                getPetName(id) {
                    return this.pets[id]?.name || '';
                },

                getPetInfo(id) {
                    const pet = this.pets[id];
                    if (!pet) return '';
                    return `${pet.species} - ${pet.breed} - ${pet.age} - ${pet.weight}kg - ${pet.gender === 'male' ? 'Đực' : 'Cái'}`;
                },

                getPetImage(id) {
                    const pet = this.pets[id];
                    return pet?.image ? `/storage/${pet.image}` : '';
                },

                getServiceName(id) {
                    return this.services[id]?.name || '';
                },

                getDoctorName(id) {
                    return this.doctors[id]?.name || '';
                },

                get formattedDate() {
                    if (!this.formData.appointment_date) return '';
                    const date = new Date(this.formData.appointment_date);
                    return date.toLocaleDateString('vi-VN', { weekday: 'long', day: '2-digit', month: '2-digit', year: 'numeric' });
                },

                get formattedPrice() {
                    const service = this.services[this.formData.service_id];
                    return service ? service.price.toLocaleString('vi-VN') + 'đ' : '0đ';
                },
            }));
        });
    </script>
@endpush
