@extends('layouts.master')

@section('title', 'Đặt lịch khám - ' . config('app.name'))

@push('head')
    <style>
        .step-indicator { transition: all 0.3s ease; }
        .step-indicator.active { background-color: #059669; color: white; }
        .step-indicator.completed { background-color: #059669; color: white; }
        .time-slot-btn { transition: all 0.2s ease; }
        .time-slot-btn:not(.booked):hover { background-color: #d1fae5; border-color: #059669; color: #065f46; }
        .time-slot-btn.selected { background-color: #059669; border-color: #059669; color: white; }
        .time-slot-btn.booked { background-color: #f3f4f6; border-color: #d1d5db; color: #9ca3af; cursor: not-allowed; }
        .step-content { display: none; }
        .step-content.active { display: block; animation: fadeIn 0.3s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
@endpush

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Progress Steps --}}
        <div class="mb-8">
            <div class="flex items-center justify-between relative">
                <div class="absolute top-1/2 left-0 right-0 h-1 bg-gray-200 -translate-y-1/2 z-0"></div>
                <div x-data="{ currentStep: 1 }" class="flex items-center justify-between relative z-10">
                    <div class="flex items-center">
                        <div :class="['step-indicator w-10 h-10 rounded-full flex items-center justify-center text-sm font-medium', currentStep >= 1 ? 'active' : '', currentStep > 1 ? 'completed' : '']" 
                             @click="currentStep = 1"
                             :class="{ 'cursor-pointer': currentStep > 1 }">
                            <span x-show="currentStep < 2 || currentStep === 1">1</span>
                            <svg x-show="currentStep > 1" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        </div>
                        <span class="ml-2 hidden sm:block text-sm font-medium text-gray-900">Chọn thú cưng</span>
                    </div>
                    <div class="flex items-center">
                        <div :class="['step-indicator w-10 h-10 rounded-full flex items-center justify-center text-sm font-medium', currentStep >= 2 ? 'active' : '', currentStep > 2 ? 'completed' : '']" 
                             @click="currentStep = 2"
                             :class="{ 'cursor-pointer': currentStep > 2 }">
                            <span x-show="currentStep < 3 || currentStep === 2">2</span>
                            <svg x-show="currentStep > 2" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        </div>
                        <span class="ml-2 hidden sm:block text-sm font-medium text-gray-900">Dịch vụ & Bác sĩ</span>
                    </div>
                    <div class="flex items-center">
                        <div :class="['step-indicator w-10 h-10 rounded-full flex items-center justify-center text-sm font-medium', currentStep >= 3 ? 'active' : '', currentStep > 3 ? 'completed' : '']" 
                             @click="currentStep = 3"
                             :class="{ 'cursor-pointer': currentStep > 3 }">
                            <span x-show="currentStep < 4 || currentStep === 3">3</span>
                            <svg x-show="currentStep > 3" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        </div>
                        <span class="ml-2 hidden sm:block text-sm font-medium text-gray-900">Ngày & Giờ</span>
                    </div>
                    <div class="flex items-center">
                        <div :class="['step-indicator w-10 h-10 rounded-full flex items-center justify-center text-sm font-medium', currentStep >= 4 ? 'active' : '']">
                            <span>4</span>
                        </div>
                        <span class="ml-2 hidden sm:block text-sm font-medium text-gray-900">Xác nhận</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Booking Form --}}
        <form method="POST" action="{{ route('booking.store') }}" id="booking-form" class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
            @csrf

            {{-- Step 1: Select Pet --}}
            <div class="step-content active" id="step-1" x-show="currentStep === 1" x-transition>
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Chọn thú cưng</h2>
                @if($pets->isEmpty())
                    <div class="text-center py-12">
                        <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                        <p class="text-gray-500 mb-4">Bạn chưa có thú cưng nào</p>
                        <a href="{{ route('customer.pets.create') }}" class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
                            Thêm thú cưng ngay
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($pets as $pet)
                        <label class="relative cursor-pointer">
                            <input type="radio" name="pet_id" value="{{ $pet->id }}" {{ $preselected['pet_id'] == $pet->id ? 'checked' : '' }} required
                                   class="sr-only peer" x-model="formData.pet_id">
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
                                        <p class="text-xs text-gray-400">{{ $pet->age }} - {{ $pet->weight }} kg - {{ $pet->gender === 'male' ? 'Đực' : 'Cái' }}</p>
                                    </div>
                                </div>
                                <div class="absolute inset-0 bg-emerald-600/10 peer-checked:bg-emerald-600/20 hidden peer-checked:block"></div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Step 2: Select Service & Doctor --}}
            <div class="step-content" id="step-2" x-show="currentStep === 2" x-transition>
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Chọn dịch vụ & Bác sĩ</h2>
                
                <div class="grid lg:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Dịch vụ</h3>
                        @foreach(['exam' => ['label' => 'Khám bệnh', 'icon' => 'stethoscope'], 'vaccine' => ['label' => 'Tiêm phòng', 'icon' => 'syringe'], 'spa' => ['label' => 'Spa & Chăm sóc', 'icon' => 'sparkles']] as $key => $cat)
                            @if(isset($services[$key]))
                            <div class="mb-6">
                                <h4 class="font-medium text-gray-900 mb-3 flex items-center">
                                    <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center mr-2">
                                        @if($cat['icon'] === 'stethoscope')
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        @elseif($cat['icon'] === 'syringe')
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010.986 9H7a2 2 0 00-2 2v4a2 2 0 002 2h4a2 2 0 002-2v-.5a1 1 0 011-1h.5a1 1 0 011 1v.5a2 2 0 002 2h4a2 2 0 002-2v-4a2 2 0 00-2-2h-3.5a1 1 0 01-.862-1.5l3.197-2.132a1 1 0 00-.338-1.342 1 1 0 00-1.342.338z"/></svg>
                                        @else
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.52 0-1.029.212-1.39.563a6.195 6.195 0 00-.29 2.866L5 14.5M9.75 3.104c.52 0 1.029.212 1.39.563a6.195 6.195 0 01.29 2.866l-2.81 8.436M15 15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12.75V6.563c0-1.027.54-1.955 1.357-2.431a25.054 25.054 0 014.478 0A2.237 2.237 0 0110.5 4.5h.113M15 15l3-3m0 0l-3-3m3 3H9"/></svg>
                                        @endif
                                    </span>
                                    {{ $cat['label'] }}
                                </h4>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @foreach($services[$key] as $service)
                                    <label class="relative cursor-pointer">
                                        <input type="radio" name="service_id" value="{{ $service->id }}" {{ $preselected['service_id'] == $service->id ? 'checked' : '' }} required
                                               class="sr-only peer" x-model="formData.service_id" @change="loadDoctors()">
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
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Bác sĩ</h3>
                        <div x-data="{ doctors: @json($doctors), filteredDoctors: [], selectedServiceCategory: '' }" x-init="filteredDoctors = doctors">
                            <div id="doctors-list" class="grid grid-cols-1 gap-3">
                                <template x-for="doctor in filteredDoctors" :key="doctor.id">
                                    <label class="relative cursor-pointer">
                                        <input type="radio" name="doctor_id" :value="doctor.id" {{ $preselected['doctor_id'] ? 'checked' : '' }} required
                                               class="sr-only peer" x-model="formData.doctor_id">
                                        <div class="border-2 border-gray-200 rounded-lg p-4 hover:border-blue-300 peer-checked:border-blue-600 peer-checked:bg-blue-50 transition-all flex items-center space-x-4">
                                            @if($doctor->avatar)
                                                <img :src="'/storage/' + doctor.avatar" :alt="doctor.name" class="w-14 h-14 rounded-full object-cover">
                                            @else
                                                <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center">
                                                    <svg class="h-7 w-7 text-blue-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                                </div>
                                            @endif
                                            <div class="flex-1">
                                                <h5 class="font-semibold text-gray-900" x-text="doctor.name"></h5>
                                                <p class="text-sm text-blue-600" x-text="doctor.specialty"></p>
                                                <p class="text-xs text-gray-500" x-text="doctor.bio"></p>
                                            </div>
                                        </div>
                                    </label>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Step 3: Select Date & Time --}}
            <div class="step-content" id="step-3" x-show="currentStep === 3" x-transition>
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Chọn ngày & Khung giờ</h2>
                
                <div class="grid lg:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ngày khám <span class="text-red-500">*</span></label>
                        <input type="date" name="appointment_date" id="appointment_date" required
                               :min="today"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                               x-model="formData.appointment_date"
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
                                    <p class="text-sm">Vui lòng chọn ngày khác</p>
                                </div>
                            </template>
                            <template x-for="slot in slots" :key="slot.time">
                                <button type="button" 
                                        :class="['time-slot-btn px-4 py-3 rounded-lg border-2 text-center text-sm font-medium transition-all', 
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
            <div class="step-content" id="step-4" x-show="currentStep === 4" x-transition>
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Xác nhận đặt lịch</h2>
                
                <div class="bg-gray-50 rounded-xl p-6 space-y-4">
                    <div class="flex items-center space-x-4">
                        @if(formData.pet_id)
                            <div class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                                <img :src="getPetImage(formData.pet_id)" :alt="getPetName(formData.pet_id)" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900" x-text="getPetName(formData.pet_id)"></h4>
                                <p class="text-sm text-gray-500" x-text="getPetInfo(formData.pet_id)"></p>
                            </div>
                        @endif
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-500">Dịch vụ</p>
                            <p class="font-medium" x-text="getServiceName(formData.service_id)"></p>
                        </div>
                        <div>
                            <p class="text-gray-500">Bác sĩ</p>
                            <p class="font-medium" x-text="getDoctorName(formData.doctor_id)"></p>
                        </div>
                        <div>
                            <p class="text-gray-500">Ngày khám</p>
                            <p class="font-medium" x-text="formattedDate"></p>
                        </div>
                        <div>
                            <p class="text-gray-500">Khung giờ</p>
                            <p class="font-medium" x-text="formData.time_slot"></p>
                        </div>
                    </div>
                    
                    <div class="pt-4 border-t border-gray-200 flex justify-between">
                        <span class="text-lg font-semibold">Tổng tiền:</span>
                        <span class="text-2xl font-bold text-emerald-600" x-text="formattedPrice"></span>
                    </div>
                </div>
            </div>

            {{-- Navigation Buttons --}}
            <div class="mt-8 flex items-center justify-between pt-6 border-t border-gray-100">
                <button type="button" @click="prevStep()" x-show="currentStep > 1" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium transition-colors">
                    Quay lại
                </button>
                <div class="flex space-x-4">
                    <button type="button" @click="nextStep()" x-show="currentStep < 4" class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 font-medium transition-colors">
                        Tiếp theo
                        <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                    <button type="submit" x-show="currentStep === 4" class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 font-medium transition-colors">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Xác nhận đặt lịch
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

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
                },
                slots: [],
                loading: false,
                pets: @json($pets->keyBy('id')->map(fn($p) => ['name' => $p->name, 'species' => $p->species, 'breed' => $p->breed, 'age' => $p->age, 'weight' => $p->weight, 'gender' => $p->gender, 'image' => $p->image])),
                services: @json($services->flatten()->keyBy('id')->map(fn($s) => ['name' => $s->name, 'price' => $s->price, 'duration_minutes' => $s->duration_minutes])),
                doctors: @json($doctors->keyBy('id')->map(fn($d) => ['name' => $d->name, 'specialty' => $d->specialty, 'bio' => $d->bio, 'avatar' => $d->avatar])),

                init() {
                    this.today = new Date().toISOString().split('T')[0];
                    document.getElementById('appointment_date').min = this.today;
                    
                    // Watch for step changes to load data
                    this.$watch('currentStep', (step) => {
                        if (step === 2 && this.formData.service_id) {
                            this.loadDoctors();
                        }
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
                    this.currentStep--;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                },

                validateStep(step) {
                    switch(step) {
                        case 1:
                            if (!this.formData.pet_id) {
                                alert('Vui lòng chọn thú cưng');
                                return false;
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

                loadDoctors() {
                    // Doctors are already loaded, just need to ensure they're available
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