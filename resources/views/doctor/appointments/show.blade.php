@extends('layouts.master')

@php use Illuminate\Support\Str; @endphp

@section('title', 'Chi tiết lịch hẹn - ' . config('app.name'))

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Chi tiết lịch hẹn</h1>
                <p class="text-gray-600 mt-1">{{ $appointment->pet->name }} - {{ $appointment->service->name }}</p>
            </div>
            <div class="flex space-x-2">
                @if($appointment->status === 'in_progress' && !$appointment->medicalRecord)
                    <a href="{{ route('doctor.appointments.createMedicalRecord', $appointment) }}" class="px-4 py-2 bg-brand-600 text-white rounded-lg hover:bg-brand-700 text-sm font-medium transition-colors">
                        Viết bệnh án
                    </a>
                @endif
                @if($appointment->medicalRecord)
                    <a href="{{ route('doctor.medical-records.show', $appointment->medicalRecord) }}" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm font-medium transition-colors">
                        Xem bệnh án
                    </a>
                @endif
                <a href="{{ route('doctor.appointments.list') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
                    Quay lại
                </a>
            </div>
        </div>

        {{-- Main Info --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-12 bg-brand-100 rounded-lg flex items-center justify-center">
                            <span class="text-brand-600 font-bold text-2xl">{{ $appointment->appointment_date->format('d') }}</span>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">{{ $appointment->service->name }}</h2>
                            <p class="text-gray-500">{{ $appointment->appointment_date->format('l, d/m/Y') }} - {{ $appointment->time_slot }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'confirmed' => 'bg-brand-100 text-brand-800',
                                'in_progress' => 'bg-brand-100 text-brand-800',
                                'completed' => 'bg-green-100 text-green-800',
                                'cancelled' => 'bg-red-100 text-red-800',
                            ];
                            $statusLabels = [
                                'pending' => 'Chờ xác nhận',
                                'confirmed' => 'Đã xác nhận',
                                'in_progress' => 'Đang khám',
                                'completed' => 'Hoàn thành',
                                'cancelled' => 'Đã hủy',
                            ];
                        @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $statusColors[$appointment->status] }}">
                            {{ $statusLabels[$appointment->status] }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">Thú cưng</h3>
                    <div class="flex items-center space-x-4">
                        @if($appointment->pet->image)
                            <img src="{{ asset('storage/' . $appointment->pet->image) }}" alt="" class="w-16 h-16 rounded-full object-cover">
                        @else
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center">
                                <svg class="h-8 w-8 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                            </div>
                        @endif
                        <div>
                            <p class="font-semibold text-gray-900">{{ $appointment->pet->name }}</p>
                            <p class="text-sm text-gray-500">{{ $appointment->pet->species }} - {{ $appointment->pet->breed }}</p>
                            <p class="text-sm text-gray-500">{{ $appointment->pet->age }} - {{ $appointment->pet->weight }} kg - {{ $appointment->pet->gender === 'male' ? 'Đực' : 'Cái' }}</p>
                        </div>
                    </div>
                    @if($appointment->pet->notes)
                        <div class="mt-3 p-3 bg-gray-50 rounded-lg">
                            <p class="text-sm text-gray-600">{{ $appointment->pet->notes }}</p>
                        </div>
                    @endif
                </div>

                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">Chủ nuôi</h3>
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center">
                            <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">{{ $appointment->customer->name }}</p>
                            <p class="text-sm text-gray-500">{{ $appointment->customer->phone }}</p>
                            <p class="text-sm text-gray-500">{{ $appointment->customer->address }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">Dịch vụ</h3>
                    <p class="text-gray-900">{{ $appointment->service->name }}</p>
                    <p class="text-sm text-gray-500">{{ $appointment->service->duration_minutes }} phút - {{ number_format($appointment->total_amount) }}đ</p>
                    @if($appointment->service->description)
                        <p class="text-sm text-gray-500 mt-2">{{ Str::limit($appointment->service->description, 100) }}</p>
                    @endif
                </div>

                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">Trạng thái & Thanh toán</h3>
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500">Trạng thái</span>
                            @php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'confirmed' => 'bg-brand-100 text-brand-800',
                                    'in_progress' => 'bg-brand-100 text-brand-800',
                                    'completed' => 'bg-green-100 text-green-800',
                                    'cancelled' => 'bg-red-100 text-red-800',
                                ];
                                $statusLabels = [
                                    'pending' => 'Chờ xác nhận',
                                    'confirmed' => 'Đã xác nhận',
                                    'in_progress' => 'Đang khám',
                                    'completed' => 'Hoàn thành',
                                    'cancelled' => 'Đã hủy',
                                ];
                            @endphp
                            <span class="px-2 py-1 rounded-full text-sm font-medium {{ $statusColors[$appointment->status] }}">
                                {{ $statusLabels[$appointment->status] }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500">Thanh toán</span>
                            <span class="px-2 py-1 rounded-full text-sm font-medium {{ $appointment->payment_status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $appointment->payment_status === 'paid' ? 'Đã thanh toán' : 'Chưa thanh toán' }}
                            </span>
                        </div>
                        @if($appointment->payment)
                            <div class="pt-2 border-t border-gray-100">
                                <p class="text-sm text-gray-500">Phương thức: {{ $appointment->payment->payment_method === 'cash' ? 'Tiền mặt' : 'Chuyển khoản' }}</p>
                                <p class="text-sm text-gray-500">Mã: {{ $appointment->payment->transaction_code }}</p>
                                <p class="text-sm text-gray-500">Thời gian: {{ $appointment->payment->paid_at->format('d/m/Y H:i') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Medical Record --}}
        @if($appointment->medicalRecord)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6">
            <div class="p-6 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">Bệnh án điện tử</h2>
                <a href="{{ route('doctor.medical-records.edit', $appointment->medicalRecord) }}" class="px-4 py-2 bg-brand-600 text-white rounded-lg hover:bg-brand-700 text-sm font-medium transition-colors">
                    Chỉnh sửa
                </a>
            </div>
            <div class="p-6 space-y-6">
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">Triệu chứng</h4>
                    <p class="text-gray-600">{{ $appointment->medicalRecord->symptoms }}</p>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">Chẩn đoán</h4>
                    <p class="text-gray-600">{{ $appointment->medicalRecord->diagnosis }}</p>
                </div>
                @if($appointment->medicalRecord->notes)
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">Lời dặn</h4>
                    <p class="text-gray-600">{{ $appointment->medicalRecord->notes }}</p>
                </div>
                @endif
                @if($appointment->medicalRecord->next_vaccine_date)
                <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                    <h4 class="font-semibold text-orange-800 mb-2 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Lịch tiêm nhắc
                    </h4>
                    <p class="text-orange-700">Mũi tiêm tiếp theo: {{ $appointment->medicalRecord->next_vaccine_date->format('d/m/Y') }}</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Prescriptions --}}
        @if($appointment->medicalRecord->prescriptions->isNotEmpty())
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6">
            <div class="p-6 border-b border-gray-100 bg-gray-50">
                <h2 class="text-lg font-semibold text-gray-900">Đơn thuốc</h2>
            </div>
            <div class="p-6">
                <div class="space-y-3">
                    @foreach($appointment->medicalRecord->prescriptions as $pres)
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
        @endif

        {{-- Status Actions --}}
        @if(!$appointment->medicalRecord && in_array($appointment->status, ['confirmed', 'in_progress']))
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Cập nhật trạng thái</h3>
            <div class="flex flex-wrap gap-2">
                @if($appointment->status === 'confirmed')
                    <form method="POST" action="{{ route('doctor.appointments.updateStatus', $appointment) }}" class="inline">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="in_progress">
                        <button type="submit" class="px-4 py-2 bg-brand-600 text-white rounded-lg hover:bg-brand-700 text-sm font-medium transition-colors">
                            Bắt đầu khám
                        </button>
                    </form>
                @elseif($appointment->status === 'in_progress')
                    <form method="POST" action="{{ route('doctor.appointments.updateStatus', $appointment) }}" class="inline">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="completed">
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm font-medium transition-colors">
                            Hoàn thành khám
                        </button>
                    </form>
                @endif
                @if($appointment->status === 'pending' || $appointment->status === 'confirmed')
                    <form method="POST" action="{{ route('doctor.appointments.updateStatus', $appointment) }}" class="inline" onsubmit="return confirm('Xác nhận hủy lịch này?')">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="cancelled">
                        <button type="submit" class="px-4 py-2 border border-red-300 text-red-600 rounded-lg hover:bg-red-50 text-sm font-medium transition-colors">
                            Hủy lịch
                        </button>
                    </form>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection