@extends('layouts.admin')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold text-gray-900">Lịch hẹn #{{ $appointment->id }}</h1>
        <div class="flex items-center space-x-2">
            <a href="{{ route('admin.appointments.edit', $appointment) }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
                Chỉnh sửa
            </a>
            <a href="{{ route('admin.appointments.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
                Quay lại
            </a>
        </div>
    </div>
@endsection

@php
    $statusLabels = [
        'pending' => 'Chờ xác nhận',
        'confirmed' => 'Đã xác nhận',
        'in_progress' => 'Đang thực hiện',
        'completed' => 'Hoàn thành',
        'cancelled' => 'Đã hủy',
    ];
    $paymentLabels = [
        'unpaid' => 'Chưa thanh toán',
        'paid' => 'Đã thanh toán',
        'refunded' => 'Đã hoàn tiền',
    ];
@endphp

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Thông tin lịch hẹn</h2>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <dt class="text-xs uppercase tracking-wide text-gray-500">Khách hàng</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $appointment->customer->name ?? 'N/A' }}</dd>
                    <dd class="text-xs text-gray-500">{{ $appointment->customer->phone ?? '' }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-gray-500">Thú cưng</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $appointment->pet->name ?? 'N/A' }}</dd>
                    <dd class="text-xs text-gray-500">
                        {{ $appointment->pet->species ?? '' }}
                        {{ $appointment->pet->breed ? '· ' . $appointment->pet->breed : '' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-gray-500">Bác sĩ</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $appointment->doctor->name ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-gray-500">Dịch vụ</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $appointment->service->name ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-gray-500">Ngày hẹn</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $appointment->appointment_date?->format('d/m/Y') }} · {{ $appointment->time_slot }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-gray-500">Tổng tiền</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ number_format($appointment->total_amount) }}đ</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-gray-500">Trạng thái</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $statusLabels[$appointment->status] ?? $appointment->status }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-gray-500">Thanh toán</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $paymentLabels[$appointment->payment_status] ?? $appointment->payment_status }}</dd>
                </div>
            </dl>
        </div>

        @if ($appointment->medicalRecord)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Hồ sơ bệnh án</h2>
                <p class="text-sm text-gray-600 whitespace-pre-line">{{ $appointment->medicalRecord->diagnosis ?? '' }}</p>
            </div>
        @endif
    </div>

    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Thanh toán</h2>

            @if ($appointment->payment)
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Phương thức</dt>
                        <dd class="font-medium text-gray-900">{{ $appointment->payment->payment_method }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Số tiền</dt>
                        <dd class="font-medium text-gray-900">{{ number_format($appointment->payment->amount) }}đ</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Mã giao dịch</dt>
                        <dd class="font-medium text-gray-900">{{ $appointment->payment->transaction_code ?: '—' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Thời điểm</dt>
                        <dd class="font-medium text-gray-900">{{ $appointment->payment->paid_at?->format('d/m/Y H:i') }}</dd>
                    </div>
                </dl>
            @elseif ($appointment->payment_status !== 'paid')
                <form method="POST" action="{{ route('admin.appointments.payment', $appointment) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label for="payment_method" class="block text-xs font-medium text-gray-500 mb-1">Phương thức</label>
                        <select name="payment_method" id="payment_method" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="cash">Tiền mặt</option>
                            <option value="bank_transfer">Chuyển khoản</option>
                            <option value="vnpay">VNPay</option>
                            <option value="momo">MoMo</option>
                        </select>
                    </div>
                    <div>
                        <label for="amount" class="block text-xs font-medium text-gray-500 mb-1">Số tiền</label>
                        <input type="number" name="amount" id="amount" value="{{ (int) $appointment->total_amount }}" min="0" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                    <div>
                        <label for="transaction_code" class="block text-xs font-medium text-gray-500 mb-1">Mã giao dịch</label>
                        <input type="text" name="transaction_code" id="transaction_code"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                    <div>
                        <label for="notes" class="block text-xs font-medium text-gray-500 mb-1">Ghi chú</label>
                        <textarea name="notes" id="notes" rows="2"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"></textarea>
                    </div>
                    <button type="submit" class="w-full px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
                        Ghi nhận thanh toán
                    </button>
                </form>
            @else
                <p class="text-sm text-gray-500">Lịch hẹn đã được thanh toán.</p>
            @endif
        </div>
    </div>
</div>
@endsection
