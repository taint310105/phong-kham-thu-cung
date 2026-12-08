@extends('layouts.admin')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold text-gray-900">Quản lý lịch hẹn</h1>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.appointments.create') }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
                Tạo lịch hẹn
            </a>
            <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
                Về Dashboard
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
    $statusClasses = [
        'pending' => 'bg-yellow-100 text-yellow-800',
        'confirmed' => 'bg-blue-100 text-blue-800',
        'in_progress' => 'bg-purple-100 text-purple-800',
        'completed' => 'bg-green-100 text-green-800',
        'cancelled' => 'bg-red-100 text-red-800',
    ];
    $paymentLabels = [
        'unpaid' => 'Chưa thanh toán',
        'paid' => 'Đã thanh toán',
        'refunded' => 'Đã hoàn tiền',
    ];
    $paymentClasses = [
        'unpaid' => 'bg-red-100 text-red-800',
        'paid' => 'bg-green-100 text-green-800',
        'refunded' => 'bg-gray-100 text-gray-800',
    ];
@endphp

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
    <form method="GET" action="{{ route('admin.appointments.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div>
            <label for="search" class="block text-xs font-medium text-gray-500 mb-1">Tìm kiếm</label>
            <input type="text" name="search" id="search" value="{{ request('search') }}"
                   placeholder="Khách hàng, thú cưng, bác sĩ..."
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
        </div>

        <div>
            <label for="status" class="block text-xs font-medium text-gray-500 mb-1">Trạng thái</label>
            <select name="status" id="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">Tất cả</option>
                @foreach ($statusLabels as $value => $label)
                    <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="payment_status" class="block text-xs font-medium text-gray-500 mb-1">Thanh toán</label>
            <select name="payment_status" id="payment_status" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">Tất cả</option>
                @foreach ($paymentLabels as $value => $label)
                    <option value="{{ $value }}" {{ request('payment_status') === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="doctor_id" class="block text-xs font-medium text-gray-500 mb-1">Bác sĩ</label>
            <select name="doctor_id" id="doctor_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">Tất cả</option>
                @foreach ($doctors as $doctor)
                    <option value="{{ $doctor->id }}" {{ (string) request('doctor_id') === (string) $doctor->id ? 'selected' : '' }}>{{ $doctor->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="date_from" class="block text-xs font-medium text-gray-500 mb-1">Từ ngày</label>
            <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
        </div>

        <div>
            <label for="date_to" class="block text-xs font-medium text-gray-500 mb-1">Đến ngày</label>
            <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
        </div>

        <div class="flex items-end space-x-2 lg:col-span-2">
            <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
                Lọc
            </button>
            <a href="{{ route('admin.appointments.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
                Đặt lại
            </a>
        </div>
    </form>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mã</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Khách hàng</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thú cưng</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bác sĩ / Dịch vụ</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thời gian</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Trạng thái</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thanh toán</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Thao tác</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse ($appointments as $appointment)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">#{{ $appointment->id }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">
                            {{ $appointment->customer->name ?? 'N/A' }}
                            <div class="text-xs text-gray-500">{{ $appointment->customer->phone ?? '' }}</div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700">
                            {{ $appointment->pet->name ?? 'N/A' }}
                            <div class="text-xs text-gray-500">{{ $appointment->pet->species ?? '' }}</div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700">
                            {{ $appointment->doctor->name ?? 'N/A' }}
                            <div class="text-xs text-gray-500">{{ $appointment->service->name ?? 'N/A' }}</div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700">
                            {{ $appointment->appointment_date?->format('d/m/Y') }}
                            <div class="text-xs text-gray-500">{{ $appointment->time_slot }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $statusClasses[$appointment->status] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ $statusLabels[$appointment->status] ?? $appointment->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $paymentClasses[$appointment->payment_status] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ $paymentLabels[$appointment->payment_status] ?? $appointment->payment_status }}
                            </span>
                            <div class="text-xs text-gray-500 mt-1">{{ number_format($appointment->total_amount) }}đ</div>
                        </td>
                        <td class="px-4 py-3 text-right text-sm">
                            <div class="inline-flex items-center space-x-2">
                                <a href="{{ route('admin.appointments.show', $appointment) }}" class="text-emerald-600 hover:text-emerald-700">Xem</a>
                                <a href="{{ route('admin.appointments.edit', $appointment) }}" class="text-blue-600 hover:text-blue-700">Sửa</a>
                                <form method="POST" action="{{ route('admin.appointments.destroy', $appointment) }}" class="inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa lịch hẹn này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-700">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center text-gray-500">Chưa có lịch hẹn nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($appointments->hasPages())
        <div class="px-4 py-3 border-t border-gray-100">
            {{ $appointments->links() }}
        </div>
    @endif
</div>
@endsection
