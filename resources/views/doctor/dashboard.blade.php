@extends('layouts.master')

@section('title', 'Dashboard Bác sĩ - ' . config('app.name'))

@push('head')
    <style>
        .stat-card { transition: transform 0.2s ease; }
        .stat-card:hover { transform: translateY(-2px); }
        .appointment-card { transition: all 0.2s ease; }
        .appointment-card:hover { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        .status-badge { font-size: 0.75rem; }
    </style>
@endpush

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Header --}}
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Dashboard Bác sĩ</h1>
                    <p class="text-gray-600 mt-1">Chào BS. {{ auth()->user()->name }}, hôm nay {{ $today->format('l, d/m/Y') }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('doctor.appointments.list') }}" class="px-4 py-2 bg-brand-600 text-white rounded-lg hover:bg-brand-700 text-sm font-medium transition-colors">
                        Xem tất cả lịch hẹn
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 border border-gray-300 bg-white text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
                            Đăng xuất
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
            <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Lịch hôm nay</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['today_total'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-brand-100 rounded-xl flex items-center justify-center">
                        <svg class="h-6 w-6 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                </div>
            </div>

            <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Chờ xác nhận</p>
                        <p class="text-3xl font-bold text-yellow-600 mt-1">{{ $stats['today_pending'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                        <svg class="h-6 w-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
            </div>

            <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Đã xác nhận</p>
                        <p class="text-3xl font-bold text-brand-600 mt-1">{{ $stats['today_confirmed'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-brand-100 rounded-xl flex items-center justify-center">
                        <svg class="h-6 w-6 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    </div>
                </div>
            </div>

            <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Đang khám</p>
                        <p class="text-3xl font-bold text-brand-600 mt-1">{{ $stats['today_in_progress'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-brand-100 rounded-xl flex items-center justify-center">
                        <svg class="h-6 w-6 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                </div>
            </div>

            <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Tuần tới</p>
                        <p class="text-3xl font-bold text-green-600 mt-1">{{ $stats['upcoming_week'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                        <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- Today's Schedule --}}
        @if($todaySchedule->isNotEmpty())
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-8">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900">Ca làm việc hôm nay</h2>
            </div>
            <div class="divide-y divide-gray-100">
                @foreach($todaySchedule as $schedule)
                <div class="px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                            <span class="text-gray-600 font-bold">{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}-{{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</span>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Ca {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') < '12:00' ? 'Sáng' : 'Chiều' }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Today's Appointments --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">Lịch hẹn hôm nay</h2>
                <a href="{{ route('doctor.appointments.list', ['date_from' => $today->format('Y-m-d'), 'date_to' => $today->format('Y-m-d')]) }}" class="text-sm text-brand-600 hover:text-brand-700">Xem tất cả</a>
            </div>

            @if($todayAppointments->isNotEmpty())
                <div class="divide-y divide-gray-100">
                    {{-- Pending --}}
                    @if($todayAppointments->has('pending'))
                    <div class="px-6 py-4 bg-yellow-50 border-b border-gray-100">
                        <h3 class="text-sm font-semibold text-yellow-800 uppercase tracking-wider">Chờ xác nhận ({{ $todayAppointments['pending']->count() }})</h3>
                    </div>
                    @foreach($todayAppointments['pending'] as $appt)
                    @include('doctor.appointments._card', ['appointment' => $appt, 'showActions' => true])
                    @endforeach
                    @endif

                    {{-- Confirmed --}}
                    @if($todayAppointments->has('confirmed'))
                    <div class="px-6 py-4 bg-brand-50 border-b border-gray-100">
                        <h3 class="text-sm font-semibold text-brand-800 uppercase tracking-wider">Đã xác nhận ({{ $todayAppointments['confirmed']->count() }})</h3>
                    </div>
                    @foreach($todayAppointments['confirmed'] as $appt)
                    @include('doctor.appointments._card', ['appointment' => $appt, 'showActions' => true])
                    @endforeach
                    @endif

                    {{-- In Progress --}}
                    @if($todayAppointments->has('in_progress'))
                    <div class="px-6 py-4 bg-brand-50 border-b border-gray-100">
                        <h3 class="text-sm font-semibold text-brand-800 uppercase tracking-wider">Đang khám ({{ $todayAppointments['in_progress']->count() }})</h3>
                    </div>
                    @foreach($todayAppointments['in_progress'] as $appt)
                    @include('doctor.appointments._card', ['appointment' => $appt, 'showActions' => true])
                    @endforeach
                    @endif

                    {{-- Completed --}}
                    @if($todayAppointments->has('completed'))
                    <div class="px-6 py-4 bg-green-50">
                        <h3 class="text-sm font-semibold text-green-800 uppercase tracking-wider">Hoàn thành ({{ $todayAppointments['completed']->count() }})</h3>
                    </div>
                    @foreach($todayAppointments['completed'] as $appt)
                    @include('doctor.appointments._card', ['appointment' => $appt, 'showActions' => false])
                    @endforeach
                    @endif
                </div>
            @else
                <div class="p-12 text-center">
                    <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">Không có lịch hẹn hôm nay</h3>
                    <p class="text-gray-500">Thưởng thức ngày nghỉ ngơi!</p>
                </div>
            @endif
        </div>

        {{-- This Week's Appointments --}}
        @if($weekAppointments->isNotEmpty())
        <div class="mt-8 bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900">Lịch hẹn trong tuần</h2>
            </div>
            <div class="divide-y divide-gray-100">
                @foreach($weekAppointments as $date => $appointments)
                <div class="px-6 py-4 bg-gray-50 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-900">{{ \Carbon\Carbon::parse($date)->format('l, d/m/Y') }} ({{ $appointments->count() }} lịch)</h3>
                </div>
                @foreach($appointments as $appt)
                @include('doctor.appointments._card', ['appointment' => $appt, 'showActions' => true, 'compact' => true])
                @endforeach
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection