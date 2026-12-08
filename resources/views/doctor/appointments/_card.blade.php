@php
    $compact = $compact ?? false;
    $showActions = $showActions ?? true;
    $statusColors = [
        'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
        'confirmed' => 'bg-brand-100 text-brand-800 border-brand-200',
        'in_progress' => 'bg-brand-100 text-brand-800 border-brand-200',
        'completed' => 'bg-green-100 text-green-800 border-green-200',
        'cancelled' => 'bg-red-100 text-red-800 border-red-200',
    ];
    $statusLabels = [
        'pending' => 'Chờ xác nhận',
        'confirmed' => 'Đã xác nhận',
        'in_progress' => 'Đang khám',
        'completed' => 'Hoàn thành',
        'cancelled' => 'Đã hủy',
    ];
@endphp

<div class="appointment-card p-4 {{ $compact ? 'py-3' : '' }} flex flex-col sm:flex-row sm:items-center justify-between space-y-3 sm:space-y-0 {{ $compact ? '' : 'border-b border-gray-100 last:border-0' }}">
    <div class="flex items-center space-x-4 flex-1 min-w-0">
        <div class="w-10 h-10 flex-shrink-0 {{ $statusColors[$appointment->status] ?? 'bg-gray-100 text-gray-800' }} rounded-lg flex items-center justify-center">
            <span class="text-xs font-bold">{{ $appointment->time_slot }}</span>
        </div>
        <div class="min-w-0">
            <div class="flex items-center space-x-2">
                <h4 class="font-medium text-gray-900 truncate">{{ $appointment->pet->name }}</h4>
                <span class="text-xs text-gray-500">{{ $appointment->pet->species }} - {{ $appointment->pet->breed }}</span>
            </div>
            <div class="flex items-center space-x-2 text-sm text-gray-500 mt-0.5">
                <span>{{ $appointment->service->name }}</span>
                <span>•</span>
                <span>BS. {{ $appointment->doctor->name }}</span>
                <span>•</span>
                <span>{{ $appointment->customer->name }} ({{ $appointment->customer->phone }})</span>
            </div>
        </div>
    </div>

    <div class="flex items-center space-x-2 sm:ml-4">
        <span class="status-badge px-2.5 py-0.5 rounded-full border {{ $statusColors[$appointment->status] ?? 'bg-gray-100 text-gray-800' }} whitespace-nowrap">
            {{ $statusLabels[$appointment->status] }}
        </span>

        @if($showActions)
            <div class="flex items-center space-x-1">
                @if($appointment->status === 'pending')
                    <form method="POST" action="{{ route('doctor.appointments.updateStatus', $appointment) }}" class="inline">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="confirmed">
                        <button type="submit" class="px-2 py-1 text-xs bg-brand-100 text-brand-700 rounded hover:bg-brand-200 transition-colors" title="Xác nhận">
                            Xác nhận
                        </button>
                    </form>
                    <form method="POST" action="{{ route('doctor.appointments.updateStatus', $appointment) }}" class="inline" onsubmit="return confirm('Xác nhận hủy lịch này?')">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="cancelled">
                        <button type="submit" class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded hover:bg-red-200 transition-colors" title="Hủy">
                            Hủy
                        </button>
                    </form>
                @elseif($appointment->status === 'confirmed')
                    <form method="POST" action="{{ route('doctor.appointments.updateStatus', $appointment) }}" class="inline">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="in_progress">
                        <button type="submit" class="px-2 py-1 text-xs bg-brand-100 text-brand-700 rounded hover:bg-brand-200 transition-colors" title="Bắt đầu khám">
                            Khám
                        </button>
                    </form>
                    <form method="POST" action="{{ route('doctor.appointments.updateStatus', $appointment) }}" class="inline" onsubmit="return confirm('Xác nhận hủy lịch này?')">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="cancelled">
                        <button type="submit" class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded hover:bg-red-200 transition-colors" title="Hủy">
                            Hủy
                        </button>
                    </form>
                @elseif($appointment->status === 'in_progress')
                    <form method="POST" action="{{ route('doctor.appointments.updateStatus', $appointment) }}" class="inline">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="completed">
                        <button type="submit" class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded hover:bg-green-200 transition-colors" title="Hoàn thành">
                            Hoàn thành
                        </button>
                    </form>
                    @if(!$appointment->medicalRecord)
                        <a href="{{ route('doctor.appointments.createMedicalRecord', $appointment) }}" class="px-2 py-1 text-xs bg-brand-100 text-brand-700 rounded hover:bg-brand-200 transition-colors" title="Viết bệnh án">
                            Bệnh án
                        </a>
                    @endif
                @endif
                
                @if($appointment->medicalRecord)
                    <a href="{{ route('doctor.medical-records.show', $appointment->medicalRecord) }}" class="px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded hover:bg-gray-200 transition-colors" title="Xem bệnh án">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </a>
                @endif
                
                <a href="{{ route('doctor.appointments.show', $appointment) }}" class="px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded hover:bg-gray-200 transition-colors" title="Chi tiết">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </a>
            </div>
        @endif
    </div>
</div>