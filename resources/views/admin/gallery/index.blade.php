@extends('layouts.admin')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold text-gray-900">Quản lý hình ảnh</h1>
        <a href="{{ route('admin.gallery.create') }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Thêm mới
        </a>
    </div>
@endsection

@section('content')
{{-- Filters --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
    <form method="GET" class="flex flex-col md:flex-row gap-4">
        <div class="flex flex-wrap gap-2">
            <select name="type" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">Tất cả loại</option>
                <option value="banner" {{ request('type') === 'banner' ? 'selected' : '' }}>Banner</option>
                <option value="gallery" {{ request('type') === 'gallery' ? 'selected' : '' }}>Thư viện</option>
            </select>

            <select name="is_active" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">Tất cả trạng thái</option>
                <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Đang hiển thị</option>
                <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Đã ẩn</option>
            </select>

            <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
                Lọc
            </button>

            <a href="{{ route('admin.gallery.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
                Xóa lọc
            </a>
        </div>
    </form>
</div>

{{-- Gallery Grid --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    @if($galleries->isNotEmpty())
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 p-4">
            @foreach($galleries as $gallery)
            <article class="border border-gray-200 rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                <div class="relative aspect-square overflow-hidden">
                    <img src="{{ asset('storage/' . $gallery->image_path) }}"
                         alt="{{ $gallery->title }}"
                         class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black/50 flex items-end p-3">
                        <span class="text-white text-sm font-medium truncate block w-full">{{ $gallery->title }}</span>
                    </div>
                </div>
                <div class="p-3 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="px-2 py-1 text-xs rounded-full {{ $gallery->type === 'banner' ? 'bg-brand-100 text-brand-700' : 'bg-brand-100 text-brand-700' }}">
                            {{ $gallery->type === 'banner' ? 'Banner' : 'Thư viện' }}
                        </span>
                        <span class="px-2 py-1 text-xs rounded-full {{ $gallery->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                            {{ $gallery->is_active ? 'Hiển thị' : 'Ẩn' }}
                        </span>
                    </div>
                    <div class="text-xs text-gray-500">Thứ tự: {{ $gallery->sort_order }}</div>
                    <div class="flex space-x-2 pt-2 border-t border-gray-100">
                        <a href="{{ route('admin.gallery.edit', $gallery) }}"
                           class="flex-1 text-center px-2 py-1 text-xs text-brand-600 hover:bg-brand-50 rounded"
                           title="Chỉnh sửa">
                            Sửa
                        </a>
                        <button onclick="toggleGalleryStatus({{ $gallery->id }}, {{ $gallery->is_active ? 'true' : 'false' }})"
                                class="flex-1 text-center px-2 py-1 text-xs {{ $gallery->is_active ? 'text-orange-600 hover:bg-orange-50' : 'text-green-600 hover:bg-green-50' }} rounded"
                                title="{{ $gallery->is_active ? 'Ẩn' : 'Hiển thị' }}">
                            {{ $gallery->is_active ? 'Ẩn' : 'Hiện' }}
                        </button>
                        <form method="POST" action="{{ route('admin.gallery.destroy', $gallery) }}" class="flex-1" onsubmit="return confirm('Bạn có chắc chắn muốn xóa hình ảnh này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full text-center px-2 py-1 text-xs text-red-600 hover:bg-red-50 rounded" title="Xóa">
                                Xóa
                            </button>
                        </form>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="px-4 py-3 border-t border-gray-100">
            {{ $galleries->links() }}
        </div>
    @else
        <div class="text-center py-12">
            <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <h3 class="text-lg font-medium text-gray-900 mb-1">Chưa có hình ảnh nào</h3>
            <p class="text-gray-500 mb-4">Hãy thêm hình ảnh đầu tiên để bắt đầu</p>
            <a href="{{ route('admin.gallery.create') }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
                Thêm hình ảnh
            </a>
        </div>
    @endif
</div>
@endsection

@push('scripts')
    <script>
        function toggleGalleryStatus(id, currentStatus) {
            if (!confirm(currentStatus ? 'Bạn có chắc muốn ẩn hình ảnh này?' : 'Bạn có chắc muốn hiển thị hình ảnh này?')) {
                return;
            }

            fetch(`{{ route('admin.gallery.toggleStatus', ':id') }}`.replace(':id', id), {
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
                    location.reload();
                } else {
                    alert(data.message || 'Có lỗi xảy ra');
                }
            })
            .catch(() => alert('Có lỗi xảy ra'));
        }
    </script>
@endpush