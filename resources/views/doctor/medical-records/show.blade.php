@extends('layouts.master')

@section('title', 'Chi tiết bệnh án - ' . config('app.name'))

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Chi tiết bệnh án</h1>
                <p class="text-gray-600 mt-1">{{ $medicalRecord->appointment->pet->name }} - {{ $medicalRecord->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('doctor.medical-records.edit', $medicalRecord) }}" class="px-4 py-2 bg-brand-600 text-white rounded-lg hover:bg-brand-700 text-sm font-medium transition-colors">
                    Chỉnh sửa
                </a>
                <a href="{{ route('doctor.medical-records.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
                    Quay lại
                </a>
            </div>
        </div>

        {{-- Main Info --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-brand-100 rounded-lg flex items-center justify-center">
                            <svg class="h-6 w-6 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">Bệnh án #{{ $medicalRecord->id }}</h2>
                            <p class="text-gray-500">{{ $medicalRecord->created_at->format('d/m/Y H:i') }} - BS. {{ $medicalRecord->doctor->name }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <a href="{{ route('doctor.appointments.show', $medicalRecord->appointment) }}" class="text-sm text-brand-600 hover:text-brand-700">Xem lịch hẹn</a>
                    </div>
                </div>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">Thú cưng</h3>
                    <div class="flex items-center space-x-4">
                        @if($medicalRecord->appointment->pet->image)
                            <img src="{{ asset('storage/' . $medicalRecord->appointment->pet->image) }}" alt="" class="w-16 h-16 rounded-full object-cover">
                        @else
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center">
                                <svg class="h-8 w-8 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                            </div>
                        @endif
                        <div>
                            <p class="font-semibold text-gray-900">{{ $medicalRecord->appointment->pet->name }}</p>
                            <p class="text-sm text-gray-500">{{ $medicalRecord->appointment->pet->species }} - {{ $medicalRecord->appointment->pet->breed }}</p>
                            <p class="text-sm text-gray-500">{{ $medicalRecord->appointment->pet->age }} - {{ $medicalRecord->appointment->pet->weight }} kg - {{ $medicalRecord->appointment->pet->gender === 'male' ? 'Đực' : 'Cái' }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">Chủ nuôi</h3>
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center">
                            <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">{{ $medicalRecord->appointment->customer->name }}</p>
                            <p class="text-sm text-gray-500">{{ $medicalRecord->appointment->customer->phone }}</p>
                            <p class="text-sm text-gray-500">{{ $medicalRecord->appointment->customer->address }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">Dịch vụ</h3>
                    <p class="text-gray-900">{{ $medicalRecord->appointment->service->name }}</p>
                    <p class="text-sm text-gray-500">{{ $medicalRecord->appointment->appointment_date->format('d/m/Y') }} - {{ $medicalRecord->appointment->time_slot }}</p>
                </div>

                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">Bác sĩ phụ trách</h3>
                    <div class="flex items-center space-x-3">
                        @if($medicalRecord->doctor->avatar)
                            <img src="{{ asset('storage/' . $medicalRecord->doctor->avatar) }}" alt="" class="w-10 h-10 rounded-full object-cover">
                        @else
                            <div class="w-10 h-10 bg-brand-100 rounded-full flex items-center justify-center">
                                <svg class="h-5 w-5 text-brand-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                            </div>
                        @endif
                        <div>
                            <p class="font-semibold text-gray-900">BS. {{ $medicalRecord->doctor->name }}</p>
                            <p class="text-sm text-brand-600">{{ $medicalRecord->doctor->specialty }}</p>
                        </div>
                    </div>
                </div>

                @if($medicalRecord->next_vaccine_date)
                <div class="md:col-span-2 bg-orange-50 border border-orange-200 rounded-lg p-4">
                    <h4 class="font-semibold text-orange-800 mb-2 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Lịch tiêm nhắc
                    </h4>
                    <div class="flex items-center justify-between">
                        <p class="text-orange-700">Mũi tiêm tiếp theo: <span class="font-medium">{{ $medicalRecord->next_vaccine_date->format('d/m/Y') }}</span></p>
                        <span class="px-2 py-1 text-xs rounded-full {{ $medicalRecord->is_reminded ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ $medicalRecord->is_reminded ? 'Đã gửi nhắc' : 'Chưa gửi nhắc' }}
                        </span>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Medical Details --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6">
            <div class="p-6 border-b border-gray-100 bg-gray-50">
                <h2 class="text-lg font-semibold text-gray-900">Thông tin bệnh án</h2>
            </div>
            <div class="p-6 space-y-6">
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">Triệu chứng</h4>
                    <div class="prose prose-purple max-w-none text-gray-600">{{ $medicalRecord->symptoms }}</div>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">Chẩn đoán</h4>
                    <div class="prose prose-purple max-w-none text-gray-600">{{ $medicalRecord->diagnosis }}</div>
                </div>
                @if($medicalRecord->notes)
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">Lời dặn của bác sĩ</h4>
                    <div class="prose prose-purple max-w-none text-gray-600">{{ $medicalRecord->notes }}</div>
                </div>
                @endif
            </div>
        </div>

        {{-- Prescriptions --}}
        @if($medicalRecord->prescriptions->isNotEmpty())
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6">
            <div class="p-6 border-b border-gray-100 bg-gray-50">
                <h2 class="text-lg font-semibold text-gray-900">Đơn thuốc ({{ $medicalRecord->prescriptions->count() }} thuốc)</h2>
            </div>
            <div class="p-6">
                <div class="space-y-3">
                    @foreach($medicalRecord->prescriptions as $pres)
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3 text-sm">
                            <div><span class="text-gray-500">Thuốc:</span> <span class="font-medium">{{ $pres->medicine_name }}</span></div>
                            <div><span class="text-gray-500">Số lượng:</span> <span>{{ $pres->quantity }} {{ $pres->unit }}</span></div>
                            <div><span class="text-gray-500">Liều:</span> <span>{{ $pres->dosage }}</span></div>
                            <div><span class="text-gray-500">Cách dùng:</span> <span>{{ $pres->instructions }}</span></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        {{-- Timeline --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100 bg-gray-50">
                <h2 class="text-lg font-semibold text-gray-900">Lịch sử</h2>
            </div>
            <div class="divide-y divide-gray-100">
                <div class="p-6 flex items-start space-x-4">
                    <div class="w-8 h-8 bg-brand-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Bệnh án được tạo</p>
                        <p class="text-sm text-gray-500">Bởi BS. {{ $medicalRecord->doctor->name }} - {{ $medicalRecord->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                @if($medicalRecord->updated_at->diffInMinutes($medicalRecord->created_at) > 5)
                <div class="p-6 flex items-start space-x-4">
                    <div class="w-8 h-8 bg-brand-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M11.5 4.5a1.5 1.5 0 012.121 0l4.364 4.364a1.5 1.5 0 010 2.121l-2.083 2.083a12.061 12.061 0 01-1.242 3.062 12.061 12.061 0 01-3.062 1.242L11.5 4.5z"/></svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Bệnh án được cập nhật</p>
                        <p class="text-sm text-gray-500">{{ $medicalRecord->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection