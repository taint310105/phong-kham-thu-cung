@extends('layouts.master')

@section('title', $pet->name . ' - ' . config('app.name'))

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $pet->name }}</h1>
                <p class="text-gray-600 mt-1">{{ $pet->species }} - {{ $pet->breed }}</p>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('customer.pets.edit', $pet) }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
                    Chỉnh sửa
                </a>
                <form method="POST" action="{{ route('customer.pets.destroy', $pet) }}" class="inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa hồ sơ này?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 border border-red-300 text-red-600 rounded-lg hover:bg-red-50 text-sm font-medium transition-colors">
                        Xóa
                    </button>
                </form>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            {{-- Pet Info Card --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden sticky top-24">
                    @if($pet->image)
                        <img src="{{ asset('storage/' . $pet->image) }}" alt="{{ $pet->name }}" class="w-full h-64 object-cover">
                    @else
                        <div class="w-full h-64 bg-gray-100 flex items-center justify-center">
                            <svg class="h-24 w-24 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        </div>
                    @endif
                    <div class="p-6 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500">Giới tính</span>
                            <span class="font-medium px-2 py-1 rounded-full {{ $pet->gender === 'male' ? 'bg-brand-100 text-brand-700' : 'bg-pink-100 text-pink-700' }}">
                                {{ $pet->gender === 'male' ? 'Đực' : 'Cái' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500">Tuổi</span>
                            <span class="font-medium">{{ $pet->age }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500">Cân nặng</span>
                            <span class="font-medium">{{ $pet->weight }} kg</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500">Loài</span>
                            <span class="font-medium">{{ $pet->species }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500">Giống</span>
                            <span class="font-medium">{{ $pet->breed }}</span>
                        </div>
                        @if($pet->notes)
                            <div class="pt-4 border-t border-gray-100">
                                <h4 class="text-sm font-semibold text-gray-900 mb-2">Ghi chú</h4>
                                <p class="text-sm text-gray-600">{{ $pet->notes }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Appointments & Medical Records --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Upcoming Appointments --}}
                @if($pet->appointments->whereIn('status', ['pending', 'confirmed'])->isNotEmpty())
                <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900">Lịch hẹn sắp tới</h2>
                        <a href="{{ route('customer.appointments.index') }}" class="text-sm text-emerald-600 hover:text-emerald-700">Xem tất cả</a>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach($pet->appointments->whereIn('status', ['pending', 'confirmed'])->sortBy('appointment_date')->sortBy('time_slot') as $appt)
                        <div class="px-6 py-4 hover:bg-gray-50 flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center">
                                    <span class="text-emerald-600 font-bold">{{ $appt->appointment_date->format('d') }}</span>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ $appt->service->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $appt->appointment_date->format('l, d/m/Y') }} - {{ $appt->time_slot }} - BS. {{ $appt->doctor->name }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="px-3 py-1 text-xs rounded-full {{ $appt->status === 'confirmed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ $appt->status === 'confirmed' ? 'Đã xác nhận' : 'Chờ xác nhận' }}
                                </span>
                                <div class="mt-1 flex space-x-2 justify-end">
                                    <a href="{{ route('customer.appointments.show', $appt) }}" class="text-sm text-emerald-600 hover:text-emerald-700">Chi tiết</a>
                                    @if($appt->status === 'pending' || $appt->status === 'confirmed')
                                        <a href="{{ route('customer.appointments.edit', $appt) }}" class="text-sm text-brand-600 hover:text-brand-700">Sửa</a>
                                        <form method="POST" action="{{ route('customer.appointments.destroy', $appt) }}" class="inline" onsubmit="return confirm('Bạn có chắc chắn muốn hủy lịch này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm text-red-600 hover:text-red-700">Hủy</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Medical Records --}}
                @if($pet->medicalRecords->isNotEmpty())
                <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900">Bệnh án & Đơn thuốc</h2>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach($pet->medicalRecords->sortByDesc('created_at') as $record)
                        <div class="px-6 py-4">
                            <div class="flex items-start justify-between mb-3">
                                <div>
                                    <p class="font-medium text-gray-900">Khám ngày {{ $record->created_at->format('d/m/Y') }}</p>
                                    <p class="text-sm text-gray-500">BS. {{ $record->doctor->name }} - {{ $record->appointment->service->name }}</p>
                                </div>
                                @if($record->next_vaccine_date)
                                    <span class="px-3 py-1 text-xs rounded-full bg-orange-100 text-orange-700">
                                        Tiêm nhắc: {{ $record->next_vaccine_date->format('d/m/Y') }}
                                    </span>
                                @endif
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-3">
                                <div>
                                    <h5 class="text-sm font-semibold text-gray-900 mb-1">Triệu chứng</h5>
                                    <p class="text-sm text-gray-600">{{ $record->symptoms }}</p>
                                </div>
                                <div>
                                    <h5 class="text-sm font-semibold text-gray-900 mb-1">Chẩn đoán</h5>
                                    <p class="text-sm text-gray-600">{{ $record->diagnosis }}</p>
                                </div>
                            </div>
                            @if($record->notes)
                                <div class="mb-3">
                                    <h5 class="text-sm font-semibold text-gray-900 mb-1">Lời dặn</h5>
                                    <p class="text-sm text-gray-600">{{ $record->notes }}</p>
                                </div>
                            @endif
                            @if($record->prescriptions->isNotEmpty())
                                <div class="bg-gray-50 rounded-lg p-3">
                                    <h5 class="text-sm font-semibold text-gray-900 mb-2">Đơn thuốc</h5>
                                    <div class="space-y-2">
                                        @foreach($record->prescriptions as $pres)
                                        <div class="text-sm text-gray-600">
                                            <span class="font-medium">{{ $pres->medicine_name }}</span> - 
                                            {{ $pres->quantity }} {{ $pres->unit }} - 
                                            Liều: {{ $pres->dosage }} - 
                                            {{ $pres->instructions }}
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Past Appointments --}}
                @if($pet->appointments->whereIn('status', ['completed', 'cancelled'])->isNotEmpty())
                <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900">Lịch sử khám</h2>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach($pet->appointments->whereIn('status', ['completed', 'cancelled'])->sortByDesc('appointment_date')->take(10) as $appt)
                        <div class="px-6 py-4 hover:bg-gray-50 flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                                    <span class="text-gray-600 font-bold">{{ $appt->appointment_date->format('d') }}</span>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ $appt->service->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $appt->appointment_date->format('l, d/m/Y') }} - {{ $appt->time_slot }} - BS. {{ $appt->doctor->name }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="px-3 py-1 text-xs rounded-full {{ $appt->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $appt->status === 'completed' ? 'Hoàn thành' : 'Đã hủy' }}
                                </span>
                                @if($appt->payment)
                                    <span class="ml-2 px-3 py-1 text-xs rounded-full bg-brand-100 text-brand-700">
                                        Đã thanh toán
                                    </span>
                                @endif
                                <a href="{{ route('customer.appointments.show', $appt) }}" class="ml-2 text-sm text-emerald-600 hover:text-emerald-700">Chi tiết</a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="mt-8 flex space-x-4">
            <a href="{{ route('booking.create', ['pet' => $pet->id]) }}" class="px-6 py-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 font-medium transition-colors">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Đặt lịch khám cho {{ $pet->name }}
            </a>
            <a href="{{ route('customer.pets.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium transition-colors">
                Quay lại danh sách
            </a>
        </div>
    </div>
</div>
@endsection