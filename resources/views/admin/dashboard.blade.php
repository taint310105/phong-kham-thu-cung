@extends('layouts.admin')

@section('header')
    <h1 class="text-xl font-semibold text-gray-900">Dashboard</h1>
@endsection

@push('head')
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@endpush

@section('content')
{{-- Stats Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Tổng khách hàng</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($stats['total_users']) }}</p>
            </div>
            <div class="w-12 h-12 bg-brand-100 rounded-xl flex items-center justify-center">
                <svg class="h-6 w-6 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Tổng bác sĩ</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($stats['total_doctors']) }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Lịch hẹn hôm nay</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $upcomingAppointments->count() }}</p>
            </div>
            <div class="w-12 h-12 bg-brand-100 rounded-xl flex items-center justify-center">
                <svg class="h-6 w-6 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Doanh thu tháng này</p>
                <p class="text-3xl font-bold text-emerald-600 mt-1">{{ number_format($stats['monthly_revenue']) }}đ</p>
            </div>
            <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center">
                <svg class="h-6 w-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
    </div>
</div>

{{-- Charts & Tables --}}
<div class="grid lg:grid-cols-2 gap-6">
    {{-- Revenue Chart --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Doanh thu 6 tháng gần đây</h2>
        <div class="relative h-80 w-full">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    {{-- Appointment Status --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Trạng thái lịch hẹn</h2>
        <div class="relative h-80 w-full">
            <canvas id="statusChart"></canvas>
            @if (array_sum($appointmentStatuses) === 0)
                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                    <p class="text-sm text-gray-400">Chưa có dữ liệu lịch hẹn</p>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Recent Activity --}}
<div class="grid lg:grid-cols-3 gap-6 mt-6">
    {{-- Upcoming Appointments --}}
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">Lịch hẹn sắp tới</h2>
            <a href="{{ route('admin.appointments.index') }}" class="text-sm text-emerald-600 hover:text-emerald-700">Xem tất cả</a>
        </div>
        <div class="divide-y divide-gray-100">
            @if($upcomingAppointments->isNotEmpty())
                @foreach($upcomingAppointments as $appt)
                    <div class="px-6 py-4 hover:bg-gray-50 flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center">
                                <span class="text-emerald-600 font-bold">{{ $appt->appointment_date->format('d') }}</span>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">{{ $appt->pet->name }} - {{ $appt->service->name }}</p>
                                <p class="text-sm text-gray-500">{{ $appt->appointment_date->format('l, d/m/Y') }} - {{ $appt->time_slot }} - BS. {{ $appt->doctor->name }}</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 text-xs rounded-full {{ $appt->status === 'confirmed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ $appt->status === 'confirmed' ? 'Đã xác nhận' : 'Chờ xác nhận' }}
                        </span>
                    </div>
                @endforeach
            @else
                <div class="px-6 py-8 text-center text-gray-500">Không có lịch hẹn sắp tới</div>
            @endif
        </div>
    </div>

    {{-- Quick Stats --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Thống kê nhanh</h2>
        <div class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-gray-600">Tổng dịch vụ</span>
                <span class="font-bold text-gray-900">{{ number_format($stats['total_services']) }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-600">Tổng lịch hẹn</span>
                <span class="font-bold text-gray-900">{{ number_format($stats['total_appointments']) }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-600">Chờ xác nhận</span>
                <span class="font-bold text-yellow-600">{{ number_format($stats['pending_appointments']) }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-600">Hoàn thành</span>
                <span class="font-bold text-green-600">{{ number_format($stats['completed_appointments']) }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-600">Tổng bài viết</span>
                <span class="font-bold text-gray-900">{{ number_format($stats['total_posts']) }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-600">Đã xuất bản</span>
                <span class="font-bold text-emerald-600">{{ number_format($stats['published_posts']) }}</span>
            </div>
            <div class="pt-4 border-t border-gray-100">
                <a href="{{ route('admin.appointments.index') }}" class="block w-full text-center px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
                    Quản lý lịch hẹn
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: @json($revenueLabels),
                datasets: [{
                    label: 'Doanh thu (VNĐ)',
                    data: @json($revenueData),
                    borderColor: '#059669',
                    backgroundColor: 'rgba(5, 150, 105, 0.1)',
                    tension: 0.3,
                    fill: true,
                    pointBackgroundColor: '#059669',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Doanh thu: ' + context.raw.toLocaleString('vi-VN') + 'đ';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString('vi-VN') + 'đ';
                            }
                        }
                    }
                }
            }
        });

        // Status Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusData = @json($appointmentStatuses);
        const statusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: Object.keys(statusData),
                datasets: [{
                    data: Object.values(statusData),
                    backgroundColor: [
                        '#fbbf24', // pending - yellow
                        '#3b82f6', // confirmed - blue
                        '#8b5cf6', // in_progress - purple
                        '#059669', // completed - green
                        '#ef4444'  // cancelled - red
                    ],
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    }
                }
            }
        });
    </script>
@endpush

@push('scripts')
    <script>
        // Initialize Laravel Echo with Pusher/Reverb
        window.Echo = null;
        
        // Wait for Echo to be available (loaded via Vite)
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof Echo !== 'undefined') {
                window.Echo = Echo;
                initializeRealtimeUpdates();
            } else if (typeof Pusher !== 'undefined') {
                // Fallback to Pusher if Echo not available
                window.Echo = new Echo({
                    broadcaster: 'pusher',
                    key: '{{ env("REVERB_APP_KEY") }}',
                    wsHost: '{{ env("REVERB_HOST") }}',
                    wsPort: {{ env("REVERB_PORT", 443) }},
                    wssPort: {{ env("REVERB_PORT", 443) }},
                    forceTLS: {{ env("REVERB_SCHEME", "https") === "https" ? "true" : "false" }},
                    enabledTransports: ['ws', 'wss'],
                });
                initializeRealtimeUpdates();
            }
        });

        function initializeRealtimeUpdates() {
            if (!window.Echo) {
                console.warn('Echo not available, realtime updates disabled');
                return;
            }

            // Listen for appointment status changes on admin dashboard
            window.Echo.private('admin.dashboard')
                .listen('appointment.status.changed', (e) => {
                    console.log('Appointment status changed:', e.appointment);
                    showNotification('Cập nhật lịch hẹn', `Lịch hẹn #${e.appointment.id}: ${e.appointment.old_status} → ${e.appointment.new_status}`);
                    // Refresh stats after a short delay
                    setTimeout(() => location.reload(), 2000);
                })
                .listen('appointment.created', (e) => {
                    console.log('New appointment created:', e.appointment);
                    showNotification('Lịch hẹn mới', `Khách ${e.appointment.customer_name} đặt lịch ${e.appointment.service_name}`);
                    setTimeout(() => location.reload(), 2000);
                });

            // Listen for appointment status changes on specific appointment
            @php
                $appointmentIds = \App\Models\Appointment::whereIn('status', ['pending', 'confirmed', 'in_progress'])->pluck('id');
            @endphp
            @foreach($appointmentIds as $id)
            window.Echo.private('appointment-status.{{ $id }}')
                .listen('appointment.status.changed', (e) => {
                    console.log('Appointment {{ $id }} status changed:', e.appointment);
                    // Update UI elements for this appointment
                    updateAppointmentStatusUI(e.appointment);
                });
            @endforeach

            function showNotification(title, message) {
                if (window.toastr) {
                    toastr.info(message, title);
                } else if (window.Alpine) {
                    // Simple Alpine toast
                    const toast = document.createElement('div');
                    toast.className = 'fixed bottom-4 right-4 bg-emerald-600 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-slide-in';
                    toast.innerHTML = `<strong>${title}</strong><br>${message}`;
                    document.body.appendChild(toast);
                    setTimeout(() => toast.remove(), 5000);
                } else {
                    alert(`${title}: ${message}`);
                }
            }

            function updateAppointmentStatusUI(appointment) {
                // Update status badge
                const statusBadge = document.querySelector(`[data-appointment-id="${appointment.id}"] .status-badge`);
                if (statusBadge) {
                    const statusColors = {
                        'pending': 'bg-yellow-100 text-yellow-800',
                        'confirmed': 'bg-brand-100 text-brand-800',
                        'in_progress': 'bg-brand-100 text-brand-800',
                        'completed': 'bg-green-100 text-green-800',
                        'cancelled': 'bg-red-100 text-red-800',
                    };
                    const statusLabels = {
                        'pending': 'Chờ xác nhận',
                        'confirmed': 'Đã xác nhận',
                        'in_progress': 'Đang khám',
                        'completed': 'Hoàn thành',
                        'cancelled': 'Đã hủy',
                    };
                    statusBadge.className = `status-badge px-2.5 py-0.5 rounded-full ${statusColors[appointment.status] || 'bg-gray-100 text-gray-800'}`;
                    statusBadge.textContent = statusLabels[appointment.status] || appointment.status;
                }
            }
        }
    </script>
@endpush