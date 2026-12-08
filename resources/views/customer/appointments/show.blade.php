@extends('layouts.master')

@section('title', 'Chi tiết lịch hẹn - ' . config('app.name'))

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Chi tiết lịch hẹn</h1>
                <p class="text-gray-600 mt-1">{{ $appointment->pet->name }} - {{ $appointment->service->name }}</p>
            </div>
            <div class="flex space-x-2">
                @if($appointment->status === 'pending' || $appointment->status === 'confirmed')
                    <a href="{{ route('customer.appointments.edit', $appointment) }}" class="px-4 py-2 bg-brand-600 text-white rounded-lg hover:bg-brand-700 text-sm font-medium transition-colors">
                        Chỉnh sửa
                    </a>
                    <form method="POST" action="{{ route('customer.appointments.destroy', $appointment) }}" class="inline" onsubmit="return confirm('Bạn có chắc chắn muốn hủy lịch này?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 border border-red-300 text-red-600 rounded-lg hover:bg-red-50 text-sm font-medium transition-colors">
                            Hủy lịch
                        </button>
                    </form>
                @endif
                <a href="{{ route('customer.appointments.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
                    Quay lại
                </a>
            </div>
        </div>

        {{-- Main Info Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-12 bg-emerald-100 rounded-lg flex items-center justify-center">
                            <span class="text-emerald-600 font-bold text-2xl">{{ $appointment->appointment_date->format('d') }}</span>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">{{ $appointment->service->name }}</h2>
                            <p class="text-gray-500">{{ $appointment->appointment_date->format('l, d/m/Y') }} - {{ $appointment->time_slot }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                            {{ $appointment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $appointment->status === 'confirmed' ? 'bg-brand-100 text-brand-800' : '' }}
                            {{ $appointment->status === 'in_progress' ? 'bg-brand-100 text-brand-800' : '' }}
                            {{ $appointment->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $appointment->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                            {{ $appointment->status === 'pending' ? 'Chờ xác nhận' : '' }}
                            {{ $appointment->status === 'confirmed' ? 'Đã xác nhận' : '' }}
                            {{ $appointment->status === 'in_progress' ? 'Đang khám' : '' }}
                            {{ $appointment->status === 'completed' ? 'Hoàn thành' : '' }}
                            {{ $appointment->status === 'cancelled' ? 'Đã hủy' : '' }}
                        </span>
                        <div class="mt-1">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $appointment->payment_status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $appointment->payment_status === 'paid' ? 'Đã thanh toán' : 'Chưa thanh toán' }}
                            </span>
                        </div>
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
                </div>

                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">Bác sĩ</h3>
                    <div class="flex items-center space-x-4">
                        @if($appointment->doctor->avatar)
                            <img src="{{ asset('storage/' . $appointment->doctor->avatar) }}" alt="" class="w-16 h-16 rounded-full object-cover">
                        @else
                            <div class="w-16 h-16 bg-brand-100 rounded-full flex items-center justify-center">
                                <svg class="h-8 w-8 text-brand-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                            </div>
                        @endif
                        <div>
                            <p class="font-semibold text-gray-900">BS. {{ $appointment->doctor->name }}</p>
                            <p class="text-sm text-brand-600">{{ $appointment->doctor->specialty }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">Dịch vụ</h3>
                    <p class="text-gray-900">{{ $appointment->service->name }}</p>
                    <p class="text-sm text-gray-500">{{ $appointment->service->duration_minutes }} phút - {{ number_format($appointment->total_amount) }}đ</p>
                </div>

                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">Thanh toán</h3>
                    <p class="text-gray-900">{{ number_format($appointment->total_amount) }}đ</p>
                    <p class="text-sm text-gray-500">{{ $appointment->payment_status === 'paid' ? 'Đã thanh toán' : 'Chưa thanh toán' }}</p>
                    @if($appointment->payment)
                        <p class="text-sm text-gray-500 mt-1">Phương thức: {{ $appointment->payment->payment_method === 'cash' ? 'Tiền mặt' : 'Chuyển khoản' }}</p>
                        <p class="text-sm text-gray-500">Thời gian: {{ $appointment->payment->paid_at->format('d/m/Y H:i') }}</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Medical Record (if exists) --}}
        @if($appointment->medicalRecord)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6">
            <div class="p-6 border-b border-gray-100 bg-gray-50">
                <h2 class="text-lg font-semibold text-gray-900">Bệnh án điện tử</h2>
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
                    <h4 class="font-semibold text-gray-900 mb-2">Lời dặn của bác sĩ</h4>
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

        {{-- Payment (if exists) --}}
        @if($appointment->payment)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6">
            <div class="p-6 border-b border-gray-100 bg-gray-50">
                <h2 class="text-lg font-semibold text-gray-900">Thông tin thanh toán</h2>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div><span class="text-gray-500">Phương thức:</span> <span class="font-medium ml-2">{{ $appointment->payment->payment_method === 'cash' ? 'Tiền mặt' : 'Chuyển khoản ngân hàng' }}</span></div>
                <div><span class="text-gray-500">Số tiền:</span> <span class="font-medium text-emerald-600 text-lg ml-2">{{ number_format($appointment->payment->amount) }}đ</span></div>
                <div><span class="text-gray-500">Mã GD/Phiếu thu:</span> <span class="font-medium ml-2">{{ $appointment->payment->transaction_code }}</span></div>
                <div><span class="text-gray-500">Thời gian:</span> <span class="font-medium ml-2">{{ $appointment->payment->paid_at->format('d/m/Y H:i') }}</span></div>
                @if($appointment->payment->notes)
                    <div class="col-span-2"><span class="text-gray-500">Ghi chú:</span> <span class="font-medium ml-2">{{ $appointment->payment->notes }}</span></div>
                @endif
            </div>
        </div>
        @endif

        {{-- Timeline --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100 bg-gray-50">
                <h2 class="text-lg font-semibold text-gray-900">Lịch sử cập nhật</h2>
            </div>
            <div class="divide-y divide-gray-100">
                <div class="p-6 flex items-start space-x-4">
                    <div class="w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Đã đặt lịch</p>
                        <p class="text-sm text-gray-500">{{ $appointment->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                @if($appointment->status !== 'pending')
                <div class="p-6 flex items-start space-x-4">
                    <div class="w-8 h-8 bg-brand-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Đã xác nhận bởi phòng khám</p>
                        <p class="text-sm text-gray-500">{{ $appointment->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                @endif
                @if($appointment->medicalRecord)
                <div class="p-6 flex items-start space-x-4">
                    <div class="w-8 h-8 bg-brand-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Bác sĩ đã lập bệnh án</p>
                        <p class="text-sm text-gray-500">{{ $appointment->medicalRecord->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                @endif
                @if($appointment->payment)
                <div class="p-6 flex items-start space-x-4">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Đã thanh toán</p>
                        <p class="text-sm text-gray-500">{{ $appointment->payment->paid_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection