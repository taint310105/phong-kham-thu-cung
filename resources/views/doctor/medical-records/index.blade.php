@extends('layouts.master')

@section('title', 'Danh sách bệnh án - ' . config('app.name'))

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Danh sách bệnh án</h1>
                    <p class="text-gray-600 mt-1">Quản lý tất cả bệnh án đã lập</p>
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
                           placeholder="Tìm kiếm tên thú cưng..."
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                </div>

                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                       placeholder="Từ ngày">
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                       class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                       placeholder="Đến ngày">

                <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 text-sm font-medium transition-colors">
                    Lọc
                </button>
                <a href="{{ route('doctor.medical-records.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
                    Xóa lọc
                </a>
            </form>
        </div>

        {{-- Medical Records Table --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            @if($medicalRecords->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Ngày lập</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Thú cưng</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Chủ nuôi</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Dịch vụ</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Chẩn đoán</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tiêm nhắc</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Đơn thuốc</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($medicalRecords as $record)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-4">
                                    <p class="font-medium text-gray-900">{{ $record->created_at->format('d/m/Y H:i') }}</p>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center space-x-3">
                                        @if($record->appointment->pet->image)
                                            <img src="{{ asset('storage/' . $record->appointment->pet->image) }}" alt="" class="w-8 h-8 rounded-full object-cover">
                                        @else
                                            <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                                                <svg class="h-4 w-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $record->appointment->pet->name }}</p>
                                            <p class="text-sm text-gray-500">{{ $record->appointment->pet->species }} - {{ $record->appointment->pet->breed }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="font-medium text-gray-900">{{ $record->appointment->customer->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $record->appointment->customer->phone }}</p>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="font-medium text-gray-900">{{ $record->appointment->service->name }}</p>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="text-gray-600 line-clamp-2 max-w-xs">{{ $record->diagnosis }}</p>
                                </td>
                                <td class="px-4 py-4">
                                    @if($record->next_vaccine_date)
                                        <div class="flex items-center space-x-1">
                                            <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span class="text-orange-700 font-medium">{{ $record->next_vaccine_date->format('d/m/Y') }}</span>
                                        </div>
                                        @if($record->is_reminded)
                                            <span class="text-xs text-green-600">Đã nhắc</span>
                                        @else
                                            <span class="text-xs text-yellow-600">Chưa nhắc</span>
                                        @endif
                                    @else
                                        <span class="text-gray-400">Không</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4">
                                    @if($record->prescriptions->isNotEmpty())
                                        <span class="inline-flex items-center px-2 py-1 bg-purple-100 text-purple-800 rounded text-sm">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010.986 9H7a2 2 0 00-2 2v4a2 2 0 002 2h4a2 2 0 002-2v-.5a1 1 0 011-1h.5a1 1 0 011 1v.5a2 2 0 002 2h4a2 2 0 002-2v-4a2 2 0 00-2-2h-3.5a1 1 0 01-.862-1.5l3.197-2.132a1 1 0 00-.338-1.342 1 1 0 00-1.342.338z"/></svg>
                                            {{ $record->prescriptions->count() }} thuốc
                                        </span>
                                    @else
                                        <span class="text-gray-400">Không</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-right space-x-2">
                                    <a href="{{ route('doctor.medical-records.show', $record) }}"
                                       class="text-gray-500 hover:text-purple-600"
                                       title="Xem chi tiết">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <a href="{{ route('doctor.medical-records.edit', $record) }}"
                                       class="text-gray-500 hover:text-blue-600"
                                       title="Chỉnh sửa">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M11.5 4.5a1.5 1.5 0 012.121 0l4.364 4.364a1.5 1.5 0 010 2.121l-2.083 2.083a12.061 12.061 0 01-1.242 3.062 12.061 12.061 0 01-3.062 1.242L11.5 4.5z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('doctor.medical-records.destroy', $record) }}" class="inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa bệnh án này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-gray-500 hover:text-red-600" title="Xóa">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="px-4 py-3 border-t border-gray-100">
                    {{ $medicalRecords->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">Chưa có bệnh án nào</h3>
                    @if(request('search') || request('date_from') || request('date_to'))
                        <a href="{{ route('doctor.medical-records.index') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 text-sm font-medium transition-colors">
                            Xóa bộ lọc
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection