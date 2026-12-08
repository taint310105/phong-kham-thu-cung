@extends('layouts.master')

@section('title', 'Danh sách lịch hẹn - ' . config('app.name'))

@push('head')
    <style>
        .status-badge { font-size: 0.75rem; }
    </style>
@endpush

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Danh sách lịch hẹn</h1>
                    <p class="text-gray-600 mt-1">Quản lý tất cả lịch hẹn của bạn</p>
                </div>
                <a href="{{ route('doctor.dashboard') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
                    Quay lại Dashboard
                </a>
            </div>
        </div>

        {{-- Filters --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
            <form method="GET" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Tìm kiếm tên thú cưng, chủ nuôi..."
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500">
                </div>

                <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500">
                    <option value="">Tất cả trạng thái</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ xác nhận</option>
                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Đã xác nhận</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Đang khám</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Hoàn thành</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                </select>

                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500"
                       placeholder="Từ ngày">
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                       class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500"
                       placeholder="Đến ngày">

                <button type="submit" class="px-4 py-2 bg-brand-600 text-white rounded-lg hover:bg-brand-700 text-sm font-medium transition-colors">
                    Lọc
                </button>
                <a href="{{ route('doctor.appointments.list') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
                    Xóa lọc
                </a>
            </form>
        </div>

        {{-- Appointments Table --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            @if($appointments->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Ngày / Giờ</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Thú cưng</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Chủ nuôi</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Dịch vụ</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Trạng thái</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Bệnh án</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($appointments as $appt)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-4">
                                    <p class="font-medium text-gray-900">{{ $appt->appointment_date->format('d/m/Y') }}</p>
                                    <p class="text-sm text-gray-500">{{ $appt->time_slot }}</p>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center space-x-3">
                                        @if($appt->pet->image)
                                            <img src="{{ asset('storage/' . $appt->pet->image) }}" alt="" class="w-8 h-8 rounded-full object-cover">
                                        @else
                                            <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                                                <svg class="h-4 w-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $appt->pet->name }}</p>
                                            <p class="text-sm text-gray-500">{{ $appt->pet->species }} - {{ $appt->pet->breed }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="font-medium text-gray-900">{{ $appt->customer->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $appt->customer->phone }}</p>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="font-medium text-gray-900">{{ $appt->service->name }}</p>
                                    <p class="text-sm text-gray-500">{{ number_format($appt->total_amount) }}đ</p>
                                </td>
                                <td class="px-4 py-4">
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
                                    <span class="status-badge px-2.5 py-0.5 rounded-full {{ $statusColors[$appt->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ $statusLabels[$appt->status] }}
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    @if($appt->medicalRecord)
                                        <span class="inline-flex items-center px-2 py-1 bg-green-100 text-green-800 rounded text-sm">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            Đã có
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-1 bg-gray-100 text-gray-600 rounded text-sm">
                                            Chưa có
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-right space-x-2">
                                    <a href="{{ route('doctor.appointments.show', $appt) }}"
                                       class="text-gray-500 hover:text-brand-600"
                                       title="Xem chi tiết">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    
                                    @if($appt->status === 'pending' || $appt->status === 'confirmed' || $appt->status === 'in_progress')
                                        <form method="POST" action="{{ route('doctor.appointments.updateStatus', $appt) }}" class="inline">
                                            @csrf
                                            @method('PUT')
                                            @php
                                                $nextStatus = [
                                                    'pending' => 'confirmed',
                                                    'confirmed' => 'in_progress',
                                                    'in_progress' => 'completed',
                                                ][$appt->status];
                                                $nextLabels = [
                                                    'pending' => 'Xác nhận',
                                                    'confirmed' => 'Khám',
                                                    'in_progress' => 'Hoàn thành',
                                                ];
                                                $nextColors = [
                                                    'pending' => 'bg-brand-100 text-brand-700 hover:bg-brand-200',
                                                    'confirmed' => 'bg-brand-100 text-brand-700 hover:bg-brand-200',
                                                    'in_progress' => 'bg-green-100 text-green-700 hover:bg-green-200',
                                                ];
                                            @endphp
                                            <input type="hidden" name="status" value="{{ $nextStatus }}">
                                            <button type="submit" class="px-2 py-1 text-xs {{ $nextColors[$appt->status] }} rounded transition-colors" title="{{ $nextLabels[$appt->status] }}">
                                                {{ $nextLabels[$appt->status] }}
                                            </button>
                                        </form>
                                    @endif

                                    @if(!$appt->medicalRecord && $appt->status === 'in_progress')
                                        <a href="{{ route('doctor.appointments.createMedicalRecord', $appt) }}" class="px-2 py-1 text-xs bg-brand-100 text-brand-700 rounded hover:bg-brand-200 transition-colors" title="Viết bệnh án">
                                            Bệnh án
                                        </a>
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
                    <h3 class="text-lg font-medium text-gray-900 mb-1">Không tìm thấy lịch hẹn nào</h3>
                    @if(request('search') || request('status') || request('date_from') || request('date_to'))
                        <a href="{{ route('doctor.appointments.list') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-brand-600 text-white rounded-lg hover:bg-brand-700 text-sm font-medium transition-colors">
                            Xóa bộ lọc
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection