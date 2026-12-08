@extends('layouts.admin')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold text-gray-900">Chỉnh sửa lịch hẹn #{{ $appointment->id }}</h1>
        <a href="{{ route('admin.appointments.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
            Quay lại
        </a>
    </div>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.appointments.update', $appointment) }}" class="max-w-3xl mx-auto">
    @csrf
    @method('PUT')

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Thông tin lịch hẹn</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="doctor_id" class="block text-sm font-medium text-gray-700 mb-1">Bác sĩ <span class="text-red-500">*</span></label>
                <select name="doctor_id" id="doctor_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}" {{ old('doctor_id', $appointment->doctor_id) == $doctor->id ? 'selected' : '' }}>{{ $doctor->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="service_id" class="block text-sm font-medium text-gray-700 mb-1">Dịch vụ <span class="text-red-500">*</span></label>
                <select name="service_id" id="service_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}" {{ old('service_id', $appointment->service_id) == $service->id ? 'selected' : '' }}>
                            {{ $service->name }} — {{ number_format($service->price) }}đ
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="appointment_date" class="block text-sm font-medium text-gray-700 mb-1">Ngày hẹn <span class="text-red-500">*</span></label>
                <input type="date" name="appointment_date" id="appointment_date" required
                       value="{{ old('appointment_date', $appointment->appointment_date?->format('Y-m-d')) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
            </div>

            <div>
                <label for="time_slot" class="block text-sm font-medium text-gray-700 mb-1">Giờ hẹn <span class="text-red-500">*</span></label>
                <input type="text" name="time_slot" id="time_slot" required placeholder="08:30"
                       value="{{ old('time_slot', $appointment->time_slot) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Trạng thái <span class="text-red-500">*</span></label>
                <select name="status" id="status" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    @foreach (['pending' => 'Chờ xác nhận', 'confirmed' => 'Đã xác nhận', 'in_progress' => 'Đang thực hiện', 'completed' => 'Hoàn thành', 'cancelled' => 'Đã hủy'] as $value => $label)
                        <option value="{{ $value }}" {{ old('status', $appointment->status) === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="payment_status" class="block text-sm font-medium text-gray-700 mb-1">Thanh toán <span class="text-red-500">*</span></label>
                <select name="payment_status" id="payment_status" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    @foreach (['unpaid' => 'Chưa thanh toán', 'paid' => 'Đã thanh toán', 'refunded' => 'Đã hoàn tiền'] as $value => $label)
                        <option value="{{ $value }}" {{ old('payment_status', $appointment->payment_status) === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2">
                <label for="total_amount" class="block text-sm font-medium text-gray-700 mb-1">Tổng tiền (VNĐ) <span class="text-red-500">*</span></label>
                <input type="number" name="total_amount" id="total_amount" min="0" step="1000" required
                       value="{{ old('total_amount', (int) $appointment->total_amount) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
            </div>
        </div>
    </div>

    <div class="flex items-center justify-end space-x-3">
        <a href="{{ route('admin.appointments.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
            Hủy
        </a>
        <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
            Cập nhật
        </button>
    </div>
</form>
@endsection
