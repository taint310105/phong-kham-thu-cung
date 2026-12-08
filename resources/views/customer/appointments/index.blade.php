@extends('layouts.master')

@section('title', 'Lịch hẹn của tôi - ' . config('app.name'))

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Lịch hẹn của tôi</h1>
                <p class="text-gray-600 mt-1">Quản lý các lịch hẹn khám bệnh, tiêm phòng, spa</p>
            </div>
            <a href="{{ route('booking.create') }}"
               class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Đặt lịch mới
            </a>
        </div>

        {{-- Filter --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
            <form method="GET" class="flex flex-col md:flex-row gap-4">
                <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    <option value="">Tất cả trạng thái</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ xác nhận</option>
                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Đã xác nhận</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Đang khám</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Hoàn thành</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                </select>

                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                       placeholder="Từ ngày">
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                       class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                       placeholder="Đến ngày">

                <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
                    Lọc
                </button>
                <a href="{{ route('customer.appointments.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
                    Xóa lọc
                </a>
            </form>
        </div>

        {{-- Appointments List --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            @if($appointments->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Thú cưng</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Dịch vụ</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Bác sĩ</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Ngày / Giờ</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Trạng thái</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Thanh toán</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($appointments as $appt)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-4">
                                    <div class="flex items-center space-x-3">
                                        @if($appt->pet->image)
                                            <img src="{{ asset('storage/' . $appt->pet->image) }}" alt="" class="w-10 h-10 rounded-full object-cover">
                                        @else
                                            <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center">
                                                <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $appt->pet->name }}</p>
                                            <p class="text-sm text-gray-500">{{ $appt->pet->species }} - {{ $appt->pet->breed }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="font-medium text-gray-900">{{ $appt->service->name }}</p>
                                    <p class="text-sm text-gray-500">{{ number_format($appt->total_amount) }}đ</p>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="font-medium text-gray-900">BS. {{ $appt->doctor->name }}</p>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="font-medium text-gray-900">{{ $appt->appointment_date->format('d/m/Y') }}</p>
                                    <p class="text-sm text-gray-500">{{ $appt->time_slot }}</p>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $appt->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                        {{ $appt->status === 'confirmed' ? 'bg-brand-100 text-brand-800' : '' }}
                                        {{ $appt->status === 'in_progress' ? 'bg-brand-100 text-brand-800' : '' }}
                                        {{ $appt->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                        {{ $appt->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}
                                        {{ $appt->status === 'cancelled' ? 'line-through' : '' }}">
                                        {{ $appt->status === 'pending' ? 'Chờ xác nhận' : '' }}
                                        {{ $appt->status === 'confirmed' ? 'Đã xác nhận' : '' }}
                                        {{ $appt->status === 'in_progress' ? 'Đang khám' : '' }}
                                        {{ $appt->status === 'completed' ? 'Hoàn thành' : '' }}
                                        {{ $appt->status === 'cancelled' ? 'Đã hủy' : '' }}
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $appt->payment_status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ $appt->payment_status === 'paid' ? 'Đã thanh toán' : 'Chưa thanh toán' }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-right space-x-2">
                                    <a href="{{ route('customer.appointments.show', $appt) }}"
                                       class="text-gray-500 hover:text-emerald-600"
                                       title="Xem chi tiết">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    @if($appt->status === 'pending' || $appt->status === 'confirmed')
                                        <a href="{{ route('customer.appointments.edit', $appt) }}"
                                           class="text-gray-500 hover:text-brand-600"
                                           title="Chỉnh sửa">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M11.5 4.5a1.5 1.5 0 012.121 0l4.364 4.364a1.5 1.5 0 010 2.121l-2.083 2.083a12.061 12.061 0 01-1.242 3.062 12.061 12.061 0 01-3.062 1.242L11.5 4.5z"/></svg>
                                        </a>
                                        <form method="POST" action="{{ route('customer.appointments.destroy', $appt) }}" class="inline" onsubmit="return confirm('Bạn có chắc chắn muốn hủy lịch này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-gray-500 hover:text-red-600" title="Hủy lịch">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="px-4 py-3 border-t border-gray-100">
                    {{ $appointments->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">Chưa có lịch hẹn nào</h3>
                    <p class="text-gray-500 mb-4">Hãy đặt lịch khám đầu tiên cho "bạn nhỏ" của bạn</p>
                    <a href="{{ route('booking.create') }}" class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
                        Đặt lịch ngay
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection