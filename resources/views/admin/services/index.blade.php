@extends('layouts.admin')

@php use Illuminate\Support\Str; @endphp

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold text-gray-900">Quản lý dịch vụ</h1>
        <a href="{{ route('admin.services.create') }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Thêm dịch vụ
        </a>
    </div>
@endsection

@section('content')
{{-- Filters --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
    <form method="GET" class="flex flex-col md:flex-row gap-4">
        <div class="flex-1">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Tìm kiếm tên dịch vụ..."
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
        </div>

        <select name="category" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
            <option value="">Tất cả danh mục</option>
            <option value="exam" {{ request('category') === 'exam' ? 'selected' : '' }}>Khám bệnh</option>
            <option value="vaccine" {{ request('category') === 'vaccine' ? 'selected' : '' }}>Tiêm phòng</option>
            <option value="spa" {{ request('category') === 'spa' ? 'selected' : '' }}>Spa & Chăm sóc</option>
        </select>

        <select name="is_active" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
            <option value="">Tất cả trạng thái</option>
            <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Đang hiển thị</option>
            <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Đã ẩn</option>
        </select>

        <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
            Lọc
        </button>

        <a href="{{ route('admin.services.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
            Xóa lọc
        </a>
    </form>
</div>

{{-- Services Table --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    @if($services->isNotEmpty())
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Ảnh</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tên dịch vụ</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Danh mục</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Giá</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Thời gian</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Trạng thái</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($services as $service)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            @if($service->image)
                                <img src="{{ asset('storage/' . $service->image) }}" alt="" class="w-16 h-10 object-cover rounded">
                            @else
                                <div class="w-16 h-10 bg-gray-100 rounded flex items-center justify-center">
                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-900">{{ $service->name }}</div>
                            @if($service->description)
                                <div class="text-sm text-gray-500 truncate max-w-xs mt-1">{{ Str::limit($service->description, 60) }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs rounded-full
                                {{ $service->category === 'exam' ? 'bg-brand-100 text-brand-700' : ($service->category === 'vaccine' ? 'bg-green-100 text-green-700' : 'bg-brand-100 text-brand-700') }}">
                                {{ $service->category === 'exam' ? 'Khám bệnh' : ($service->category === 'vaccine' ? 'Tiêm phòng' : 'Spa & Chăm sóc') }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ number_format($service->price) }}đ</td>
                        <td class="px-4 py-3 text-gray-600">{{ $service->duration_minutes }} phút</td>
                        <td class="px-4 py-3">
                            <button wire:click="toggleStatus({{ $service->id }})"
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium transition-colors
                                        {{ $service->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}"
                                    data-service-id="{{ $service->id }}"
                                    wire:loading.attr="disabled">
                                {{ $service->is_active ? 'Hiển thị' : 'Ẩn' }}
                            </button>
                        </td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.services.show', $service) }}"
                               class="text-gray-500 hover:text-emerald-600"
                               title="Xem chi tiết">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            <a href="{{ route('admin.services.edit', $service) }}"
                               class="text-gray-500 hover:text-brand-600"
                               title="Chỉnh sửa">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M11.5 4.5a1.5 1.5 0 012.121 0l4.364 4.364a1.5 1.5 0 010 2.121l-2.083 2.083a12.061 12.061 0 01-1.242 3.062 12.061 12.061 0 01-3.062 1.242L11.5 4.5z"/></svg>
                            </a>
                            <form method="POST" action="{{ route('admin.services.destroy', $service) }}" class="inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa dịch vụ này?')">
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

        <div class="px-4 py-3 border-t border-gray-100">
            {{ $services->links() }}
        </div>
    @else
        <div class="text-center py-12">
            <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
            <h3 class="text-lg font-medium text-gray-900 mb-1">Chưa có dịch vụ nào</h3>
            <p class="text-gray-500 mb-4">Hãy tạo dịch vụ đầu tiên để bắt đầu</p>
            <a href="{{ route('admin.services.create') }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
                Tạo dịch vụ mới
            </a>
        </div>
    @endif
</div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('click', function(e) {
            if (e.target.matches('[wire\\:click*="toggleStatus"]') || e.target.closest('[wire\\:click*="toggleStatus"]')) {
                e.preventDefault();
                const button = e.target.matches('[wire\\:click*="toggleStatus"]') ? e.target : e.target.closest('[wire\\:click*="toggleStatus"]');
                const serviceId = button.dataset.serviceId;

                fetch(`{{ route('admin.services.toggleStatus', ':id') }}`.replace(':id', serviceId), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    },
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        button.classList.toggle('bg-green-100');
                        button.classList.toggle('text-green-800');
                        button.classList.toggle('bg-gray-100');
                        button.classList.toggle('text-gray-800');
                        button.textContent = data.is_active ? 'Hiển thị' : 'Ẩn';
                    }
                })
                .catch(() => alert('Có lỗi xảy ra'));
            }
        });
    </script>
@endpush